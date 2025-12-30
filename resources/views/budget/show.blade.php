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

    <!-- Person Types Management Section -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden mb-6">
        <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
            <div>
                <h4 class="text-md font-semibold text-gray-900">Event Person Types</h4>
                <p class="text-xs text-gray-600 mt-1">Define different person categories and their estimated counts</p>
            </div>
            @if(auth()->user()->role()?->name === 'Treasurer')
                <button onclick="openAddPersonTypeModal()" class="inline-flex items-center px-3 py-2 bg-green-600 text-white text-sm font-medium rounded-lg hover:bg-green-700">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Add Person Type
                </button>
            @endif
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Person Type</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Min Count</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Max Count</th>
                        @if(auth()->user()->role()?->name === 'Treasurer')
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($personTypes as $personType)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <span class="text-sm font-medium text-gray-900">{{ $personType->name }}</span>
                        </td>
                        <td class="px-6 py-4 text-right text-sm text-gray-900">{{ number_format($personType->min_count) }}</td>
                        <td class="px-6 py-4 text-right text-sm text-gray-900">{{ number_format($personType->max_count) }}</td>
                        @if(auth()->user()->role()?->name === 'Treasurer')
                            <td class="px-6 py-4 text-right text-sm font-medium">
                                <button onclick='openEditPersonTypeModal(@json($personType))' class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</button>
                                <button onclick='openDeletePersonTypeModal(@json($personType))' class="text-red-600 hover:text-red-900">Delete</button>
                            </td>
                        @endif
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-gray-500 text-sm">
                            <svg class="mx-auto h-12 w-12 text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                            <p class="font-medium">No person types defined yet</p>
                            <p class="text-xs mt-1">Add person types like Participants, Judges, Volunteers, etc.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Budget Income Section -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden mb-6">
        <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
            <div>
                <h4 class="text-md font-semibold text-gray-900">Expected Income</h4>
                <p class="text-xs text-gray-600 mt-1">Plan for various income sources for this event</p>
            </div>
            @if(auth()->user()->role()?->name === 'Treasurer')
                <button onclick="openAddIncomeModal()" class="inline-flex items-center px-3 py-2 bg-green-600 text-white text-sm font-medium rounded-lg hover:bg-green-700">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Add Income
                </button>
            @endif
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Source</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Description</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Expected Amount</th>
                        @if(auth()->user()->role()?->name === 'Treasurer')
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($budgetIncomes as $budgetIncome)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full 
                                @if($budgetIncome->source === 'university') bg-blue-100 text-blue-700
                                @elseif($budgetIncome->source === 'sponsor') bg-green-100 text-green-700
                                @elseif($budgetIncome->source === 'registration') bg-purple-100 text-purple-700
                                @else bg-gray-100 text-gray-700
                                @endif">
                                {{ $budgetIncome->source_name }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $budgetIncome->description ?? '-' }}</td>
                        <td class="px-6 py-4 text-right text-sm font-medium text-green-600">৳{{ number_format($budgetIncome->expected_amount, 2) }}</td>
                        @if(auth()->user()->role()?->name === 'Treasurer')
                            <td class="px-6 py-4 text-right text-sm font-medium">
                                <button onclick='openEditIncomeModal(@json($budgetIncome))' class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</button>
                                <button onclick='openDeleteIncomeModal(@json($budgetIncome))' class="text-red-600 hover:text-red-900">Delete</button>
                            </td>
                        @endif
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-gray-500 text-sm">
                            <svg class="mx-auto h-12 w-12 text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <p class="font-medium">No expected income sources added yet</p>
                            <p class="text-xs mt-1">Add income sources like University Grant, Sponsorship, etc.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Income Total -->
        @if($budgetIncomes->count() > 0)
        <div class="px-6 py-4 bg-green-50 border-t border-green-200">
            <div class="flex justify-between items-center">
                <span class="text-sm font-semibold text-gray-700">Total Expected Income:</span>
                <span class="text-lg font-bold text-green-600">৳{{ number_format($expectedIncomeTotal, 2) }}</span>
            </div>
        </div>
        @endif
    </div>

    <!-- Budget Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-6 gap-4 mb-6">
        <div class="bg-white rounded-lg shadow-sm border border-blue-200 p-4">
            <div class="text-center">
                <p class="text-xs font-medium text-gray-600 mb-1">Min Items</p>
                <p class="text-lg font-bold text-blue-600">৳{{ number_format($minItemsTotal, 2) }}</p>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-sm border border-blue-200 p-4">
            <div class="text-center">
                <p class="text-xs font-medium text-gray-600 mb-1">Max Items</p>
                <p class="text-lg font-bold text-blue-600">৳{{ number_format($maxItemsTotal, 2) }}</p>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-purple-200 p-4">
            <div class="text-center">
                <p class="text-xs font-medium text-gray-600 mb-1">Min Services</p>
                <p class="text-lg font-bold text-purple-600">৳{{ number_format($minServicesTotal, 2) }}</p>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-sm border border-purple-200 p-4">
            <div class="text-center">
                <p class="text-xs font-medium text-gray-600 mb-1">Max Services</p>
                <p class="text-lg font-bold text-purple-600">৳{{ number_format($maxServicesTotal, 2) }}</p>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-indigo-300 p-4">
            <div class="text-center">
                <p class="text-xs font-medium text-gray-600 mb-1">Min Total</p>
                <p class="text-lg font-bold text-indigo-600">৳{{ number_format($minGrandTotal, 2) }}</p>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-sm border border-indigo-300 p-4">
            <div class="text-center">
                <p class="text-xs font-medium text-gray-600 mb-1">Max Total</p>
                <p class="text-lg font-bold text-indigo-600">৳{{ number_format($maxGrandTotal, 2) }}</p>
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
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Person Mapping</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Unit Price</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Min Total</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Max Total</th>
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
                        <td class="px-6 py-4">
                            @if($budgetItem->personMappings->count() > 0)
                                <div class="text-xs space-y-1">
                                    @foreach($budgetItem->personMappings as $mapping)
                                        <div class="text-gray-700">
                                            <span class="font-medium">{{ $mapping->personType->name }}</span>: 
                                            {{ number_format($mapping->quantity_per_person, 2) }}/person
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <span class="text-xs text-gray-500">Fixed: {{ number_format($budgetItem->quantity, 2) }} units</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right text-sm text-gray-900">৳{{ number_format($budgetItem->estimated_unit_price, 2) }}</td>
                        <td class="px-6 py-4 text-right text-sm font-medium text-blue-600">৳{{ number_format($budgetItem->min_total, 2) }}</td>
                        <td class="px-6 py-4 text-right text-sm font-medium text-green-600">৳{{ number_format($budgetItem->max_total, 2) }}</td>
                        @if(auth()->user()->role()?->name === 'Treasurer')
                            <td class="px-6 py-4 text-right text-sm font-medium">
                                <button onclick='openEditItemModal(@json($budgetItem))' class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</button>
                                <button onclick='openDeleteItemModal(@json($budgetItem))' class="text-red-600 hover:text-red-900">Delete</button>
                            </td>
                        @endif
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-gray-500 text-sm">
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
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Person Mapping</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Min Cost</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Max Cost</th>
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
                        <td class="px-6 py-4">
                            @if($budgetService->personMappings->count() > 0)
                                <div class="text-xs space-y-1">
                                    @foreach($budgetService->personMappings as $mapping)
                                        <div class="text-gray-700">
                                            <span class="font-medium">{{ $mapping->personType->name }}</span>: 
                                            ৳{{ number_format($mapping->cost_per_person, 2) }}/person
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <span class="text-xs text-gray-500">Fixed Cost</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right text-sm font-medium text-blue-600">৳{{ number_format($budgetService->min_cost, 2) }}</td>
                        <td class="px-6 py-4 text-right text-sm font-medium text-green-600">৳{{ number_format($budgetService->max_cost, 2) }}</td>
                        @if(auth()->user()->role()?->name === 'Treasurer')
                            <td class="px-6 py-4 text-right text-sm font-medium">
                                <button onclick='openEditServiceModal(@json($budgetService))' class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</button>
                                <button onclick='openDeleteServiceModal(@json($budgetService))' class="text-red-600 hover:text-red-900">Delete</button>
                            </td>
                        @endif
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-500 text-sm">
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
    <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
        <form method="POST" action="{{ route('budget.item.store', $event) }}" onsubmit="return prepareItemForm('add')">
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
                    <label class="block text-sm font-medium text-gray-700 mb-1">Est. Unit Price (৳) <span class="text-red-500">*</span></label>
                    <input id="add_item_price" type="number" name="estimated_unit_price" step="0.01" min="0" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="Select an item to auto-fill">
                    <p class="mt-1 text-xs text-gray-500">Price from Item Master. You can override if needed.</p>
                </div>

                <!-- Budget Type Selection -->
                <div class="border-t border-gray-200 pt-4">
                    <label class="block text-sm font-medium text-gray-700 mb-3">Budget Type</label>
                    <div class="space-y-2">
                        <label class="flex items-center">
                            <input type="radio" name="budget_type" value="fixed" checked onclick="toggleItemBudgetType('add', 'fixed')" class="mr-2">
                            <span class="text-sm">Fixed Quantity</span>
                        </label>
                        <label class="flex items-center">
                            <input type="radio" name="budget_type" value="person" onclick="toggleItemBudgetType('add', 'person')" class="mr-2">
                            <span class="text-sm">Person-Based (varies by person count)</span>
                        </label>
                    </div>
                </div>

                <!-- Fixed Quantity Section -->
                <div id="add_fixed_section">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Quantity <span class="text-red-500">*</span></label>
                    <input type="number" id="add_quantity_fixed" name="quantity" step="0.01" min="0" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <!-- Person-Based Section -->
                <div id="add_person_section" class="hidden">
                    @if($personTypes->count() > 0)
                        <label class="block text-sm font-medium text-gray-700 mb-2">Select Person Types & Quantity Per Person</label>
                        <div class="space-y-3 bg-gray-50 p-4 rounded-lg max-h-60 overflow-y-auto">
                            @foreach($personTypes as $personType)
                                <div class="flex items-center gap-3">
                                    <input type="checkbox" id="add_person_{{ $personType->id }}" class="add-person-checkbox" data-person-id="{{ $personType->id }}">
                                    <label for="add_person_{{ $personType->id }}" class="flex-1 text-sm font-medium text-gray-700">
                                        {{ $personType->name }}
                                        <span class="text-xs text-gray-500">({{ $personType->min_count }}-{{ $personType->max_count }})</span>
                                    </label>
                                    <input type="number" id="add_qty_{{ $personType->id }}" step="0.01" min="0.01" placeholder="Qty/person" class="w-24 px-2 py-1 text-sm border border-gray-300 rounded" disabled>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3">
                            <p class="text-sm text-yellow-800">⚠️ No person types defined yet. Please add person types first.</p>
                        </div>
                    @endif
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
    <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
        <form method="POST" action="{{ route('budget.service.store', $event) }}" onsubmit="return prepareServiceForm('add')">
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

                <!-- Budget Type Selection -->
                <div class="border-t border-gray-200 pt-4">
                    <label class="block text-sm font-medium text-gray-700 mb-3">Budget Type</label>
                    <div class="space-y-2">
                        <label class="flex items-center">
                            <input type="radio" name="budget_type" value="fixed" checked onclick="toggleServiceBudgetType('add', 'fixed')" class="mr-2">
                            <span class="text-sm">Fixed Cost</span>
                        </label>
                        <label class="flex items-center">
                            <input type="radio" name="budget_type" value="person" onclick="toggleServiceBudgetType('add', 'person')" class="mr-2">
                            <span class="text-sm">Person-Based (varies by person count)</span>
                        </label>
                    </div>
                </div>

                <!-- Fixed Cost Section -->
                <div id="add_service_fixed_section">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Estimated Cost (৳) <span class="text-red-500">*</span></label>
                    <input type="number" id="add_service_cost_fixed" name="estimated_cost" step="0.01" min="0" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <!-- Person-Based Section -->
                <div id="add_service_person_section" class="hidden">
                    @if($personTypes->count() > 0)
                        <label class="block text-sm font-medium text-gray-700 mb-2">Select Person Types & Cost Per Person</label>
                        <div class="space-y-3 bg-gray-50 p-4 rounded-lg max-h-60 overflow-y-auto">
                            @foreach($personTypes as $personType)
                                <div class="flex items-center gap-3">
                                    <input type="checkbox" id="add_service_person_{{ $personType->id }}" class="add-service-person-checkbox" data-person-id="{{ $personType->id }}">
                                    <label for="add_service_person_{{ $personType->id }}" class="flex-1 text-sm font-medium text-gray-700">
                                        {{ $personType->name }}
                                        <span class="text-xs text-gray-500">({{ $personType->min_count }}-{{ $personType->max_count }})</span>
                                    </label>
                                    <input type="number" id="add_service_cost_{{ $personType->id }}" step="0.01" min="0.01" placeholder="৳/person" class="w-28 px-2 py-1 text-sm border border-gray-300 rounded" disabled>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3">
                            <p class="text-sm text-yellow-800">⚠️ No person types defined yet. Please add person types first.</p>
                        </div>
                    @endif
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

<!-- Add Budget Income Modal -->
<div id="addIncomeModal" class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
        <form method="POST" action="{{ route('budget.income.store', $event) }}">
            @csrf
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Add Expected Income</h3>
                <button type="button" onclick="closeAddIncomeModal()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <div class="px-6 py-4 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Income Source <span class="text-red-500">*</span></label>
                    <select name="source" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="">Select source</option>
                        <option value="university">University Grant</option>
                        <option value="sponsor">Sponsorship</option>
                        <option value="registration">Event Registration</option>
                        <option value="other">Other Income</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Expected Amount <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <span class="absolute left-3 top-2 text-gray-500">৳</span>
                        <input type="number" name="expected_amount" required min="0" step="0.01" class="w-full pl-8 pr-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="0.00">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Description (Optional)</label>
                    <textarea name="description" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="Additional details..."></textarea>
                </div>
            </div>
            <div class="flex items-center justify-end gap-3 px-6 py-4 bg-gray-50 border-t border-gray-200 rounded-b-lg">
                <button type="button" onclick="closeAddIncomeModal()" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">Cancel</button>
                <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-green-600 rounded-lg hover:bg-green-700">Add Income</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Budget Income Modal -->
<div id="editIncomeModal" class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
        <form id="editIncomeForm" method="POST">
            @csrf
            @method('PUT')
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Edit Expected Income</h3>
                <button type="button" onclick="closeEditIncomeModal()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <div class="px-6 py-4 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Income Source <span class="text-red-500">*</span></label>
                    <select name="source" id="edit_income_source" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="university">University Grant</option>
                        <option value="sponsor">Sponsorship</option>
                        <option value="registration">Event Registration</option>
                        <option value="other">Other Income</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Expected Amount <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <span class="absolute left-3 top-2 text-gray-500">৳</span>
                        <input type="number" name="expected_amount" id="edit_income_amount" required min="0" step="0.01" class="w-full pl-8 pr-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Description (Optional)</label>
                    <textarea name="description" id="edit_income_description" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"></textarea>
                </div>
            </div>
            <div class="flex items-center justify-end gap-3 px-6 py-4 bg-gray-50 border-t border-gray-200 rounded-b-lg">
                <button type="button" onclick="closeEditIncomeModal()" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">Cancel</button>
                <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-700">Update Income</button>
            </div>
        </form>
    </div>
</div>

<!-- Delete Budget Income Modal -->
<div id="deleteIncomeModal" class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
        <form id="deleteIncomeForm" method="POST">
            @csrf
            @method('DELETE')
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Confirm Deletion</h3>
            </div>
            <div class="px-6 py-4">
                <p class="text-sm text-gray-600">Are you sure you want to delete this expected income?</p>
            </div>
            <div class="flex items-center justify-end gap-3 px-6 py-4 bg-gray-50 border-t border-gray-200 rounded-b-lg">
                <button type="button" onclick="closeDeleteIncomeModal()" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">Cancel</button>
                <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700">Delete</button>
            </div>
        </form>
    </div>
</div>

<!-- Add Person Type Modal -->
<div id="addPersonTypeModal" class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
        <form method="POST" action="{{ route('person-types.store', $event) }}">
            @csrf
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Add Person Type</h3>
                <button type="button" onclick="closeAddPersonTypeModal()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <div class="px-6 py-4 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Person Type Name <span class="text-red-500">*</span></label>
                    <input type="text" name="name" required maxlength="100" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="e.g., Participant, Judge, Volunteer">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Minimum Count <span class="text-red-500">*</span></label>
                    <input type="number" name="min_count" required min="0" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Maximum Count <span class="text-red-500">*</span></label>
                    <input type="number" name="max_count" required min="0" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>
            <div class="flex items-center justify-end gap-3 px-6 py-4 bg-gray-50 border-t border-gray-200 rounded-b-lg">
                <button type="button" onclick="closeAddPersonTypeModal()" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">Cancel</button>
                <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-green-600 rounded-lg hover:bg-green-700">Add Person Type</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Person Type Modal -->
<div id="editPersonTypeModal" class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
        <form id="editPersonTypeForm" method="POST">
            @csrf
            @method('PUT')
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Edit Person Type</h3>
                <button type="button" onclick="closeEditPersonTypeModal()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <div class="px-6 py-4 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Person Type Name <span class="text-red-500">*</span></label>
                    <input type="text" name="name" id="edit_person_type_name" required maxlength="100" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Minimum Count <span class="text-red-500">*</span></label>
                    <input type="number" name="min_count" id="edit_person_type_min" required min="0" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Maximum Count <span class="text-red-500">*</span></label>
                    <input type="number" name="max_count" id="edit_person_type_max" required min="0" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>
            <div class="flex items-center justify-end gap-3 px-6 py-4 bg-gray-50 border-t border-gray-200 rounded-b-lg">
                <button type="button" onclick="closeEditPersonTypeModal()" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">Cancel</button>
                <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-700">Update Person Type</button>
            </div>
        </form>
    </div>
</div>

<!-- Delete Person Type Modal -->
<div id="deletePersonTypeModal" class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
        <form id="deletePersonTypeForm" method="POST">
            @csrf
            @method('DELETE')
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Confirm Deletion</h3>
            </div>
            <div class="px-6 py-4">
                <p class="text-sm text-gray-600">Are you sure you want to delete this person type? This will remove all associated budget mappings.</p>
            </div>
            <div class="flex items-center justify-end gap-3 px-6 py-4 bg-gray-50 border-t border-gray-200 rounded-b-lg">
                <button type="button" onclick="closeDeletePersonTypeModal()" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">Cancel</button>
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

// Toggle between fixed and person-based for items
function toggleItemBudgetType(modal, type) {
    const fixedSection = document.getElementById(modal + '_fixed_section');
    const personSection = document.getElementById(modal + '_person_section');
    const fixedInput = document.getElementById(modal + '_quantity_fixed');
    
    if (type === 'fixed') {
        fixedSection.classList.remove('hidden');
        personSection.classList.add('hidden');
        fixedInput.required = true;
        
        // Disable all person checkboxes and inputs
        document.querySelectorAll('.' + modal + '-person-checkbox').forEach(cb => {
            cb.checked = false;
            const personId = cb.dataset.personId;
            const qtyInput = document.getElementById(modal + '_qty_' + personId);
            if (qtyInput) {
                qtyInput.disabled = true;
                qtyInput.value = '';
            }
        });
    } else {
        fixedSection.classList.add('hidden');
        personSection.classList.remove('hidden');
        fixedInput.required = false;
        fixedInput.value = '';
    }
}

// Toggle between fixed and person-based for services
function toggleServiceBudgetType(modal, type) {
    const fixedSection = document.getElementById(modal + '_service_fixed_section');
    const personSection = document.getElementById(modal + '_service_person_section');
    const fixedInput = document.getElementById(modal + '_service_cost_fixed');
    
    if (type === 'fixed') {
        fixedSection.classList.remove('hidden');
        personSection.classList.add('hidden');
        fixedInput.required = true;
        
        // Disable all person checkboxes and inputs
        document.querySelectorAll('.' + modal + '-service-person-checkbox').forEach(cb => {
            cb.checked = false;
            const personId = cb.dataset.personId;
            const costInput = document.getElementById(modal + '_service_cost_' + personId);
            if (costInput) {
                costInput.disabled = true;
                costInput.value = '';
            }
        });
    } else {
        fixedSection.classList.add('hidden');
        personSection.classList.remove('hidden');
        fixedInput.required = false;
        fixedInput.value = '';
    }
}

// Enable/disable quantity input when checkbox is toggled (items)
document.querySelectorAll('.add-person-checkbox').forEach(checkbox => {
    checkbox.addEventListener('change', function() {
        const personId = this.dataset.personId;
        const qtyInput = document.getElementById('add_qty_' + personId);
        if (qtyInput) {
            qtyInput.disabled = !this.checked;
            if (!this.checked) {
                qtyInput.value = '';
            }
        }
    });
});

// Enable/disable cost input when checkbox is toggled (services)
document.querySelectorAll('.add-service-person-checkbox').forEach(checkbox => {
    checkbox.addEventListener('change', function() {
        const personId = this.dataset.personId;
        const costInput = document.getElementById('add_service_cost_' + personId);
        if (costInput) {
            costInput.disabled = !this.checked;
            if (!this.checked) {
                costInput.value = '';
            }
        }
    });
});

// Prepare item form data before submission
function prepareItemForm(modal) {
    const form = document.querySelector('#' + modal + 'ItemModal form');
    const budgetType = form.querySelector('input[name="budget_type"]:checked').value;
    
    if (budgetType === 'person') {
        // Remove existing person_mappings inputs
        form.querySelectorAll('input[name^="person_mappings"]').forEach(input => input.remove());
        
        // Collect checked person types and their quantities
        let mappingIndex = 0;
        document.querySelectorAll('.' + modal + '-person-checkbox:checked').forEach(checkbox => {
            const personId = checkbox.dataset.personId;
            const qtyInput = document.getElementById(modal + '_qty_' + personId);
            
            if (qtyInput && qtyInput.value) {
                // Create hidden inputs for person_mappings array
                const personTypeInput = document.createElement('input');
                personTypeInput.type = 'hidden';
                personTypeInput.name = `person_mappings[${mappingIndex}][person_type_id]`;
                personTypeInput.value = personId;
                form.appendChild(personTypeInput);
                
                const qtyPerPersonInput = document.createElement('input');
                qtyPerPersonInput.type = 'hidden';
                qtyPerPersonInput.name = `person_mappings[${mappingIndex}][quantity_per_person]`;
                qtyPerPersonInput.value = qtyInput.value;
                form.appendChild(qtyPerPersonInput);
                
                mappingIndex++;
            }
        });
        
        if (mappingIndex === 0) {
            alert('Please select at least one person type and enter quantity per person.');
            return false;
        }
    }
    
    return true;
}

// Prepare service form data before submission
function prepareServiceForm(modal) {
    const form = document.querySelector('#' + modal + 'ServiceModal form');
    const budgetType = form.querySelector('input[name="budget_type"]:checked').value;
    
    if (budgetType === 'person') {
        // Remove existing person_mappings inputs
        form.querySelectorAll('input[name^="person_mappings"]').forEach(input => input.remove());
        
        // Collect checked person types and their costs
        let mappingIndex = 0;
        document.querySelectorAll('.' + modal + '-service-person-checkbox:checked').forEach(checkbox => {
            const personId = checkbox.dataset.personId;
            const costInput = document.getElementById(modal + '_service_cost_' + personId);
            
            if (costInput && costInput.value) {
                // Create hidden inputs for person_mappings array
                const personTypeInput = document.createElement('input');
                personTypeInput.type = 'hidden';
                personTypeInput.name = `person_mappings[${mappingIndex}][person_type_id]`;
                personTypeInput.value = personId;
                form.appendChild(personTypeInput);
                
                const costPerPersonInput = document.createElement('input');
                costPerPersonInput.type = 'hidden';
                costPerPersonInput.name = `person_mappings[${mappingIndex}][cost_per_person]`;
                costPerPersonInput.value = costInput.value;
                form.appendChild(costPerPersonInput);
                
                mappingIndex++;
            }
        });
        
        if (mappingIndex === 0) {
            alert('Please select at least one person type and enter cost per person.');
            return false;
        }
    }
    
    return true;
}

// Budget Items
function openAddItemModal() {
    document.getElementById('addItemModal').classList.remove('hidden');
}
function closeAddItemModal() {
    document.getElementById('addItemModal').classList.add('hidden');
    // Reset form
    document.getElementById('add_item_id').value = '';
    document.getElementById('add_item_price').value = '';
    toggleItemBudgetType('add', 'fixed');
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
        closeAddIncomeModal();
        closeEditIncomeModal();
        closeDeleteIncomeModal();
        closeAddPersonTypeModal();
        closeEditPersonTypeModal();
        closeDeletePersonTypeModal();
    }
});

// Budget Income
function openAddIncomeModal() {
    document.getElementById('addIncomeModal').classList.remove('hidden');
}
function closeAddIncomeModal() {
    document.getElementById('addIncomeModal').classList.add('hidden');
}

function openEditIncomeModal(budgetIncome) {
    document.getElementById('edit_income_source').value = budgetIncome.source;
    document.getElementById('edit_income_amount').value = budgetIncome.expected_amount;
    document.getElementById('edit_income_description').value = budgetIncome.description || '';
    document.getElementById('editIncomeForm').action = `/budget/{{ $event->id }}/income/${budgetIncome.id}`;
    document.getElementById('editIncomeModal').classList.remove('hidden');
}
function closeEditIncomeModal() {
    document.getElementById('editIncomeModal').classList.add('hidden');
}

function openDeleteIncomeModal(budgetIncome) {
    document.getElementById('deleteIncomeForm').action = `/budget/{{ $event->id }}/income/${budgetIncome.id}`;
    document.getElementById('deleteIncomeModal').classList.remove('hidden');
}
function closeDeleteIncomeModal() {
    document.getElementById('deleteIncomeModal').classList.add('hidden');
}

// Person Types
function openAddPersonTypeModal() {
    document.getElementById('addPersonTypeModal').classList.remove('hidden');
}
function closeAddPersonTypeModal() {
    document.getElementById('addPersonTypeModal').classList.add('hidden');
}

function openEditPersonTypeModal(personType) {
    document.getElementById('edit_person_type_name').value = personType.name;
    document.getElementById('edit_person_type_min').value = personType.min_count;
    document.getElementById('edit_person_type_max').value = personType.max_count;
    document.getElementById('editPersonTypeForm').action = `/events/{{ $event->id }}/person-types/${personType.id}`;
    document.getElementById('editPersonTypeModal').classList.remove('hidden');
}
function closeEditPersonTypeModal() {
    document.getElementById('editPersonTypeModal').classList.add('hidden');
}

function openDeletePersonTypeModal(personType) {
    document.getElementById('deletePersonTypeForm').action = `/events/{{ $event->id }}/person-types/${personType.id}`;
    document.getElementById('deletePersonTypeModal').classList.remove('hidden');
}
function closeDeletePersonTypeModal() {
    document.getElementById('deletePersonTypeModal').classList.add('hidden');
}
</script>
@endsection
