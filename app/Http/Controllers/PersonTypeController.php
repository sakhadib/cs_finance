<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\EventPersonType;

class PersonTypeController extends Controller
{
    /**
     * Store a new person type
     */
    public function store(Request $request, Event $event)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'min_count' => ['required', 'integer', 'min:0'],
            'max_count' => ['required', 'integer', 'min:0'],
        ]);

        $validated['event_id'] = $event->id;
        $validated['sort_order'] = $event->personTypes()->max('sort_order') + 1;

        EventPersonType::create($validated);

        return redirect()->route('budget.show', $event)
            ->with('success', 'Person type added successfully.');
    }

    /**
     * Update a person type
     */
    public function update(Request $request, Event $event, EventPersonType $personType)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'min_count' => ['required', 'integer', 'min:0'],
            'max_count' => ['required', 'integer', 'min:0'],
        ]);

        $personType->update($validated);

        return redirect()->route('budget.show', $event)
            ->with('success', 'Person type updated successfully.');
    }

    /**
     * Delete a person type
     */
    public function destroy(Event $event, EventPersonType $personType)
    {
        // Check if person type has mappings
        if ($personType->budgetItemMappings()->count() > 0 || $personType->budgetServiceMappings()->count() > 0) {
            return redirect()->route('budget.show', $event)
                ->with('error', 'Cannot delete person type with existing budget mappings.');
        }

        $personType->delete();

        return redirect()->route('budget.show', $event)
            ->with('success', 'Person type deleted successfully.');
    }
}
