<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Festival;

class FestivalController extends Controller
{
    /**
     * Display a listing of festivals
     */
    public function index()
    {
        $festivals = Festival::withCount('events')->latest('year')->latest()->get();
        
        return view('festivals.index', compact('festivals'));
    }

    /**
     * Display the specified festival with its events and budgets
     */
    public function show(Festival $festival)
    {
        $events = $festival->events()->with('festival')
            ->orderBy('start_date', 'desc')
            ->get()
            ->map(function ($event) {
                $itemsTotal = \App\Models\EventBudgetItem::where('event_id', $event->id)
                    ->get()
                    ->sum(fn($item) => $item->quantity * $item->estimated_unit_price);
                
                $servicesTotal = \App\Models\EventBudgetService::where('event_id', $event->id)
                    ->sum('estimated_cost');
                
                $event->itemsTotal = $itemsTotal;
                $event->servicesTotal = $servicesTotal;
                $event->grandTotal = $itemsTotal + $servicesTotal;
                
                return $event;
            });
        
        return view('festivals.show', compact('festival', 'events'));
    }

    /**
     * Store a newly created festival
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'year' => ['required', 'integer', 'min:2000', 'max:2100'],
        ]);

        Festival::create($validated);

        return redirect()->route('festivals.index')
            ->with('success', 'Festival created successfully.');
    }

    /**
     * Update the specified festival
     */
    public function update(Request $request, Festival $festival)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'year' => ['required', 'integer', 'min:2000', 'max:2100'],
        ]);

        $festival->update($validated);

        return redirect()->route('festivals.index')
            ->with('success', 'Festival updated successfully.');
    }

    /**
     * Remove the specified festival
     */
    public function destroy(Festival $festival)
    {
        // Check if festival has related events
        if ($festival->events()->count() > 0) {
            return redirect()->route('festivals.index')
                ->with('error', 'Cannot delete festival with associated events.');
        }

        $festival->delete();

        return redirect()->route('festivals.index')
            ->with('success', 'Festival deleted successfully.');
    }

    /**
     * Export festival budget summary as PDF
     */
    public function exportPDF(Festival $festival)
    {
        $events = $festival->events()->with('festival')
            ->orderBy('start_date', 'asc')
            ->get()
            ->map(function ($event) {
                $itemsTotal = \App\Models\EventBudgetItem::where('event_id', $event->id)
                    ->get()
                    ->sum(fn($item) => $item->quantity * $item->estimated_unit_price);
                
                $servicesTotal = \App\Models\EventBudgetService::where('event_id', $event->id)
                    ->sum('estimated_cost');
                
                $event->itemsTotal = $itemsTotal;
                $event->servicesTotal = $servicesTotal;
                $event->grandTotal = $itemsTotal + $servicesTotal;
                
                return $event;
            });

        $totalItems = $events->sum('itemsTotal');
        $totalServices = $events->sum('servicesTotal');
        $grandTotal = $totalItems + $totalServices;
        $generatedDate = \Carbon\Carbon::now()->format('F d, Y h:i A');

        $pdf = \PDF::loadView('festivals.pdf', compact(
            'festival',
            'events',
            'totalItems',
            'totalServices',
            'grandTotal',
            'generatedDate'
        ));

        $filename = 'Festival_Budget_' . str_replace(' ', '_', $festival->name) . '_' . $festival->year . '.pdf';
        
        return $pdf->download($filename);
    }
}
