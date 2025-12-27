<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CashAdvanceSettlement extends Model
{
    use HasFactory;

    protected $fillable = [
        'cash_advance_id',
        'actual_spent',
        'returned_amount',
        'settlement_date',
    ];

    protected $casts = [
        'actual_spent' => 'decimal:2',
        'returned_amount' => 'decimal:2',
        'settlement_date' => 'date',
    ];

    /**
     * Cash advance being settled
     */
    public function cashAdvance(): BelongsTo
    {
        return $this->belongsTo(CashAdvance::class);
    }
}
