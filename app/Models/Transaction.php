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

    public $timestamps = false; // We use only created_at

    protected $fillable = [
        'description',
        'event_id',
        'reference_type',
        'reference_id',
        'posted_by',
        'status',
    ];

    protected $casts = [
        'created_at' => 'datetime',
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
     * Check if debits equal credits (double-entry validation)
     */
    public function isBalanced(): bool
    {
        $totalDebit = $this->ledgerEntries->sum('debit');
        $totalCredit = $this->ledgerEntries->sum('credit');

        return bccomp($totalDebit, $totalCredit, 2) === 0;
    }
}
