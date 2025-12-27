<?php

namespace App\Http\Controllers;

use App\Models\CashAdvance;
use App\Models\Event;
use App\Models\Account;
use App\Services\CashAdvanceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CashAdvanceController extends Controller
{
    protected $cashAdvanceService;

    public function __construct(CashAdvanceService $cashAdvanceService)
    {
        $this->cashAdvanceService = $cashAdvanceService;
    }

    /**
     * Display a listing of cash advances
     */
    public function index(Request $request)
    {
        $query = CashAdvance::with(['event', 'transaction']);

        // Filter by settlement status
        if ($request->has('status')) {
            if ($request->status === 'unsettled') {
                $query->where('settled', false);
            } elseif ($request->status === 'settled') {
                $query->where('settled', true);
            }
        }

        // Filter by event
        if ($request->filled('event_id')) {
            $query->where('event_id', $request->event_id);
        }

        $cashAdvances = $query->orderBy('given_date', 'desc')->paginate(20);
        $events = Event::orderBy('start_date', 'desc')->get();

        return view('cash-advances.index', compact('cashAdvances', 'events'));
    }

    /**
     * Show the form for creating a new cash advance
     */
    public function create()
    {
        $events = Event::orderBy('start_date', 'desc')->get();
        return view('cash-advances.create', compact('events'));
    }

    /**
     * Store a newly created cash advance
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'event_id' => 'required|exists:events,id',
            'recipient_name' => 'required|string|max:255',
            'amount_given' => 'required|numeric|min:0.01',
            'purpose' => 'nullable|string',
            'given_date' => 'required|date',
        ]);

        try {
            DB::beginTransaction();

            $cashAdvance = $this->cashAdvanceService->giveAdvance($validated);

            DB::commit();

            return redirect()
                ->route('cash-advances.show', $cashAdvance)
                ->with('success', 'Cash advance given successfully. Amount: BDT ' . number_format($validated['amount_given'], 2));
        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->withInput()
                ->with('error', 'Failed to give cash advance: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified cash advance
     */
    public function show(CashAdvance $cashAdvance)
    {
        $cashAdvance->load(['event', 'transaction.ledgerEntries.account', 'settlement']);

        // Get expense accounts for settlement form
        $expenseAccounts = Account::where('type', 'expense')
            ->orderBy('code')
            ->get();

        // Calculate balance
        $balance = $this->cashAdvanceService->getAdvanceBalance($cashAdvance);

        return view('cash-advances.show', compact('cashAdvance', 'expenseAccounts', 'balance'));
    }

    /**
     * Show the form for settling a cash advance
     */
    public function settleForm(CashAdvance $cashAdvance)
    {
        if ($cashAdvance->settled) {
            return redirect()
                ->route('cash-advances.show', $cashAdvance)
                ->with('error', 'This cash advance has already been settled.');
        }

        $expenseAccounts = Account::where('type', 'expense')
            ->orderBy('code')
            ->get();

        return view('cash-advances.settle', compact('cashAdvance', 'expenseAccounts'));
    }

    /**
     * Settle a cash advance
     */
    public function settle(Request $request, CashAdvance $cashAdvance)
    {
        if ($cashAdvance->settled) {
            return redirect()
                ->route('cash-advances.show', $cashAdvance)
                ->with('error', 'This cash advance has already been settled.');
        }

        $validated = $request->validate([
            'expense_account_code' => 'required|exists:accounts,code',
            'expense_amount' => 'required|numeric|min:0',
            'returned_amount' => 'required|numeric|min:0',
            'settlement_date' => 'required|date',
            'settlement_notes' => 'nullable|string',
        ]);

        // Validate that expense + returned = amount given
        $total = $validated['expense_amount'] + $validated['returned_amount'];
        if (abs($total - $cashAdvance->amount_given) > 0.01) {
            return back()
                ->withInput()
                ->with('error', sprintf(
                    'Settlement amounts do not match. Expense (%.2f) + Returned (%.2f) = %.2f, but should equal %.2f',
                    $validated['expense_amount'],
                    $validated['returned_amount'],
                    $total,
                    $cashAdvance->amount_given
                ));
        }

        try {
            DB::beginTransaction();

            // Map controller field names to service field names
            $serviceData = [
                'actual_expense' => $validated['expense_amount'],
                'amount_returned' => $validated['returned_amount'],
                'expense_account_code' => $validated['expense_account_code'],
                'settled_date' => $validated['settlement_date'],
                'notes' => $validated['settlement_notes'] ?? null,
            ];

            $this->cashAdvanceService->settleAdvance($cashAdvance, $serviceData);

            DB::commit();

            return redirect()
                ->route('cash-advances.show', $cashAdvance)
                ->with('success', 'Cash advance settled successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->withInput()
                ->with('error', 'Failed to settle cash advance: ' . $e->getMessage());
        }
    }

    /**
     * Reverse a cash advance
     */
    public function reverse(Request $request, CashAdvance $cashAdvance)
    {
        if ($cashAdvance->settled) {
            return redirect()
                ->route('cash-advances.show', $cashAdvance)
                ->with('error', 'Cannot reverse a settled cash advance.');
        }

        $validated = $request->validate([
            'reason' => 'required|string|max:500',
        ]);

        try {
            DB::beginTransaction();

            $this->cashAdvanceService->reverseAdvance($cashAdvance, $validated['reason']);

            DB::commit();

            return redirect()
                ->route('cash-advances.index')
                ->with('success', 'Cash advance reversed successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->with('error', 'Failed to reverse cash advance: ' . $e->getMessage());
        }
    }
}
