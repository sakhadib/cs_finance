<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Income extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'source',
        'amount',
        'received_date',
        'description',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'received_date' => 'date',
    ];

    /**
     * Event this income is linked to
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * Transaction that recorded this income
     */
    public function transaction()
    {
        return $this->morphOne(Transaction::class, 'reference');
    }

    /**
     * Get the income account based on source
     */
    public function getIncomeAccountCode(): string
    {
        return match($this->source) {
            'university' => '4000', // University Grant Income
            'sponsor' => '4010',    // Sponsorship Income
            'registration' => '4020', // Event Registration Income
            default => '4000'
        };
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
            default => ucfirst($this->source)
        };
    }
}
