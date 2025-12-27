@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="bg-white border-b-4 border-red-600 rounded-lg shadow-sm p-6 mb-6">
        <div class="flex justify-between items-start">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 mb-1">Expense Details</h1>
                <p class="text-gray-500">Transaction #{{ $expense->transaction ? $expense->transaction->id : 'Pending' }}</p>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('expenses.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-md transition">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back
                </a>
                
                @if($expense->transaction && $expense->transaction->status === 'posted' && !$expense->transaction->isReversed())
                    <a href="{{ route('expenses.correct', $expense) }}" class="inline-flex items-center px-4 py-2 bg-yellow-50 hover:bg-yellow-100 text-yellow-900 border border-yellow-300 font-medium rounded-md transition">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        Correct
                    </a>
                @endif
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
        <div class="lg:col-span-2 space-y-6">
        <div class="lg:col-span-2 space-y-6">
            <!-- Amount Card -->
            <div class="bg-white border border-gray-200 rounded-lg p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600 mb-1">Total Amount</p>
                        <p class="text-5xl font-bold text-gray-900">৳{{ number_format($expense->amount, 2) }}</p>
                        <p class="text-sm text-gray-500 mt-2">{{ $expense->expense_date ? \Carbon\Carbon::parse($expense->expense_date)->format('d F Y') : 'N/A' }}</p>
                    </div>
                    <div class="text-right space-y-2">
                        @if($expense->payment_method === 'cash')
                            <span class="inline-block px-3 py-1 bg-green-50 text-green-800 border border-green-200 text-sm font-medium rounded">
                                Cash Payment
                            </span>
                        @else
                            <span class="inline-block px-3 py-1 bg-blue-50 text-blue-800 border border-blue-200 text-sm font-medium rounded">
                                Advance Settlement
                            </span>
                        @endif
                        <div>
                            <code class="bg-gray-100 text-gray-800 px-2 py-1 rounded text-sm">{{ $expense->getExpenseAccountCode() }}</code>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Expense Information -->
            <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">
                <div class="border-b border-gray-200 bg-gray-50 px-6 py-3">
                    <h5 class="text-lg font-semibold text-gray-900">Expense Information</h5>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-2 gap-6 mb-6">
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Event</p>
                            <a href="{{ route('events.show', $expense->event) }}" class="text-base font-medium text-indigo-600 hover:text-indigo-800">{{ $expense->event->name }}</a>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Category</p>
                            @if($expense->category)
                                <span class="inline-block px-2 py-1 bg-gray-100 text-gray-800 text-sm font-medium rounded">{{ $expense->category->name }}</span>
                            @else
                                <span class="text-gray-400">General Expense</span>
                            @endif
                        </div>
                    </div>

                    @if($expense->description)
                        <div class="border-t border-gray-200 pt-4">
                            <p class="text-sm text-gray-600 mb-1">Description</p>
                            <p class="text-gray-900">{{ $expense->description }}</p>
                        </div>
                    @endif

                    <!-- Budget Tracking Info -->
                    @if($expense->isBudgetedItem() || $expense->isBudgetedService())
                        <div class="border-t border-gray-200 mt-6 pt-6">
                            <h6 class="text-sm font-semibold text-gray-900 mb-4">Budget Tracking</h6>
                            
                            @if($expense->isBudgetedItem())
                                <div class="mb-4">
                                    <p class="text-sm text-gray-600 mb-2">Budgeted Item: <span class="font-medium text-gray-900">{{ $expense->budgetItem->item->name }}</span></p>
                                    <div class="grid grid-cols-2 gap-4">
                                        <div class="border border-gray-200 rounded p-3">
                                            <p class="text-xs text-gray-500 mb-1">BUDGETED</p>
                                            <p class="text-sm text-gray-700">{{ $expense->budgetItem->quantity }} × ৳{{ number_format($expense->budgetItem->estimated_unit_price, 2) }}</p>
                                            <p class="text-xl font-bold text-gray-900">৳{{ number_format($expense->budgetItem->quantity * $expense->budgetItem->estimated_unit_price, 2) }}</p>
                                        </div>
                                        @if($expense->actual_quantity && $expense->actual_unit_price)
                                            <div class="border border-gray-200 rounded p-3">
                                                <p class="text-xs text-gray-500 mb-1">ACTUAL</p>
                                                <p class="text-sm text-gray-700">{{ $expense->actual_quantity }} × ৳{{ number_format($expense->actual_unit_price, 2) }}</p>
                                                <p class="text-xl font-bold text-gray-900">৳{{ number_format($expense->amount, 2) }}</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endif
                            
                            @if($expense->isBudgetedService())
                                <div class="mb-4">
                                    <p class="text-sm text-gray-600 mb-2">Budgeted Service: <span class="font-medium text-gray-900">{{ $expense->budgetService->description }}</span></p>
                                    <div class="grid grid-cols-2 gap-4">
                                        <div class="border border-gray-200 rounded p-3">
                                            <p class="text-xs text-gray-500 mb-1">BUDGET</p>
                                            <p class="text-2xl font-bold text-gray-900">৳{{ number_format($expense->budgetService->estimated_cost, 2) }}</p>
                                        </div>
                                        <div class="border border-gray-200 rounded p-3">
                                            <p class="text-xs text-gray-500 mb-1">ACTUAL</p>
                                            <p class="text-2xl font-bold text-gray-900">৳{{ number_format($expense->amount, 2) }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            
                            @php
                                $variance = $expense->getVariance();
                                $variancePct = $expense->getVariancePercentage();
                            @endphp
                            
                            <div class="border border-gray-300 rounded p-4 bg-gray-50">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm text-gray-600 mb-1">Variance</p>
                                        <p class="text-2xl font-bold {{ $variance > 0 ? 'text-red-600' : ($variance < 0 ? 'text-green-600' : 'text-gray-900') }}">
                                            {{ $variance > 0 ? '+' : '' }}৳{{ number_format($variance, 2) }}
                                        </p>
                                        @if($variancePct !== null)
                                            <p class="text-sm {{ $variance > 0 ? 'text-red-600' : ($variance < 0 ? 'text-green-600' : 'text-gray-600') }}">
                                                {{ $variance > 0 ? '+' : '' }}{{ number_format($variancePct, 1) }}%
                                            </p>
                                        @endif
                                    </div>
                                    <div>
                                        @if($variance > 0)
                                            <span class="px-3 py-1 bg-red-50 text-red-800 border border-red-200 text-sm font-medium rounded">Over Budget</span>
                                        @elseif($variance < 0)
                                            <span class="px-3 py-1 bg-green-50 text-green-800 border border-green-200 text-sm font-medium rounded">Under Budget</span>
                                        @else
                                            <span class="px-3 py-1 bg-gray-100 text-gray-800 border border-gray-300 text-sm font-medium rounded">On Budget</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @elseif($expense->isMiscellaneous())
                        <div class="border-t border-gray-200 mt-6 pt-6">
                            <div class="bg-yellow-50 border border-yellow-200 rounded p-4">
                                <p class="text-sm text-yellow-900"><strong>Miscellaneous Expense:</strong> Not linked to budget</p>
                            </div>
                        </div>
                    @endif

                    @if($expense->receipt)
                        <div class="border-t border-gray-200 mt-6 pt-6">
                            <a href="{{ route('receipts.show', $expense->receipt) }}" class="inline-flex items-center px-4 py-2 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-200 rounded font-medium transition">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                View Receipt
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Transaction History -->
            <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">
                <div class="border-b border-gray-200 bg-gray-50 px-6 py-3">
                    <h5 class="text-lg font-semibold text-gray-900">Transaction History</h5>
                </div>
                <div class="p-6">
                    @if(count($transactions) > 0)
                        <div class="space-y-3">
                            @foreach($transactions as $transaction)
                                <div class="border border-gray-200 rounded p-4 hover:bg-gray-50 transition">
                                    <div class="flex items-center justify-between mb-2">
                                        <div>
                                            <p class="font-bold text-gray-900">TX#{{ $transaction->id }}</p>
                                            <p class="text-sm text-gray-500">{{ $transaction->created_at->format('d M Y H:i') }}</p>
                                        </div>
                                        <div class="flex items-center space-x-2">
                                            @if($transaction->isReversal())
                                                <span class="px-2 py-1 bg-yellow-50 text-yellow-800 border border-yellow-200 text-xs font-medium rounded">REVERSAL</span>
                                            @elseif($transaction->isReversed())
                                                <span class="px-2 py-1 bg-red-50 text-red-800 border border-red-200 text-xs font-medium rounded">REVERSED</span>
                                            @else
                                                <span class="px-2 py-1 bg-green-50 text-green-800 border border-green-200 text-xs font-medium rounded">ACTIVE</span>
                                            @endif
                                            <span class="px-2 py-1 bg-gray-100 text-gray-800 border border-gray-300 text-xs font-medium rounded">{{ strtoupper($transaction->status) }}</span>
                                        </div>
                                    </div>
                                    <p class="text-sm text-gray-700 mb-3">{{ $transaction->description }}</p>
                                    <div class="flex items-center justify-between">
                                        <div>
                                            @if($transaction->isBalanced())
                                                <span class="text-green-600 text-sm font-medium">✓ Balanced</span>
                                            @else
                                                <span class="text-red-600 text-sm font-medium">⚠ Unbalanced</span>
                                            @endif
                                        </div>
                                        <a href="{{ route('transactions.show', $transaction) }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">
                                            View Details →
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-center text-gray-500 py-8">No transaction recorded yet</p>
                    @endif
                </div>
            </div>
        </div>
        <div class="lg:col-span-1 space-y-6">
            <!-- Transaction Details -->
            @if($expense->transaction)
                <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">
                    <div class="border-b border-gray-200 bg-gray-50 px-6 py-3">
                        <h5 class="text-lg font-semibold text-gray-900">Current Transaction</h5>
                    </div>
                    <div class="p-6">
                        <div class="mb-4">
                            <p class="text-sm text-gray-600 mb-1">Transaction ID</p>
                            <a href="{{ route('transactions.show', $expense->transaction) }}" class="text-xl font-bold text-indigo-600 hover:text-indigo-800">
                                TX#{{ $expense->transaction->id }}
                            </a>
                        </div>
                        
                        <div class="mb-4">
                            <p class="text-sm text-gray-600 mb-1">Status</p>
                            @if($expense->transaction->isReversed())
                                <span class="inline-block px-2 py-1 bg-red-50 text-red-800 border border-red-200 text-sm font-medium rounded">Reversed</span>
                            @elseif($expense->transaction->isReversal())
                                <span class="inline-block px-2 py-1 bg-yellow-50 text-yellow-800 border border-yellow-200 text-sm font-medium rounded">Reversal</span>
                            @else
                                <span class="inline-block px-2 py-1 bg-green-50 text-green-800 border border-green-200 text-sm font-medium rounded">Active</span>
                            @endif
                        </div>

                        <div class="grid grid-cols-2 gap-3 mb-4">
                            <div>
                                <p class="text-xs text-gray-500 mb-1">Posted By</p>
                                <p class="text-sm font-medium text-gray-900">{{ $expense->transaction->postedBy->name ?? 'System' }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 mb-1">Posted At</p>
                                <p class="text-sm font-medium text-gray-900">{{ $expense->transaction->created_at->format('d M Y') }}</p>
                            </div>
                        </div>

                        <div class="border-t border-gray-200 pt-4">
                            <p class="text-sm font-semibold text-gray-900 mb-3">Ledger Entries</p>
                            <div class="bg-gray-50 rounded p-3">
                                <table class="w-full text-sm">
                                    <thead>
                                        <tr class="border-b border-gray-300">
                                            <th class="pb-2 text-left text-xs font-semibold text-gray-600">Account</th>
                                            <th class="pb-2 text-right text-xs font-semibold text-gray-600">Dr</th>
                                            <th class="pb-2 text-right text-xs font-semibold text-gray-600">Cr</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200">
                                        @foreach($expense->transaction->ledgerEntries as $entry)
                                            <tr>
                                                <td class="py-2">
                                                    <span class="block text-xs text-gray-500">{{ $entry->account->code }}</span>
                                                    <span class="block text-sm font-medium text-gray-900">{{ $entry->account->name }}</span>
                                                </td>
                                                <td class="py-2 text-right text-sm {{ $entry->debit > 0 ? 'text-gray-900 font-medium' : 'text-gray-400' }}">
                                                    @if($entry->debit > 0)
                                                        {{ number_format($entry->debit, 2) }}
                                                    @else
                                                        -
                                                    @endif
                                                </td>
                                                <td class="py-2 text-right text-sm {{ $entry->credit > 0 ? 'text-gray-900 font-medium' : 'text-gray-400' }}">
                                                    @if($entry->credit > 0)
                                                        {{ number_format($entry->credit, 2) }}
                                                    @else
                                                        -
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot class="border-t-2 border-gray-400">
                                        <tr class="font-bold">
                                            <td class="pt-2 text-sm text-gray-900">Total</td>
                                            <td class="pt-2 text-right text-sm text-gray-900">
                                                {{ number_format($expense->transaction->ledgerEntries->sum('debit'), 2) }}
                                            </td>
                                            <td class="pt-2 text-right text-sm text-gray-900">
                                                {{ number_format($expense->transaction->ledgerEntries->sum('credit'), 2) }}
                                            </td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Important Notes -->
            <div class="bg-indigo-600 border border-indigo-700 rounded-lg overflow-hidden">
                <div class="px-6 py-3 border-b border-indigo-500">
                    <h6 class="text-base font-semibold text-white">Important Notes</h6>
                </div>
                <div class="p-6">
                    <ul class="space-y-2 text-white text-sm">
                        <li class="flex items-start">
                            <span class="mr-2">•</span>
                            <span>Posted expenses are <strong>IMMUTABLE</strong></span>
                        </li>
                        <li class="flex items-start">
                            <span class="mr-2">•</span>
                            <span>Cannot edit posted expenses directly</span>
                        </li>
                        <li class="flex items-start">
                            <span class="mr-2">•</span>
                            <span>Use "Correct" to reverse and repost</span>
                        </li>
                        <li class="flex items-start">
                            <span class="mr-2">•</span>
                            <span>Original transaction preserved for audit</span>
                        </li>
                        <li class="flex items-start">
                            <span class="mr-2">•</span>
                            <span>Balance: Σ(debit) = Σ(credit)</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
