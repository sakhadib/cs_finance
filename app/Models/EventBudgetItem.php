<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventBudgetItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'item_id',
        'quantity',
        'estimated_unit_price',
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
        'estimated_unit_price' => 'decimal:2',
    ];

    /**
     * Event this budget item belongs to
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * Item being budgeted
     */
    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }

    /**
     * Calculate estimated total cost
     */
    public function getEstimatedTotalAttribute(): float
    {
        return $this->quantity * $this->estimated_unit_price;
    }
}
