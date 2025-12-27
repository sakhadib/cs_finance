<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Event;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    /**
     * Display a listing of transactions
     */
    public function index(Request $request)
    {
        $query = Transaction::with(['event', 'postedBy', 'ledgerEntries']);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by event
        if ($request->filled('event_id')) {
            $query->where('event_id', $request->event_id);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Filter by reference type
        if ($request->filled('reference_type')) {
            $query->where('reference_type', $request->reference_type);
        }

        $transactions = $query->orderBy('created_at', 'desc')->paginate(20);
        $events = Event::orderBy('start_date', 'desc')->get();

        // Get reference types for filter
        $referenceTypes = Transaction::select('reference_type')
            ->distinct()
            ->whereNotNull('reference_type')
            ->pluck('reference_type')
            ->toArray();

        return view('transactions.index', compact('transactions', 'events', 'referenceTypes'));
    }

    /**
     * Display the specified transaction
     */
    public function show(Transaction $transaction)
    {
        $transaction->load([
            'event',
            'postedBy',
            'ledgerEntries.account',
            'reference'
        ]);

        // Calculate totals
        $totalDebit = $transaction->ledgerEntries->sum('debit');
        $totalCredit = $transaction->ledgerEntries->sum('credit');
        $isBalanced = $transaction->isBalanced();

        return view('transactions.show', compact('transaction', 'totalDebit', 'totalCredit', 'isBalanced'));
    }
}
