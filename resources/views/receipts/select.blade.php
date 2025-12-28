@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-6">
        <h1 class="text-2xl font-bold mb-2">Select Receipt for Expense</h1>
        <div class="bg-blue-50 border border-blue-200 rounded p-4">
            <p class="text-sm text-gray-700">
                <span class="font-semibold">Event:</span> {{ $expense->event->name }}<br>
                <span class="font-semibold">Category:</span> {{ $expense->category->name ?? 'Miscellaneous' }}<br>
                <span class="font-semibold">Amount:</span> ₹{{ number_format($expense->amount, 2) }}<br>
                <span class="font-semibold">Description:</span> {{ $expense->description ?? 'N/A' }}
            </p>
        </div>
    </div>

    <!-- Search Form -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <form id="searchForm" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label for="search_receipt_number" class="block text-sm font-medium text-gray-700 mb-2">Receipt Number</label>
                <input type="text" 
                       id="search_receipt_number" 
                       name="receipt_number"
                       class="w-full border border-gray-300 rounded px-3 py-2 focus:ring-2 focus:ring-blue-500"
                       placeholder="Search by number">
            </div>

            <div>
                <label for="search_vendor" class="block text-sm font-medium text-gray-700 mb-2">Vendor</label>
                <input type="text" 
                       id="search_vendor" 
                       name="vendor"
                       class="w-full border border-gray-300 rounded px-3 py-2 focus:ring-2 focus:ring-blue-500"
                       placeholder="Search by vendor">
            </div>

            <div class="flex items-end">
                <button type="button" 
                        onclick="searchReceipts()"
                        class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 w-full">
                    <i class="fas fa-search mr-2"></i>Search
                </button>
            </div>
        </form>
    </div>

    <!-- Receipts Grid -->
    <div id="receiptsContainer" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($receipts as $receipt)
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
                <!-- Receipt Image Preview -->
                <div class="bg-gray-100 h-48 flex items-center justify-center">
                    @if($receipt->file_path)
                        @php
                            $extension = pathinfo($receipt->file_path, PATHINFO_EXTENSION);
                            $isPdf = strtolower($extension) === 'pdf';
                        @endphp

                        @if($isPdf)
                            <i class="fas fa-file-pdf text-6xl text-red-500"></i>
                        @else
                            <img src="{{ asset('storage/' . $receipt->file_path) }}" 
                                 alt="Receipt"
                                 class="h-full w-full object-cover">
                        @endif
                    @else
                        <i class="fas fa-receipt text-6xl text-gray-400"></i>
                    @endif
                </div>

                <!-- Receipt Info -->
                <div class="p-4">
                    <h3 class="font-bold text-lg text-blue-600 mb-2">{{ $receipt->receipt_number }}</h3>
                    
                    <div class="text-sm space-y-1 mb-4">
                        <p><span class="font-medium">Vendor:</span> {{ $receipt->vendor ?? 'N/A' }}</p>
                        <p><span class="font-medium">Date:</span> {{ $receipt->receipt_date ? $receipt->receipt_date->format('M d, Y') : 'N/A' }}</p>
                        <p><span class="font-medium">Amount:</span> ₹{{ number_format($receipt->total_amount ?? 0, 2) }}</p>
                    </div>

                    <div class="flex gap-2">
                        <!-- View Receipt -->
                        <a href="{{ route('receipts.show', $receipt) }}" 
                           target="_blank"
                           class="flex-1 bg-gray-500 text-white text-center px-4 py-2 rounded hover:bg-gray-600 text-sm">
                            <i class="fas fa-eye mr-1"></i>View
                        </a>

                        <!-- Attach Receipt -->
                        <form action="{{ route('receipts.attach', $receipt) }}" 
                              method="POST" 
                              class="flex-1"
                              onsubmit="return confirm('Attach this receipt to the expense?')">
                            @csrf
                            <input type="hidden" name="expense_id" value="{{ $expense->id }}">
                            <button type="submit" 
                                    class="w-full bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 text-sm">
                                <i class="fas fa-link mr-1"></i>Attach
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    @if($receipts->count() == 0)
        <div class="bg-white rounded-lg shadow-md p-12 text-center text-gray-500">
            <i class="fas fa-receipt text-6xl mb-4"></i>
            <p class="text-lg mb-2">No receipts available</p>
            <a href="{{ route('receipts.create') }}" class="text-blue-600 hover:underline">
                Upload a receipt first
            </a>
        </div>
    @endif

    <!-- Cancel Button -->
    <div class="mt-6">
        <a href="{{ route('events.expenses', $expense->event) }}" 
           class="bg-gray-500 text-white px-6 py-2 rounded hover:bg-gray-600">
            <i class="fas fa-times mr-2"></i>Cancel
        </a>
    </div>
</div>

<script>
function searchReceipts() {
    const receiptNumber = document.getElementById('search_receipt_number').value;
    const vendor = document.getElementById('search_vendor').value;
    
    const url = new URL(window.location.href);
    if (receiptNumber) url.searchParams.set('receipt_number', receiptNumber);
    if (vendor) url.searchParams.set('vendor', vendor);
    
    window.location.href = url.toString();
}
</script>
@endsection
