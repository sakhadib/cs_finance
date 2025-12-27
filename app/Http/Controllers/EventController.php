<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Festival;
use Barryvdh\DomPDF\Facade\Pdf;

class EventController extends Controller
{
    /**
     * Display a listing of events
     */
    public function index()
    {
        $events = Event::with('festival')->latest('start_date')->latest()->get();
        $festivals = Festival::orderBy('year', 'desc')->orderBy('name')->get();
        
        return view('events.index', compact('events', 'festivals'));
    }

    /**
     * Store a newly created event
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'festival_id' => ['nullable', 'exists:festivals,id'],
            'event_type' => ['required', 'in:festival,standalone'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'status' => ['required', 'in:planned,approved,completed'],
        ]);

        Event::create($validated);

        return redirect()->route('events.index')
            ->with('success', 'Event created successfully.');
    }

    /**
     * Update the specified event
     */
    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'festival_id' => ['nullable', 'exists:festivals,id'],
            'event_type' => ['required', 'in:festival,standalone'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'status' => ['required', 'in:planned,approved,completed'],
        ]);

        $event->update($validated);

        return redirect()->route('events.index')
            ->with('success', 'Event updated successfully.');
    }

    /**
     * Remove the specified event
     */
    public function destroy(Event $event)
    {
        // Check if event has related records
        $hasRelations = $event->budgetItems()->count() > 0 
            || $event->budgetServices()->count() > 0
            || $event->transactions()->count() > 0
            || $event->expenses()->count() > 0
            || $event->cashAdvances()->count() > 0
            || $event->incomes()->count() > 0;

        if ($hasRelations) {
            return redirect()->route('events.index')
                ->with('error', 'Cannot delete event with associated budgets, transactions, or expenses.');
        }

        $event->delete();

        return redirect()->route('events.index')
            ->with('success', 'Event deleted successfully.');
    }

    /**
     * Display all expenses for a specific event
     */
    public function expenses(Event $event)
    {
        // Load event with related data
        $event->load(['festival', 'budgetItems.item', 'budgetServices.category']);
        
        // Get all expenses for this event
        $expenses = $event->expenses()
            ->with(['category', 'budgetItem.item', 'budgetService.category', 'transaction'])
            ->orderBy('expense_date', 'desc')
            ->get();
        
        // Calculate totals
        $totalExpenses = $expenses->sum('amount');
        $cashExpenses = $expenses->where('payment_method', 'cash')->sum('amount');
        $advanceExpenses = $expenses->where('payment_method', 'advance')->sum('amount');
        
        // Calculate budget totals
        $budgetTotal = $event->budgetItems->sum(function($item) {
            return $item->quantity * $item->estimated_unit_price;
        }) + $event->budgetServices->sum('estimated_cost');
        
        // Group expenses by category
        $expensesByCategory = $expenses->groupBy('category.name');
        
        // Calculate variance
        $variance = $totalExpenses - $budgetTotal;
        $variancePercentage = $budgetTotal > 0 ? ($variance / $budgetTotal) * 100 : 0;
        
        return view('events.expenses', compact(
            'event',
            'expenses',
            'totalExpenses',
            'cashExpenses',
            'advanceExpenses',
            'budgetTotal',
            'variance',
            'variancePercentage',
            'expensesByCategory'
        ));
    }

    /**
     * Generate PDF report for event expenses with variance analysis
     */
    public function expensesPdf(Event $event)
    {
        // Load event with related data
        $event->load([
            'festival', 
            'budgetItems.item.category', 
            'budgetItems.expenses',
            'budgetServices.category',
            'budgetServices.expenses'
        ]);
        
        // Get all expenses for this event
        $expenses = $event->expenses()
            ->with(['category', 'budgetItem.item', 'budgetService.category', 'transaction'])
            ->orderBy('expense_date', 'desc')
            ->get();
        
        // Calculate totals
        $totalExpenses = $expenses->sum('amount');
        $cashExpenses = $expenses->where('payment_method', 'cash')->sum('amount');
        $advanceExpenses = $expenses->where('payment_method', 'advance')->sum('amount');
        
        // Calculate budget totals
        $budgetTotal = $event->budgetItems->sum(function($item) {
            return $item->quantity * $item->estimated_unit_price;
        }) + $event->budgetServices->sum('estimated_cost');
        
        // Group expenses by category
        $expensesByCategory = $expenses->groupBy('category.name');
        
        // Calculate variance
        $variance = $totalExpenses - $budgetTotal;
        $variancePercentage = $budgetTotal > 0 ? ($variance / $budgetTotal) * 100 : 0;
        
        $generatedDate = now()->format('F d, Y \a\t h:i A');
        
        $budgetItems = $event->budgetItems;
        $budgetServices = $event->budgetServices;

        $pdf = Pdf::loadView('events.expenses-pdf', compact(
            'event',
            'expenses',
            'totalExpenses',
            'cashExpenses',
            'advanceExpenses',
            'budgetTotal',
            'variance',
            'variancePercentage',
            'expensesByCategory',
            'budgetItems',
            'budgetServices',
            'generatedDate'
        ));

        $pdf->setPaper('a4', 'portrait');

        return $pdf->download('Expense_Report_' . str_replace(' ', '_', $event->name) . '_' . now()->format('Y-m-d') . '.pdf');
    }
}

