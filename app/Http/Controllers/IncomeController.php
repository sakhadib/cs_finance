<?php

namespace App\Http\Controllers;

use App\Models\Income;
use App\Models\Event;
use App\Services\IncomeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Exception;

class IncomeController extends Controller
{
    protected $incomeService;

    public function __construct(IncomeService $incomeService)
    {
        $this->incomeService = $incomeService;
    }

    /**
     * Display income register with filters
     */
    public function index(Request $request)
    {
        $query = Income::with(['event', 'transaction']);

        // Filters
        if ($request->filled('source')) {
            $query->where('source', $request->source);
        }

        if ($request->filled('event_id')) {
            $query->where('event_id', $request->event_id);
        }

        if ($request->filled('date_from')) {
            $query->where('received_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->where('received_date', '<=', $request->date_to);
        }

        $incomes = $query->latest('received_date')->paginate(20);

        // Summary statistics
        $totalIncome = Income::sum('amount');
        $universityIncome = Income::where('source', 'university')->sum('amount');
        $sponsorIncome = Income::where('source', 'sponsor')->sum('amount');
        $registrationIncome = Income::where('source', 'registration')->sum('amount');

        $events = Event::orderBy('name')->get();

        return view('incomes.index', compact(
            'incomes', 
            'events',
            'totalIncome',
            'universityIncome',
            'sponsorIncome',
            'registrationIncome'
        ));
    }

    /**
     * Show form to create new income
     */
    public function create()
    {
        $events = Event::orderBy('name')->get();
        return view('incomes.create', compact('events'));
    }

    /**
     * Store new income
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'event_id' => 'nullable|exists:events,id',
            'source' => 'required|in:university,sponsor,registration',
            'amount' => 'required|numeric|min:0.01',
            'received_date' => 'required|date',
            'description' => 'nullable|string|max:255',
            'cash_account' => 'required|in:1000,1010', // Cash or Bank
        ]);

        try {
            $income = $this->incomeService->recordIncome(
                $validated,
                Auth::id(),
                $validated['cash_account']
            );

            return redirect()
                ->route('incomes.show', $income)
                ->with('success', 'Income recorded successfully with ledger entries.');
        } catch (Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Failed to record income: ' . $e->getMessage());
        }
    }

    /**
     * Display specific income with transaction details
     */
    public function show(Income $income)
    {
        $income->load(['event', 'transaction.ledgerEntries.account']);
        
        // Get all transactions related to this income (original + reversals)
        $allTransactions = \App\Models\Transaction::where('reference_type', Income::class)
            ->where('reference_id', $income->id)
            ->with('ledgerEntries.account')
            ->latest()
            ->get();

        return view('incomes.show', compact('income', 'allTransactions'));
    }

    /**
     * Show form to correct income (not edit - corrections only)
     */
    public function correct(Income $income)
    {
        // Safety check: Prevent correction if transaction doesn't exist or isn't posted
        if (!$income->transaction) {
            return back()->with('error', 'Cannot correct income: No transaction found.');
        }

        if ($income->transaction->status !== 'posted') {
            return back()->with('error', 'Cannot correct income: Only posted transactions can be corrected.');
        }

        if ($income->transaction->isReversed()) {
            return back()->with('error', 'Cannot correct income: This transaction has already been reversed.');
        }

        $events = Event::orderBy('name')->get();
        return view('incomes.correct', compact('income', 'events'));
    }

    /**
     * Correct income (reverse old + record new)
     * REPLACES update() method - enforces immutability
     */
    public function correction(Request $request, Income $income)
    {
        // Safety checks before processing
        if (!$income->transaction) {
            return back()->with('error', 'Cannot correct income: No transaction found.');
        }

        if ($income->transaction->status !== 'posted') {
            return back()->with('error', 'Cannot correct income: Only posted transactions can be corrected.');
        }

        if ($income->transaction->isReversed()) {
            return back()->with('error', 'Cannot correct income: This transaction has already been reversed.');
        }

        $validated = $request->validate([
            'event_id' => 'nullable|exists:events,id',
            'source' => 'required|in:university,sponsor,registration',
            'amount' => 'required|numeric|min:0.01',
            'received_date' => 'required|date',
            'description' => 'nullable|string|max:255',
            'cash_account' => 'required|in:1000,1010',
        ]);

        try {
            $correctedIncome = $this->incomeService->correctIncome(
                $income,
                $validated,
                Auth::id(),
                $validated['cash_account']
            );

            return redirect()
                ->route('incomes.show', $correctedIncome)
                ->with('success', 'Income corrected successfully. Original transaction reversed and new entry posted.');
        } catch (Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Failed to correct income: ' . $e->getMessage());
        }
    }

    /**
     * Delete income (reverse transaction)
     */
    public function destroy(Income $income)
    {
        try {
            $this->incomeService->deleteIncome($income, Auth::id());

            return redirect()
                ->route('incomes.index')
                ->with('success', 'Income deleted successfully. Transaction reversed.');
        } catch (Exception $e) {
            return back()
                ->with('error', 'Failed to delete income: ' . $e->getMessage());
        }
    }

    /**
     * Generate and download PDF invoice for income
     */
    public function generateInvoice(Income $income)
    {
        $income->load(['event', 'transaction']);

        // Convert amount to words
        $amountInWords = $this->numberToWords($income->amount);

        // Generate PDF
        $pdf = Pdf::loadView('incomes.invoice', compact('income', 'amountInWords'));
        
        // Set paper size and orientation
        $pdf->setPaper('a4', 'portrait');
        
        // Generate filename
        $filename = 'INC-' . str_pad($income->id, 6, '0', STR_PAD_LEFT) . '_' . now()->format('Ymd') . '.pdf';
        
        return $pdf->download($filename);
    }

    /**
     * Convert number to words (Bangladeshi format)
     */
    private function numberToWords($number)
    {
        $words = [
            0 => 'Zero', 1 => 'One', 2 => 'Two', 3 => 'Three', 4 => 'Four',
            5 => 'Five', 6 => 'Six', 7 => 'Seven', 8 => 'Eight', 9 => 'Nine',
            10 => 'Ten', 11 => 'Eleven', 12 => 'Twelve', 13 => 'Thirteen', 14 => 'Fourteen',
            15 => 'Fifteen', 16 => 'Sixteen', 17 => 'Seventeen', 18 => 'Eighteen', 19 => 'Nineteen',
            20 => 'Twenty', 30 => 'Thirty', 40 => 'Forty', 50 => 'Fifty',
            60 => 'Sixty', 70 => 'Seventy', 80 => 'Eighty', 90 => 'Ninety'
        ];

        $number = number_format($number, 2, '.', '');
        list($integer, $decimal) = explode('.', $number);
        
        $integer = (int) $integer;
        
        if ($integer < 0) {
            return 'Negative ' . $this->numberToWords(abs($integer));
        }
        
        if ($integer < 20) {
            $result = $words[$integer];
        } elseif ($integer < 100) {
            $result = $words[10 * floor($integer / 10)];
            $remainder = $integer % 10;
            if ($remainder > 0) {
                $result .= ' ' . $words[$remainder];
            }
        } elseif ($integer < 1000) {
            $result = $words[floor($integer / 100)] . ' Hundred';
            $remainder = $integer % 100;
            if ($remainder > 0) {
                $result .= ' ' . $this->numberToWords($remainder);
            }
        } elseif ($integer < 100000) {
            $result = $this->numberToWords(floor($integer / 1000)) . ' Thousand';
            $remainder = $integer % 1000;
            if ($remainder > 0) {
                $result .= ' ' . $this->numberToWords($remainder);
            }
        } elseif ($integer < 10000000) {
            $result = $this->numberToWords(floor($integer / 100000)) . ' Lakh';
            $remainder = $integer % 100000;
            if ($remainder > 0) {
                $result .= ' ' . $this->numberToWords($remainder);
            }
        } else {
            $result = $this->numberToWords(floor($integer / 10000000)) . ' Crore';
            $remainder = $integer % 10000000;
            if ($remainder > 0) {
                $result .= ' ' . $this->numberToWords($remainder);
            }
        }
        
        // Handle decimal part (paisa)
        if ($decimal > 0) {
            $result .= ' and ' . $this->numberToWords((int)$decimal) . ' Paisa';
        }
        
        return $result;
    }
}
