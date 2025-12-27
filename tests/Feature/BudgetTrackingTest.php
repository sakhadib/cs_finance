<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Role;
use App\Models\Event;
use App\Models\Festival;
use App\Models\CostCategory;
use App\Models\Item;
use App\Models\EventBudgetItem;
use App\Models\EventBudgetService;
use App\Models\Expense;
use App\Services\ExpenseService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;

/**
 * CA-Level Audit Test: Budget Tracking & Variance Analysis
 * 
 * Tests budget integration:
 * - Budget item expense tracking
 * - Budget service expense tracking
 * - Miscellaneous expenses
 * - Variance calculations
 * - Budget constraints
 */
class BudgetTrackingTest extends TestCase
{
    use RefreshDatabase;

    protected $treasurer;
    protected $event;
    protected $category;
    protected $item;
    protected $budgetItem;
    protected $budgetService;
    protected $expenseService;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->seed(\Database\Seeders\DatabaseSeeder::class);
        
        $role = Role::where('name', 'Treasurer')->first();
        $this->treasurer = User::factory()->create();
        $this->treasurer->roles()->attach($role->id);
        
        $festival = Festival::factory()->create();
        $this->event = Event::factory()->create(['festival_id' => $festival->id]);
        $this->category = CostCategory::first();
        $this->item = Item::factory()->create(['category_id' => $this->category->id]);
        
        // Create budget item
        $this->budgetItem = EventBudgetItem::create([
            'event_id' => $this->event->id,
            'item_id' => $this->item->id,
            'quantity' => 10,
            'estimated_unit_price' => 100.00,
        ]);
        
        // Create budget service
        $this->budgetService = EventBudgetService::create([
            'event_id' => $this->event->id,
            'category_id' => $this->category->id,
            'description' => 'Test Service',
            'estimated_cost' => 5000.00,
        ]);
        
        $this->expenseService = new ExpenseService();
        Auth::login($this->treasurer);
    }

    /** @test */
    public function test_expense_can_be_linked_to_budget_item()
    {
        $expenseData = [
            'event_id' => $this->event->id,
            'budget_item_id' => $this->budgetItem->id,
            'category_id' => $this->category->id,
            'description' => 'Item Purchase',
            'amount' => 950.00,
            'expense_date' => now()->toDateString(),
            'payment_method' => 'cash',
            'actual_quantity' => 10,
            'actual_unit_price' => 95.00,
        ];

        $expense = $this->expenseService->recordExpense($expenseData);

        $this->assertEquals($this->budgetItem->id, $expense->budget_item_id);
        $this->assertTrue($expense->isBudgetedItem());
        $this->assertFalse($expense->isBudgetedService());
        $this->assertFalse($expense->isMiscellaneous());
    }

    /** @test */
    public function test_expense_can_be_linked_to_budget_service()
    {
        $expenseData = [
            'event_id' => $this->event->id,
            'budget_service_id' => $this->budgetService->id,
            'category_id' => $this->category->id,
            'description' => 'Service Payment',
            'amount' => 4500.00,
            'expense_date' => now()->toDateString(),
            'payment_method' => 'cash',
        ];

        $expense = $this->expenseService->recordExpense($expenseData);

        $this->assertEquals($this->budgetService->id, $expense->budget_service_id);
        $this->assertTrue($expense->isBudgetedService());
        $this->assertFalse($expense->isBudgetedItem());
        $this->assertFalse($expense->isMiscellaneous());
    }

    /** @test */
    public function test_expense_without_budget_link_is_miscellaneous()
    {
        $expenseData = [
            'event_id' => $this->event->id,
            'category_id' => $this->category->id,
            'description' => 'Unbudgeted Expense',
            'amount' => 200.00,
            'expense_date' => now()->toDateString(),
            'payment_method' => 'cash',
        ];

        $expense = $this->expenseService->recordExpense($expenseData);

        $this->assertNull($expense->budget_item_id);
        $this->assertNull($expense->budget_service_id);
        $this->assertTrue($expense->isMiscellaneous());
        $this->assertFalse($expense->isBudgetedItem());
        $this->assertFalse($expense->isBudgetedService());
    }

    /** @test */
    public function test_budget_item_variance_calculation_under_budget()
    {
        // Budget: 10 × 100 = 1000
        // Actual: 10 × 90 = 900
        // Variance: -100 (under budget, favorable)
        
        $expenseData = [
            'event_id' => $this->event->id,
            'budget_item_id' => $this->budgetItem->id,
            'category_id' => $this->category->id,
            'description' => 'Item Purchase',
            'amount' => 900.00,
            'expense_date' => now()->toDateString(),
            'payment_method' => 'cash',
            'actual_quantity' => 10,
            'actual_unit_price' => 90.00,
        ];

        $expense = $this->expenseService->recordExpense($expenseData);

        $variance = $expense->getVariance();
        $variancePercentage = $expense->getVariancePercentage();

        $this->assertEquals(-100.00, $variance, 'Variance should be negative for under budget');
        $this->assertEquals(-10.00, $variancePercentage, 'Should be 10% under budget');
    }

    /** @test */
    public function test_budget_item_variance_calculation_over_budget()
    {
        // Budget: 10 × 100 = 1000
        // Actual: 10 × 120 = 1200
        // Variance: +200 (over budget, unfavorable)
        
        $expenseData = [
            'event_id' => $this->event->id,
            'budget_item_id' => $this->budgetItem->id,
            'category_id' => $this->category->id,
            'description' => 'Item Purchase',
            'amount' => 1200.00,
            'expense_date' => now()->toDateString(),
            'payment_method' => 'cash',
            'actual_quantity' => 10,
            'actual_unit_price' => 120.00,
        ];

        $expense = $this->expenseService->recordExpense($expenseData);

        $variance = $expense->getVariance();
        $variancePercentage = $expense->getVariancePercentage();

        $this->assertEquals(200.00, $variance, 'Variance should be positive for over budget');
        $this->assertEquals(20.00, $variancePercentage, 'Should be 20% over budget');
    }

    /** @test */
    public function test_budget_service_variance_calculation()
    {
        // Budget: 5000
        // Actual: 4500
        // Variance: -500 (under budget)
        
        $expenseData = [
            'event_id' => $this->event->id,
            'budget_service_id' => $this->budgetService->id,
            'category_id' => $this->category->id,
            'description' => 'Service Payment',
            'amount' => 4500.00,
            'expense_date' => now()->toDateString(),
            'payment_method' => 'cash',
        ];

        $expense = $this->expenseService->recordExpense($expenseData);

        $variance = $expense->getVariance();
        $variancePercentage = $expense->getVariancePercentage();

        $this->assertEquals(-500.00, $variance);
        $this->assertEquals(-10.00, $variancePercentage);
    }

    /** @test */
    public function test_miscellaneous_expense_has_null_variance()
    {
        $expenseData = [
            'event_id' => $this->event->id,
            'category_id' => $this->category->id,
            'description' => 'Unbudgeted Expense',
            'amount' => 300.00,
            'expense_date' => now()->toDateString(),
            'payment_method' => 'cash',
        ];

        $expense = $this->expenseService->recordExpense($expenseData);

        $this->assertNull($expense->getVariance(), 'Miscellaneous expense should have null variance');
        $this->assertNull($expense->getVariancePercentage());
    }

    /** @test */
    public function test_multiple_expenses_against_same_budget_item()
    {
        // Budget: 10 × 100 = 1000
        
        // First purchase: 5 items
        $expense1 = $this->expenseService->recordExpense([
            'event_id' => $this->event->id,
            'budget_item_id' => $this->budgetItem->id,
            'category_id' => $this->category->id,
            'description' => 'Partial Purchase 1',
            'amount' => 500.00,
            'expense_date' => now()->toDateString(),
            'payment_method' => 'cash',
            'actual_quantity' => 5,
            'actual_unit_price' => 100.00,
        ]);

        // Second purchase: 5 more items
        $expense2 = $this->expenseService->recordExpense([
            'event_id' => $this->event->id,
            'budget_item_id' => $this->budgetItem->id,
            'category_id' => $this->category->id,
            'description' => 'Partial Purchase 2',
            'amount' => 550.00,
            'expense_date' => now()->toDateString(),
            'payment_method' => 'cash',
            'actual_quantity' => 5,
            'actual_unit_price' => 110.00,
        ]);

        // Total actual: 1050, Budget: 1000, Variance per item calculation
        $this->assertEquals($this->budgetItem->id, $expense1->budget_item_id);
        $this->assertEquals($this->budgetItem->id, $expense2->budget_item_id);

        // Check total expenses for this budget item
        $totalExpenses = Expense::where('budget_item_id', $this->budgetItem->id)->sum('amount');
        $this->assertEquals(1050.00, $totalExpenses);

        $budgetAmount = $this->budgetItem->quantity * $this->budgetItem->estimated_unit_price;
        $this->assertEquals(1000.00, $budgetAmount);

        $totalVariance = $totalExpenses - $budgetAmount;
        $this->assertEquals(50.00, $totalVariance, 'Total variance should be 50 over budget');
    }

    /** @test */
    public function test_budget_item_with_quantity_variance()
    {
        // Budget: 10 items × 100 = 1000
        // Actual: 12 items × 90 = 1080
        // More items but lower price, still over budget
        
        $expenseData = [
            'event_id' => $this->event->id,
            'budget_item_id' => $this->budgetItem->id,
            'category_id' => $this->category->id,
            'description' => 'Quantity Variance Test',
            'amount' => 1080.00,
            'expense_date' => now()->toDateString(),
            'payment_method' => 'cash',
            'actual_quantity' => 12,
            'actual_unit_price' => 90.00,
        ];

        $expense = $this->expenseService->recordExpense($expenseData);

        $this->assertEquals(12, $expense->actual_quantity);
        $this->assertEquals(90.00, $expense->actual_unit_price);
        $this->assertEquals(1080.00, $expense->amount);

        $variance = $expense->getVariance();
        $this->assertEquals(80.00, $variance, 'Should be 80 over budget despite lower unit price');
    }

    /** @test */
    public function test_event_total_budget_calculation()
    {
        // Budget items total
        $budgetItem1 = EventBudgetItem::create([
            'event_id' => $this->event->id,
            'item_id' => $this->item->id,
            'quantity' => 5,
            'estimated_unit_price' => 200.00,
        ]);

        $budgetItem2 = EventBudgetItem::create([
            'event_id' => $this->event->id,
            'item_id' => $this->item->id,
            'quantity' => 3,
            'estimated_unit_price' => 150.00,
        ]);

        // Budget services total
        $budgetService1 = EventBudgetService::create([
            'event_id' => $this->event->id,
            'category_id' => $this->category->id,
            'description' => 'Service 1',
            'estimated_cost' => 2000.00,
        ]);

        $budgetService2 = EventBudgetService::create([
            'event_id' => $this->event->id,
            'category_id' => $this->category->id,
            'description' => 'Service 2',
            'estimated_cost' => 1500.00,
        ]);

        // Calculate total budget
        $itemsTotal = EventBudgetItem::where('event_id', $this->event->id)
            ->get()
            ->sum(fn($item) => $item->quantity * $item->estimated_unit_price);

        $servicesTotal = EventBudgetService::where('event_id', $this->event->id)
            ->sum('estimated_cost');

        $totalBudget = $itemsTotal + $servicesTotal;

        // Items: (10×100) + (5×200) + (3×150) = 1000 + 1000 + 450 = 2450
        // Services: 5000 + 2000 + 1500 = 8500
        // Total: 10950
        $this->assertEquals(10950.00, $totalBudget);
    }

    /** @test */
    public function test_event_total_expenses_vs_budget()
    {
        // Record some expenses
        $this->expenseService->recordExpense([
            'event_id' => $this->event->id,
            'budget_item_id' => $this->budgetItem->id,
            'category_id' => $this->category->id,
            'description' => 'Expense 1',
            'amount' => 900.00,
            'expense_date' => now()->toDateString(),
            'payment_method' => 'cash',
            'actual_quantity' => 10,
            'actual_unit_price' => 90.00,
        ]);

        $this->expenseService->recordExpense([
            'event_id' => $this->event->id,
            'budget_service_id' => $this->budgetService->id,
            'category_id' => $this->category->id,
            'description' => 'Expense 2',
            'amount' => 5200.00,
            'expense_date' => now()->toDateString(),
            'payment_method' => 'cash',
        ]);

        $this->expenseService->recordExpense([
            'event_id' => $this->event->id,
            'category_id' => $this->category->id,
            'description' => 'Miscellaneous',
            'amount' => 300.00,
            'expense_date' => now()->toDateString(),
            'payment_method' => 'cash',
        ]);

        $totalExpenses = Expense::where('event_id', $this->event->id)->sum('amount');
        $this->assertEquals(6400.00, $totalExpenses);

        // Budget: (10×100) + 5000 = 6000
        $budgetTotal = ($this->budgetItem->quantity * $this->budgetItem->estimated_unit_price) + 
                       $this->budgetService->estimated_cost;
        $this->assertEquals(6000.00, $budgetTotal);

        $variance = $totalExpenses - $budgetTotal;
        $this->assertEquals(400.00, $variance, 'Event should be 400 over budget');
    }

    /** @test */
    public function test_budget_item_actual_fields_are_optional()
    {
        // Sometimes we might not track quantity/unit price separately
        $expenseData = [
            'event_id' => $this->event->id,
            'budget_item_id' => $this->budgetItem->id,
            'category_id' => $this->category->id,
            'description' => 'Bulk Purchase',
            'amount' => 950.00,
            'expense_date' => now()->toDateString(),
            'payment_method' => 'cash',
            // No actual_quantity or actual_unit_price
        ];

        $expense = $this->expenseService->recordExpense($expenseData);

        $this->assertNull($expense->actual_quantity);
        $this->assertNull($expense->actual_unit_price);
        $this->assertEquals(950.00, $expense->amount);

        // Variance still calculated based on total amount
        $budgetAmount = $this->budgetItem->quantity * $this->budgetItem->estimated_unit_price;
        $variance = $expense->amount - $budgetAmount;
        $this->assertEquals(-50.00, $variance);
    }

    /** @test */
    public function test_correcting_budget_expense_maintains_budget_link()
    {
        $originalExpense = $this->expenseService->recordExpense([
            'event_id' => $this->event->id,
            'budget_item_id' => $this->budgetItem->id,
            'category_id' => $this->category->id,
            'description' => 'Original',
            'amount' => 1000.00,
            'expense_date' => now()->toDateString(),
            'payment_method' => 'cash',
            'actual_quantity' => 10,
            'actual_unit_price' => 100.00,
        ]);

        $correctedExpense = $this->expenseService->correctExpense($originalExpense, [
            'event_id' => $this->event->id,
            'budget_item_id' => $this->budgetItem->id,
            'category_id' => $this->category->id,
            'description' => 'Corrected',
            'amount' => 1100.00,
            'expense_date' => now()->toDateString(),
            'payment_method' => 'cash',
            'actual_quantity' => 10,
            'actual_unit_price' => 110.00,
        ]);

        // Both should be linked to the same budget item
        $this->assertEquals($this->budgetItem->id, $originalExpense->budget_item_id);
        $this->assertEquals($this->budgetItem->id, $correctedExpense->budget_item_id);

        // Only corrected expense should count in totals
        $this->assertTrue($originalExpense->transaction->isReversed());
        $this->assertFalse($correctedExpense->transaction->isReversed());
    }

    /** @test */
    public function test_budget_items_can_belong_to_different_categories()
    {
        $category2 = CostCategory::where('id', '!=', $this->category->id)->first();
        $item2 = Item::factory()->create(['category_id' => $category2->id]);

        $budgetItem2 = EventBudgetItem::create([
            'event_id' => $this->event->id,
            'item_id' => $item2->id,
            'quantity' => 20,
            'estimated_unit_price' => 50.00,
        ]);

        $expense = $this->expenseService->recordExpense([
            'event_id' => $this->event->id,
            'budget_item_id' => $budgetItem2->id,
            'category_id' => $category2->id,
            'description' => 'Cross-category item',
            'amount' => 980.00,
            'expense_date' => now()->toDateString(),
            'payment_method' => 'cash',
            'actual_quantity' => 20,
            'actual_unit_price' => 49.00,
        ]);

        $this->assertEquals($budgetItem2->id, $expense->budget_item_id);
        $this->assertEquals($category2->id, $expense->category_id);
    }
}
