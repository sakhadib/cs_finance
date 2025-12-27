<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Account extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'type',
    ];

    /**
     * Ledger entries for this account
     */
    public function ledgerEntries(): HasMany
    {
        return $this->hasMany(LedgerEntry::class);
    }

    /**
     * Calculate account balance
     */
    public function getBalanceAttribute(): float
    {
        $entries = $this->ledgerEntries;
        $totalDebit = $entries->sum('debit');
        $totalCredit = $entries->sum('credit');

        // For asset and expense accounts: debit increases balance
        // For liability and income accounts: credit increases balance
        if (in_array($this->type, ['asset', 'expense'])) {
            return $totalDebit - $totalCredit;
        }

        return $totalCredit - $totalDebit;
    }
}
