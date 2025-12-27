<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'description',
        'event_id',
        'reference_type',
        'reference_id',
        'reversed_transaction_id',
        'posted_by',
        'status',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Event this transaction is linked to
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * User who posted this transaction
     */
    public function postedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'posted_by');
    }

    /**
     * Ledger entries for this transaction
     */
    public function ledgerEntries(): HasMany
    {
        return $this->hasMany(LedgerEntry::class);
    }

    /**
     * Polymorphic reference (Receipt, CashAdvance, Income, etc.)
     */
    public function reference(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * The original transaction that this transaction reverses
     * (if this is a reversal transaction)
     */
    public function reversedTransaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class, 'reversed_transaction_id');
    }

    /**
     * The reversal transaction that reverses this transaction
     * (if this transaction has been reversed)
     */
    public function reversalOf(): HasMany
    {
        return $this->hasMany(Transaction::class, 'reversed_transaction_id');
    }

    /**
     * Check if this transaction has been reversed
     */
    public function isReversed(): bool
    {
        return $this->reversalOf()->exists();
    }

    /**
     * Check if this is a reversal transaction
     */
    public function isReversal(): bool
    {
        return !is_null($this->reversed_transaction_id);
    }

    /**
     * Check if debits equal credits (double-entry validation)
     */
    public function isBalanced(): bool
    {
        $totalDebit = $this->ledgerEntries->sum('debit');
        $totalCredit = $this->ledgerEntries->sum('credit');

        return bccomp($totalDebit, $totalCredit, 2) === 0;
    }
}
