@extends('layouts.app')

@section('title', 'Chart of Accounts')
@section('page-title', 'Chart of Accounts')

@section('content')
<div class="max-w-7xl mx-auto">
    
    <!-- Header -->
    <div class="mb-6">
        <h3 class="text-lg font-semibold text-gray-900">Chart of Accounts</h3>
        <p class="text-sm text-gray-600 mt-1">Standard accounting structure for the organization</p>
    </div>

    <!-- Accounts by Type -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- Assets -->
        @if(isset($accounts['asset']))
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 bg-gradient-to-r from-green-50 to-green-100 border-b border-green-200">
                <div class="flex items-center">
                    <svg class="w-6 h-6 text-green-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <h4 class="text-lg font-semibold text-green-900">Assets</h4>
                    <span class="ml-auto bg-green-600 text-white text-xs font-semibold px-2.5 py-0.5 rounded-full">{{ $accounts['asset']->count() }}</span>
                </div>
            </div>
            <div class="px-6 py-4">
                <table class="min-w-full">
                    <tbody class="divide-y divide-gray-100">
                        @foreach($accounts['asset'] as $account)
                        <tr class="hover:bg-gray-50">
                            <td class="py-3 pr-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-800 font-mono">
                                    {{ $account->code }}
                                </span>
                            </td>
                            <td class="py-3">
                                <div class="text-sm font-medium text-gray-900">{{ $account->name }}</div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        <!-- Liabilities -->
        @if(isset($accounts['liability']))
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 bg-gradient-to-r from-red-50 to-red-100 border-b border-red-200">
                <div class="flex items-center">
                    <svg class="w-6 h-6 text-red-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z"></path>
                    </svg>
                    <h4 class="text-lg font-semibold text-red-900">Liabilities</h4>
                    <span class="ml-auto bg-red-600 text-white text-xs font-semibold px-2.5 py-0.5 rounded-full">{{ $accounts['liability']->count() }}</span>
                </div>
            </div>
            <div class="px-6 py-4">
                <table class="min-w-full">
                    <tbody class="divide-y divide-gray-100">
                        @foreach($accounts['liability'] as $account)
                        <tr class="hover:bg-gray-50">
                            <td class="py-3 pr-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-800 font-mono">
                                    {{ $account->code }}
                                </span>
                            </td>
                            <td class="py-3">
                                <div class="text-sm font-medium text-gray-900">{{ $account->name }}</div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        <!-- Income -->
        @if(isset($accounts['income']))
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 bg-gradient-to-r from-blue-50 to-blue-100 border-b border-blue-200">
                <div class="flex items-center">
                    <svg class="w-6 h-6 text-blue-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                    <h4 class="text-lg font-semibold text-blue-900">Income</h4>
                    <span class="ml-auto bg-blue-600 text-white text-xs font-semibold px-2.5 py-0.5 rounded-full">{{ $accounts['income']->count() }}</span>
                </div>
            </div>
            <div class="px-6 py-4">
                <table class="min-w-full">
                    <tbody class="divide-y divide-gray-100">
                        @foreach($accounts['income'] as $account)
                        <tr class="hover:bg-gray-50">
                            <td class="py-3 pr-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-800 font-mono">
                                    {{ $account->code }}
                                </span>
                            </td>
                            <td class="py-3">
                                <div class="text-sm font-medium text-gray-900">{{ $account->name }}</div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        <!-- Expenses -->
        @if(isset($accounts['expense']))
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 bg-gradient-to-r from-orange-50 to-orange-100 border-b border-orange-200">
                <div class="flex items-center">
                    <svg class="w-6 h-6 text-orange-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"></path>
                    </svg>
                    <h4 class="text-lg font-semibold text-orange-900">Expenses</h4>
                    <span class="ml-auto bg-orange-600 text-white text-xs font-semibold px-2.5 py-0.5 rounded-full">{{ $accounts['expense']->count() }}</span>
                </div>
            </div>
            <div class="px-6 py-4">
                <table class="min-w-full">
                    <tbody class="divide-y divide-gray-100">
                        @foreach($accounts['expense'] as $account)
                        <tr class="hover:bg-gray-50">
                            <td class="py-3 pr-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-800 font-mono">
                                    {{ $account->code }}
                                </span>
                            </td>
                            <td class="py-3">
                                <div class="text-sm font-medium text-gray-900">{{ $account->name }}</div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif

    </div>

    <!-- Info Note -->
    <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
        <div class="flex">
            <svg class="w-5 h-5 text-blue-600 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <div>
                <h5 class="text-sm font-semibold text-blue-900 mb-1">About Chart of Accounts</h5>
                <p class="text-sm text-blue-800">This is the standard chart of accounts for the organization. These accounts are used in all double-entry bookkeeping transactions and cannot be modified to maintain accounting integrity.</p>
            </div>
        </div>
    </div>

</div>
@endsection
