<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Event;
use App\Models\CostCategory;
use App\Services\ExpenseService;
use Illuminate\Http\Request;
use Exception;

class ExpenseController extends Controller
{
    protected $expenseService;

    public function __construct(ExpenseService $expenseService)
    {
        $this->expenseService = $expenseService;
    }

    /**
     * Display expense register with filters
     */
    public function index(Request $request)
    {
        $query = Expense::with(['event', 'category', 'transaction']);

        // Filters
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('event_id')) {
            $query->where('event_id', $request->event_id);
        }

        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        if ($request->filled('date_from')) {
            $query->where('expense_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->where('expense_date', '<=', $request->date_to);
        }

        $expenses = $query->latest('expense_date')->paginate(20);

        // Summary statistics
        $totalExpense = Expense::sum('amount');
        $cashExpense = Expense::where('payment_method', 'cash')->sum('amount');
        $advanceExpense = Expense::where('payment_method', 'advance')->sum('amount');

        // For filters
        $events = Event::orderBy('name')->get();
        $categories = CostCategory::orderBy('name')->get();

        return view('expenses.index', compact(
            'expenses',
            'totalExpense',
            'cashExpense',
            'advanceExpense',
            'events',
            'categories'
        ));
    }

    /**
     * Show form to create new expense
     */
    public function create()
    {
        $events = Event::orderBy('name')->get();
        $categories = CostCategory::orderBy('name')->get();

        return view('expenses.create', compact('events', 'categories'));
    }

    /**
     * Store a new expense
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'event_id' => 'required|exists:events,id',
            'budget_item_id' => 'nullable|exists:event_budget_items,id',
            'budget_service_id' => 'nullable|exists:event_budget_services,id',
            'category_id' => 'nullable|exists:cost_categories,id',
            'receipt_id' => 'nullable|exists:receipts,id',
            'description' => 'nullable|string|max:500',
            'amount' => 'required|numeric|min:0.01',
            'expense_date' => 'required|date',
            'payment_method' => 'required|in:cash,advance',
            'actual_quantity' => 'nullable|numeric|min:0',
            'actual_unit_price' => 'nullable|numeric|min:0',
        ]);

        try {
            $expense = $this->expenseService->recordExpense($validated);

            return redirect()
                ->route('expenses.show', $expense)
                ->with('success', 'Expense recorded successfully with transaction ID: ' . $expense->transaction->id);
        } catch (Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Failed to record expense: ' . $e->getMessage());
        }
    }

    /**
     * Display expense details with transaction history
     */
    public function show(Expense $expense)
    {
        $expense->load(['event', 'category', 'receipt', 'transaction.ledgerEntries.account']);

        // Get all related transactions (original + reversals)
        $transactions = [];
        if ($expense->transaction) {
            $transactions[] = $expense->transaction;

            // Add reversal transaction if exists
            if ($expense->transaction->reversalOf->isNotEmpty()) {
                $transactions = array_merge($transactions, $expense->transaction->reversalOf->all());
            }

            // If this is a reversal, get the original
            if ($expense->transaction->reversedTransaction) {
                array_unshift($transactions, $expense->transaction->reversedTransaction);
            }
        }

        return view('expenses.show', compact('expense', 'transactions'));
    }

    /**
     * Show form to correct an expense
     * This is NOT editing - it reverses the original and posts a corrected entry
     */
    public function correct(Expense $expense)
    {
        // Safety checks
        if (!$expense->transaction) {
            return back()->with('error', 'Expense has no transaction record. Cannot correct.');
        }

        if ($expense->transaction->status !== 'posted') {
            return back()->with('error', 'Only posted expenses can be corrected. This expense is in draft status.');
        }

        if ($expense->transaction->isReversed()) {
            return back()->with('error', 'This expense has already been reversed. Cannot correct again.');
        }

        $events = Event::orderBy('name')->get();
        $categories = CostCategory::orderBy('name')->get();
        
        // Get budget items and services for the expense's event
        $budgetItems = \App\Models\EventBudgetItem::where('event_id', $expense->event_id)
            ->with(['item', 'item.category'])
            ->get();
        $budgetServices = \App\Models\EventBudgetService::where('event_id', $expense->event_id)
            ->with('category')
            ->get();

        return view('expenses.correct', compact('expense', 'events', 'categories', 'budgetItems', 'budgetServices'));
    }

    /**
     * Process expense correction (reverse + repost)
     */
    public function correction(Request $request, Expense $expense)
    {
        // Safety checks
        if (!$expense->transaction) {
            return back()->with('error', 'Expense has no transaction record. Cannot correct.');
        }

        if ($expense->transaction->status !== 'posted') {
            return back()->with('error', 'Only posted expenses can be corrected.');
        }

        if ($expense->transaction->isReversed()) {
            return back()->with('error', 'This expense has already been reversed. Cannot correct again.');
        }

        $validated = $request->validate([
            'event_id' => 'required|exists:events,id',
            'budget_item_id' => 'nullable|exists:event_budget_items,id',
            'budget_service_id' => 'nullable|exists:event_budget_services,id',
            'category_id' => 'nullable|exists:cost_categories,id',
            'receipt_id' => 'nullable|exists:receipts,id',
            'description' => 'nullable|string|max:500',
            'amount' => 'required|numeric|min:0.01',
            'expense_date' => 'required|date',
            'payment_method' => 'required|in:cash,advance',
            'actual_quantity' => 'nullable|numeric|min:0',
            'actual_unit_price' => 'nullable|numeric|min:0',
        ]);

        try {
            $newExpense = $this->expenseService->correctExpense($expense, $validated);

            return redirect()
                ->route('expenses.show', $newExpense)
                ->with('success', 'Expense corrected successfully. Original transaction reversed, new transaction ID: ' . $newExpense->transaction->id);
        } catch (Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Failed to correct expense: ' . $e->getMessage());
        }
    }

    /**
     * Remove expense (soft delete)
     */
    public function destroy(Expense $expense)
    {
        // Only allow deletion if not posted or already reversed
        if ($expense->transaction && $expense->transaction->status === 'posted' && !$expense->transaction->isReversed()) {
            return back()->with('error', 'Cannot delete a posted expense. Please use the "Correct" function to reverse it.');
        }

        $expense->delete();

        return redirect()
            ->route('expenses.index')
            ->with('success', 'Expense deleted successfully.');
    }

    /**
     * Get budget items and services for an event (AJAX endpoint)
     */
    public function getBudgetData($eventId)
    {
        $items = \App\Models\EventBudgetItem::where('event_id', $eventId)
            ->with(['item', 'item.category'])
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'item_name' => $item->item->name,
                    'quantity' => $item->quantity,
                    'estimated_unit_price' => $item->estimated_unit_price,
                ];
            });
        
        $services = \App\Models\EventBudgetService::where('event_id', $eventId)
            ->with('category')
            ->get()
            ->map(function ($service) {
                return [
                    'id' => $service->id,
                    'category_name' => $service->category->name,
                    'description' => $service->description,
                    'estimated_cost' => $service->estimated_cost,
                ];
            });
        
        return response()->json([
            'items' => $items,
            'services' => $services,
        ]);
    }
}
