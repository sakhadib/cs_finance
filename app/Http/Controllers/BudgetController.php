<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\EventBudgetItem;
use App\Models\EventBudgetService;
use App\Models\EventBudgetIncome;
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
        $budgetItems = EventBudgetItem::with(['item.category', 'personMappings.personType'])
            ->where('event_id', $event->id)
            ->get();
            
        $budgetServices = EventBudgetService::with(['category', 'personMappings.personType'])
            ->where('event_id', $event->id)
            ->get();
        
        $budgetIncomes = $event->budgetIncomes()->orderBy('source')->get();
        
        $personTypes = $event->personTypes()->orderBy('sort_order')->get();
        
        $items = Item::with('category')->orderBy('name')->get();
        $categories = CostCategory::orderBy('name')->get();
        
        // Calculate min/max totals
        $minItemsTotal = $budgetItems->sum(function($budgetItem) {
            return $budgetItem->min_total;
        });
        
        $maxItemsTotal = $budgetItems->sum(function($budgetItem) {
            return $budgetItem->max_total;
        });
        
        $minServicesTotal = $budgetServices->sum(function($budgetService) {
            return $budgetService->min_cost;
        });
        
        $maxServicesTotal = $budgetServices->sum(function($budgetService) {
            return $budgetService->max_cost;
        });
        
        $expectedIncomeTotal = $budgetIncomes->sum('expected_amount');
        
        $minGrandTotal = $minItemsTotal + $minServicesTotal;
        $maxGrandTotal = $maxItemsTotal + $maxServicesTotal;
        
        return view('budget.show', compact(
            'event', 
            'budgetItems', 
            'budgetServices',
            'budgetIncomes',
            'personTypes',
            'items', 
            'categories',
            'minItemsTotal',
            'maxItemsTotal',
            'minServicesTotal',
            'maxServicesTotal',
            'expectedIncomeTotal',
            'minGrandTotal',
            'maxGrandTotal'
        ));
    }
    
    /**
     * Export budget to PDF
     */
    public function exportPDF(Event $event)
    {
        $budgetItems = EventBudgetItem::with(['item.category', 'personMappings.personType'])
            ->where('event_id', $event->id)
            ->get();
            
        $budgetServices = EventBudgetService::with(['category', 'personMappings.personType'])
            ->where('event_id', $event->id)
            ->get();
        
        $budgetIncomes = $event->budgetIncomes()->orderBy('source')->get();
        $personTypes = $event->personTypes()->orderBy('sort_order')->get();
        
        // Calculate min/max totals
        $minItemsTotal = $budgetItems->sum(function($budgetItem) {
            return $budgetItem->min_total;
        });
        
        $maxItemsTotal = $budgetItems->sum(function($budgetItem) {
            return $budgetItem->max_total;
        });
        
        $minServicesTotal = $budgetServices->sum(function($budgetService) {
            return $budgetService->min_cost;
        });
        
        $maxServicesTotal = $budgetServices->sum(function($budgetService) {
            return $budgetService->max_cost;
        });
        
        $expectedIncomeTotal = $budgetIncomes->sum('expected_amount');
        
        $minGrandTotal = $minItemsTotal + $minServicesTotal;
        $maxGrandTotal = $maxItemsTotal + $maxServicesTotal;
        
        $data = [
            'event' => $event,
            'budgetItems' => $budgetItems,
            'budgetServices' => $budgetServices,
            'budgetIncomes' => $budgetIncomes,
            'personTypes' => $personTypes,
            'minItemsTotal' => $minItemsTotal,
            'maxItemsTotal' => $maxItemsTotal,
            'minServicesTotal' => $minServicesTotal,
            'maxServicesTotal' => $maxServicesTotal,
            'expectedIncomeTotal' => $expectedIncomeTotal,
            'minGrandTotal' => $minGrandTotal,
            'maxGrandTotal' => $maxGrandTotal,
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
            'quantity' => ['nullable', 'numeric', 'min:0'],
            'estimated_unit_price' => ['required', 'numeric', 'min:0'],
            'person_mappings' => ['nullable', 'array'],
            'person_mappings.*.person_type_id' => ['required', 'exists:event_person_types,id'],
            'person_mappings.*.quantity_per_person' => ['required', 'numeric', 'min:0.01'],
        ]);
        
        $budgetItem = EventBudgetItem::create([
            'event_id' => $event->id,
            'item_id' => $validated['item_id'],
            'quantity' => $validated['quantity'] ?? 0,
            'estimated_unit_price' => $validated['estimated_unit_price'],
        ]);

        // Create person mappings if provided
        if (!empty($validated['person_mappings'])) {
            foreach ($validated['person_mappings'] as $mapping) {
                $budgetItem->personMappings()->create([
                    'event_person_type_id' => $mapping['person_type_id'],
                    'quantity_per_person' => $mapping['quantity_per_person'],
                ]);
            }
        }
        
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
            'quantity' => ['nullable', 'numeric', 'min:0'],
            'estimated_unit_price' => ['required', 'numeric', 'min:0'],
            'person_mappings' => ['nullable', 'array'],
            'person_mappings.*.person_type_id' => ['required', 'exists:event_person_types,id'],
            'person_mappings.*.quantity_per_person' => ['required', 'numeric', 'min:0.01'],
        ]);
        
        $budgetItem->update([
            'item_id' => $validated['item_id'],
            'quantity' => $validated['quantity'] ?? 0,
            'estimated_unit_price' => $validated['estimated_unit_price'],
        ]);

        // Delete existing mappings and create new ones
        $budgetItem->personMappings()->delete();
        
        if (!empty($validated['person_mappings'])) {
            foreach ($validated['person_mappings'] as $mapping) {
                $budgetItem->personMappings()->create([
                    'event_person_type_id' => $mapping['person_type_id'],
                    'quantity_per_person' => $mapping['quantity_per_person'],
                ]);
            }
        }
        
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
            'estimated_cost' => ['nullable', 'numeric', 'min:0'],
            'person_mappings' => ['nullable', 'array'],
            'person_mappings.*.person_type_id' => ['required', 'exists:event_person_types,id'],
            'person_mappings.*.cost_per_person' => ['required', 'numeric', 'min:0'],
        ]);
        
        $budgetService = EventBudgetService::create([
            'event_id' => $event->id,
            'category_id' => $validated['category_id'],
            'description' => $validated['description'],
            'estimated_cost' => $validated['estimated_cost'] ?? 0,
        ]);

        // Create person mappings if provided
        if (!empty($validated['person_mappings'])) {
            foreach ($validated['person_mappings'] as $mapping) {
                $budgetService->personMappings()->create([
                    'event_person_type_id' => $mapping['person_type_id'],
                    'cost_per_person' => $mapping['cost_per_person'],
                ]);
            }
        }
        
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
            'estimated_cost' => ['nullable', 'numeric', 'min:0'],
            'person_mappings' => ['nullable', 'array'],
            'person_mappings.*.person_type_id' => ['required', 'exists:event_person_types,id'],
            'person_mappings.*.cost_per_person' => ['required', 'numeric', 'min:0'],
        ]);
        
        $budgetService->update([
            'category_id' => $validated['category_id'],
            'description' => $validated['description'],
            'estimated_cost' => $validated['estimated_cost'] ?? 0,
        ]);

        // Delete existing mappings and create new ones
        $budgetService->personMappings()->delete();
        
        if (!empty($validated['person_mappings'])) {
            foreach ($validated['person_mappings'] as $mapping) {
                $budgetService->personMappings()->create([
                    'event_person_type_id' => $mapping['person_type_id'],
                    'cost_per_person' => $mapping['cost_per_person'],
                ]);
            }
        }
        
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

    /**
     * Store a new budget income
     */
    public function storeIncome(Request $request, Event $event)
    {
        $validated = $request->validate([
            'source' => ['required', 'in:university,sponsor,registration,other'],
            'expected_amount' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
        ]);
        
        $event->budgetIncomes()->create($validated);
        
        return redirect()->route('budget.show', $event)
            ->with('success', 'Budget income added successfully.');
    }

    /**
     * Update a budget income
     */
    public function updateIncome(Request $request, Event $event, $budgetIncomeId)
    {
        $budgetIncome = $event->budgetIncomes()->findOrFail($budgetIncomeId);
        
        $validated = $request->validate([
            'source' => ['required', 'in:university,sponsor,registration,other'],
            'expected_amount' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
        ]);
        
        $budgetIncome->update($validated);
        
        return redirect()->route('budget.show', $event)
            ->with('success', 'Budget income updated successfully.');
    }

    /**
     * Delete a budget income
     */
    public function destroyIncome(Event $event, $budgetIncomeId)
    {
        $budgetIncome = $event->budgetIncomes()->findOrFail($budgetIncomeId);
        $budgetIncome->delete();
        
        return redirect()->route('budget.show', $event)
            ->with('success', 'Budget income deleted successfully.');
    }
}
