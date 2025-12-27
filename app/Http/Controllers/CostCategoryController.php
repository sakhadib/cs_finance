<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CostCategory;

class CostCategoryController extends Controller
{
    /**
     * Display a listing of cost categories
     */
    public function index()
    {
        $categories = CostCategory::withCount(['items', 'expenses'])->latest()->get();
        
        return view('cost-categories.index', compact('categories'));
    }

    /**
     * Store a newly created cost category
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:cost_categories,name'],
        ]);

        CostCategory::create($validated);

        return redirect()->route('cost-categories.index')
            ->with('success', 'Cost category created successfully.');
    }

    /**
     * Update the specified cost category
     */
    public function update(Request $request, CostCategory $costCategory)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:cost_categories,name,' . $costCategory->id],
        ]);

        $costCategory->update($validated);

        return redirect()->route('cost-categories.index')
            ->with('success', 'Cost category updated successfully.');
    }

    /**
     * Remove the specified cost category
     */
    public function destroy(CostCategory $costCategory)
    {
        // Check if category has related items or expenses
        if ($costCategory->items()->count() > 0 || $costCategory->expenses()->count() > 0) {
            return redirect()->route('cost-categories.index')
                ->with('error', 'Cannot delete category with associated items or expenses.');
        }

        $costCategory->delete();

        return redirect()->route('cost-categories.index')
            ->with('success', 'Cost category deleted successfully.');
    }
}
