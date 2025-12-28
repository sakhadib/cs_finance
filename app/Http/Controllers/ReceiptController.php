<?php

namespace App\Http\Controllers;

use App\Models\Receipt;
use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ReceiptController extends Controller
{
    /**
     * Display a listing of receipts with search functionality
     */
    public function index(Request $request)
    {
        $query = Receipt::query()->with('expenses');

        // Search by receipt number
        if ($request->filled('receipt_number')) {
            $query->where('receipt_number', 'like', '%' . $request->receipt_number . '%');
        }

        // Search by vendor
        if ($request->filled('vendor')) {
            $query->where('vendor', 'like', '%' . $request->vendor . '%');
        }

        // Search by date range
        if ($request->filled('date_from')) {
            $query->whereDate('receipt_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('receipt_date', '<=', $request->date_to);
        }

        $receipts = $query->orderBy('receipt_date', 'desc')
                         ->orderBy('created_at', 'desc')
                         ->paginate(20);

        return view('receipts.index', compact('receipts'));
    }

    /**
     * Show the form for creating a new receipt (upload)
     */
    public function create()
    {
        return view('receipts.create');
    }

    /**
     * Store a newly uploaded receipt
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'vendor' => 'nullable|string|max:150',
            'receipt_date' => 'required|date',
            'total_amount' => 'required|numeric|min:0',
            'receipt_image' => 'required|image|mimes:jpeg,jpg,png,pdf|max:5120', // 5MB max
        ]);

        // Auto-generate unique receipt number
        $validated['receipt_number'] = Receipt::generateReceiptNumber();

        // Upload receipt image
        if ($request->hasFile('receipt_image')) {
            $file = $request->file('receipt_image');
            $extension = $file->getClientOriginalExtension();
            $filename = 'receipt_' . $validated['receipt_number'] . '_' . time() . '.' . $extension;
            $path = $file->storeAs('receipts', $filename, 'public');
            $validated['file_path'] = $path;
        }

        $receipt = Receipt::create($validated);

        return redirect()->route('receipts.show', $receipt)
                        ->with('success', 'Receipt uploaded successfully! Receipt Number: ' . $receipt->receipt_number);
    }

    /**
     * Display the specified receipt
     */
    public function show(Receipt $receipt)
    {
        $receipt->load('expenses.event', 'expenses.category');
        return view('receipts.show', compact('receipt'));
    }

    /**
     * Remove the specified receipt
     */
    public function destroy(Receipt $receipt)
    {
        // Check if receipt is attached to any expenses
        if ($receipt->expenses()->count() > 0) {
            return back()->with('error', 'Cannot delete receipt that is attached to expenses. Detach first.');
        }

        // Delete the file
        if ($receipt->file_path && Storage::disk('public')->exists($receipt->file_path)) {
            Storage::disk('public')->delete($receipt->file_path);
        }

        $receipt->delete();

        return redirect()->route('receipts.index')
                        ->with('success', 'Receipt deleted successfully!');
    }

    /**
     * Search receipts (for AJAX/modal selection)
     */
    public function search(Request $request)
    {
        $query = Receipt::query();

        if ($request->filled('receipt_number')) {
            $query->where('receipt_number', 'like', '%' . $request->receipt_number . '%');
        }

        if ($request->filled('vendor')) {
            $query->where('vendor', 'like', '%' . $request->vendor . '%');
        }

        $receipts = $query->orderBy('receipt_date', 'desc')
                         ->limit(10)
                         ->get();

        return response()->json($receipts);
    }

    /**
     * Attach receipt to expense
     */
    public function attachToExpense(Request $request, Receipt $receipt)
    {
        $validated = $request->validate([
            'expense_id' => 'required|exists:expenses,id',
        ]);

        $expense = Expense::findOrFail($validated['expense_id']);

        // Check if expense already has a receipt
        if ($expense->receipt_id) {
            return back()->with('error', 'Expense already has a receipt attached. Detach it first.');
        }

        $expense->receipt_id = $receipt->id;
        $expense->save();

        return back()->with('success', 'Receipt attached to expense successfully!');
    }

    /**
     * Detach receipt from expense
     */
    public function detachFromExpense(Expense $expense)
    {
        if (!$expense->receipt_id) {
            return back()->with('error', 'Expense does not have a receipt attached.');
        }

        $expense->receipt_id = null;
        $expense->save();

        return back()->with('success', 'Receipt detached from expense successfully!');
    }

    /**
     * Show receipt selection modal for an expense
     */
    public function selectForExpense(Expense $expense)
    {
        $expense->load('event', 'category');
        $receipts = Receipt::orderBy('receipt_date', 'desc')
                          ->orderBy('created_at', 'desc')
                          ->limit(50)
                          ->get();

        return view('receipts.select', compact('expense', 'receipts'));
    }
}
