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
}
