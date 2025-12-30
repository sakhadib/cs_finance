<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\CostCategoryController;
use App\Http\Controllers\FestivalController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\CashAdvanceController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\IncomeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PersonTypeController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Public routes (no authentication required)
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

// Protected routes (authentication required)
Route::middleware(['auth'])->group(function () {
    
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Treasurer routes (full access)
    Route::middleware(['role:Treasurer'])->prefix('treasurer')->name('treasurer.')->group(function () {
        // Festivals and Events
        Route::resource('festivals', FestivalController::class);
        Route::resource('events', EventController::class);
        
        // Budgeting
        // Route::resource('budget-items', 'BudgetItemController'); // Controller not found
        // Route::resource('budget-services', 'BudgetServiceController'); // Controller not found
        
        // Accounting
        Route::resource('transactions', TransactionController::class);
        Route::resource('accounts', AccountController::class);
        
        // Expenses & Receipts
        // Route::resource('expenses', ExpenseController::class); // Not needed - expenses handled via EventController
        // Route::resource('receipts', 'ReceiptController'); // Controller not found
        
        // Cash Advances
        Route::resource('cash-advances', CashAdvanceController::class);
        Route::post('cash-advances/{cashAdvance}/settle', [CashAdvanceController::class, 'settle'])->name('cash-advances.settle');
        
        // Income
        Route::resource('incomes', IncomeController::class);
        
        // Financial Years
        // Route::resource('financial-years', 'FinancialYearController'); // Controller not found
        // Route::post('financial-years/{financialYear}/activate', 'FinancialYearController@activate')->name('financial-years.activate'); // Controller not found
    });
    
    // User Management (Treasurer only)
    Route::middleware(['role:Treasurer'])->group(function () {
        Route::resource('users', UserController::class)->except(['show', 'create', 'edit']);
        Route::resource('items', ItemController::class)->except(['show', 'create', 'edit']);
        Route::resource('cost-categories', CostCategoryController::class)->except(['show', 'create', 'edit']);
        Route::resource('festivals', FestivalController::class)->except(['create', 'edit']);
        Route::get('/festivals/{festival}/export-pdf', [FestivalController::class, 'exportPDF'])->name('festivals.export');
        Route::resource('events', EventController::class)->except(['create', 'edit']);
        Route::get('/events/{event}/expenses', [EventController::class, 'expenses'])->name('events.expenses');
        Route::get('/events/{event}/expenses/pdf', [EventController::class, 'expensesPdf'])->name('events.expenses.pdf');
    });

    // Chart of Accounts (All roles - read-only)
    Route::get('/accounts', [AccountController::class, 'index'])->name('accounts.index');

    // Budget Management (Treasurer only)
    Route::middleware(['role:Treasurer'])->group(function () {
        Route::get('/budget', [BudgetController::class, 'index'])->name('budget.index');
        Route::get('/budget/{event}', [BudgetController::class, 'show'])->name('budget.show');
        Route::get('/budget/{event}/export-pdf', [BudgetController::class, 'exportPDF'])->name('budget.export');
        
        // Person Types
        Route::post('/events/{event}/person-types', [PersonTypeController::class, 'store'])->name('person-types.store');
        Route::put('/events/{event}/person-types/{personType}', [PersonTypeController::class, 'update'])->name('person-types.update');
        Route::delete('/events/{event}/person-types/{personType}', [PersonTypeController::class, 'destroy'])->name('person-types.destroy');
        
        // Budget Items
        Route::post('/budget/{event}/item', [BudgetController::class, 'storeItem'])->name('budget.item.store');
        Route::put('/budget/{event}/item/{budgetItem}', [BudgetController::class, 'updateItem'])->name('budget.item.update');
        Route::delete('/budget/{event}/item/{budgetItem}', [BudgetController::class, 'destroyItem'])->name('budget.item.destroy');
        
        // Budget Services
        Route::post('/budget/{event}/service', [BudgetController::class, 'storeService'])->name('budget.service.store');
        Route::put('/budget/{event}/service/{budgetService}', [BudgetController::class, 'updateService'])->name('budget.service.update');
        Route::delete('/budget/{event}/service/{budgetService}', [BudgetController::class, 'destroyService'])->name('budget.service.destroy');
        
        // Budget Incomes
        Route::post('/budget/{event}/income', [BudgetController::class, 'storeIncome'])->name('budget.income.store');
        Route::put('/budget/{event}/income/{budgetIncome}', [BudgetController::class, 'updateIncome'])->name('budget.income.update');
        Route::delete('/budget/{event}/income/{budgetIncome}', [BudgetController::class, 'destroyIncome'])->name('budget.income.destroy');
    });

    // Cash Advance Management (Treasurer only)
    Route::middleware(['role:Treasurer'])->group(function () {
        Route::get('/cash-advances', [CashAdvanceController::class, 'index'])->name('cash-advances.index');
        Route::get('/cash-advances/create', [CashAdvanceController::class, 'create'])->name('cash-advances.create');
        Route::post('/cash-advances', [CashAdvanceController::class, 'store'])->name('cash-advances.store');
        Route::get('/cash-advances/{cashAdvance}', [CashAdvanceController::class, 'show'])->name('cash-advances.show');
        Route::post('/cash-advances/{cashAdvance}/settle', [CashAdvanceController::class, 'settle'])->name('cash-advances.settle');
        Route::post('/cash-advances/{cashAdvance}/reverse', [CashAdvanceController::class, 'reverse'])->name('cash-advances.reverse');
    });

    // Transaction Ledger (Treasurer only)
    Route::middleware(['role:Treasurer'])->group(function () {
        Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
        Route::get('/transactions/{transaction}', [TransactionController::class, 'show'])->name('transactions.show');
    });

    // Income Register (Treasurer only)
    Route::middleware(['role:Treasurer'])->group(function () {
        Route::get('/incomes', [IncomeController::class, 'index'])->name('incomes.index');
        Route::get('/incomes/create', [IncomeController::class, 'create'])->name('incomes.create');
        Route::post('/incomes', [IncomeController::class, 'store'])->name('incomes.store');
        Route::get('/incomes/{income}', [IncomeController::class, 'show'])->name('incomes.show');
        Route::get('/incomes/{income}/invoice', [IncomeController::class, 'generateInvoice'])->name('incomes.invoice');
        Route::get('/incomes/{income}/correct', [IncomeController::class, 'correct'])->name('incomes.correct');
        Route::post('/incomes/{income}/correction', [IncomeController::class, 'correction'])->name('incomes.correction');
        Route::delete('/incomes/{income}', [IncomeController::class, 'destroy'])->name('incomes.destroy');
    });

    // Expense Register (Treasurer only)
    Route::middleware(['role:Treasurer'])->group(function () {
        Route::get('/expenses', [\App\Http\Controllers\ExpenseController::class, 'index'])->name('expenses.index');
        Route::get('/expenses/create', [\App\Http\Controllers\ExpenseController::class, 'create'])->name('expenses.create');
        Route::post('/expenses', [\App\Http\Controllers\ExpenseController::class, 'store'])->name('expenses.store');
        Route::get('/expenses/{expense}', [\App\Http\Controllers\ExpenseController::class, 'show'])->name('expenses.show');
        Route::get('/expenses/{expense}/correct', [\App\Http\Controllers\ExpenseController::class, 'correct'])->name('expenses.correct');
        Route::post('/expenses/{expense}/correction', [\App\Http\Controllers\ExpenseController::class, 'correction'])->name('expenses.correction');
        Route::delete('/expenses/{expense}', [\App\Http\Controllers\ExpenseController::class, 'destroy'])->name('expenses.destroy');
        
        // Receipt management for expenses
        Route::get('/expenses/{expense}/select-receipt', [\App\Http\Controllers\ReceiptController::class, 'selectForExpense'])->name('expenses.select-receipt');
        Route::delete('/expenses/{expense}/detach-receipt', [\App\Http\Controllers\ReceiptController::class, 'detachFromExpense'])->name('expenses.detach-receipt');
    });

    // Receipt Management (Treasurer only)
    Route::middleware(['role:Treasurer'])->group(function () {
        Route::get('/receipts', [\App\Http\Controllers\ReceiptController::class, 'index'])->name('receipts.index');
        Route::get('/receipts/create', [\App\Http\Controllers\ReceiptController::class, 'create'])->name('receipts.create');
        Route::post('/receipts', [\App\Http\Controllers\ReceiptController::class, 'store'])->name('receipts.store');
        Route::get('/receipts/{receipt}', [\App\Http\Controllers\ReceiptController::class, 'show'])->name('receipts.show');
        Route::delete('/receipts/{receipt}', [\App\Http\Controllers\ReceiptController::class, 'destroy'])->name('receipts.destroy');
        Route::get('/receipts/search', [\App\Http\Controllers\ReceiptController::class, 'search'])->name('receipts.search');
        Route::post('/receipts/{receipt}/attach', [\App\Http\Controllers\ReceiptController::class, 'attachToExpense'])->name('receipts.attach');
    });
    
    // Auditor routes (read-only + audit logs)
    // Route::middleware(['role:Auditor'])->prefix('auditor')->name('auditor.')->group(function () {
    //     Route::get('/dashboard', 'AuditorController@dashboard')->name('dashboard');
    //     Route::get('/transactions', 'AuditorController@transactions')->name('transactions');
    //     Route::get('/audit-logs', 'AuditorController@auditLogs')->name('audit-logs');
    //     Route::get('/reports', 'AuditorController@reports')->name('reports');
    // }); // Controller not found
    
    // Viewer routes (read-only access)
    // Route::middleware(['role:Viewer,Auditor,Treasurer'])->prefix('view')->name('view.')->group(function () {
    //     Route::get('/festivals', 'ViewerController@festivals')->name('festivals');
    //     Route::get('/events', 'ViewerController@events')->name('events');
    //     Route::get('/budget/{event}', 'ViewerController@budget')->name('budget');
    //     Route::get('/expenses/{event}', 'ViewerController@expenses')->name('expenses');
    //     Route::get('/accounts', 'ViewerController@accounts')->name('accounts');
    // }); // Controller not found
});
