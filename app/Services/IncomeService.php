<?php

namespace App\Services;

use App\Models\Income;
use App\Models\Transaction;
use App\Models\Account;
use App\Models\LedgerEntry;
use Illuminate\Support\Facades\DB;
use Exception;

class IncomeService
{
    /**
     * Record income with double-entry accounting
     * Debit: Cash/Bank (1000 or 1010)
     * Credit: Income Account (4000, 4010, or 4020)
     */
    public function recordIncome(array $data, int $postedBy, string $cashAccount = '1000'): Income
    {
        return DB::transaction(function () use ($data, $postedBy, $cashAccount) {
            
            // 1. Create the income record
            $income = Income::create([
                'event_id' => $data['event_id'] ?? null,
                'source' => $data['source'],
                'amount' => $data['amount'],
                'received_date' => $data['received_date'],
                'description' => $data['description'] ?? null,
            ]);

            // 2. Get accounts
            $cashAccountModel = Account::where('code', $cashAccount)->firstOrFail();
            $incomeAccountCode = $income->getIncomeAccountCode();
            $incomeAccountModel = Account::where('code', $incomeAccountCode)->firstOrFail();

            // 3. Create transaction
            $eventName = $income->event ? $income->event->name : '';
            $description = "Income: {$income->source_name}" . 
                          ($eventName ? " - {$eventName}" : '') .
                          ($income->description ? " ({$income->description})" : '');

            $transaction = Transaction::create([
                'description' => $description,
                'event_id' => $income->event_id,
                'reference_type' => Income::class,
                'reference_id' => $income->id,
                'posted_by' => $postedBy,
                'status' => 'posted', // Income is immediately posted
            ]);

            // 4. Create ledger entries (Double Entry)
            // Debit Cash/Bank (Increase Asset)
            LedgerEntry::create([
                'transaction_id' => $transaction->id,
                'account_id' => $cashAccountModel->id,
                'debit' => $income->amount,
                'credit' => 0,
            ]);

            // Credit Income Account (Increase Income)
            LedgerEntry::create([
                'transaction_id' => $transaction->id,
                'account_id' => $incomeAccountModel->id,
                'debit' => 0,
                'credit' => $income->amount,
            ]);

            return $income->fresh(['transaction', 'event']);
        });
    }

    /**
     * Reverse a posted income transaction
     * Creates a reversal transaction linked to the original
     * MUST NOT mutate existing ledger entries
     */
    public function reverseIncome(Income $income, int $postedBy): Transaction
    {
        return DB::transaction(function () use ($income, $postedBy) {
            $originalTransaction = $income->transaction;
            
            if (!$originalTransaction) {
                throw new Exception("Cannot reverse income: No transaction found.");
            }

            if ($originalTransaction->status !== 'posted') {
                throw new Exception("Cannot reverse income: Only posted transactions can be reversed.");
            }

            if ($originalTransaction->isReversed()) {
                throw new Exception("Cannot reverse income: Transaction has already been reversed.");
            }

            // Create reversal transaction with FK link to original
            $reversalDescription = "REVERSAL of TX#{$originalTransaction->id}";
            
            $reversalTransaction = Transaction::create([
                'description' => $reversalDescription,
                'event_id' => $originalTransaction->event_id,
                'reference_type' => Income::class,
                'reference_id' => $income->id,
                'reversed_transaction_id' => $originalTransaction->id, // Link to original
                'posted_by' => $postedBy,
                'status' => 'posted',
            ]);

            // Create EXACT mirror ledger entries (swap debit ↔ credit)
            foreach ($originalTransaction->ledgerEntries as $entry) {
                LedgerEntry::create([
                    'transaction_id' => $reversalTransaction->id,
                    'account_id' => $entry->account_id,
                    'debit' => $entry->credit,  // Swap
                    'credit' => $entry->debit,  // Swap
                ]);
            }

            // Validate reversal is balanced
            if (!$reversalTransaction->isBalanced()) {
                throw new Exception("Reversal transaction is not balanced. Σ(debit) ≠ Σ(credit)");
            }

            return $reversalTransaction;
        });
    }

    /**
     * Correct income (AUTHORITATIVE: reverse FIRST, then post corrected)
     * This replaces the old "updateIncome" method
     * MANDATORY: Reversal must appear before correction chronologically
     */
    public function correctIncome(Income $income, array $newData, int $postedBy, string $cashAccount = '1000'): Income
    {
        return DB::transaction(function () use ($income, $newData, $postedBy, $cashAccount) {
            
            // STEP 1: Reverse the original transaction FIRST
            $reversalTransaction = $this->reverseIncome($income, $postedBy);

            // Brief delay to ensure chronological ordering (optional but safe)
            usleep(1000); // 1ms delay

            // STEP 2: Update the income record (non-accounting data)
            $income->update([
                'event_id' => $newData['event_id'] ?? $income->event_id,
                'source' => $newData['source'] ?? $income->source,
                'amount' => $newData['amount'] ?? $income->amount,
                'received_date' => $newData['received_date'] ?? $income->received_date,
                'description' => $newData['description'] ?? $income->description,
            ]);

            // STEP 3: Post new corrected income transaction SECOND
            // Get accounts
            $cashAccountModel = Account::where('code', $cashAccount)->firstOrFail();
            $incomeAccountCode = $income->getIncomeAccountCode();
            $incomeAccountModel = Account::where('code', $incomeAccountCode)->firstOrFail();

            // Create new corrected transaction
            $eventName = $income->event ? $income->event->name : '';
            $description = "CORRECTED Income: {$income->source_name}" . 
                          ($eventName ? " - {$eventName}" : '') .
                          ($income->description ? " ({$income->description})" : '');

            $correctedTransaction = Transaction::create([
                'description' => $description,
                'event_id' => $income->event_id,
                'reference_type' => Income::class,
                'reference_id' => $income->id,
                'posted_by' => $postedBy,
                'status' => 'posted',
            ]);

            // Create ledger entries for corrected transaction
            // Debit Cash/Bank (Increase Asset)
            LedgerEntry::create([
                'transaction_id' => $correctedTransaction->id,
                'account_id' => $cashAccountModel->id,
                'debit' => $income->amount,
                'credit' => 0,
            ]);

            // Credit Income Account (Increase Income)
            LedgerEntry::create([
                'transaction_id' => $correctedTransaction->id,
                'account_id' => $incomeAccountModel->id,
                'debit' => 0,
                'credit' => $income->amount,
            ]);

            // Validate corrected transaction is balanced
            if (!$correctedTransaction->isBalanced()) {
                throw new Exception("Corrected transaction is not balanced. Σ(debit) ≠ Σ(credit)");
            }

            return $income->fresh(['transaction', 'event']);
        });
    }

    /**
     * Delete income (reverse transaction)
     */
    public function deleteIncome(Income $income, int $postedBy): void
    {
        DB::transaction(function () use ($income, $postedBy) {
            // Reverse the income
            $this->reverseIncome($income, $postedBy);
            
            // Delete the income record
            $income->delete();
        });
    }
}
