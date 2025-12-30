<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventBudgetServicePersonMapping extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_budget_service_id',
        'event_person_type_id',
        'cost_per_person',
    ];

    protected $casts = [
        'cost_per_person' => 'decimal:2',
    ];

    /**
     * Budget service this mapping belongs to
     */
    public function budgetService(): BelongsTo
    {
        return $this->belongsTo(EventBudgetService::class, 'event_budget_service_id');
    }

    /**
     * Person type this mapping belongs to
     */
    public function personType(): BelongsTo
    {
        return $this->belongsTo(EventPersonType::class, 'event_person_type_id');
    }
}
