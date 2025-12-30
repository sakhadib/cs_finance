<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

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
     * Person type mappings
     */
    public function personMappings(): HasMany
    {
        return $this->hasMany(EventBudgetItemPersonMapping::class, 'event_budget_item_id');
    }

    /**
     * Check if this item is person-based
     */
    public function getIsPersonBasedAttribute(): bool
    {
        return $this->personMappings()->count() > 0;
    }

    /**
     * Calculate minimum quantity
     */
    public function getMinQuantityAttribute(): float
    {
        if ($this->personMappings()->count() === 0) {
            return (float) $this->quantity;
        }

        $total = 0;
        foreach ($this->personMappings as $mapping) {
            $total += $mapping->quantity_per_person * $mapping->personType->min_count;
        }
        return $total;
    }

    /**
     * Calculate maximum quantity
     */
    public function getMaxQuantityAttribute(): float
    {
        if ($this->personMappings()->count() === 0) {
            return (float) $this->quantity;
        }

        $total = 0;
        foreach ($this->personMappings as $mapping) {
            $total += $mapping->quantity_per_person * $mapping->personType->max_count;
        }
        return $total;
    }

    /**
     * Calculate minimum total cost
     */
    public function getMinTotalAttribute(): float
    {
        return $this->min_quantity * $this->estimated_unit_price;
    }

    /**
     * Calculate maximum total cost
     */
    public function getMaxTotalAttribute(): float
    {
        return $this->max_quantity * $this->estimated_unit_price;
    }

    /**
     * Calculate estimated total cost (legacy support)
     */
    public function getEstimatedTotalAttribute(): float
    {
        return $this->quantity * $this->estimated_unit_price;
    }
}
