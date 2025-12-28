@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-2xl">
    <div class="mb-6">
        <a href="{{ route('receipts.index') }}" class="text-blue-600 hover:text-blue-800">
            <i class="fas fa-arrow-left mr-2"></i>Back to Receipts
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        <h1 class="text-3xl font-bold mb-6">Upload Receipt</h1>

        <!-- Validation Errors -->
        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('receipts.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- Receipt Number Info -->
            <div class="mb-4 bg-blue-50 border border-blue-200 rounded-lg p-4">
                <div class="flex items-start">
                    <svg class="w-5 h-5 text-blue-600 mr-2 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                    </svg>
                    <div>
                        <p class="text-sm font-medium text-blue-800">Receipt Number will be auto-generated</p>
                        <p class="text-xs text-blue-600 mt-1">Format: RCP-{{ date('Y') }}-XXXX (e.g., RCP-{{ date('Y') }}-0001)</p>
                    </div>
                </div>
            </div>

            <!-- Vendor -->
            <div class="mb-4">
                <label for="vendor" class="block text-sm font-medium text-gray-700 mb-2">
                    Vendor
                </label>
                <input type="text" 
                       id="vendor" 
                       name="vendor" 
                       value="{{ old('vendor') }}"
                       class="w-full border border-gray-300 rounded px-3 py-2 focus:ring-2 focus:ring-blue-500 @error('vendor') border-red-500 @enderror"
                       placeholder="e.g., ABC Suppliers">
                @error('vendor')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Receipt Date -->
            <div class="mb-4">
                <label for="receipt_date" class="block text-sm font-medium text-gray-700 mb-2">
                    Receipt Date <span class="text-red-500">*</span>
                </label>
                <input type="date" 
                       id="receipt_date" 
                       name="receipt_date" 
                       value="{{ old('receipt_date', date('Y-m-d')) }}"
                       required
                       class="w-full border border-gray-300 rounded px-3 py-2 focus:ring-2 focus:ring-blue-500 @error('receipt_date') border-red-500 @enderror">
                @error('receipt_date')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Total Amount -->
            <div class="mb-4">
                <label for="total_amount" class="block text-sm font-medium text-gray-700 mb-2">
                    Total Amount (₹) <span class="text-red-500">*</span>
                </label>
                <input type="number" 
                       id="total_amount" 
                       name="total_amount" 
                       value="{{ old('total_amount') }}"
                       step="0.01"
                       min="0"
                       required
                       class="w-full border border-gray-300 rounded px-3 py-2 focus:ring-2 focus:ring-blue-500 @error('total_amount') border-red-500 @enderror"
                       placeholder="0.00">
                @error('total_amount')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Receipt Image -->
            <div class="mb-6">
                <label for="receipt_image" class="block text-sm font-medium text-gray-700 mb-2">
                    Receipt Image <span class="text-red-500">*</span>
                </label>
                <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center">
                    <input type="file" 
                           id="receipt_image" 
                           name="receipt_image" 
                           accept="image/jpeg,image/jpg,image/png,application/pdf"
                           required
                           class="hidden"
                           onchange="previewImage(this)">
                    
                    <label for="receipt_image" class="cursor-pointer">
                        <div id="preview-container" class="hidden mb-4">
                            <img id="image-preview" src="" alt="Preview" class="max-w-full h-auto mx-auto max-h-64 rounded">
                        </div>
                        
                        <div id="upload-placeholder">
                            <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-2"></i>
                            <p class="text-gray-600">Click to upload receipt image</p>
                            <p class="text-sm text-gray-500 mt-1">Supported: JPEG, PNG, PDF (Max 5MB)</p>
                        </div>
                    </label>
                </div>
                @error('receipt_image')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit Buttons -->
            <div class="flex gap-4">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                    <i class="fas fa-upload mr-2"></i>Upload Receipt
                </button>
                <a href="{{ route('receipts.index') }}" class="bg-gray-500 text-white px-6 py-2 rounded hover:bg-gray-600">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<script>
function previewImage(input) {
    const preview = document.getElementById('image-preview');
    const previewContainer = document.getElementById('preview-container');
    const placeholder = document.getElementById('upload-placeholder');
    
    if (input.files && input.files[0]) {
        const file = input.files[0];
        
        // Check if it's a PDF
        if (file.type === 'application/pdf') {
            preview.src = '';
            previewContainer.classList.add('hidden');
            placeholder.innerHTML = `
                <i class="fas fa-file-pdf text-4xl text-red-500 mb-2"></i>
                <p class="text-gray-600">${file.name}</p>
                <p class="text-sm text-gray-500 mt-1">PDF file selected</p>
            `;
        } else {
            // Show image preview
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                previewContainer.classList.remove('hidden');
                placeholder.classList.add('hidden');
            };
            reader.readAsDataURL(file);
        }
    }
}
</script>
@endsection
