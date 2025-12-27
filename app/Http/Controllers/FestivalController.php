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
}
