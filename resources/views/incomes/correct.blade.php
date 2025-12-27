@extends('layouts.app')

@section('title', 'Correct Income')
@section('page-title', 'Correct Income')

@section('content')
<div class="max-w-3xl mx-auto">

    <div class="bg-white rounded-lg shadow p-6">
        
        <div class="mb-6">
            <h3 class="text-lg font-semibold text-gray-900">Correct Income Record</h3>
            <p class="text-sm text-gray-600 mt-1">This will reverse the original transaction and post a corrected entry.</p>
        </div>

        <!-- Critical Warning Banner -->
        <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded">
            <div class="flex items-start">
                <svg class="w-5 h-5 text-red-600 mt-0.5 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                </svg>
                <div>
                    <h4 class="text-sm font-medium text-red-900">CORRECTION - Not Edit</h4>
                    <p class="text-xs text-red-700 mt-1">
                        <strong>This is not an edit.</strong> The original posted transaction is IMMUTABLE and cannot be modified.
                        <br><br>
                        <strong>What will happen:</strong><br>
                        1. Original transaction (TX#{{ $income->transaction->id }}) will be REVERSED with a new reversal entry<br>
                        2. A new corrected income transaction will be POSTED with your updated values<br>
                        3. Both transactions remain in the ledger permanently for audit trail
                    </p>
                </div>
            </div>
        </div>

        <form action="{{ route('incomes.correction', $income) }}" method="POST" class="space-y-6">
            @csrf
            @method('POST')

            <!-- Source -->
            <div>
                <label for="source" class="block text-sm font-medium text-gray-700 mb-2">
                    Income Source <span class="text-red-500">*</span>
                </label>
                <select id="source" name="source" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('source') border-red-500 @enderror">
                    <option value="">Select Source</option>
                    <option value="university" {{ old('source', $income->source) == 'university' ? 'selected' : '' }}>University Grant</option>
                    <option value="sponsor" {{ old('source', $income->source) == 'sponsor' ? 'selected' : '' }}>Sponsorship</option>
                    <option value="registration" {{ old('source', $income->source) == 'registration' ? 'selected' : '' }}>Event Registration</option>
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
                        <option value="{{ $event->id }}" {{ old('event_id', $income->event_id) == $event->id ? 'selected' : '' }}>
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
                <input type="number" id="amount" name="amount" step="0.01" min="0.01" required value="{{ old('amount', $income->amount) }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('amount') border-red-500 @enderror" placeholder="0.00">
                @error('amount')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Received Date -->
            <div>
                <label for="received_date" class="block text-sm font-medium text-gray-700 mb-2">
                    Date Received <span class="text-red-500">*</span>
                </label>
                <input type="date" id="received_date" name="received_date" required value="{{ old('received_date', $income->received_date->format('Y-m-d')) }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('received_date') border-red-500 @enderror">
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
                <textarea id="description" name="description" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('description') border-red-500 @enderror" placeholder="Additional notes about this income">{{ old('description', $income->description) }}</textarea>
                @error('description')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-end space-x-3 pt-4 border-t">
                <a href="{{ route('incomes.show', $income) }}" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-lg transition">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-lg transition">
                    Correct Income (Reverse + Repost)
                </button>
            </div>

        </form>

    </div>

</div>
@endsection
