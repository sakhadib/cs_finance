@extends('layouts.app')

@section('title', 'Event Budget - ' . $event->name)

@section('content')
<div class="max-w-7xl mx-auto">
    
    <!-- Header -->
    <div class="mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-semibold text-gray-900">Budget: {{ $event->name }}</h3>
                <p class="text-sm text-gray-600 mt-1">
                    @if($event->festival)
                        {{ $event->festival->name }} ({{ $event->festival->year }})
                    @else
                        Standalone Event
                    @endif
                    • Status: <span class="font-medium">{{ ucfirst($event->status) }}</span>
                </p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('budget.export', $event) }}" class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-lg transition">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                    </svg>
                    Export PDF
                </a>
                <a href="{{ route('events.index') }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">
                    ← Back to Events
                </a>
            </div>
        </div>
    </div>

    <!-- Budget Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-blue-100 rounded-lg p-3">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Item Costs</p>
                    <p class="text-xl font-bold text-gray-900">৳ {{ number_format($itemsTotal, 2) }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-purple-100 rounded-lg p-3">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Service Costs</p>
                    <p class="text-xl font-bold text-gray-900">৳ {{ number_format($servicesTotal, 2) }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-indigo-200 p-4">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-indigo-100 rounded-lg p-3">
                    <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Budget</p>
                    <p class="text-xl font-bold text-indigo-600">৳ {{ number_format($grandTotal, 2) }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Budget Items Section -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden mb-6">
        <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
            <div>
                <h4 class="text-md font-semibold text-gray-900">Budget Items</h4>
                <p class="text-xs text-gray-600 mt-1">Physical items with quantities and unit prices</p>
            </div>
            @if(auth()->user()->role()?->name === 'Treasurer')
                <button onclick="openAddItemModal()" class="inline-flex items-center px-3 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Add Item
                </button>
            @endif
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Item</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Category</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Quantity</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Unit Price</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Total</th>
                        @if(auth()->user()->role()?->name === 'Treasurer')
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($budgetItems as $budgetItem)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="text-sm font-medium text-gray-900">{{ $budgetItem->item->name }}</div>
                            <div class="text-xs text-gray-500">{{ $budgetItem->item->unit ?? 'N/A' }}</div>
                        </td>
                        <td class="px-6 py-4">
                            @if($budgetItem->item->category)
                                <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full bg-blue-100 text-blue-700">
                                    {{ $budgetItem->item->category->name }}
                                </span>
                            @else
                                <span class="text-sm text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right text-sm text-gray-900">{{ number_format($budgetItem->quantity, 2) }}</td>
                        <td class="px-6 py-4 text-right text-sm text-gray-900">৳ {{ number_format($budgetItem->estimated_unit_price, 2) }}</td>
                        <td class="px-6 py-4 text-right text-sm font-medium text-gray-900">৳ {{ number_format($budgetItem->quantity * $budgetItem->estimated_unit_price, 2) }}</td>
                        @if(auth()->user()->role()?->name === 'Treasurer')
                            <td class="px-6 py-4 text-right text-sm font-medium">
                                <button onclick='openEditItemModal(@json($budgetItem))' class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</button>
                                <button onclick='openDeleteItemModal(@json($budgetItem))' class="text-red-600 hover:text-red-900">Delete</button>
                            </td>
                        @endif
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-500 text-sm">
                            No budget items added yet
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Budget Services Section -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
            <div>
                <h4 class="text-md font-semibold text-gray-900">Budget Services</h4>
                <p class="text-xs text-gray-600 mt-1">Non-item costs like platform fees, venue booking, prizes</p>
            </div>
            @if(auth()->user()->role()?->name === 'Treasurer')
                <button onclick="openAddServiceModal()" class="inline-flex items-center px-3 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Add Service
                </button>
            @endif
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Category</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Description</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Estimated Cost</th>
                        @if(auth()->user()->role()?->name === 'Treasurer')
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($budgetServices as $budgetService)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full bg-purple-100 text-purple-700">
                                {{ $budgetService->category->name }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $budgetService->description }}</td>
                        <td class="px-6 py-4 text-right text-sm font-medium text-gray-900">৳ {{ number_format($budgetService->estimated_cost, 2) }}</td>
                        @if(auth()->user()->role()?->name === 'Treasurer')
                            <td class="px-6 py-4 text-right text-sm font-medium">
                                <button onclick='openEditServiceModal(@json($budgetService))' class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</button>
                                <button onclick='openDeleteServiceModal(@json($budgetService))' class="text-red-600 hover:text-red-900">Delete</button>
                            </td>
                        @endif
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-12 text-center text-gray-500 text-sm">
                            No budget services added yet
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- Add Item Modal -->
<div id="addItemModal" class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
        <form method="POST" action="{{ route('budget.item.store', $event) }}">
            @csrf
            
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Add Budget Item</h3>
                <button type="button" onclick="closeAddItemModal()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <div class="px-6 py-4 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Item <span class="text-red-500">*</span></label>
                    <select id="add_item_id" name="item_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="">Select Item</option>
                        @foreach($items as $item)
                            <option value="{{ $item->id }}" data-price="{{ $item->estimated_unit_price }}">{{ $item->name }} ({{ $item->unit }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Quantity <span class="text-red-500">*</span></label>
                    <input type="number" name="quantity" step="0.01" min="0.01" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Est. Unit Price (৳) <span class="text-red-500">*</span></label>
                    <input id="add_item_price" type="number" name="estimated_unit_price" step="0.01" min="0" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="Select an item to auto-fill">
                    <p class="mt-1 text-xs text-gray-500">Price from Item Master. You can override if needed.</p>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 px-6 py-4 bg-gray-50 border-t border-gray-200 rounded-b-lg">
                <button type="button" onclick="closeAddItemModal()" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">Cancel</button>
                <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-700">Add Item</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Item Modal -->
<div id="editItemModal" class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
        <form id="editItemForm" method="POST">
            @csrf
            @method('PUT')
            
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Edit Budget Item</h3>
                <button type="button" onclick="closeEditItemModal()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <div class="px-6 py-4 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Item <span class="text-red-500">*</span></label>
                    <select name="item_id" id="edit_item_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        @foreach($items as $item)
                            <option value="{{ $item->id }}">{{ $item->name }} ({{ $item->unit }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Quantity <span class="text-red-500">*</span></label>
                    <input type="number" name="quantity" id="edit_quantity" step="0.01" min="0.01" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Est. Unit Price (৳) <span class="text-red-500">*</span></label>
                    <input type="number" name="estimated_unit_price" id="edit_unit_price" step="0.01" min="0" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 px-6 py-4 bg-gray-50 border-t border-gray-200 rounded-b-lg">
                <button type="button" onclick="closeEditItemModal()" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">Cancel</button>
                <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-700">Update Item</button>
            </div>
        </form>
    </div>
</div>

<!-- Delete Item Modal -->
<div id="deleteItemModal" class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
        <form id="deleteItemForm" method="POST">
            @csrf
            @method('DELETE')
            
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Confirm Deletion</h3>
            </div>

            <div class="px-6 py-4">
                <p class="text-sm text-gray-600">Are you sure you want to delete this budget item?</p>
            </div>

            <div class="flex items-center justify-end gap-3 px-6 py-4 bg-gray-50 border-t border-gray-200 rounded-b-lg">
                <button type="button" onclick="closeDeleteItemModal()" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">Cancel</button>
                <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700">Delete</button>
            </div>
        </form>
    </div>
</div>

<!-- Add Service Modal -->
<div id="addServiceModal" class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
        <form method="POST" action="{{ route('budget.service.store', $event) }}">
            @csrf
            
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Add Budget Service</h3>
                <button type="button" onclick="closeAddServiceModal()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <div class="px-6 py-4 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Category <span class="text-red-500">*</span></label>
                    <select name="category_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="">Select Category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Description <span class="text-red-500">*</span></label>
                    <input type="text" name="description" required maxlength="255" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="e.g., Platform subscription for contest hosting">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Estimated Cost (৳) <span class="text-red-500">*</span></label>
                    <input type="number" name="estimated_cost" step="0.01" min="0" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 px-6 py-4 bg-gray-50 border-t border-gray-200 rounded-b-lg">
                <button type="button" onclick="closeAddServiceModal()" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">Cancel</button>
                <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-700">Add Service</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Service Modal -->
<div id="editServiceModal" class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
        <form id="editServiceForm" method="POST">
            @csrf
            @method('PUT')
            
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Edit Budget Service</h3>
                <button type="button" onclick="closeEditServiceModal()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <div class="px-6 py-4 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Category <span class="text-red-500">*</span></label>
                    <select name="category_id" id="edit_service_category" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Description <span class="text-red-500">*</span></label>
                    <input type="text" name="description" id="edit_service_description" required maxlength="255" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Estimated Cost (৳) <span class="text-red-500">*</span></label>
                    <input type="number" name="estimated_cost" id="edit_service_cost" step="0.01" min="0" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 px-6 py-4 bg-gray-50 border-t border-gray-200 rounded-b-lg">
                <button type="button" onclick="closeEditServiceModal()" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">Cancel</button>
                <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-700">Update Service</button>
            </div>
        </form>
    </div>
</div>

<!-- Delete Service Modal -->
<div id="deleteServiceModal" class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
        <form id="deleteServiceForm" method="POST">
            @csrf
            @method('DELETE')
            
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Confirm Deletion</h3>
            </div>

            <div class="px-6 py-4">
                <p class="text-sm text-gray-600">Are you sure you want to delete this budget service?</p>
            </div>

            <div class="flex items-center justify-end gap-3 px-6 py-4 bg-gray-50 border-t border-gray-200 rounded-b-lg">
                <button type="button" onclick="closeDeleteServiceModal()" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">Cancel</button>
                <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700">Delete</button>
            </div>
        </form>
    </div>
</div>

<script>
// Auto-fill item price when item is selected
document.getElementById('add_item_id').addEventListener('change', function() {
    const selectedOption = this.options[this.selectedIndex];
    const price = selectedOption.getAttribute('data-price');
    const priceInput = document.getElementById('add_item_price');
    
    if (price && price !== 'null' && price !== '0.00') {
        priceInput.value = parseFloat(price).toFixed(2);
    } else {
        priceInput.value = '';
    }
});

// Budget Items
function openAddItemModal() {
    document.getElementById('addItemModal').classList.remove('hidden');
}
function closeAddItemModal() {
    document.getElementById('addItemModal').classList.add('hidden');
    // Reset form
    document.getElementById('add_item_id').value = '';
    document.getElementById('add_item_price').value = '';
}

function openEditItemModal(budgetItem) {
    document.getElementById('edit_item_id').value = budgetItem.item_id;
    document.getElementById('edit_quantity').value = budgetItem.quantity;
    document.getElementById('edit_unit_price').value = budgetItem.estimated_unit_price;
    document.getElementById('editItemForm').action = `/budget/{{ $event->id }}/item/${budgetItem.id}`;
    document.getElementById('editItemModal').classList.remove('hidden');
}
function closeEditItemModal() {
    document.getElementById('editItemModal').classList.add('hidden');
}

function openDeleteItemModal(budgetItem) {
    document.getElementById('deleteItemForm').action = `/budget/{{ $event->id }}/item/${budgetItem.id}`;
    document.getElementById('deleteItemModal').classList.remove('hidden');
}
function closeDeleteItemModal() {
    document.getElementById('deleteItemModal').classList.add('hidden');
}

// Budget Services
function openAddServiceModal() {
    document.getElementById('addServiceModal').classList.remove('hidden');
}
function closeAddServiceModal() {
    document.getElementById('addServiceModal').classList.add('hidden');
}

function openEditServiceModal(budgetService) {
    document.getElementById('edit_service_category').value = budgetService.category_id;
    document.getElementById('edit_service_description').value = budgetService.description;
    document.getElementById('edit_service_cost').value = budgetService.estimated_cost;
    document.getElementById('editServiceForm').action = `/budget/{{ $event->id }}/service/${budgetService.id}`;
    document.getElementById('editServiceModal').classList.remove('hidden');
}
function closeEditServiceModal() {
    document.getElementById('editServiceModal').classList.add('hidden');
}

function openDeleteServiceModal(budgetService) {
    document.getElementById('deleteServiceForm').action = `/budget/{{ $event->id }}/service/${budgetService.id}`;
    document.getElementById('deleteServiceModal').classList.remove('hidden');
}
function closeDeleteServiceModal() {
    document.getElementById('deleteServiceModal').classList.add('hidden');
}

// Close modals on escape
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeAddItemModal();
        closeEditItemModal();
        closeDeleteItemModal();
        closeAddServiceModal();
        closeEditServiceModal();
        closeDeleteServiceModal();
    }
});
</script>
@endsection
