<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Role;
use App\Models\Event;
use App\Models\Festival;
use App\Models\CostCategory;
use App\Models\Account;
use App\Models\Transaction;
use App\Models\LedgerEntry;
use App\Models\Expense;
use App\Services\ExpenseService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;

/**
 * CA-Level Audit Test: Double-Entry Accounting System
 * 
 * Tests fundamental accounting principles:
 * - Every transaction must balance (Σdebit = Σcredit)
 * - Immutability of posted transactions
 * - Reversal mechanics
 * - Ledger integrity
 */
class DoubleEntryAccountingTest extends TestCase
{
    use RefreshDatabase;

    protected $treasurer;
    protected $event;
    protected $category;
    protected $expenseService;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->seed(\Database\Seeders\DatabaseSeeder::class);
        
        // Create treasurer user
        $role = Role::where('name', 'Treasurer')->first();
        $this->treasurer = User::factory()->create();
        $this->treasurer->roles()->attach($role->id);
        
        // Create test event
        $festival = Festival::factory()->create();
        $this->event = Event::factory()->create(['festival_id' => $festival->id]);
        
        // Get a category
        $this->category = CostCategory::first();
        
        $this->expenseService = new ExpenseService();
        
        Auth::login($this->treasurer);
    }

    /** @test */
    public function test_every_transaction_must_balance_debits_equal_credits()
    {
        $expenseData = [
            'event_id' => $this->event->id,
            'category_id' => $this->category->id,
            'description' => 'Test Expense',
            'amount' => 1000.00,
            'expense_date' => now()->toDateString(),
            'payment_method' => 'cash',
        ];

        $expense = $this->expenseService->recordExpense($expenseData);
        $transaction = $expense->transaction;

        // Assert transaction is balanced
        $this->assertTrue($transaction->isBalanced(), 'Transaction must be balanced');

        // Assert sum of debits equals sum of credits
        $totalDebit = $transaction->ledgerEntries->sum('debit');
        $totalCredit = $transaction->ledgerEntries->sum('credit');
        
        $this->assertEquals($totalDebit, $totalCredit, 'Sum of debits must equal sum of credits');
        $this->assertEquals(1000.00, $totalDebit);
        $this->assertEquals(1000.00, $totalCredit);
    }

    /** @test */
    public function test_ledger_entries_cannot_have_both_debit_and_credit()
    {
        $expenseData = [
            'event_id' => $this->event->id,
            'category_id' => $this->category->id,
            'description' => 'Test Expense',
            'amount' => 500.00,
            'expense_date' => now()->toDateString(),
            'payment_method' => 'cash',
        ];

        $expense = $this->expenseService->recordExpense($expenseData);
        $transaction = $expense->transaction;

        foreach ($transaction->ledgerEntries as $entry) {
            // Each entry should have EITHER debit OR credit, not both
            $bothNonZero = $entry->debit > 0 && $entry->credit > 0;
            $this->assertFalse($bothNonZero, 'Ledger entry cannot have both debit and credit');
        }
    }

    /** @test */
    public function test_cash_expense_debits_expense_account_credits_cash()
    {
        $expenseData = [
            'event_id' => $this->event->id,
            'category_id' => $this->category->id,
            'description' => 'Cash Payment Test',
            'amount' => 1500.00,
            'expense_date' => now()->toDateString(),
            'payment_method' => 'cash',
        ];

        $expense = $this->expenseService->recordExpense($expenseData);
        $transaction = $expense->transaction;

        // Get accounts
        $cashAccount = Account::where('code', '1000')->first();
        $expenseAccount = Account::where('code', $expense->getExpenseAccountCode())->first();

        // Assert debit to expense account
        $debitEntry = $transaction->ledgerEntries()
            ->where('account_id', $expenseAccount->id)
            ->where('debit', 1500.00)
            ->first();
        $this->assertNotNull($debitEntry, 'Expense account must be debited');

        // Assert credit to cash account
        $creditEntry = $transaction->ledgerEntries()
            ->where('account_id', $cashAccount->id)
            ->where('credit', 1500.00)
            ->first();
        $this->assertNotNull($creditEntry, 'Cash account must be credited');
    }

    /** @test */
    public function test_advance_expense_debits_expense_account_credits_advance()
    {
        // First, create a cash advance to have balance
        $advanceAccount = Account::where('code', '1100')->first();
        $cashAccount = Account::where('code', '1000')->first();

        $advanceTransaction = Transaction::create([
            'description' => 'Test Advance',
            'event_id' => $this->event->id,
            'posted_by' => $this->treasurer->id,
            'status' => 'posted',
        ]);

        LedgerEntry::create([
            'transaction_id' => $advanceTransaction->id,
            'account_id' => $advanceAccount->id,
            'debit' => 5000.00,
            'credit' => 0,
        ]);

        LedgerEntry::create([
            'transaction_id' => $advanceTransaction->id,
            'account_id' => $cashAccount->id,
            'debit' => 0,
            'credit' => 5000.00,
        ]);

        // Now record expense via advance
        $expenseData = [
            'event_id' => $this->event->id,
            'category_id' => $this->category->id,
            'description' => 'Advance Settlement Test',
            'amount' => 2000.00,
            'expense_date' => now()->toDateString(),
            'payment_method' => 'advance',
        ];

        $expense = $this->expenseService->recordExpense($expenseData);
        $transaction = $expense->transaction;

        // Get expense account
        $expenseAccount = Account::where('code', $expense->getExpenseAccountCode())->first();

        // Assert debit to expense account
        $debitEntry = $transaction->ledgerEntries()
            ->where('account_id', $expenseAccount->id)
            ->where('debit', 2000.00)
            ->first();
        $this->assertNotNull($debitEntry, 'Expense account must be debited');

        // Assert credit to advance account
        $creditEntry = $transaction->ledgerEntries()
            ->where('account_id', $advanceAccount->id)
            ->where('credit', 2000.00)
            ->first();
        $this->assertNotNull($creditEntry, 'Advance account must be credited');
    }

    /** @test */
    public function test_insufficient_advance_balance_throws_exception()
    {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Insufficient advance balance');

        $expenseData = [
            'event_id' => $this->event->id,
            'category_id' => $this->category->id,
            'description' => 'Overdraft Test',
            'amount' => 10000.00,
            'expense_date' => now()->toDateString(),
            'payment_method' => 'advance',
        ];

        $this->expenseService->recordExpense($expenseData);
    }

    /** @test */
    public function test_reversal_creates_opposite_entries()
    {
        // Create expense
        $expenseData = [
            'event_id' => $this->event->id,
            'category_id' => $this->category->id,
            'description' => 'To Be Reversed',
            'amount' => 800.00,
            'expense_date' => now()->toDateString(),
            'payment_method' => 'cash',
        ];

        $expense = $this->expenseService->recordExpense($expenseData);
        $originalTransaction = $expense->transaction;

        // Reverse it
        $reversalTransaction = $this->expenseService->reverseExpense($expense);

        // Assert reversal is linked
        $this->assertEquals($originalTransaction->id, $reversalTransaction->reversed_transaction_id);

        // Assert reversal is balanced
        $this->assertTrue($reversalTransaction->isBalanced());

        // Assert entries are swapped
        foreach ($originalTransaction->ledgerEntries as $originalEntry) {
            $reversalEntry = $reversalTransaction->ledgerEntries()
                ->where('account_id', $originalEntry->account_id)
                ->first();

            $this->assertEquals($originalEntry->debit, $reversalEntry->credit, 'Debit should become credit');
            $this->assertEquals($originalEntry->credit, $reversalEntry->debit, 'Credit should become debit');
        }

        // Assert net effect is zero
        $cashAccount = Account::where('code', '1000')->first();
        $cashBalance = LedgerEntry::where('account_id', $cashAccount->id)
            ->whereIn('transaction_id', [$originalTransaction->id, $reversalTransaction->id])
            ->sum(\DB::raw('debit - credit'));
        
        $this->assertEquals(0, $cashBalance, 'Reversal should nullify original transaction');
    }

    /** @test */
    public function test_cannot_reverse_already_reversed_transaction()
    {
        $expenseData = [
            'event_id' => $this->event->id,
            'category_id' => $this->category->id,
            'description' => 'Double Reversal Test',
            'amount' => 600.00,
            'expense_date' => now()->toDateString(),
            'payment_method' => 'cash',
        ];

        $expense = $this->expenseService->recordExpense($expenseData);
        
        // First reversal - should work
        $this->expenseService->reverseExpense($expense);

        // Second reversal - should fail
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('already been reversed');
        
        $this->expenseService->reverseExpense($expense);
    }

    /** @test */
    public function test_correction_maintains_audit_trail()
    {
        // Original expense
        $originalData = [
            'event_id' => $this->event->id,
            'category_id' => $this->category->id,
            'description' => 'Original Entry',
            'amount' => 1000.00,
            'expense_date' => now()->toDateString(),
            'payment_method' => 'cash',
        ];

        $originalExpense = $this->expenseService->recordExpense($originalData);
        $originalTransactionId = $originalExpense->transaction->id;

        // Corrected expense
        $correctedData = [
            'event_id' => $this->event->id,
            'category_id' => $this->category->id,
            'description' => 'Corrected Entry',
            'amount' => 1200.00,
            'expense_date' => now()->toDateString(),
            'payment_method' => 'cash',
        ];

        $correctedExpense = $this->expenseService->correctExpense($originalExpense, $correctedData);

        // Assert original transaction still exists
        $originalTransaction = Transaction::find($originalTransactionId);
        $this->assertNotNull($originalTransaction, 'Original transaction must be preserved');

        // Assert original transaction is reversed
        $this->assertTrue($originalTransaction->isReversed(), 'Original must be marked as reversed');

        // Assert reversal transaction exists
        $reversalTransaction = $originalTransaction->reversalOf->first();
        $this->assertNotNull($reversalTransaction, 'Reversal transaction must exist');

        // Assert new expense transaction exists
        $newTransaction = $correctedExpense->transaction;
        $this->assertNotNull($newTransaction);
        $this->assertNotEquals($originalTransactionId, $newTransaction->id);

        // Assert we have 3 transactions in total: original + reversal + corrected
        $transactionCount = Transaction::where('event_id', $this->event->id)->count();
        $this->assertEquals(3, $transactionCount, 'Should have original, reversal, and corrected transactions');
    }

    /** @test */
    public function test_zero_amount_expense_is_rejected()
    {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Valid amount is required');

        $expenseData = [
            'event_id' => $this->event->id,
            'category_id' => $this->category->id,
            'description' => 'Zero Amount Test',
            'amount' => 0.00,
            'expense_date' => now()->toDateString(),
            'payment_method' => 'cash',
        ];

        $this->expenseService->recordExpense($expenseData);
    }

    /** @test */
    public function test_negative_amount_expense_is_rejected()
    {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Valid amount is required');

        $expenseData = [
            'event_id' => $this->event->id,
            'category_id' => $this->category->id,
            'description' => 'Negative Amount Test',
            'amount' => -500.00,
            'expense_date' => now()->toDateString(),
            'payment_method' => 'cash',
        ];

        $this->expenseService->recordExpense($expenseData);
    }

    /** @test */
    public function test_missing_event_id_throws_exception()
    {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Event ID is required');

        $expenseData = [
            'category_id' => $this->category->id,
            'description' => 'No Event Test',
            'amount' => 100.00,
            'expense_date' => now()->toDateString(),
            'payment_method' => 'cash',
        ];

        $this->expenseService->recordExpense($expenseData);
    }

    /** @test */
    public function test_invalid_payment_method_throws_exception()
    {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Payment method must be either "cash" or "advance"');

        $expenseData = [
            'event_id' => $this->event->id,
            'category_id' => $this->category->id,
            'description' => 'Invalid Payment Method',
            'amount' => 100.00,
            'expense_date' => now()->toDateString(),
            'payment_method' => 'credit_card',
        ];

        $this->expenseService->recordExpense($expenseData);
    }

    /** @test */
    public function test_account_balance_calculation_is_accurate()
    {
        $cashAccount = Account::where('code', '1000')->first();

        // Record multiple expenses
        for ($i = 0; $i < 5; $i++) {
            $expenseData = [
                'event_id' => $this->event->id,
                'category_id' => $this->category->id,
                'description' => "Expense #{$i}",
                'amount' => 100.00 * ($i + 1),
                'expense_date' => now()->toDateString(),
                'payment_method' => 'cash',
            ];
            $this->expenseService->recordExpense($expenseData);
        }

        // Calculate expected balance
        // Cash account is credited: 100 + 200 + 300 + 400 + 500 = 1500
        $expectedBalance = -1500.00;

        $actualBalance = LedgerEntry::where('account_id', $cashAccount->id)
            ->sum(\DB::raw('debit - credit'));

        $this->assertEquals($expectedBalance, $actualBalance, 'Account balance calculation must be accurate');
    }

    /** @test */
    public function test_transaction_status_is_posted_for_all_expense_transactions()
    {
        $expenseData = [
            'event_id' => $this->event->id,
            'category_id' => $this->category->id,
            'description' => 'Status Test',
            'amount' => 250.00,
            'expense_date' => now()->toDateString(),
            'payment_method' => 'cash',
        ];

        $expense = $this->expenseService->recordExpense($expenseData);
        
        $this->assertEquals('posted', $expense->transaction->status);
    }

    /** @test */
    public function test_ledger_entries_are_linked_to_correct_transaction()
    {
        $expenseData = [
            'event_id' => $this->event->id,
            'category_id' => $this->category->id,
            'description' => 'Link Test',
            'amount' => 350.00,
            'expense_date' => now()->toDateString(),
            'payment_method' => 'cash',
        ];

        $expense = $this->expenseService->recordExpense($expenseData);
        $transaction = $expense->transaction;

        foreach ($transaction->ledgerEntries as $entry) {
            $this->assertEquals($transaction->id, $entry->transaction_id);
        }
    }

    /** @test */
    public function test_expense_is_linked_to_transaction_via_polymorphic_relation()
    {
        $expenseData = [
            'event_id' => $this->event->id,
            'category_id' => $this->category->id,
            'description' => 'Polymorphic Test',
            'amount' => 450.00,
            'expense_date' => now()->toDateString(),
            'payment_method' => 'cash',
        ];

        $expense = $this->expenseService->recordExpense($expenseData);
        $transaction = $expense->transaction;

        // Assert transaction references the expense
        $this->assertEquals(Expense::class, $transaction->reference_type);
        $this->assertEquals($expense->id, $transaction->reference_id);

        // Assert expense can retrieve transaction
        $this->assertNotNull($expense->transaction);
        $this->assertEquals($transaction->id, $expense->transaction->id);
    }
}
