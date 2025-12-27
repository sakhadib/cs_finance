<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\CostCategory;

class ItemController extends Controller
{
    /**
     * Display a listing of items
     */
    public function index()
    {
        $items = Item::with('category')->latest()->get();
        $categories = CostCategory::all();
        
        return view('items.index', compact('items', 'categories'));
    }

    /**
     * Store a newly created item
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'unit' => ['nullable', 'string', 'max:50'],
            'estimated_unit_price' => ['nullable', 'numeric', 'min:0', 'max:9999999999.99'],
            'preferred_vendor' => ['nullable', 'string', 'max:150'],
            'category_id' => ['nullable', 'exists:cost_categories,id'],
        ]);

        Item::create($validated);

        return redirect()->route('items.index')
            ->with('success', 'Item created successfully.');
    }

    /**
     * Update the specified item
     */
    public function update(Request $request, Item $item)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'unit' => ['nullable', 'string', 'max:50'],
            'estimated_unit_price' => ['nullable', 'numeric', 'min:0', 'max:9999999999.99'],
            'preferred_vendor' => ['nullable', 'string', 'max:150'],
            'category_id' => ['nullable', 'exists:cost_categories,id'],
        ]);

        $item->update($validated);

        return redirect()->route('items.index')
            ->with('success', 'Item updated successfully.');
    }

    /**
     * Remove the specified item
     */
    public function destroy(Item $item)
    {
        $item->delete();

        return redirect()->route('items.index')
            ->with('success', 'Item deleted successfully.');
    }
}
