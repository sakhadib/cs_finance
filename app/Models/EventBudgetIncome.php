<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventBudgetIncome extends Model
{
    use HasFactory;

    protected $fillable = [
        'source',
        'expected_amount',
        'description',
    ];

    protected $casts = [
        'expected_amount' => 'decimal:2',
    ];

    /**
     * Event this budget income belongs to
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * Get formatted source name
     */
    public function getSourceNameAttribute(): string
    {
        return match($this->source) {
            'university' => 'University Grant',
            'sponsor' => 'Sponsorship',
            'registration' => 'Event Registration',
            'other' => 'Other Income',
            default => ucfirst($this->source)
        };
    }
}
