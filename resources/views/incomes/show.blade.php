@extends('layouts.app')

@section('title', 'Income Details')
@section('page-title', 'Income Details')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    <!-- Header with Actions -->
    <div class="flex items-center justify-between">
        <div>
            <h3 class="text-lg font-semibold text-gray-900">Income #{{ $income->id }}</h3>
            <p class="text-sm text-gray-600 mt-1">Recorded on {{ $income->created_at->format('M d, Y') }}</p>
        </div>
        <div class="flex items-center space-x-3">
            <a href="{{ route('incomes.index') }}" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-lg transition">
                Back to List
            </a>
            <a href="{{ route('incomes.invoice', $income) }}" class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-lg transition">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                Download Invoice
            </a>
            @if($income->transaction && $income->transaction->status == 'posted' && !$income->transaction->isReversed())
                <a href="{{ route('incomes.correct', $income) }}" class="px-4 py-2 bg-orange-600 hover:bg-orange-700 text-white text-sm font-medium rounded-lg transition">
                    Correct Income
                </a>
            @else
                <span class="px-4 py-2 bg-gray-300 text-gray-500 text-sm font-medium rounded-lg cursor-not-allowed">
                    Already Reversed
                </span>
            @endif
        </div>
    </div>

    <!-- Income Details -->
    <div class="bg-white rounded-lg shadow p-6">
        <h4 class="text-md font-semibold text-gray-900 mb-4">Income Information</h4>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            
            <div>
                <label class="block text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Source</label>
                <div class="flex items-center">
                    @if($income->source == 'university')
                        <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full bg-green-100 text-green-800">University Grant</span>
                    @elseif($income->source == 'sponsor')
                        <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full bg-blue-100 text-blue-800">Sponsorship</span>
                    @else
                        <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full bg-purple-100 text-purple-800">Event Registration</span>
                    @endif
                </div>
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Amount</label>
                <p class="text-2xl font-bold text-green-600">৳{{ number_format($income->amount, 2) }}</p>
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Event</label>
                <p class="text-sm text-gray-900">{{ $income->event ? $income->event->name : 'No Event (General)' }}</p>
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Date Received</label>
                <p class="text-sm text-gray-900">{{ $income->received_date->format('F d, Y') }}</p>
            </div>

            @if($income->description)
            <div class="md:col-span-2">
                <label class="block text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Description</label>
                <p class="text-sm text-gray-900">{{ $income->description }}</p>
            </div>
            @endif

        </div>
    </div>

    <!-- All Related Transactions -->
    <div class="bg-white rounded-lg shadow p-6">
        <h4 class="text-md font-semibold text-gray-900 mb-4">Transaction History</h4>
        <p class="text-sm text-gray-600 mb-6">All transactions related to this income (including reversals from edits).</p>

        @forelse($allTransactions as $transaction)
            <div class="mb-6 pb-6 {{ !$loop->last ? 'border-b border-gray-200' : '' }}">
                
                <!-- Transaction Header -->
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h5 class="text-sm font-semibold text-gray-900">
                            Transaction #{{ $transaction->id }}
                            @if($transaction->isReversal())
                                <span class="ml-2 inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">Reversal</span>
                                <span class="ml-1 text-xs text-gray-500">(reverses TX#{{ $transaction->reversed_transaction_id }})</span>
                            @elseif($transaction->isReversed())
                                <span class="ml-2 inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">Reversed</span>
                            @else
                                <span class="ml-2 inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Active</span>
                            @endif
                        </h5>
                        <p class="text-xs text-gray-500 mt-1">{{ $transaction->description }}</p>
                    </div>
                    <div class="text-right">
                        @if($transaction->status == 'posted')
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Posted</span>
                        @else
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">Draft</span>
                        @endif
                        <p class="text-xs text-gray-500 mt-1">{{ $transaction->created_at->format('M d, Y H:i') }}</p>
                    </div>
                </div>

                <!-- Ledger Entries -->
                <div class="bg-gray-50 rounded-lg p-4">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr>
                                <th class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider pb-2">Account</th>
                                <th class="text-right text-xs font-medium text-gray-500 uppercase tracking-wider pb-2">Debit</th>
                                <th class="text-right text-xs font-medium text-gray-500 uppercase tracking-wider pb-2">Credit</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @php
                                $totalDebit = 0;
                                $totalCredit = 0;
                            @endphp
                            @foreach($transaction->ledgerEntries as $entry)
                                @php
                                    $totalDebit += $entry->debit;
                                    $totalCredit += $entry->credit;
                                @endphp
                                <tr>
                                    <td class="py-2 text-sm text-gray-900">
                                        <span class="font-mono text-xs text-gray-500">{{ $entry->account->code }}</span>
                                        {{ $entry->account->name }}
                                    </td>
                                    <td class="py-2 text-sm text-right {{ $entry->debit > 0 ? 'font-semibold text-gray-900' : 'text-gray-400' }}">
                                        {{ $entry->debit > 0 ? '৳' . number_format($entry->debit, 2) : '-' }}
                                    </td>
                                    <td class="py-2 text-sm text-right {{ $entry->credit > 0 ? 'font-semibold text-gray-900' : 'text-gray-400' }}">
                                        {{ $entry->credit > 0 ? '৳' . number_format($entry->credit, 2) : '-' }}
                                    </td>
                                </tr>
                            @endforeach
                            <tr class="border-t-2 border-gray-300 font-semibold">
                                <td class="pt-2 text-sm text-gray-900">Total</td>
                                <td class="pt-2 text-sm text-right text-gray-900">৳{{ number_format($totalDebit, 2) }}</td>
                                <td class="pt-2 text-sm text-right text-gray-900">৳{{ number_format($totalCredit, 2) }}</td>
                            </tr>
                        </tbody>
                    </table>

                    <!-- Balance Check -->
                    <div class="mt-4 flex items-center justify-between">
                        @if($totalDebit == $totalCredit)
                            <div class="flex items-center text-green-600">
                                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                </svg>
                                <span class="text-xs font-semibold">Transaction Balanced</span>
                            </div>
                        @else
                            <div class="flex items-center text-red-600">
                                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                                </svg>
                                <span class="text-xs font-semibold">Transaction Unbalanced! Difference: ৳{{ number_format(abs($totalDebit - $totalCredit), 2) }}</span>
                            </div>
                        @endif
                        
                        <a href="{{ route('transactions.show', $transaction) }}" class="text-xs text-indigo-600 hover:text-indigo-900 font-medium">
                            View Full Transaction →
                        </a>
                    </div>
                </div>

            </div>
        @empty
            <div class="text-center py-8">
                <svg class="w-12 h-12 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <p class="text-gray-500 text-sm">No transactions found for this income</p>
            </div>
        @endforelse
    </div>

    <!-- Accounting Explanation -->
    <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded">
        <div class="flex items-start">
            <svg class="w-5 h-5 text-blue-600 mt-0.5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
            </svg>
            <div>
                <h4 class="text-sm font-medium text-blue-900">Double-Entry Accounting</h4>
                <p class="text-xs text-blue-700 mt-1">
                    Each income transaction records two entries: a <strong>debit</strong> to Cash/Bank (increasing the asset) and a <strong>credit</strong> to the Income account (recording the income). The total debits must always equal total credits.
                </p>
            </div>
        </div>
    </div>

</div>
@endsection
