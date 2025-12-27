<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\CostCategoryController;
use App\Http\Controllers\FestivalController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\AccountController;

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
        Route::resource('festivals', FestivalController::class)->except(['show', 'create', 'edit']);
        Route::resource('events', EventController::class)->except(['show', 'create', 'edit']);
    });

    // Chart of Accounts (All roles - read-only)
    Route::get('/accounts', [AccountController::class, 'index'])->name('accounts.index');
    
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
