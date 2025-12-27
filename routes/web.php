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
    
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    
    // Treasurer routes (full access)
    Route::middleware(['role:Treasurer'])->prefix('treasurer')->name('treasurer.')->group(function () {
        // Festivals and Events
        Route::resource('festivals', 'FestivalController');
        Route::resource('events', 'EventController');
        
        // Budgeting
        Route::resource('budget-items', 'BudgetItemController');
        Route::resource('budget-services', 'BudgetServiceController');
        
        // Accounting
        Route::resource('transactions', 'TransactionController');
        Route::resource('accounts', 'AccountController');
        
        // Expenses & Receipts
        Route::resource('expenses', 'ExpenseController');
        Route::resource('receipts', 'ReceiptController');
        
        // Cash Advances
        Route::resource('cash-advances', 'CashAdvanceController');
        Route::post('cash-advances/{cashAdvance}/settle', 'CashAdvanceController@settle')->name('cash-advances.settle');
        
        // Income
        Route::resource('incomes', 'IncomeController');
        
        // Financial Years
        Route::resource('financial-years', 'FinancialYearController');
        Route::post('financial-years/{financialYear}/activate', 'FinancialYearController@activate')->name('financial-years.activate');
    });
    
    // User Management (Treasurer only)
    Route::middleware(['role:Treasurer'])->group(function () {
        Route::resource('users', UserController::class)->except(['show', 'create', 'edit']);
        Route::resource('items', ItemController::class)->except(['show', 'create', 'edit']);
        Route::resource('cost-categories', CostCategoryController::class)->except(['show', 'create', 'edit']);
        Route::resource('festivals', FestivalController::class)->except(['create', 'edit']);
        Route::resource('events', EventController::class)->except(['show', 'create', 'edit']);
    });

    // Chart of Accounts (All roles - read-only)
    Route::get('/accounts', [AccountController::class, 'index'])->name('accounts.index');

    // Budget Management (Treasurer only)
    Route::middleware(['role:Treasurer'])->group(function () {
        Route::get('/budget', [BudgetController::class, 'index'])->name('budget.index');
        Route::get('/budget/{event}', [BudgetController::class, 'show'])->name('budget.show');
        Route::get('/budget/{event}/export-pdf', [BudgetController::class, 'exportPDF'])->name('budget.export');
        Route::post('/budget/{event}/item', [BudgetController::class, 'storeItem'])->name('budget.item.store');
        Route::put('/budget/{event}/item/{budgetItem}', [BudgetController::class, 'updateItem'])->name('budget.item.update');
        Route::delete('/budget/{event}/item/{budgetItem}', [BudgetController::class, 'destroyItem'])->name('budget.item.destroy');
        Route::post('/budget/{event}/service', [BudgetController::class, 'storeService'])->name('budget.service.store');
        Route::put('/budget/{event}/service/{budgetService}', [BudgetController::class, 'updateService'])->name('budget.service.update');
        Route::delete('/budget/{event}/service/{budgetService}', [BudgetController::class, 'destroyService'])->name('budget.service.destroy');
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
    
    // Auditor routes (read-only + audit logs)
    Route::middleware(['role:Auditor'])->prefix('auditor')->name('auditor.')->group(function () {
        Route::get('/dashboard', 'AuditorController@dashboard')->name('dashboard');
        Route::get('/transactions', 'AuditorController@transactions')->name('transactions');
        Route::get('/audit-logs', 'AuditorController@auditLogs')->name('audit-logs');
        Route::get('/reports', 'AuditorController@reports')->name('reports');
    });
    
    // Viewer routes (read-only access)
    Route::middleware(['role:Viewer,Auditor,Treasurer'])->prefix('view')->name('view.')->group(function () {
        Route::get('/festivals', 'ViewerController@festivals')->name('festivals');
        Route::get('/events', 'ViewerController@events')->name('events');
        Route::get('/budget/{event}', 'ViewerController@budget')->name('budget');
        Route::get('/expenses/{event}', 'ViewerController@expenses')->name('expenses');
        Route::get('/accounts', 'ViewerController@accounts')->name('accounts');
    });
});
