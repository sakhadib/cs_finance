@extends('layouts.app')

@section('page-title', 'Transaction Details')

@section('content')
<div class="max-w-5xl mx-auto">
    
    <!-- Back Button -->
    <div class="mb-6">
        <a href="{{ route('transactions.index') }}" class="inline-flex items-center text-sm text-gray-600 hover:text-gray-900">
            <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Back to Transactions
        </a>
    </div>

    <!-- Status Badge -->
    <div class="mb-6 flex items-center justify-between">
        <div class="flex items-center space-x-3">
            @if($transaction->status === 'posted')
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                    <svg class="w-4 h-4 mr-1.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                    Posted Transaction
                </span>
            @else
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-800">
                    <svg class="w-4 h-4 mr-1.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v3.586L7.707 9.293a1 1 0 00-1.414 1.414l3 3a1 1 0 001.414 0l3-3a1 1 0 00-1.414-1.414L11 10.586V7z" clip-rule="evenodd"></path>
                    </svg>
                    Draft
                </span>
            @endif

            @if($isBalanced)
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                    <svg class="w-4 h-4 mr-1.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                    Balanced
                </span>
            @else
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                    <svg class="w-4 h-4 mr-1.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                    </svg>
                    Unbalanced
                </span>
            @endif
        </div>

        <div class="text-sm text-gray-600">
            Transaction #{{ $transaction->id }}
        </div>
    </div>

    <!-- Main Info Card -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Transaction Information</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            
            <!-- Left Column -->
            <div class="space-y-4">
                <div>
                    <p class="text-sm text-gray-600">Description</p>
                    <p class="text-base font-medium text-gray-900">{{ $transaction->description ?? 'No description provided' }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-600">Event</p>
                    <p class="text-base font-medium text-gray-900">{{ $transaction->event->name ?? 'No event linked' }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-600">Reference Type</p>
                    <p class="text-base font-medium text-gray-900">
                        @if($transaction->reference_type)
                            {{ class_basename($transaction->reference_type) }} #{{ $transaction->reference_id }}
                        @else
                            No reference
                        @endif
                    </p>
                </div>
            </div>

            <!-- Right Column -->
            <div class="space-y-4">
                <div>
                    <p class="text-sm text-gray-600">Posted By</p>
                    <p class="text-base font-medium text-gray-900">{{ $transaction->postedBy->name ?? 'N/A' }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-600">Transaction Date</p>
                    <p class="text-base font-medium text-gray-900">{{ $transaction->created_at->format('F d, Y') }}</p>
                    <p class="text-sm text-gray-500">{{ $transaction->created_at->format('h:i A') }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-600">Status</p>
                    <p class="text-base font-medium text-gray-900">{{ ucfirst($transaction->status) }}</p>
                </div>
            </div>

        </div>
    </div>

    <!-- Ledger Entries -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Ledger Entries (Double-Entry)</h2>
        
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Account</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Code</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Debit</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Credit</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($transaction->ledgerEntries as $entry)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $entry->account->name ?? 'N/A' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $entry->account->code ?? 'N/A' }}</td>
                        <td class="px-4 py-3 text-sm text-right {{ $entry->debit > 0 ? 'font-semibold text-gray-900' : 'text-gray-400' }}">
                            {{ $entry->debit > 0 ? 'BDT ' . number_format($entry->debit, 2) : '-' }}
                        </td>
                        <td class="px-4 py-3 text-sm text-right {{ $entry->credit > 0 ? 'font-semibold text-gray-900' : 'text-gray-400' }}">
                            {{ $entry->credit > 0 ? 'BDT ' . number_format($entry->credit, 2) : '-' }}
                        </td>
                    </tr>
                    @endforeach
                    
                    <!-- Totals Row -->
                    <tr class="bg-gray-50 font-semibold">
                        <td colspan="2" class="px-4 py-3 text-sm text-gray-900">Total</td>
                        <td class="px-4 py-3 text-sm text-right text-gray-900">
                            BDT {{ number_format($totalDebit, 2) }}
                        </td>
                        <td class="px-4 py-3 text-sm text-right text-gray-900">
                            BDT {{ number_format($totalCredit, 2) }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Balance Check -->
        <div class="mt-4 p-4 rounded-lg {{ $isBalanced ? 'bg-green-50 border border-green-200' : 'bg-red-50 border border-red-200' }}">
            <div class="flex items-center">
                @if($isBalanced)
                    <svg class="w-5 h-5 text-green-600 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                    <p class="text-sm font-medium text-green-800">
                        ✓ Transaction is balanced. Debits equal credits (BDT {{ number_format($totalDebit, 2) }})
                    </p>
                @else
                    <svg class="w-5 h-5 text-red-600 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                    </svg>
                    <p class="text-sm font-medium text-red-800">
                        ⚠ Warning: Transaction is unbalanced. Debit ({{ number_format($totalDebit, 2) }}) ≠ Credit ({{ number_format($totalCredit, 2) }})
                    </p>
                @endif
            </div>
        </div>
    </div>

    <!-- Accounting Principle Note -->
    <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded">
        <div class="flex">
            <svg class="w-5 h-5 text-blue-500 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
            </svg>
            <div class="text-sm text-blue-700">
                <p class="font-medium">Double-Entry Accounting Principle</p>
                <p class="mt-1">Every transaction must have equal debits and credits. This ensures the accounting equation (Assets = Liabilities + Equity) remains balanced. Posted transactions are immutable and can only be corrected through reversing entries.</p>
            </div>
        </div>
    </div>

</div>
@endsection
