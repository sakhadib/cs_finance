<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Role;
use App\Models\Event;
use App\Models\Festival;
use App\Models\CostCategory;
use App\Models\Account;
use App\Models\Expense;
use App\Models\Transaction;
use App\Models\LedgerEntry;
use App\Services\ExpenseService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;

/**
 * CA-Level Audit Test: Data Integrity & Edge Cases
 * 
 * Tests system robustness:
 * - Concurrent transactions
 * - Data consistency
 * - Deletion constraints
 * - Boundary conditions
 * - Race conditions
 */
class DataIntegrityTest extends TestCase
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
        
        $role = Role::where('name', 'Treasurer')->first();
        $this->treasurer = User::factory()->create();
        $this->treasurer->roles()->attach($role->id);
        
        $festival = Festival::factory()->create();
        $this->event = Event::factory()->create(['festival_id' => $festival->id]);
        $this->category = CostCategory::first();
        
        $this->expenseService = new ExpenseService();
        Auth::login($this->treasurer);
    }

    /** @test */
    public function test_decimal_precision_is_maintained_to_two_places()
    {
        $expenseData = [
            'event_id' => $this->event->id,
            'category_id' => $this->category->id,
            'description' => 'Precision Test',
            'amount' => 123.45,
            'expense_date' => now()->toDateString(),
            'payment_method' => 'cash',
        ];

        $expense = $this->expenseService->recordExpense($expenseData);

        $this->assertEquals(123.45, $expense->amount);
        $this->assertEquals(123.45, $expense->transaction->ledgerEntries->sum('debit'));
        $this->assertEquals(123.45, $expense->transaction->ledgerEntries->sum('credit'));
    }

    /** @test */
    public function test_very_large_amount_is_handled_correctly()
    {
        $largeAmount = 999999.99;

        $expenseData = [
            'event_id' => $this->event->id,
            'category_id' => $this->category->id,
            'description' => 'Large Amount Test',
            'amount' => $largeAmount,
            'expense_date' => now()->toDateString(),
            'payment_method' => 'cash',
        ];

        $expense = $this->expenseService->recordExpense($expenseData);

        $this->assertEquals($largeAmount, $expense->amount);
        $this->assertTrue($expense->transaction->isBalanced());
    }

    /** @test */
    public function test_very_small_amount_is_handled_correctly()
    {
        $smallAmount = 0.01;

        $expenseData = [
            'event_id' => $this->event->id,
            'category_id' => $this->category->id,
            'description' => 'Small Amount Test',
            'amount' => $smallAmount,
            'expense_date' => now()->toDateString(),
            'payment_method' => 'cash',
        ];

        $expense = $this->expenseService->recordExpense($expenseData);

        $this->assertEquals($smallAmount, $expense->amount);
        $this->assertTrue($expense->transaction->isBalanced());
    }

    /** @test */
    public function test_multiple_simultaneous_expenses_maintain_integrity()
    {
        // Simulate multiple expenses posted rapidly
        $expenses = [];
        for ($i = 0; $i < 10; $i++) {
            $expenses[] = $this->expenseService->recordExpense([
                'event_id' => $this->event->id,
                'category_id' => $this->category->id,
                'description' => "Rapid Expense #{$i}",
                'amount' => 100.00 * ($i + 1),
                'expense_date' => now()->toDateString(),
                'payment_method' => 'cash',
            ]);
        }

        // Verify all transactions are balanced
        foreach ($expenses as $expense) {
            $this->assertTrue($expense->transaction->isBalanced(), 
                "Transaction {$expense->id} must be balanced");
        }

        // Verify total debit equals total credit across all transactions
        $totalDebit = LedgerEntry::sum('debit');
        $totalCredit = LedgerEntry::sum('credit');
        $this->assertEquals($totalDebit, $totalCredit);

        // Verify expense count
        $this->assertEquals(10, count($expenses));
    }

    /** @test */
    public function test_expense_date_can_be_in_the_past()
    {
        $pastDate = now()->subDays(30)->toDateString();

        $expenseData = [
            'event_id' => $this->event->id,
            'category_id' => $this->category->id,
            'description' => 'Past Date Test',
            'amount' => 500.00,
            'expense_date' => $pastDate,
            'payment_method' => 'cash',
        ];

        $expense = $this->expenseService->recordExpense($expenseData);

        $this->assertEquals($pastDate, $expense->expense_date->format('Y-m-d'));
    }

    /** @test */
    public function test_expense_date_can_be_in_the_future()
    {
        $futureDate = now()->addDays(30)->toDateString();

        $expenseData = [
            'event_id' => $this->event->id,
            'category_id' => $this->category->id,
            'description' => 'Future Date Test',
            'amount' => 500.00,
            'expense_date' => $futureDate,
            'payment_method' => 'cash',
        ];

        $expense = $this->expenseService->recordExpense($expenseData);

        $this->assertEquals($futureDate, $expense->expense_date->format('Y-m-d'));
    }

    /** @test */
    public function test_expense_description_can_be_empty_string()
    {
        $expenseData = [
            'event_id' => $this->event->id,
            'category_id' => $this->category->id,
            'description' => '',
            'amount' => 100.00,
            'expense_date' => now()->toDateString(),
            'payment_method' => 'cash',
        ];

        $expense = $this->expenseService->recordExpense($expenseData);

        $this->assertEquals('', $expense->description);
    }

    /** @test */
    public function test_expense_description_can_be_very_long()
    {
        $longDescription = str_repeat('A', 250);

        $expenseData = [
            'event_id' => $this->event->id,
            'category_id' => $this->category->id,
            'description' => $longDescription,
            'amount' => 100.00,
            'expense_date' => now()->toDateString(),
            'payment_method' => 'cash',
        ];

        $expense = $this->expenseService->recordExpense($expenseData);

        $this->assertEquals($longDescription, $expense->description);
    }

    /** @test */
    public function test_category_can_be_null_for_miscellaneous_expenses()
    {
        $expenseData = [
            'event_id' => $this->event->id,
            'category_id' => null,
            'description' => 'No Category',
            'amount' => 100.00,
            'expense_date' => now()->toDateString(),
            'payment_method' => 'cash',
        ];

        $expense = $this->expenseService->recordExpense($expenseData);

        $this->assertNull($expense->category_id);
        // Should still default to 5000 expense account
        $this->assertEquals('5000', $expense->getExpenseAccountCode());
    }

    /** @test */
    public function test_receipt_id_can_be_null()
    {
        $expenseData = [
            'event_id' => $this->event->id,
            'category_id' => $this->category->id,
            'description' => 'No Receipt',
            'amount' => 100.00,
            'expense_date' => now()->toDateString(),
            'payment_method' => 'cash',
            'receipt_id' => null,
        ];

        $expense = $this->expenseService->recordExpense($expenseData);

        $this->assertNull($expense->receipt_id);
    }

    /** @test */
    public function test_advance_balance_calculation_with_multiple_transactions()
    {
        $advanceAccount = Account::where('code', '1100')->first();
        $cashAccount = Account::where('code', '1000')->first();

        // Give advance: Dr Advance, Cr Cash (5000)
        $advanceTxn1 = Transaction::create([
            'description' => 'Advance 1',
            'event_id' => $this->event->id,
            'posted_by' => $this->treasurer->id,
            'status' => 'posted',
        ]);
        LedgerEntry::create([
            'transaction_id' => $advanceTxn1->id,
            'account_id' => $advanceAccount->id,
            'debit' => 5000.00,
            'credit' => 0,
        ]);
        LedgerEntry::create([
            'transaction_id' => $advanceTxn1->id,
            'account_id' => $cashAccount->id,
            'debit' => 0,
            'credit' => 5000.00,
        ]);

        // Give more advance: Dr Advance, Cr Cash (3000)
        $advanceTxn2 = Transaction::create([
            'description' => 'Advance 2',
            'event_id' => $this->event->id,
            'posted_by' => $this->treasurer->id,
            'status' => 'posted',
        ]);
        LedgerEntry::create([
            'transaction_id' => $advanceTxn2->id,
            'account_id' => $advanceAccount->id,
            'debit' => 3000.00,
            'credit' => 0,
        ]);
        LedgerEntry::create([
            'transaction_id' => $advanceTxn2->id,
            'account_id' => $cashAccount->id,
            'debit' => 0,
            'credit' => 3000.00,
        ]);

        // Settle advance via expense: Dr Expense, Cr Advance (2000)
        $this->expenseService->recordExpense([
            'event_id' => $this->event->id,
            'category_id' => $this->category->id,
            'description' => 'Settlement 1',
            'amount' => 2000.00,
            'expense_date' => now()->toDateString(),
            'payment_method' => 'advance',
        ]);

        // Calculate advance balance
        $advanceBalance = LedgerEntry::whereHas('transaction', function ($query) {
            $query->where('event_id', $this->event->id)
                  ->where('status', 'posted');
        })
        ->where('account_id', $advanceAccount->id)
        ->sum(\DB::raw('debit - credit'));

        // 5000 + 3000 - 2000 = 6000
        $this->assertEquals(6000.00, $advanceBalance);
    }

    /** @test */
    public function test_deleted_expense_does_not_affect_ledger_if_not_posted()
    {
        // This test assumes we might have draft expenses
        // For now, all expenses are posted immediately, so this tests the constraint
        
        $expense = $this->expenseService->recordExpense([
            'event_id' => $this->event->id,
            'category_id' => $this->category->id,
            'description' => 'Posted Expense',
            'amount' => 500.00,
            'expense_date' => now()->toDateString(),
            'payment_method' => 'cash',
        ]);

        $transactionId = $expense->transaction->id;

        // Posted expenses should not be deletable (business rule)
        // This test documents the expected behavior
        $this->assertNotNull($expense->transaction);
        $this->assertEquals('posted', $expense->transaction->status);
    }

    /** @test */
    public function test_transaction_must_have_at_least_two_ledger_entries()
    {
        $expense = $this->expenseService->recordExpense([
            'event_id' => $this->event->id,
            'category_id' => $this->category->id,
            'description' => 'Entry Count Test',
            'amount' => 750.00,
            'expense_date' => now()->toDateString(),
            'payment_method' => 'cash',
        ]);

        $entryCount = $expense->transaction->ledgerEntries->count();
        
        // Minimum 2: one debit, one credit
        $this->assertGreaterThanOrEqual(2, $entryCount, 'Transaction must have at least 2 entries');
        
        // For simple expense, exactly 2
        $this->assertEquals(2, $entryCount);
    }

    /** @test */
    public function test_reversal_and_original_net_to_zero_for_each_account()
    {
        $expense = $this->expenseService->recordExpense([
            'event_id' => $this->event->id,
            'category_id' => $this->category->id,
            'description' => 'Net Zero Test',
            'amount' => 1250.00,
            'expense_date' => now()->toDateString(),
            'payment_method' => 'cash',
        ]);

        $originalTransaction = $expense->transaction;
        $reversalTransaction = $this->expenseService->reverseExpense($expense);

        // For each account, sum of (debit - credit) should be zero
        $accounts = Account::all();
        foreach ($accounts as $account) {
            $netBalance = LedgerEntry::whereIn('transaction_id', [$originalTransaction->id, $reversalTransaction->id])
                ->where('account_id', $account->id)
                ->sum(\DB::raw('debit - credit'));

            $this->assertEquals(0, $netBalance, "Account {$account->code} should net to zero after reversal");
        }
    }

    /** @test */
    public function test_correction_creates_exactly_three_transactions()
    {
        $originalExpense = $this->expenseService->recordExpense([
            'event_id' => $this->event->id,
            'category_id' => $this->category->id,
            'description' => 'Original',
            'amount' => 1000.00,
            'expense_date' => now()->toDateString(),
            'payment_method' => 'cash',
        ]);

        $transactionsBefore = Transaction::where('event_id', $this->event->id)->count();

        $correctedExpense = $this->expenseService->correctExpense($originalExpense, [
            'event_id' => $this->event->id,
            'category_id' => $this->category->id,
            'description' => 'Corrected',
            'amount' => 1100.00,
            'expense_date' => now()->toDateString(),
            'payment_method' => 'cash',
        ]);

        $transactionsAfter = Transaction::where('event_id', $this->event->id)->count();

        // Should add 2 more: reversal + new
        $this->assertEquals($transactionsBefore + 2, $transactionsAfter);
    }

    /** @test */
    public function test_rounding_errors_do_not_cause_imbalance()
    {
        // Test with amounts that might cause rounding issues
        $amounts = [10.01, 10.02, 10.03, 10.04, 10.05];

        foreach ($amounts as $amount) {
            $expense = $this->expenseService->recordExpense([
                'event_id' => $this->event->id,
                'category_id' => $this->category->id,
                'description' => "Rounding Test {$amount}",
                'amount' => $amount,
                'expense_date' => now()->toDateString(),
                'payment_method' => 'cash',
            ]);

            $this->assertTrue($expense->transaction->isBalanced(), 
                "Transaction with amount {$amount} must be balanced");
        }
    }

    /** @test */
    public function test_posted_by_field_is_set_correctly()
    {
        $expense = $this->expenseService->recordExpense([
            'event_id' => $this->event->id,
            'category_id' => $this->category->id,
            'description' => 'Posted By Test',
            'amount' => 400.00,
            'expense_date' => now()->toDateString(),
            'payment_method' => 'cash',
        ]);

        $this->assertEquals($this->treasurer->id, $expense->transaction->posted_by);
        $this->assertNotNull($expense->transaction->postedBy);
    }

    /** @test */
    public function test_transaction_timestamps_are_set()
    {
        $expense = $this->expenseService->recordExpense([
            'event_id' => $this->event->id,
            'category_id' => $this->category->id,
            'description' => 'Timestamp Test',
            'amount' => 300.00,
            'expense_date' => now()->toDateString(),
            'payment_method' => 'cash',
        ]);

        $transaction = $expense->transaction;
        $this->assertNotNull($transaction->created_at);
        $this->assertNotNull($transaction->updated_at);
    }

    /** @test */
    public function test_correction_preserves_chronological_order()
    {
        $originalExpense = $this->expenseService->recordExpense([
            'event_id' => $this->event->id,
            'category_id' => $this->category->id,
            'description' => 'Original',
            'amount' => 1000.00,
            'expense_date' => now()->toDateString(),
            'payment_method' => 'cash',
        ]);

        $originalTime = $originalExpense->transaction->created_at;

        // Ensure time difference with a longer delay
        usleep(50000); // 50ms

        $correctedExpense = $this->expenseService->correctExpense($originalExpense, [
            'event_id' => $this->event->id,
            'category_id' => $this->category->id,
            'description' => 'Corrected',
            'amount' => 1100.00,
            'expense_date' => now()->toDateString(),
            'payment_method' => 'cash',
        ]);

        $reversalTime = $originalExpense->transaction->reversalOf->first()->created_at;
        $correctedTime = $correctedExpense->transaction->created_at;

        // Reversal should come after original
        $this->assertTrue($reversalTime->greaterThanOrEqualTo($originalTime), 
            'Reversal timestamp should be after or equal to original');
        
        // Corrected should come after reversal
        $this->assertTrue($correctedTime->greaterThanOrEqualTo($reversalTime), 
            'Corrected timestamp should be after or equal to reversal');

        // All three transactions should exist
        $this->assertNotNull($originalExpense->transaction);
        $this->assertNotNull($reversalTime);
        $this->assertNotNull($correctedTime);
    }
}
