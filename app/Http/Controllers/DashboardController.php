<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventBudgetItem;
use App\Models\EventBudgetService;
use App\Models\Expense;
use App\Models\Account;
use App\Models\Transaction;
use App\Models\Income;
use App\Models\CashAdvance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Total Events
        $totalEvents = Event::count();
        
        // Active Events (not completed)
        $activeEvents = Event::where('status', '!=', 'completed')->count();
        
        // Total Budget (sum of all event budget items and services)
        $budgetItems = EventBudgetItem::sum(DB::raw('quantity * estimated_unit_price'));
        $budgetServices = EventBudgetService::sum('estimated_cost');
        $totalBudget = $budgetItems + $budgetServices;
        
        // Total Expenses
        $totalExpenses = Expense::sum('amount');
        
        // Cash & Bank Balance - Accounts don't have balance column, calculate from ledger
        $cashBalance = 0;
        $bankBalance = 0;
        
        // Total Income
        $totalIncome = Income::sum('amount');
        
        // Pending Cash Advances
        $pendingAdvances = CashAdvance::where('settled', false)->sum('amount_given');
        
        // Recent Transactions (last 10)
        $recentTransactions = Transaction::where('status', 'posted')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
        
        // Upcoming Events
        $upcomingEvents = Event::where('start_date', '>=', now())
            ->orderBy('start_date', 'asc')
            ->limit(5)
            ->get();
        
        // Recent Expenses (last 5)
        $recentExpenses = Expense::with(['event', 'category'])
            ->orderBy('expense_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        // Budget vs Actual Summary
        $events = Event::with(['budgetItems', 'budgetServices', 'expenses'])->get();
        $budgetVsActual = [
            'budget' => $totalBudget,
            'actual' => $totalExpenses,
            'variance' => $totalExpenses - $totalBudget,
            'variancePercentage' => $totalBudget > 0 ? (($totalExpenses - $totalBudget) / $totalBudget) * 100 : 0
        ];
        
        // Monthly Expense Trend (last 6 months)
        $monthlyExpenses = Expense::select(
                DB::raw('DATE_FORMAT(expense_date, "%Y-%m") as month'),
                DB::raw('SUM(amount) as total')
            )
            ->where('expense_date', '>=', now()->subMonths(6))
            ->groupBy('month')
            ->orderBy('month', 'asc')
            ->get();
        
        return view('dashboard', compact(
            'totalEvents',
            'activeEvents',
            'totalBudget',
            'totalExpenses',
            'cashBalance',
            'bankBalance',
            'totalIncome',
            'pendingAdvances',
            'recentTransactions',
            'upcomingEvents',
            'recentExpenses',
            'budgetVsActual',
            'monthlyExpenses'
        ));
    }
}
