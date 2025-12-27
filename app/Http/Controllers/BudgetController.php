<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\EventBudgetItem;
use App\Models\EventBudgetService;
use App\Models\Item;
use App\Models\CostCategory;

class BudgetController extends Controller
{
    /**
     * Display budget overview for all events
     */
    public function index()
    {
        $events = Event::with(['festival'])
            ->orderBy('start_date', 'desc')
            ->get()
            ->map(function ($event) {
                $itemsTotal = EventBudgetItem::where('event_id', $event->id)
                    ->get()
                    ->sum(fn($item) => $item->quantity * $item->estimated_unit_price);
                
                $servicesTotal = EventBudgetService::where('event_id', $event->id)
                    ->sum('estimated_cost');
                
                $event->itemsTotal = $itemsTotal;
                $event->servicesTotal = $servicesTotal;
                $event->grandTotal = $itemsTotal + $servicesTotal;
                
                return $event;
            });
        
        return view('budget.index', compact('events'));
    }

    /**
     * Display budget for a specific event
     */
    public function show(Event $event)
    {
        $budgetItems = EventBudgetItem::with(['item.category'])
            ->where('event_id', $event->id)
            ->get();
            
        $budgetServices = EventBudgetService::with('category')
            ->where('event_id', $event->id)
            ->get();
        
        $items = Item::with('category')->orderBy('name')->get();
        $categories = CostCategory::orderBy('name')->get();
        
        // Calculate totals
        $itemsTotal = $budgetItems->sum(function($budgetItem) {
            return $budgetItem->quantity * $budgetItem->estimated_unit_price;
        });
        
        $servicesTotal = $budgetServices->sum('estimated_cost');
        $grandTotal = $itemsTotal + $servicesTotal;
        
        return view('budget.show', compact(
            'event', 
            'budgetItems', 
            'budgetServices', 
            'items', 
            'categories',
            'itemsTotal',
            'servicesTotal',
            'grandTotal'
        ));
    }
    
    /**
     * Export budget to PDF
     */
    public function exportPDF(Event $event)
    {
        $budgetItems = EventBudgetItem::with(['item.category'])
            ->where('event_id', $event->id)
            ->get();
            
        $budgetServices = EventBudgetService::with('category')
            ->where('event_id', $event->id)
            ->get();
        
        // Calculate totals
        $itemsTotal = $budgetItems->sum(function($budgetItem) {
            return $budgetItem->quantity * $budgetItem->estimated_unit_price;
        });
        
        $servicesTotal = $budgetServices->sum('estimated_cost');
        $grandTotal = $itemsTotal + $servicesTotal;
        
        $data = [
            'event' => $event,
            'budgetItems' => $budgetItems,
            'budgetServices' => $budgetServices,
            'itemsTotal' => $itemsTotal,
            'servicesTotal' => $servicesTotal,
            'grandTotal' => $grandTotal,
            'generatedDate' => now()->format('F d, Y'),
        ];
        
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('budget.pdf', $data);
        $pdf->setPaper('A4', 'portrait');
        
        $filename = 'Budget_' . $event->slug . '_' . date('Y-m-d') . '.pdf';
        
        return $pdf->download($filename);
    }
    
    /**
     * Store a new budget item
     */
    public function storeItem(Request $request, Event $event)
    {
        $validated = $request->validate([
            'item_id' => ['required', 'exists:items,id'],
            'quantity' => ['required', 'numeric', 'min:0.01'],
            'estimated_unit_price' => ['required', 'numeric', 'min:0'],
        ]);
        
        $validated['event_id'] = $event->id;
        
        EventBudgetItem::create($validated);
        
        return redirect()->route('budget.show', $event)
            ->with('success', 'Budget item added successfully.');
    }
    
    /**
     * Update a budget item
     */
    public function updateItem(Request $request, Event $event, EventBudgetItem $budgetItem)
    {
        $validated = $request->validate([
            'item_id' => ['required', 'exists:items,id'],
            'quantity' => ['required', 'numeric', 'min:0.01'],
            'estimated_unit_price' => ['required', 'numeric', 'min:0'],
        ]);
        
        $budgetItem->update($validated);
        
        return redirect()->route('budget.show', $event)
            ->with('success', 'Budget item updated successfully.');
    }
    
    /**
     * Delete a budget item
     */
    public function destroyItem(Event $event, EventBudgetItem $budgetItem)
    {
        $budgetItem->delete();
        
        return redirect()->route('budget.show', $event)
            ->with('success', 'Budget item deleted successfully.');
    }
    
    /**
     * Store a new budget service
     */
    public function storeService(Request $request, Event $event)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:cost_categories,id'],
            'description' => ['required', 'string', 'max:255'],
            'estimated_cost' => ['required', 'numeric', 'min:0'],
        ]);
        
        $validated['event_id'] = $event->id;
        
        EventBudgetService::create($validated);
        
        return redirect()->route('budget.show', $event)
            ->with('success', 'Budget service added successfully.');
    }
    
    /**
     * Update a budget service
     */
    public function updateService(Request $request, Event $event, EventBudgetService $budgetService)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:cost_categories,id'],
            'description' => ['required', 'string', 'max:255'],
            'estimated_cost' => ['required', 'numeric', 'min:0'],
        ]);
        
        $budgetService->update($validated);
        
        return redirect()->route('budget.show', $event)
            ->with('success', 'Budget service updated successfully.');
    }
    
    /**
     * Delete a budget service
     */
    public function destroyService(Event $event, EventBudgetService $budgetService)
    {
        $budgetService->delete();
        
        return redirect()->route('budget.show', $event)
            ->with('success', 'Budget service deleted successfully.');
    }
}
