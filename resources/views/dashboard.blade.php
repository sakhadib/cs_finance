@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="max-w-7xl mx-auto">
    
    <!-- Welcome Card -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-2xl font-bold text-gray-900 mb-2">Welcome back, {{ auth()->user()->name }}!</h3>
                <p class="text-gray-600">IUT CS Finance - Accounting & Budget Management System</p>
            </div>
            <div class="hidden md:block">
                <div class="w-16 h-16 bg-indigo-100 rounded-full flex items-center justify-center">
                    <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
        
        <!-- Total Events -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Events</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">{{ $totalEvents }}</p>
                    <p class="text-xs text-gray-500 mt-1">{{ $activeEvents }} active</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Total Budget -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Budget</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">৳{{ number_format($totalBudget, 2) }}</p>
                    @if($totalBudget > 0)
                        <p class="text-xs text-gray-500 mt-1">All events</p>
                    @endif
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Total Expenses -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Expenses</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">৳{{ number_format($totalExpenses, 2) }}</p>
                    @if($totalBudget > 0)
                        @php
                            $percentage = ($totalExpenses / $totalBudget) * 100;
                        @endphp
                        <p class="text-xs mt-1 {{ $percentage > 100 ? 'text-red-600' : 'text-green-600' }}">
                            {{ number_format($percentage, 1) }}% of budget
                        </p>
                    @endif
                </div>
                <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Cash Balance -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Cash Balance</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">৳{{ number_format($cashBalance, 2) }}</p>
                    <p class="text-xs text-gray-500 mt-1">Bank: ৳{{ number_format($bankBalance, 2) }}</p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

    </div>

    <!-- Recent Activity -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- Recent Transactions -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h4 class="text-lg font-semibold text-gray-900 mb-4">Recent Transactions</h4>
            @if($recentTransactions->count() > 0)
                <div class="space-y-3">
                    @foreach($recentTransactions as $transaction)
                        <div class="flex items-center justify-between py-2 border-b border-gray-100 last:border-0">
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900 truncate">
                                    {{ $transaction->description }}
                                </p>
                                <p class="text-xs text-gray-500">
                                    {{ $transaction->transaction_date->format('M d, Y') }}
                                </p>
                            </div>
                            <div class="text-right ml-4">
                                <p class="text-sm font-semibold {{ $transaction->type === 'debit' ? 'text-red-600' : 'text-green-600' }}">
                                    {{ $transaction->type === 'debit' ? '-' : '+' }}৳{{ number_format($transaction->amount, 2) }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
                <a href="{{ route('transactions.index') }}" class="block text-center text-sm text-indigo-600 hover:text-indigo-800 mt-4">
                    View All Transactions →
                </a>
            @else
                <div class="text-center py-8">
                    <svg class="w-12 h-12 text-gray-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                    <p class="text-gray-500 text-sm">No transactions yet</p>
                </div>
            @endif
        </div>

        <!-- Upcoming Events -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h4 class="text-lg font-semibold text-gray-900 mb-4">Upcoming Events</h4>
            @if($upcomingEvents->count() > 0)
                <div class="space-y-3">
                    @foreach($upcomingEvents as $event)
                        <div class="flex items-center justify-between py-2 border-b border-gray-100 last:border-0">
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900 truncate">
                                    {{ $event->name }}
                                </p>
                                <p class="text-xs text-gray-500">
                                    {{ $event->start_date ? $event->start_date->format('M d, Y') : 'Date TBD' }}
                                </p>
                            </div>
                            <div>
                                <span class="px-2 py-1 text-xs font-medium rounded-full 
                                    {{ $event->status === 'planned' ? 'bg-blue-100 text-blue-800' : '' }}
                                    {{ $event->status === 'ongoing' ? 'bg-green-100 text-green-800' : '' }}
                                    {{ $event->status === 'completed' ? 'bg-gray-100 text-gray-800' : '' }}">
                                    {{ ucfirst($event->status) }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
                <a href="{{ route('events.index') }}" class="block text-center text-sm text-indigo-600 hover:text-indigo-800 mt-4">
                    View All Events →
                </a>
            @else
                <div class="text-center py-8">
                    <svg class="w-12 h-12 text-gray-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    <p class="text-gray-500 text-sm">No upcoming events</p>
                </div>
            @endif
        </div>

    </div>

    <!-- Budget Overview -->
    @if($totalBudget > 0)
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mt-6">
        <h4 class="text-lg font-semibold text-gray-900 mb-4">Budget Overview</h4>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="text-center">
                <p class="text-sm text-gray-600 mb-1">Total Budget</p>
                <p class="text-2xl font-bold text-gray-900">৳{{ number_format($budgetVsActual['budget'], 2) }}</p>
            </div>
            <div class="text-center">
                <p class="text-sm text-gray-600 mb-1">Total Spent</p>
                <p class="text-2xl font-bold text-gray-900">৳{{ number_format($budgetVsActual['actual'], 2) }}</p>
            </div>
            <div class="text-center">
                <p class="text-sm text-gray-600 mb-1">Variance</p>
                <p class="text-2xl font-bold {{ $budgetVsActual['variance'] > 0 ? 'text-red-600' : 'text-green-600' }}">
                    {{ $budgetVsActual['variance'] > 0 ? '+' : '' }}৳{{ number_format($budgetVsActual['variance'], 2) }}
                </p>
                <p class="text-xs {{ $budgetVsActual['variance'] > 0 ? 'text-red-600' : 'text-green-600' }} mt-1">
                    {{ $budgetVsActual['variance'] > 0 ? '+' : '' }}{{ number_format($budgetVsActual['variancePercentage'], 1) }}%
                </p>
            </div>
        </div>
        
        <!-- Progress Bar -->
        <div class="mt-6">
            <div class="flex justify-between text-sm mb-2">
                <span class="text-gray-600">Budget Utilization</span>
                <span class="font-medium text-gray-900">{{ number_format(($budgetVsActual['actual'] / $budgetVsActual['budget']) * 100, 1) }}%</span>
            </div>
            <div class="w-full bg-gray-200 rounded-full h-3">
                @php
                    $percentage = min(($budgetVsActual['actual'] / $budgetVsActual['budget']) * 100, 100);
                @endphp
                <div class="h-3 rounded-full {{ $percentage > 100 ? 'bg-red-600' : ($percentage > 80 ? 'bg-yellow-500' : 'bg-green-600') }}" 
                     style="width: {{ $percentage }}%"></div>
            </div>
        </div>
    </div>
    @endif

    <!-- Recent Expenses -->
    @if($recentExpenses->count() > 0)
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mt-6">
        <h4 class="text-lg font-semibold text-gray-900 mb-4">Recent Expenses</h4>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Event</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Category</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Description</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Amount</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($recentExpenses as $expense)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">
                                {{ $expense->expense_date ? $expense->expense_date->format('M d') : 'N/A' }}
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-900">
                                {{ $expense->event->name }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm">
                                <span class="px-2 py-1 bg-gray-100 text-gray-800 text-xs rounded">
                                    {{ $expense->category->name ?? 'Misc' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-600">
                                {{ $expense->description ? Str::limit($expense->description, 30) : '-' }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-right text-sm font-semibold text-gray-900">
                                ৳{{ number_format($expense->amount, 2) }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <a href="{{ route('expenses.index') }}" class="block text-center text-sm text-indigo-600 hover:text-indigo-800 mt-4">
            View All Expenses →
        </a>
    </div>
    @endif

</div>
@endsection
