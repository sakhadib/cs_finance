@extends('layouts.app')

@section('page-title', 'Cash Advance Details')

@section('content')
<div class="max-w-5xl mx-auto">
    
    <!-- Back Button -->
    <div class="mb-6">
        <a href="{{ route('cash-advances.index') }}" class="inline-flex items-center text-sm text-gray-600 hover:text-gray-900">
            <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Back to Cash Advances
        </a>
    </div>

    <!-- Status Badge -->
    <div class="mb-6">
        @if($cashAdvance->settled)
            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                <svg class="w-4 h-4 mr-1.5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                Settled
            </span>
        @else
            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-amber-100 text-amber-800">
                <svg class="w-4 h-4 mr-1.5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                </svg>
                Unsettled - Requires Settlement
            </span>
        @endif
    </div>

    <!-- Main Info Card -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            
            <!-- Left Column -->
            <div>
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Cash Advance Information</h2>
                
                <div class="space-y-3">
                    <div>
                        <p class="text-sm text-gray-600">Event</p>
                        <p class="text-base font-medium text-gray-900">{{ $cashAdvance->event->name ?? 'N/A' }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-600">Recipient</p>
                        <p class="text-base font-medium text-gray-900">{{ $cashAdvance->recipient_name }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-600">Date Given</p>
                        <p class="text-base font-medium text-gray-900">{{ \Carbon\Carbon::parse($cashAdvance->given_date)->format('F d, Y') }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-600">Purpose</p>
                        <p class="text-base text-gray-900">{{ $cashAdvance->purpose ?? 'No purpose specified' }}</p>
                    </div>
                </div>
            </div>

            <!-- Right Column -->
            <div>
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Financial Summary</h2>
                
                <div class="bg-gray-50 rounded-lg p-4 space-y-3">
                    <div class="flex justify-between items-center pb-3 border-b border-gray-200">
                        <span class="text-sm text-gray-600">Amount Given</span>
                        <span class="text-lg font-bold text-gray-900">BDT {{ number_format($cashAdvance->amount_given, 2) }}</span>
                    </div>

                    @if($cashAdvance->settled && $cashAdvance->settlement)
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-600">Expense Amount</span>
                            <span class="text-sm font-medium text-red-600">BDT {{ number_format($cashAdvance->settlement->actual_spent, 2) }}</span>
                        </div>

                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-600">Returned Amount</span>
                            <span class="text-sm font-medium text-green-600">BDT {{ number_format($cashAdvance->settlement->returned_amount, 2) }}</span>
                        </div>

                        <div class="flex justify-between items-center pt-3 border-t border-gray-200">
                            <span class="text-sm font-medium text-gray-900">Balance</span>
                            <span class="text-lg font-bold text-green-600">BDT 0.00</span>
                        </div>
                    @else
                        <div class="flex justify-between items-center pt-3 border-t border-gray-200">
                            <span class="text-sm font-medium text-gray-900">Outstanding Balance</span>
                            <span class="text-lg font-bold text-amber-600">BDT {{ number_format($balance, 2) }}</span>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>

    <!-- Transaction Details -->
    @if($cashAdvance->transaction)
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Original Transaction (Advance Given)</h2>
        
        <div class="mb-4">
            <div class="grid grid-cols-2 gap-4 text-sm">
                <div>
                    <span class="text-gray-600">Transaction Date:</span>
                    <span class="font-medium text-gray-900 ml-2">{{ \Carbon\Carbon::parse($cashAdvance->transaction->transaction_date)->format('M d, Y') }}</span>
                </div>
                <div>
                    <span class="text-gray-600">Status:</span>
                    <span class="inline-flex items-center ml-2 px-2 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800">
                        {{ ucfirst($cashAdvance->transaction->status) }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Ledger Entries -->
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Account</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Code</th>
                        <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Debit</th>
                        <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Credit</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($cashAdvance->transaction->ledgerEntries as $entry)
                    <tr>
                        <td class="px-4 py-2 text-sm text-gray-900">{{ $entry->account->name ?? 'N/A' }}</td>
                        <td class="px-4 py-2 text-sm text-gray-600">{{ $entry->account->code ?? 'N/A' }}</td>
                        <td class="px-4 py-2 text-sm text-right {{ $entry->debit > 0 ? 'font-medium text-gray-900' : 'text-gray-400' }}">
                            {{ $entry->debit > 0 ? 'BDT ' . number_format($entry->debit, 2) : '-' }}
                        </td>
                        <td class="px-4 py-2 text-sm text-right {{ $entry->credit > 0 ? 'font-medium text-gray-900' : 'text-gray-400' }}">
                            {{ $entry->credit > 0 ? 'BDT ' . number_format($entry->credit, 2) : '-' }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    <!-- Settlement Information -->
    @if($cashAdvance->settled && $cashAdvance->settlement)
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Settlement Information</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <p class="text-sm text-gray-600">Settlement Date</p>
                <p class="text-base font-medium text-gray-900">{{ \Carbon\Carbon::parse($cashAdvance->settlement->settlement_date)->format('F d, Y') }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-600">Actual Spent</p>
                <p class="text-base font-medium text-gray-900">BDT {{ number_format($cashAdvance->settlement->actual_spent, 2) }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-600">Returned Amount</p>
                <p class="text-base font-medium text-gray-900">BDT {{ number_format($cashAdvance->settlement->returned_amount, 2) }}</p>
            </div>
        </div>
    </div>
    @endif

    <!-- Action Buttons -->
    @if(!$cashAdvance->settled && auth()->user()->hasRole('Treasurer'))
    <div class="flex items-center space-x-4">
        <!-- Settle Button -->
        <button 
            onclick="document.getElementById('settleModal').classList.remove('hidden')"
            class="flex-1 inline-flex items-center justify-center px-6 py-3 bg-green-600 text-white text-sm font-medium rounded-lg hover:bg-green-700 transition-colors"
        >
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            Settle Advance
        </button>

        <!-- Reverse Button -->
        <button 
            onclick="document.getElementById('reverseModal').classList.remove('hidden')"
            class="px-6 py-3 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700 transition-colors"
        >
            Reverse
        </button>
    </div>
    @endif

</div>

<!-- Settle Modal -->
@if(!$cashAdvance->settled)
<div id="settleModal" class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
        <div class="p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-semibold text-gray-900">Settle Cash Advance</h3>
                <button onclick="document.getElementById('settleModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- Info Alert -->
            <div class="mb-6 bg-blue-50 border-l-4 border-blue-500 p-4 rounded">
                <p class="text-sm text-blue-700">
                    <span class="font-medium">Settlement creates TWO transactions:</span><br>
                    1. Expense recognition (Dr Expense / Cr Advance)<br>
                    2. Cash return (Dr Cash / Cr Advance)<br>
                    <span class="font-medium">Expense + Returned must equal BDT {{ number_format($cashAdvance->amount_given, 2) }}</span>
                </p>
            </div>

            <form method="POST" action="{{ route('cash-advances.settle', $cashAdvance) }}">
                @csrf

                <!-- Expense Account -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Expense Account <span class="text-red-500">*</span>
                    </label>
                    <select name="expense_account_code" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                        <option value="">Select expense account</option>
                        @foreach($expenseAccounts as $account)
                            <option value="{{ $account->code }}">
                                {{ $account->code }} - {{ $account->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Expense Amount -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Expense Amount (BDT) <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="number" 
                        name="expense_amount" 
                        id="expense_amount"
                        step="0.01" 
                        min="0"
                        max="{{ $cashAdvance->amount_given }}"
                        required
                        onchange="calculateReturned()"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                    >
                </div>

                <!-- Returned Amount -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Returned Amount (BDT) <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="number" 
                        name="returned_amount" 
                        id="returned_amount"
                        step="0.01" 
                        min="0"
                        max="{{ $cashAdvance->amount_given }}"
                        required
                        onchange="validateTotal()"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                    >
                    <p id="validation_message" class="mt-1 text-sm"></p>
                </div>

                <!-- Settlement Date -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Settlement Date <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="date" 
                        name="settlement_date" 
                        value="{{ date('Y-m-d') }}"
                        required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                    >
                </div>

                <!-- Settlement Notes -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Settlement Notes</label>
                    <textarea 
                        name="settlement_notes" 
                        rows="3"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                    ></textarea>
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-end space-x-3">
                    <button type="button" onclick="document.getElementById('settleModal').classList.add('hidden')" class="px-4 py-2 bg-white border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-lg hover:bg-green-700">
                        Settle Advance
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function calculateReturned() {
    const amountGiven = {{ $cashAdvance->amount_given }};
    const expenseAmount = parseFloat(document.getElementById('expense_amount').value) || 0;
    const returnedAmount = amountGiven - expenseAmount;
    document.getElementById('returned_amount').value = returnedAmount.toFixed(2);
    validateTotal();
}

function validateTotal() {
    const amountGiven = {{ $cashAdvance->amount_given }};
    const expenseAmount = parseFloat(document.getElementById('expense_amount').value) || 0;
    const returnedAmount = parseFloat(document.getElementById('returned_amount').value) || 0;
    const total = expenseAmount + returnedAmount;
    const message = document.getElementById('validation_message');
    
    if (Math.abs(total - amountGiven) < 0.01) {
        message.textContent = '✓ Total matches advance amount';
        message.className = 'mt-1 text-sm text-green-600';
    } else {
        message.textContent = `⚠ Total (${total.toFixed(2)}) must equal ${amountGiven.toFixed(2)}`;
        message.className = 'mt-1 text-sm text-red-600';
    }
}
</script>
@endif

<!-- Reverse Modal -->
@if(!$cashAdvance->settled)
<div id="reverseModal" class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
        <div class="p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-semibold text-gray-900">Reverse Cash Advance</h3>
                <button onclick="document.getElementById('reverseModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- Warning Alert -->
            <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded">
                <p class="text-sm text-red-700">
                    <span class="font-medium">Warning:</span> This will create a reversal transaction. The original transaction will remain in the ledger for audit purposes.
                </p>
            </div>

            <form method="POST" action="{{ route('cash-advances.reverse', $cashAdvance) }}">
                @csrf

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Reason for Reversal <span class="text-red-500">*</span>
                    </label>
                    <textarea 
                        name="reason" 
                        rows="3"
                        required
                        placeholder="Explain why this advance is being reversed..."
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500"
                    ></textarea>
                </div>

                <div class="flex items-center justify-end space-x-3">
                    <button type="button" onclick="document.getElementById('reverseModal').classList.add('hidden')" class="px-4 py-2 bg-white border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700">
                        Reverse Advance
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

@endsection
