<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Festival;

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
}
