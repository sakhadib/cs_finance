<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'festival_id',
        'name',
        'event_type',
        'start_date',
        'end_date',
        'status',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    /**
     * Festival this event belongs to
     */
    public function festival(): BelongsTo
    {
        return $this->belongsTo(Festival::class);
    }

    /**
     * Budget items for this event
     */
    public function budgetItems(): HasMany
    {
        return $this->hasMany(EventBudgetItem::class);
    }

    /**
     * Budget services for this event
     */
    public function budgetServices(): HasMany
    {
        return $this->hasMany(EventBudgetService::class);
    }

    /**
     * Person types for this event
     */
    public function personTypes(): HasMany
    {
        return $this->hasMany(EventPersonType::class);
    }

    /**
     * Transactions linked to this event
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    /**
     * Expenses for this event
     */
    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class);
    }

    /**
     * Cash advances for this event
     */
    public function cashAdvances(): HasMany
    {
        return $this->hasMany(CashAdvance::class);
    }

    /**
     * Income received for this event
     */
    public function incomes(): HasMany
    {
        return $this->hasMany(Income::class);
    }

    /**
     * Budget incomes for this event
     */
    public function budgetIncomes(): HasMany
    {
        return $this->hasMany(EventBudgetIncome::class);
    }
}
