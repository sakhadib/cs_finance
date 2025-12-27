<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Item extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'unit',
        'estimated_unit_price',
        'preferred_vendor',
        'category_id',
    ];

    protected $casts = [
        'estimated_unit_price' => 'decimal:2',
    ];

    /**
     * Category this item belongs to
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(CostCategory::class, 'category_id');
    }

    /**
     * Budget items using this item
     */
    public function budgetItems(): HasMany
    {
        return $this->hasMany(EventBudgetItem::class);
    }
}
