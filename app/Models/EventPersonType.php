<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EventPersonType extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'name',
        'min_count',
        'max_count',
        'sort_order',
    ];

    protected $casts = [
        'min_count' => 'integer',
        'max_count' => 'integer',
        'sort_order' => 'integer',
    ];

    /**
     * Event this person type belongs to
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * Budget item mappings
     */
    public function budgetItemMappings(): HasMany
    {
        return $this->hasMany(EventBudgetItemPersonMapping::class);
    }

    /**
     * Budget service mappings
     */
    public function budgetServiceMappings(): HasMany
    {
        return $this->hasMany(EventBudgetServicePersonMapping::class);
    }
}
