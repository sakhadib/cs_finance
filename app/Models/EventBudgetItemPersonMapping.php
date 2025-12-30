<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventBudgetItemPersonMapping extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_budget_item_id',
        'event_person_type_id',
        'quantity_per_person',
    ];

    protected $casts = [
        'quantity_per_person' => 'decimal:2',
    ];

    /**
     * Budget item this mapping belongs to
     */
    public function budgetItem(): BelongsTo
    {
        return $this->belongsTo(EventBudgetItem::class, 'event_budget_item_id');
    }

    /**
     * Person type this mapping belongs to
     */
    public function personType(): BelongsTo
    {
        return $this->belongsTo(EventPersonType::class, 'event_person_type_id');
    }
}
