<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EventBudgetService extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'category_id',
        'description',
        'estimated_cost',
    ];

    protected $casts = [
        'estimated_cost' => 'decimal:2',
    ];

    /**
     * Event this budget service belongs to
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * Cost category for this service
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(CostCategory::class, 'category_id');
    }

    /**
     * Person type mappings
     */
    public function personMappings(): HasMany
    {
        return $this->hasMany(EventBudgetServicePersonMapping::class, 'event_budget_service_id');
    }

    /**
     * Check if this service is person-based
     */
    public function getIsPersonBasedAttribute(): bool
    {
        return $this->personMappings()->count() > 0;
    }

    /**
     * Calculate minimum cost
     */
    public function getMinCostAttribute(): float
    {
        if ($this->personMappings()->count() === 0) {
            return (float) $this->estimated_cost;
        }

        $total = 0;
        foreach ($this->personMappings as $mapping) {
            $total += $mapping->cost_per_person * $mapping->personType->min_count;
        }
        return $total;
    }

    /**
     * Calculate maximum cost
     */
    public function getMaxCostAttribute(): float
    {
        if ($this->personMappings()->count() === 0) {
            return (float) $this->estimated_cost;
        }

        $total = 0;
        foreach ($this->personMappings as $mapping) {
            $total += $mapping->cost_per_person * $mapping->personType->max_count;
        }
        return $total;
    }
}
