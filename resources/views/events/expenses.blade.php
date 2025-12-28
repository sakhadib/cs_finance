@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="bg-white border-b-4 border-indigo-600 rounded-lg shadow-sm p-6 mb-6">
        <div class="flex justify-between items-start">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 mb-1">Event Expenses</h1>
                <p class="text-lg text-gray-600">{{ $event->name }}</p>
                @if($event->festival)
                    <p class="text-sm text-gray-500">{{ $event->festival->name }} {{ $event->festival->year }}</p>
                @endif
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('events.show', $event) }}" class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-md transition">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to Event
                </a>
                <a href="{{ route('events.expenses.pdf', $event) }}" class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-medium rounded-md transition" target="_blank">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    Export PDF
                </a>
                <a href="{{ route('expenses.create') }}?event_id={{ $event->id }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-medium rounded-md transition">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Add Expense
                </a>
            </div>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
        <div class="bg-white border border-gray-200 rounded-lg p-6">
            <p class="text-sm text-gray-600 mb-1">Total Budget</p>
            <p class="text-3xl font-bold text-gray-900">৳{{ number_format($budgetTotal, 2) }}</p>
        </div>
        
        <div class="bg-white border border-gray-200 rounded-lg p-6">
            <p class="text-sm text-gray-600 mb-1">Total Expenses</p>
            <p class="text-3xl font-bold text-gray-900">৳{{ number_format($totalExpenses, 2) }}</p>
            <p class="text-xs text-gray-500 mt-1">{{ $expenses->count() }} transactions</p>
        </div>
        
        <div class="bg-white border border-gray-200 rounded-lg p-6">
            <p class="text-sm text-gray-600 mb-1">Variance</p>
            <p class="text-3xl font-bold {{ $variance > 0 ? 'text-red-600' : ($variance < 0 ? 'text-green-600' : 'text-gray-900') }}">
                {{ $variance > 0 ? '+' : '' }}৳{{ number_format($variance, 2) }}
            </p>
            <p class="text-xs {{ $variance > 0 ? 'text-red-600' : ($variance < 0 ? 'text-green-600' : 'text-gray-600') }} mt-1">
                {{ $variance > 0 ? '+' : '' }}{{ number_format($variancePercentage, 1) }}%
            </p>
        </div>
        
        <div class="bg-white border border-gray-200 rounded-lg p-6">
            <p class="text-sm text-gray-600 mb-1">Payment Split</p>
            <div class="space-y-1">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-700">Cash:</span>
                    <span class="font-semibold">৳{{ number_format($cashExpenses, 2) }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-700">Advance:</span>
                    <span class="font-semibold">৳{{ number_format($advanceExpenses, 2) }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Expenses by Category -->
    @if($expensesByCategory->count() > 0)
    <div class="bg-white border border-gray-200 rounded-lg mb-6">
        <div class="border-b border-gray-200 bg-gray-50 px-6 py-3">
            <h5 class="text-lg font-semibold text-gray-900">Expenses by Category</h5>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($expensesByCategory as $categoryName => $categoryExpenses)
                    <div class="border border-gray-200 rounded-lg p-4">
                        <p class="text-sm font-medium text-gray-600 mb-1">{{ $categoryName ?? 'Uncategorized' }}</p>
                        <p class="text-2xl font-bold text-gray-900">৳{{ number_format($categoryExpenses->sum('amount'), 2) }}</p>
                        <p class="text-xs text-gray-500 mt-1">{{ $categoryExpenses->count() }} expense(s)</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <!-- Expenses List -->
    <div class="bg-white border border-gray-200 rounded-lg">
        <div class="border-b border-gray-200 bg-gray-50 px-6 py-3">
            <h5 class="text-lg font-semibold text-gray-900">All Expenses</h5>
        </div>
        <div class="overflow-x-auto">
            @if($expenses->count() > 0)
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Description</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Category</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Payment</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Receipt</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Amount</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Variance</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($expenses as $expense)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $expense->expense_date ? \Carbon\Carbon::parse($expense->expense_date)->format('d M Y') : 'N/A' }}
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-900">
                                    {{ $expense->description ?: '-' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($expense->category)
                                        <span class="inline-block px-2 py-1 bg-gray-100 text-gray-800 text-xs font-medium rounded">
                                            {{ $expense->category->name }}
                                        </span>
                                    @else
                                        <span class="text-gray-400 text-sm">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    @if($expense->isBudgetedItem())
                                        <span class="text-blue-600">Item</span>
                                        <p class="text-xs text-gray-500">{{ $expense->budgetItem->item->name }}</p>
                                    @elseif($expense->isBudgetedService())
                                        <span class="text-purple-600">Service</span>
                                        <p class="text-xs text-gray-500">{{ $expense->budgetService->category->name }}</p>
                                    @else
                                        <span class="text-gray-500">Misc</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($expense->payment_method === 'cash')
                                        <span class="inline-block px-2 py-1 bg-green-50 text-green-800 border border-green-200 text-xs font-medium rounded">
                                            Cash
                                        </span>
                                    @else
                                        <span class="inline-block px-2 py-1 bg-blue-50 text-blue-800 border border-blue-200 text-xs font-medium rounded">
                                            Advance
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    @if($expense->receipt_id)
                                        <a href="{{ route('receipts.show', $expense->receipt) }}" 
                                           class="inline-flex items-center text-green-600 hover:text-green-800"
                                           title="View Receipt">
                                            <i class="fas fa-check-circle mr-1"></i>
                                            <span class="text-xs">{{ $expense->receipt->receipt_number }}</span>
                                        </a>
                                        <form action="{{ route('expenses.detach-receipt', $expense) }}" 
                                              method="POST" 
                                              class="inline ml-2"
                                              onsubmit="return confirm('Detach receipt from this expense?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="text-red-500 hover:text-red-700"
                                                    title="Detach Receipt">
                                                <i class="fas fa-times-circle"></i>
                                            </button>
                                        </form>
                                    @else
                                        <a href="{{ route('expenses.select-receipt', $expense) }}" 
                                           class="inline-flex items-center text-amber-600 hover:text-amber-800"
                                           title="Attach Receipt">
                                            <i class="fas fa-exclamation-circle mr-1"></i>
                                            <span class="text-xs">Not Added</span>
                                        </a>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-semibold text-gray-900">
                                    ৳{{ number_format($expense->amount, 2) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                                    @php
                                        $expenseVariance = $expense->getVariance();
                                    @endphp
                                    @if($expenseVariance !== null)
                                        <span class="font-semibold {{ $expenseVariance > 0 ? 'text-red-600' : ($expenseVariance < 0 ? 'text-green-600' : 'text-gray-600') }}">
                                            {{ $expenseVariance > 0 ? '+' : '' }}৳{{ number_format($expenseVariance, 2) }}
                                        </span>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <a href="{{ route('expenses.show', $expense) }}" class="text-indigo-600 hover:text-indigo-800 font-medium text-sm">
                                        View
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-gray-50 border-t-2 border-gray-300">
                        <tr>
                            <td colspan="6" class="px-6 py-4 text-right text-sm font-bold text-gray-900">TOTAL</td>
                            <td class="px-6 py-4 text-right text-sm font-bold text-gray-900">৳{{ number_format($totalExpenses, 2) }}</td>
                            <td class="px-6 py-4 text-right text-sm font-bold {{ $variance > 0 ? 'text-red-600' : ($variance < 0 ? 'text-green-600' : 'text-gray-900') }}">
                                {{ $variance > 0 ? '+' : '' }}৳{{ number_format($variance, 2) }}
                            </td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            @else
                <div class="text-center py-12">
                    <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <p class="text-gray-500 text-lg mb-4">No expenses recorded yet</p>
                    <a href="{{ route('expenses.create') }}?event_id={{ $event->id }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-medium rounded-md">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        Record First Expense
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
