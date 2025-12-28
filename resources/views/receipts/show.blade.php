@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-6 flex justify-between items-center">
        <a href="{{ route('receipts.index') }}" class="text-blue-600 hover:text-blue-800">
            <i class="fas fa-arrow-left mr-2"></i>Back to Receipts
        </a>
        
        @if($receipt->expenses->count() == 0)
            <form action="{{ route('receipts.destroy', $receipt) }}" 
                  method="POST" 
                  onsubmit="return confirm('Are you sure you want to delete this receipt?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                    <i class="fas fa-trash mr-2"></i>Delete Receipt
                </button>
            </form>
        @endif
    </div>

    <!-- Success/Error Messages -->
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Receipt Details -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h1 class="text-2xl font-bold mb-4">Receipt Details</h1>
            
            <div class="space-y-3">
                <div class="flex justify-between py-2 border-b">
                    <span class="font-medium text-gray-700">Receipt Number:</span>
                    <span class="text-blue-600 font-semibold">{{ $receipt->receipt_number }}</span>
                </div>

                <div class="flex justify-between py-2 border-b">
                    <span class="font-medium text-gray-700">Vendor:</span>
                    <span>{{ $receipt->vendor ?? 'N/A' }}</span>
                </div>

                <div class="flex justify-between py-2 border-b">
                    <span class="font-medium text-gray-700">Receipt Date:</span>
                    <span>{{ $receipt->receipt_date ? $receipt->receipt_date->format('M d, Y') : 'N/A' }}</span>
                </div>

                <div class="flex justify-between py-2 border-b">
                    <span class="font-medium text-gray-700">Total Amount:</span>
                    <span class="font-semibold text-green-600">₹{{ number_format($receipt->total_amount ?? 0, 2) }}</span>
                </div>

                <div class="flex justify-between py-2 border-b">
                    <span class="font-medium text-gray-700">Uploaded:</span>
                    <span>{{ $receipt->created_at ? $receipt->created_at->format('M d, Y H:i') : 'N/A' }}</span>
                </div>

                <div class="flex justify-between py-2">
                    <span class="font-medium text-gray-700">Status:</span>
                    @if($receipt->expenses->count() > 0)
                        <span class="px-2 py-1 text-xs font-semibold rounded bg-green-100 text-green-800">
                            Attached to {{ $receipt->expenses->count() }} expense(s)
                        </span>
                    @else
                        <span class="px-2 py-1 text-xs font-semibold rounded bg-yellow-100 text-yellow-800">
                            Not Attached
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <!-- Receipt Image -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-bold mb-4">Receipt Image</h2>
            
            @if($receipt->file_path)
                @php
                    $extension = pathinfo($receipt->file_path, PATHINFO_EXTENSION);
                    $isPdf = strtolower($extension) === 'pdf';
                @endphp

                <div class="border rounded-lg overflow-hidden">
                    @if($isPdf)
                        <div class="bg-gray-100 p-8 text-center">
                            <i class="fas fa-file-pdf text-6xl text-red-500 mb-4"></i>
                            <p class="text-gray-600 mb-4">PDF Receipt</p>
                            <a href="{{ asset('storage/' . $receipt->file_path) }}" 
                               target="_blank"
                               class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 inline-block">
                                <i class="fas fa-external-link-alt mr-2"></i>Open PDF
                            </a>
                        </div>
                    @else
                        <img src="{{ asset('storage/' . $receipt->file_path) }}" 
                             alt="Receipt {{ $receipt->receipt_number }}"
                             class="w-full h-auto cursor-pointer"
                             onclick="openImageModal('{{ asset('storage/' . $receipt->file_path) }}')">
                        <div class="bg-gray-50 p-2 text-center">
                            <a href="{{ asset('storage/' . $receipt->file_path) }}" 
                               target="_blank"
                               class="text-blue-600 hover:text-blue-800 text-sm">
                                <i class="fas fa-expand mr-1"></i>View Full Size
                            </a>
                        </div>
                    @endif
                </div>
            @else
                <div class="border rounded-lg p-8 text-center text-gray-500">
                    <i class="fas fa-image text-4xl mb-2"></i>
                    <p>No image available</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Linked Expenses -->
    @if($receipt->expenses->count() > 0)
        <div class="bg-white rounded-lg shadow-md p-6 mt-6">
            <h2 class="text-xl font-bold mb-4">Linked Expenses</h2>
            
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Event</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Category</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Description</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Amount</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($receipt->expenses as $expense)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <a href="{{ route('events.expenses', $expense->event) }}" class="text-blue-600 hover:underline">
                                    {{ $expense->event->name }}
                                </a>
                            </td>
                            <td class="px-6 py-4">
                                {{ $expense->category->name ?? 'Miscellaneous' }}
                            </td>
                            <td class="px-6 py-4">
                                {{ $expense->description ?? 'N/A' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                ₹{{ number_format($expense->amount, 2) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                {{ $expense->expense_date ? $expense->expense_date->format('M d, Y') : 'N/A' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

<!-- Image Modal -->
<div id="imageModal" class="hidden fixed inset-0 bg-black bg-opacity-75 z-50 flex items-center justify-center p-4" onclick="closeImageModal()">
    <div class="relative max-w-7xl max-h-full">
        <button onclick="closeImageModal()" class="absolute top-4 right-4 text-white text-3xl hover:text-gray-300">
            <i class="fas fa-times"></i>
        </button>
        <img id="modalImage" src="" alt="Receipt" class="max-w-full max-h-screen object-contain">
    </div>
</div>

<script>
function openImageModal(imageSrc) {
    document.getElementById('modalImage').src = imageSrc;
    document.getElementById('imageModal').classList.remove('hidden');
}

function closeImageModal() {
    document.getElementById('imageModal').classList.add('hidden');
}
</script>
@endsection
