<?php

namespace App\Services;

use App\Models\Transaction;
use App\Models\LedgerEntry;
use App\Models\CashAdvance;
use App\Models\CashAdvanceSettlement;
use App\Models\Account;
use Illuminate\Support\Facades\DB;

class CashAdvanceService
{
    // Account codes from Chart of Accounts
    const ACCOUNT_CASH = '1000';
    const ACCOUNT_ADVANCE_TO_MEMBERS = '1100';
    
    /**
     * Give cash advance to a member
     * 
     * Dr 1100 – Advance to Members
     * Cr 1000 – Cash
     */
    public function giveAdvance(array $data): CashAdvance
    {
        return DB::transaction(function () use ($data) {
            // Create cash advance record
            $cashAdvance = CashAdvance::create([
                'event_id' => $data['event_id'],
                'recipient_name' => $data['recipient_name'],
                'amount_given' => $data['amount_given'],
                'purpose' => $data['purpose'] ?? null,
                'given_date' => $data['given_date'] ?? now(),
                'settled' => false,
            ]);

            // Get accounts
            $advanceAccount = Account::where('code', self::ACCOUNT_ADVANCE_TO_MEMBERS)->firstOrFail();
            $cashAccount = Account::where('code', self::ACCOUNT_CASH)->firstOrFail();

            // Create transaction
            $transaction = Transaction::create([
                'description' => 'Cash advance given: ' . $cashAdvance->purpose,
                'event_id' => $cashAdvance->event_id,
                'reference_type' => CashAdvance::class,
                'reference_id' => $cashAdvance->id,
                'posted_by' => auth()->id(),
                'status' => 'posted',
            ]);

            // Create ledger entries (double-entry)
            LedgerEntry::insert([
                [
                    'transaction_id' => $transaction->id,
                    'account_id' => $advanceAccount->id,
                    'debit' => $cashAdvance->amount_given,
                    'credit' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'transaction_id' => $transaction->id,
                    'account_id' => $cashAccount->id,
                    'debit' => 0,
                    'credit' => $cashAdvance->amount_given,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);

            // Link transaction to cash advance
            $cashAdvance->update(['transaction_id' => $transaction->id]);

            return $cashAdvance->fresh();
        });
    }

    /**
     * Settle cash advance with expense recognition and cash return
     * 
     * This creates TWO separate transactions:
     * 1. Expense recognition
     * 2. Cash return (if any)
     */
    public function settleAdvance(CashAdvance $cashAdvance, array $data): CashAdvanceSettlement
    {
        if ($cashAdvance->settled) {
            throw new \Exception('Cash advance already settled');
        }

        return DB::transaction(function () use ($cashAdvance, $data) {
            $actualSpent = $data['actual_expense'];
            $returnedAmount = $data['amount_returned'] ?? 0;
            $expenseAccountCode = $data['expense_account_code']; // e.g., '5010' for Food & Refreshments

            // Validate: expense + returned must equal amount given
            if (($actualSpent + $returnedAmount) != $cashAdvance->amount_given) {
                throw new \Exception('Actual expense + amount returned must equal amount given');
            }

            // Get accounts
            $advanceAccount = Account::where('code', self::ACCOUNT_ADVANCE_TO_MEMBERS)->firstOrFail();
            $expenseAccount = Account::where('code', $expenseAccountCode)->firstOrFail();
            $cashAccount = Account::where('code', self::ACCOUNT_CASH)->firstOrFail();

            // Transaction 1: Recognize expense
            if ($actualSpent > 0) {
                $expenseTransaction = Transaction::create([
                    'description' => 'Expense settlement: ' . $cashAdvance->purpose,
                    'event_id' => $cashAdvance->event_id,
                    'reference_type' => CashAdvance::class,
                    'reference_id' => $cashAdvance->id,
                    'posted_by' => auth()->id(),
                    'status' => 'posted',
                ]);

                // Dr Expense Account, Cr Advance to Members
                LedgerEntry::insert([
                    [
                        'transaction_id' => $expenseTransaction->id,
                        'account_id' => $expenseAccount->id,
                        'debit' => $actualSpent,
                        'credit' => 0,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ],
                    [
                        'transaction_id' => $expenseTransaction->id,
                        'account_id' => $advanceAccount->id,
                        'debit' => 0,
                        'credit' => $actualSpent,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ],
                ]);
            }

            // Transaction 2: Cash return
            if ($returnedAmount > 0) {
                $returnTransaction = Transaction::create([
                    'description' => 'Cash returned from advance: ' . $cashAdvance->purpose,
                    'event_id' => $cashAdvance->event_id,
                    'reference_type' => CashAdvance::class,
                    'reference_id' => $cashAdvance->id,
                    'posted_by' => auth()->id(),
                    'status' => 'posted',
                ]);

                // Dr Cash, Cr Advance to Members
                LedgerEntry::insert([
                    [
                        'transaction_id' => $returnTransaction->id,
                        'account_id' => $cashAccount->id,
                        'debit' => $returnedAmount,
                        'credit' => 0,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ],
                    [
                        'transaction_id' => $returnTransaction->id,
                        'account_id' => $advanceAccount->id,
                        'debit' => 0,
                        'credit' => $returnedAmount,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ],
                ]);
            }

            // Create settlement record
            $settlement = CashAdvanceSettlement::create([
                'cash_advance_id' => $cashAdvance->id,
                'actual_spent' => $actualSpent,
                'returned_amount' => $returnedAmount,
                'settlement_date' => $data['settled_date'] ?? now(),
            ]);

            // Mark cash advance as settled
            $cashAdvance->update(['settled' => true]);

            return $settlement;
        });
    }

    /**
     * Reverse a cash advance (if mistake was made)
     * Creates a reversal transaction
     * 
     * Dr 1000 – Cash
     * Cr 1100 – Advance to Members
     */
    public function reverseAdvance(CashAdvance $cashAdvance, string $reason): Transaction
    {
        if ($cashAdvance->settled) {
            throw new \Exception('Cannot reverse a settled cash advance. Reverse the settlement first.');
        }

        return DB::transaction(function () use ($cashAdvance, $reason) {
            // Get accounts
            $advanceAccount = Account::where('code', self::ACCOUNT_ADVANCE_TO_MEMBERS)->firstOrFail();
            $cashAccount = Account::where('code', self::ACCOUNT_CASH)->firstOrFail();

            // Create reversal transaction
            $transaction = Transaction::create([
                'description' => 'REVERSAL: ' . $cashAdvance->purpose . ' - Reason: ' . $reason,
                'event_id' => $cashAdvance->event_id,
                'reference_type' => CashAdvance::class,
                'reference_id' => $cashAdvance->id,
                'posted_by' => auth()->id(),
                'status' => 'reversed',
            ]);

            // Create ledger entries (opposite of original)
            LedgerEntry::insert([
                [
                    'transaction_id' => $transaction->id,
                    'account_id' => $cashAccount->id,
                    'debit' => $cashAdvance->amount_given,
                    'credit' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'transaction_id' => $transaction->id,
                    'account_id' => $advanceAccount->id,
                    'debit' => 0,
                    'credit' => $cashAdvance->amount_given,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);

            // Mark original transaction as reversed
            $cashAdvance->transaction->update(['status' => 'reversed']);

            return $transaction;
        });
    }

    /**
     * Get current balance of Advance to Members account
     */
    public function getAdvanceBalance(): float
    {
        $advanceAccount = Account::where('code', self::ACCOUNT_ADVANCE_TO_MEMBERS)->first();
        
        if (!$advanceAccount) {
            return 0;
        }

        $totalDebits = LedgerEntry::where('account_id', $advanceAccount->id)->sum('debit');
        $totalCredits = LedgerEntry::where('account_id', $advanceAccount->id)->sum('credit');

        // Asset account: Debit increases, Credit decreases
        return $totalDebits - $totalCredits;
    }

    /**
     * Get unsettled advances
     */
    public function getUnsettledAdvances()
    {
        return CashAdvance::with(['event', 'transaction'])
            ->where('settled', false)
            ->whereHas('transaction', function($query) {
                $query->where('status', 'posted');
            })
            ->orderBy('given_date', 'desc')
            ->get();
    }
}
