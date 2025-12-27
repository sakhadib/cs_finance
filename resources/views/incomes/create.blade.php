@extends('layouts.app')

@section('title', 'Record Income')
@section('page-title', 'Record Income')

@section('content')
<div class="max-w-3xl mx-auto">

    <div class="bg-white rounded-lg shadow p-6">
        
        <div class="mb-6">
            <h3 class="text-lg font-semibold text-gray-900">Record New Income</h3>
            <p class="text-sm text-gray-600 mt-1">Enter income details. A double-entry transaction will be created automatically.</p>
        </div>

        <form action="{{ route('incomes.store') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Source -->
            <div>
                <label for="source" class="block text-sm font-medium text-gray-700 mb-2">
                    Income Source <span class="text-red-500">*</span>
                </label>
                <select id="source" name="source" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('source') border-red-500 @enderror">
                    <option value="">Select Source</option>
                    <option value="university" {{ old('source') == 'university' ? 'selected' : '' }}>University Grant</option>
                    <option value="sponsor" {{ old('source') == 'sponsor' ? 'selected' : '' }}>Sponsorship</option>
                    <option value="registration" {{ old('source') == 'registration' ? 'selected' : '' }}>Event Registration</option>
                </select>
                @error('source')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Event -->
            <div>
                <label for="event_id" class="block text-sm font-medium text-gray-700 mb-2">
                    Event (Optional)
                </label>
                <select id="event_id" name="event_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('event_id') border-red-500 @enderror">
                    <option value="">No Event (General Income)</option>
                    @foreach($events as $event)
                        <option value="{{ $event->id }}" {{ old('event_id') == $event->id ? 'selected' : '' }}>
                            {{ $event->name }}
                        </option>
                    @endforeach
                </select>
                @error('event_id')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Amount -->
            <div>
                <label for="amount" class="block text-sm font-medium text-gray-700 mb-2">
                    Amount (৳) <span class="text-red-500">*</span>
                </label>
                <input type="number" id="amount" name="amount" step="0.01" min="0.01" required value="{{ old('amount') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('amount') border-red-500 @enderror" placeholder="0.00">
                @error('amount')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Received Date -->
            <div>
                <label for="received_date" class="block text-sm font-medium text-gray-700 mb-2">
                    Date Received <span class="text-red-500">*</span>
                </label>
                <input type="date" id="received_date" name="received_date" required value="{{ old('received_date', date('Y-m-d')) }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('received_date') border-red-500 @enderror">
                @error('received_date')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Cash Account -->
            <div>
                <label for="cash_account" class="block text-sm font-medium text-gray-700 mb-2">
                    Received In <span class="text-red-500">*</span>
                </label>
                <select id="cash_account" name="cash_account" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('cash_account') border-red-500 @enderror">
                    <option value="">Select Account</option>
                    <option value="1000" {{ old('cash_account', '1000') == '1000' ? 'selected' : '' }}>Cash (1000)</option>
                    <option value="1010" {{ old('cash_account') == '1010' ? 'selected' : '' }}>Bank Account (1010)</option>
                </select>
                @error('cash_account')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
                <p class="text-xs text-gray-500 mt-1">Where was this income received?</p>
            </div>

            <!-- Description -->
            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                    Description (Optional)
                </label>
                <textarea id="description" name="description" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('description') border-red-500 @enderror" placeholder="Additional notes about this income">{{ old('description') }}</textarea>
                @error('description')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Accounting Info -->
            <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded">
                <div class="flex items-start">
                    <svg class="w-5 h-5 text-blue-600 mt-0.5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                    </svg>
                    <div>
                        <h4 class="text-sm font-medium text-blue-900">Double-Entry Accounting</h4>
                        <p class="text-xs text-blue-700 mt-1">
                            Recording income will create a transaction with two ledger entries:<br>
                            <strong>Debit:</strong> Cash/Bank (increase asset)<br>
                            <strong>Credit:</strong> Income Account (record income)
                        </p>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-end space-x-3 pt-4 border-t">
                <a href="{{ route('incomes.index') }}" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-lg transition">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition">
                    Record Income
                </button>
            </div>

        </form>

    </div>

</div>
@endsection
