@extends('layouts.app')

@section('title', 'Record Expense')
@section('page-title', 'Record Expense')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h3 class="text-lg font-semibold text-gray-900">Record New Expense</h3>
            <p class="text-sm text-gray-600 mt-1">Track expenses paid via cash or settled from cash advances</p>
        </div>
        <a href="{{ route('expenses.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 text-sm font-medium rounded-lg transition">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Back to Register
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow p-6">
                
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                    <div class="flex">
                        <svg class="w-5 h-5 text-blue-600 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div class="text-sm text-blue-700">
                            <strong>Note:</strong> Expenses can be paid via <strong>Cash</strong> (direct payment) or <strong>Advance</strong> (settling from cash advance).
                        </div>
                    </div>
                </div>

                <form action="{{ route('expenses.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <div>
                        <label for="event_id" class="block text-sm font-medium text-gray-700 mb-2">
                            Event <span class="text-red-500">*</span>
                        </label>
                        <select name="event_id" id="event_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('event_id') border-red-500 @enderror">
                            <option value="">Select Event</option>
                            @foreach($events as $event)
                                <option value="{{ $event->id }}" {{ old('event_id') == $event->id ? 'selected' : '' }}>
                                    {{ $event->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('event_id')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                        <p class="text-xs text-gray-500 mt-1">All expenses must be linked to an event</p>
                    </div>

                    <!-- Budget Item or Service Selection -->
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                        <h5 class="text-sm font-semibold text-gray-900 mb-3">Budget Tracking (Optional)</h5>
                        <p class="text-xs text-gray-600 mb-4">Link this expense to a budgeted item or service to track variance</p>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="budget_item_id" class="block text-sm font-medium text-gray-700 mb-2">
                                    Budgeted Item
                                </label>
                                <select name="budget_item_id" id="budget_item_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('budget_item_id') border-red-500 @enderror">
                                    <option value="">Not for budgeted item</option>
                                </select>
                                @error('budget_item_id')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                                <p class="text-xs text-gray-500 mt-1">Select event first to load budget items</p>
                            </div>

                            <div>
                                <label for="budget_service_id" class="block text-sm font-medium text-gray-700 mb-2">
                                    Budgeted Service
                                </label>
                                <select name="budget_service_id" id="budget_service_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('budget_service_id') border-red-500 @enderror">
                                    <option value="">Not for budgeted service</option>
                                </select>
                                @error('budget_service_id')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                                <p class="text-xs text-gray-500 mt-1">Select event first to load budget services</p>
                            </div>
                        </div>

                        <!-- Item-specific fields -->
                        <div id="item-fields" class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4 hidden">
                            <div>
                                <label for="actual_quantity" class="block text-sm font-medium text-gray-700 mb-2">
                                    Actual Quantity
                                </label>
                                <input type="number" name="actual_quantity" id="actual_quantity" step="0.01" min="0"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('actual_quantity') border-red-500 @enderror"
                                       value="{{ old('actual_quantity') }}">
                                @error('actual_quantity')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="actual_unit_price" class="block text-sm font-medium text-gray-700 mb-2">
                                    Actual Unit Price (৳)
                                </label>
                                <input type="number" name="actual_unit_price" id="actual_unit_price" step="0.01" min="0"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('actual_unit_price') border-red-500 @enderror"
                                       value="{{ old('actual_unit_price') }}">
                                @error('actual_unit_price')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div>
                        <label for="category_id" class="block text-sm font-medium text-gray-700 mb-2">
                            Category
                        </label>
                        <select name="category_id" id="category_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('category_id') border-red-500 @enderror">
                            <option value="">General Expense</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                            Description
                        </label>
                        <textarea name="description" id="description" rows="3" 
                                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('description') border-red-500 @enderror"
                                  placeholder="Brief description of the expense">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="amount" class="block text-sm font-medium text-gray-700 mb-2">
                                Amount (৳) <span class="text-red-500">*</span>
                            </label>
                            <input type="number" name="amount" id="amount" step="0.01" min="0.01" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('amount') border-red-500 @enderror"
                                   value="{{ old('amount') }}">
                            @error('amount')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="expense_date" class="block text-sm font-medium text-gray-700 mb-2">
                                Expense Date <span class="text-red-500">*</span>
                            </label>
                            <input type="date" name="expense_date" id="expense_date" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('expense_date') border-red-500 @enderror"
                                   value="{{ old('expense_date', date('Y-m-d')) }}">
                            @error('expense_date')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="payment_method" class="block text-sm font-medium text-gray-700 mb-2">
                            Payment Method <span class="text-red-500">*</span>
                        </label>
                        <select name="payment_method" id="payment_method" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('payment_method') border-red-500 @enderror">
                            <option value="">Select Payment Method</option>
                            <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>Cash Payment</option>
                            <option value="advance" {{ old('payment_method') == 'advance' ? 'selected' : '' }}>Settle from Cash Advance</option>
                        </select>
                        @error('payment_method')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                        <p class="text-xs text-gray-500 mt-1">
                            <strong>Cash:</strong> Direct payment from cash account.<br>
                            <strong>Advance:</strong> Settle this expense against a previously issued cash advance.
                        </p>
                    </div>

                    <div class="flex space-x-3 pt-4">
                        <button type="submit" class="flex-1 inline-flex justify-center items-center px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path>
                            </svg>
                            Record Expense
                        </button>
                        <a href="{{ route('expenses.index') }}" class="inline-flex justify-center items-center px-6 py-3 bg-gray-200 hover:bg-gray-300 text-gray-700 text-sm font-medium rounded-lg transition">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <div class="lg:col-span-1">
            <div class="bg-gradient-to-br from-indigo-50 to-blue-50 rounded-lg shadow p-6">
                <h4 class="text-sm font-semibold text-gray-900 mb-4">Accounting Flow</h4>
                
                <div class="space-y-4">
                    <div>
                        <h5 class="text-xs font-semibold text-gray-700 mb-1">Cash Payment (Flow A)</h5>
                        <div class="text-xs text-gray-600 space-y-1">
                            <div class="flex items-center">
                                <span class="text-red-600 font-medium mr-2">Dr:</span>
                                <span>Expense Account (50XX)</span>
                            </div>
                            <div class="flex items-center">
                                <span class="text-green-600 font-medium mr-2">Cr:</span>
                                <span>Cash (1000)</span>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h5 class="text-xs font-semibold text-gray-700 mb-1">Advance Settlement (Flow B)</h5>
                        <div class="text-xs text-gray-600 space-y-1">
                            <div class="flex items-center">
                                <span class="text-red-600 font-medium mr-2">Dr:</span>
                                <span>Expense Account (50XX)</span>
                            </div>
                            <div class="flex items-center">
                                <span class="text-green-600 font-medium mr-2">Cr:</span>
                                <span>Advance to Members (1100)</span>
                            </div>
                        </div>
                    </div>
                </div>

                <hr class="my-4 border-gray-300">

                <h4 class="text-sm font-semibold text-gray-900 mb-2">Important Notes</h4>
                <ul class="text-xs text-gray-600 space-y-2 list-disc list-inside">
                    <li>All expenses must be linked to an event</li>
                    <li>Posted expenses are <strong>IMMUTABLE</strong></li>
                    <li>Use "Correct" function to fix mistakes</li>
                    <li>Advance settlements reduce advance balance</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
// Show/hide item fields based on budget item selection
document.getElementById('budget_item_id').addEventListener('change', function() {
    const itemFields = document.getElementById('item-fields');
    const budgetServiceSelect = document.getElementById('budget_service_id');
    
    if (this.value) {
        itemFields.classList.remove('hidden');
        budgetServiceSelect.value = ''; // Clear service selection
        
        // Pre-fill with budget values
        const selectedOption = this.options[this.selectedIndex];
        document.getElementById('actual_quantity').value = selectedOption.dataset.quantity || '';
        document.getElementById('actual_unit_price').value = selectedOption.dataset.unitPrice || '';
        calculateAmount();
    } else {
        itemFields.classList.add('hidden');
        document.getElementById('actual_quantity').value = '';
        document.getElementById('actual_unit_price').value = '';
    }
});

// Clear item selection when service is selected
document.getElementById('budget_service_id').addEventListener('change', function() {
    if (this.value) {
        document.getElementById('budget_item_id').value = '';
        document.getElementById('item-fields').classList.add('hidden');
    }
});

// Auto-calculate amount when quantity or unit price changes
function calculateAmount() {
    const quantity = parseFloat(document.getElementById('actual_quantity').value) || 0;
    const unitPrice = parseFloat(document.getElementById('actual_unit_price').value) || 0;
    if (quantity > 0 && unitPrice > 0) {
        document.getElementById('amount').value = (quantity * unitPrice).toFixed(2);
    }
}

document.getElementById('actual_quantity').addEventListener('input', calculateAmount);
document.getElementById('actual_unit_price').addEventListener('input', calculateAmount);

// Event selection changes - fetch budget items/services via AJAX
document.getElementById('event_id').addEventListener('change', function() {
    const eventId = this.value;
    const budgetItemSelect = document.getElementById('budget_item_id');
    const budgetServiceSelect = document.getElementById('budget_service_id');
    
    // Clear existing options except first
    budgetItemSelect.innerHTML = '<option value="">Not for budgeted item</option>';
    budgetServiceSelect.innerHTML = '<option value="">Not for budgeted service</option>';
    
    if (!eventId) return;
    
    console.log('Fetching budget data for event:', eventId);
    
    // Fetch budget items and services
    fetch(`/api/events/${eventId}/budget`)
        .then(response => {
            console.log('Response status:', response.status);
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            console.log('Budget data received:', data);
            
            // Populate budget items
            if (data.items && data.items.length > 0) {
                data.items.forEach(item => {
                    const option = document.createElement('option');
                    option.value = item.id;
                    option.textContent = `${item.item_name} (Budget: ${item.quantity} × ৳${parseFloat(item.estimated_unit_price).toFixed(2)})`;
                    option.dataset.quantity = item.quantity;
                    option.dataset.unitPrice = item.estimated_unit_price;
                    budgetItemSelect.appendChild(option);
                });
                console.log(`Added ${data.items.length} budget items`);
            } else {
                console.log('No budget items found for this event');
            }
            
            // Populate budget services
            if (data.services && data.services.length > 0) {
                data.services.forEach(service => {
                    const option = document.createElement('option');
                    option.value = service.id;
                    option.textContent = `${service.category_name}: ${service.description} (Budget: ৳${parseFloat(service.estimated_cost).toFixed(2)})`;
                    budgetServiceSelect.appendChild(option);
                });
                console.log(`Added ${data.services.length} budget services`);
            } else {
                console.log('No budget services found for this event');
            }
        })
        .catch(error => {
            console.error('Error fetching budget data:', error);
            alert('Failed to load budget data. Check console for details.');
        });
});
</script>

@endsection
