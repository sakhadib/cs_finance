<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Expense extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'budget_item_id',
        'budget_service_id',
        'category_id',
        'amount',
        'receipt_id',
        'description',
        'expense_date',
        'payment_method', // 'cash' or 'advance'
        'actual_quantity',
        'actual_unit_price',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'expense_date' => 'date',
    ];

    /**
     * Event this expense belongs to
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * Cost category for this expense
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(CostCategory::class, 'category_id');
    }

    /**
     * Receipt for this expense (optional for now)
     */
    public function receipt(): BelongsTo
    {
        return $this->belongsTo(Receipt::class);
    }

    /**
     * Budget item this expense is for (if applicable)
     */
    public function budgetItem(): BelongsTo
    {
        return $this->belongsTo(EventBudgetItem::class, 'budget_item_id');
    }

    /**
     * Budget service this expense is for (if applicable)
     */
    public function budgetService(): BelongsTo
    {
        return $this->belongsTo(EventBudgetService::class, 'budget_service_id');
    }

    /**
     * Transaction that recorded this expense
     */
    public function transaction()
    {
        return $this->morphOne(Transaction::class, 'reference');
    }

    /**
     * Get the expense account code based on category
     * Maps to Chart of Accounts (50XX series)
     */
    public function getExpenseAccountCode(): string
    {
        // Map category to expense account codes from ChartOfAccountsSeeder
        // Default to 5000 (Event Expenses General) if no specific mapping
        $mapping = [
            'Food & Refreshments' => '5010',
            'Printing & Media' => '5020',
            'Logistics & Transport' => '5030',
            'Technical Services' => '5040',
            'Accommodation' => '5050',
            'Prize & Honorarium' => '5060',
            'Miscellaneous' => '5090',
        ];

        if ($this->category && isset($mapping[$this->category->name])) {
            return $mapping[$this->category->name];
        }

        return '5000'; // Default: Event Expenses (General)
    }

    /**
     * Check if this is a budgeted item expense
     */
    public function isBudgetedItem(): bool
    {
        return $this->budget_item_id !== null;
    }

    /**
     * Check if this is a budgeted service expense
     */
    public function isBudgetedService(): bool
    {
        return $this->budget_service_id !== null;
    }

    /**
     * Check if this is a miscellaneous expense (not in budget)
     */
    public function isMiscellaneous(): bool
    {
        return $this->budget_item_id === null && $this->budget_service_id === null;
    }

    /**
     * Get variance from budget (actual - budgeted)
     * Positive = over budget, Negative = under budget
     */
    public function getVariance(): ?float
    {
        if ($this->isBudgetedItem()) {
            $budgeted = $this->budgetItem->quantity * $this->budgetItem->estimated_unit_price;
            return $this->amount - $budgeted;
        }
        
        if ($this->isBudgetedService()) {
            return $this->amount - $this->budgetService->estimated_cost;
        }
        
        // Miscellaneous expenses have no budget baseline, so no variance
        return null;
    }

    /**
     * Get variance percentage from budget
     */
    public function getVariancePercentage(): ?float
    {
        if ($this->isBudgetedItem()) {
            $budgeted = $this->budgetItem->quantity * $this->budgetItem->estimated_unit_price;
            if ($budgeted == 0) return null;
            return (($this->amount - $budgeted) / $budgeted) * 100;
        }
        
        if ($this->isBudgetedService()) {
            if ($this->budgetService->estimated_cost == 0) return null;
            return (($this->amount - $this->budgetService->estimated_cost) / $this->budgetService->estimated_cost) * 100;
        }
        
        return null;
    }
}
