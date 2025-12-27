<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
}
