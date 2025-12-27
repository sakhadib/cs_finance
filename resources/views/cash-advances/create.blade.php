@extends('layouts.app')

@section('page-title', 'Give Cash Advance')

@section('content')
<div class="max-w-3xl mx-auto">
    
    <!-- Back Button -->
    <div class="mb-6">
        <a href="{{ route('cash-advances.index') }}" class="inline-flex items-center text-sm text-gray-600 hover:text-gray-900">
            <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Back to Cash Advances
        </a>
    </div>

    <!-- Page Header -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Give Cash Advance</h1>
        <p class="mt-1 text-sm text-gray-600">Issue a temporary fund transfer to a member for event expenses</p>
    </div>

    <!-- Info Alert -->
    <div class="mb-6 bg-blue-50 border-l-4 border-blue-500 p-4 rounded">
        <div class="flex">
            <svg class="w-5 h-5 text-blue-500 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
            </svg>
            <div class="text-sm text-blue-700">
                <p class="font-medium">Important: Cash Advance Accounting</p>
                <ul class="mt-1 list-disc list-inside space-y-1">
                    <li>A cash advance is NOT an expense - it's a temporary asset transfer</li>
                    <li>This creates: Dr Advance to Members / Cr Cash</li>
                    <li>The advance must be settled later with actual expense recognition</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Create Form -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <form method="POST" action="{{ route('cash-advances.store') }}">
            @csrf

            <!-- Event Selection -->
            <div class="mb-6">
                <label for="event_id" class="block text-sm font-medium text-gray-700 mb-2">
                    Event <span class="text-red-500">*</span>
                </label>
                <select 
                    name="event_id" 
                    id="event_id" 
                    required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('event_id') border-red-500 @enderror"
                >
                    <option value="">Select an event</option>
                    @foreach($events as $event)
                        <option value="{{ $event->id }}" {{ old('event_id') == $event->id ? 'selected' : '' }}>
                            {{ $event->name }} - {{ $event->start_date ? \Carbon\Carbon::parse($event->start_date)->format('M d, Y') : 'No date' }}
                        </option>
                    @endforeach
                </select>
                @error('event_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Recipient Name -->
            <div class="mb-6">
                <label for="recipient_name" class="block text-sm font-medium text-gray-700 mb-2">
                    Recipient Name <span class="text-red-500">*</span>
                </label>
                <input 
                    type="text" 
                    name="recipient_name" 
                    id="recipient_name" 
                    value="{{ old('recipient_name') }}"
                    required
                    placeholder="Enter the name of the person receiving the advance"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('recipient_name') border-red-500 @enderror"
                >
                @error('recipient_name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Amount Given -->
            <div class="mb-6">
                <label for="amount_given" class="block text-sm font-medium text-gray-700 mb-2">
                    Amount to Give (BDT) <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <span class="absolute left-4 top-2 text-gray-500">BDT</span>
                    <input 
                        type="number" 
                        name="amount_given" 
                        id="amount_given" 
                        value="{{ old('amount_given') }}"
                        step="0.01"
                        min="0.01"
                        required
                        placeholder="0.00"
                        class="w-full pl-16 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('amount_given') border-red-500 @enderror"
                    >
                </div>
                @error('amount_given')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Purpose -->
            <div class="mb-6">
                <label for="purpose" class="block text-sm font-medium text-gray-700 mb-2">
                    Purpose
                </label>
                <textarea 
                    name="purpose" 
                    id="purpose" 
                    rows="3"
                    placeholder="Describe what this advance is for (optional)"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('purpose') border-red-500 @enderror"
                >{{ old('purpose') }}</textarea>
                @error('purpose')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-xs text-gray-500">Optional: Provide context about what this advance will be used for</p>
            </div>

            <!-- Given Date -->
            <div class="mb-6">
                <label for="given_date" class="block text-sm font-medium text-gray-700 mb-2">
                    Date Given <span class="text-red-500">*</span>
                </label>
                <input 
                    type="date" 
                    name="given_date" 
                    id="given_date" 
                    value="{{ old('given_date', date('Y-m-d')) }}"
                    required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('given_date') border-red-500 @enderror"
                >
                @error('given_date')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Form Actions -->
            <div class="flex items-center justify-end space-x-3 pt-6 border-t border-gray-200">
                <a href="{{ route('cash-advances.index') }}" class="px-4 py-2 bg-white border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition-colors">
                    Cancel
                </a>
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition-colors">
                    Give Cash Advance
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
