<?php

namespace App\Services;

use App\Models\Expense;
use App\Models\Transaction;
use App\Models\LedgerEntry;
use App\Models\Account;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Exception;

class ExpenseService
{
    /**
     * Record a new expense with double-entry accounting
     * 
     * FLOW A: Direct Cash Expense
     *   Dr 50XX Expense Account
     *   Cr 1000 Cash
     * 
     * FLOW B: Expense via Cash Advance Settlement
     *   Dr 50XX Expense Account
     *   Cr 1100 Advance to Members
     */
    public function recordExpense(array $data): Expense
    {
        return DB::transaction(function () use ($data) {
            // Validate required fields
            if (!isset($data['event_id'])) {
                throw new Exception('Event ID is required for expense tracking');
            }

            if (!isset($data['amount']) || $data['amount'] <= 0) {
                throw new Exception('Valid amount is required');
            }

            if (!isset($data['payment_method']) || !in_array($data['payment_method'], ['cash', 'advance'])) {
                throw new Exception('Payment method must be either "cash" or "advance"');
            }

            // Create the expense record
            $expense = Expense::create([
                'event_id' => $data['event_id'],
                'budget_item_id' => $data['budget_item_id'] ?? null,
                'budget_service_id' => $data['budget_service_id'] ?? null,
                'category_id' => $data['category_id'] ?? null,
                'receipt_id' => $data['receipt_id'] ?? null,
                'description' => $data['description'] ?? '',
                'amount' => $data['amount'],
                'expense_date' => $data['expense_date'] ?? now()->toDateString(),
                'payment_method' => $data['payment_method'],
                'actual_quantity' => $data['actual_quantity'] ?? null,
                'actual_unit_price' => $data['actual_unit_price'] ?? null,
            ]);

            // Get the expense account code based on category
            $expenseAccountCode = $expense->getExpenseAccountCode();

            // Get accounts
            $expenseAccount = Account::where('code', $expenseAccountCode)->firstOrFail();
            
            // Determine credit account based on payment method
            $creditAccountCode = $data['payment_method'] === 'cash' ? '1000' : '1100';
            $creditAccount = Account::where('code', $creditAccountCode)->firstOrFail();

            // If paying via advance, validate sufficient balance
            if ($data['payment_method'] === 'advance') {
                $advanceBalance = $this->getAdvanceBalance($data['event_id']);
                if ($advanceBalance < $data['amount']) {
                    throw new Exception("Insufficient advance balance. Available: {$advanceBalance}, Required: {$data['amount']}");
                }
            }

            // Create transaction
            $transaction = Transaction::create([
                'description' => $data['description'] ?? 'Expense: ' . $expense->category->name ?? 'General Expense',
                'event_id' => $data['event_id'],
                'reference_type' => Expense::class,
                'reference_id' => $expense->id,
                'posted_by' => Auth::id(),
                'status' => 'posted',
            ]);

            // Create ledger entries
            $entries = [
                // Debit: Expense Account
                [
                    'transaction_id' => $transaction->id,
                    'account_id' => $expenseAccount->id,
                    'debit' => $data['amount'],
                    'credit' => 0,
                ],
                // Credit: Cash or Advance Account
                [
                    'transaction_id' => $transaction->id,
                    'account_id' => $creditAccount->id,
                    'debit' => 0,
                    'credit' => $data['amount'],
                ],
            ];

            foreach ($entries as $entry) {
                LedgerEntry::create($entry);
            }

            // Validate transaction is balanced
            $transaction->refresh();
            if (!$transaction->isBalanced()) {
                throw new Exception('Transaction is not balanced! Debits must equal credits.');
            }

            return $expense->fresh();
        });
    }

    /**
     * Reverse an expense transaction
     * Creates a reversal entry with opposite debits/credits
     */
    public function reverseExpense(Expense $expense): Transaction
    {
        return DB::transaction(function () use ($expense) {
            // Get the original transaction
            $originalTransaction = $expense->transaction;

            if (!$originalTransaction) {
                throw new Exception('Expense has no associated transaction to reverse');
            }

            if ($originalTransaction->status !== 'posted') {
                throw new Exception('Only posted transactions can be reversed');
            }

            if ($originalTransaction->isReversed()) {
                throw new Exception('This transaction has already been reversed');
            }

            // Create reversal transaction
            $reversalTransaction = Transaction::create([
                'description' => 'REVERSAL: ' . $originalTransaction->description,
                'event_id' => $originalTransaction->event_id,
                'reference_type' => $originalTransaction->reference_type,
                'reference_id' => $originalTransaction->reference_id,
                'reversed_transaction_id' => $originalTransaction->id,
                'posted_by' => Auth::id(),
                'status' => 'posted',
            ]);

            // Create reversal ledger entries (swap debits and credits)
            foreach ($originalTransaction->ledgerEntries as $entry) {
                LedgerEntry::create([
                    'transaction_id' => $reversalTransaction->id,
                    'account_id' => $entry->account_id,
                    'debit' => $entry->credit,  // Swap
                    'credit' => $entry->debit,  // Swap
                ]);
            }

            // Validate reversal is balanced
            $reversalTransaction->refresh();
            if (!$reversalTransaction->isBalanced()) {
                throw new Exception('Reversal transaction is not balanced!');
            }

            return $reversalTransaction;
        });
    }

    /**
     * Correct an expense by reversing the original and posting a new one
     * This is the ONLY way to "edit" a posted expense
     */
    public function correctExpense(Expense $expense, array $newData): Expense
    {
        return DB::transaction(function () use ($expense, $newData) {
            // Step 1: Reverse the original transaction FIRST
            $this->reverseExpense($expense);

            // Small delay to ensure chronological ordering
            usleep(10000); // 10ms

            // Step 2: Post the corrected expense SECOND
            return $this->recordExpense($newData);
        });
    }

    /**
     * Calculate available advance balance for an event
     */
    private function getAdvanceBalance(int $eventId): float
    {
        $advanceAccount = Account::where('code', '1100')->firstOrFail();

        $balance = LedgerEntry::whereHas('transaction', function ($query) use ($eventId) {
            $query->where('event_id', $eventId)
                  ->where('status', 'posted');
        })
        ->where('account_id', $advanceAccount->id)
        ->sum(DB::raw('debit - credit'));

        return $balance;
    }
}
