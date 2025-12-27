<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class CashAdvance extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'recipient_name',
        'amount_given',
        'purpose',
        'given_date',
        'settled',
        'transaction_id',
    ];

    protected $casts = [
        'amount_given' => 'decimal:2',
        'given_date' => 'date',
        'settled' => 'boolean',
    ];

    /**
     * Event this cash advance belongs to
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * Transaction for this cash advance
     */
    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }

    /**
     * Settlement for this cash advance
     */
    public function settlement(): HasOne
    {
        return $this->hasOne(CashAdvanceSettlement::class);
    }

    /**
     * Check if this advance has been settled
     */
    public function isSettled(): bool
    {
        return $this->settled;
    }
}
