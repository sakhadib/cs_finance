<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Expense Report - {{ $event->name }}</title>
    <style>
        @page {
            margin: 20mm 15mm;
        }
        
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 11pt;
            color: #000;
            line-height: 1.3;
        }
        
        .header {
            text-align: center;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1pt solid #000;
        }
        
        .header h1 {
            font-size: 16pt;
            margin: 0 0 3px 0;
            color: #000;
            font-weight: bold;
        }
        
        .header h2 {
            font-size: 13pt;
            margin: 0 0 2px 0;
            color: #000;
            font-weight: bold;
        }
        
        .header .subtitle {
            font-size: 10pt;
            color: #000;
            margin: 3px 0 0 0;
        }
        
        .info-box {
            padding: 0;
            margin-bottom: 15px;
            border: 1pt solid #000;
        }
        
        .info-box table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .info-box td {
            padding: 5px 8px;
            font-size: 10pt;
            border: 1pt solid #000;
        }
        
        .info-box td:first-child {
            font-weight: bold;
            width: 80px;
        }
        
        .section-title {
            font-size: 12pt;
            font-weight: bold;
            margin-top: 15px;
            margin-bottom: 8px;
            text-transform: uppercase;
        }
        
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
            border: 1pt solid #000;
        }
        
        table.data-table th {
            padding: 6px 5px;
            text-align: left;
            font-size: 10pt;
            font-weight: bold;
            border: 1pt solid #000;
            background-color: #f0f0f0;
        }
        
        table.data-table th.right {
            text-align: right;
        }
        
        table.data-table td {
            padding: 5px 5px;
            font-size: 9pt;
            border: 1pt solid #000;
        }
        
        table.data-table td.right {
            text-align: right;
        }
        
        table.data-table td.bold {
            font-weight: bold;
        }
        
        table.data-table td.center {
            text-align: center;
        }
        
        .subtotal-row {
            font-weight: bold;
            background-color: #f5f5f5;
        }
        
        .subtotal-row td {
            padding: 8px 5px;
            font-size: 10pt;
        }
        
        .category-row {
            background-color: #e8e8e8;
            font-weight: bold;
            font-size: 10pt;
        }
        
        .grand-total-row {
            font-weight: bold;
            font-size: 12pt;
        }
        
        .grand-total-row td {
            padding: 10px 5px;
            border: 1pt solid #000;
        }
        
        .summary-box {
            margin: 15px 0;
            padding: 0;
            border: 1pt solid #000;
        }
        
        .summary-box table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .summary-box td {
            padding: 6px 8px;
            font-size: 11pt;
            border: 1pt solid #000;
        }
        
        .summary-box .label {
            font-weight: bold;
            width: 60%;
        }
        
        .summary-box .value {
            text-align: right;
            font-weight: bold;
        }
        
        .variance-box {
            margin: 15px 0;
            padding: 0;
            border: 2pt solid #000;
        }
        
        .variance-box table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .variance-box td {
            padding: 8px;
            font-size: 11pt;
            border: 1pt solid #000;
        }
        
        .variance-box .label {
            font-weight: bold;
        }
        
        .variance-box .value {
            text-align: right;
            font-weight: bold;
            font-size: 12pt;
        }
        
        .variance-positive {
            color: #c00;
        }
        
        .variance-negative {
            color: #080;
        }
        
        .signatures {
            margin-top: 50px;
            page-break-inside: avoid;
        }
        
        .signatures table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .signatures td {
            width: 50%;
            text-align: center;
            vertical-align: bottom;
            padding: 10px 20px;
        }
        
        .signature-line {
            border-top: 1pt solid #000;
            margin-top: 40px;
            padding-top: 5px;
            font-weight: bold;
            font-size: 11pt;
        }
        
        .signature-title {
            font-size: 10pt;
            margin-top: 2px;
        }
        
        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 9pt;
            padding: 8px 0;
            border-top: 1pt solid #000;
        }
        
        .no-data {
            text-align: center;
            padding: 20px;
            font-style: italic;
        }
        
        .badge {
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 8pt;
            font-weight: bold;
        }
        
        .badge-cash {
            background-color: #d4edda;
            border: 1pt solid #28a745;
        }
        
        .badge-advance {
            background-color: #cce5ff;
            border: 1pt solid #0d6efd;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>ACTUAL EXPENSE REPORT</h1>
        <h2>{{ $event->name }}</h2>
        <div class="subtitle">
            @if($event->festival)
                {{ $event->festival->name }} {{ $event->festival->year }}
            @else
                Standalone Event
            @endif
        </div>
    </div>

    <!-- Event Information -->
    <div class="info-box">
        <table>
            <tr>
                <td>Event:</td>
                <td>{{ $event->name }}</td>
                <td>Status:</td>
                <td>{{ ucfirst($event->status) }}</td>
            </tr>
            <tr>
                <td>Date:</td>
                <td>{{ $event->start_date ? \Carbon\Carbon::parse($event->start_date)->format('F d, Y') : 'Not Set' }}</td>
                <td>Generated:</td>
                <td>{{ $generatedDate }}</td>
            </tr>
        </table>
    </div>

    <!-- Budget vs Actual Summary -->
    <div class="variance-box">
        <table>
            <tr>
                <td class="label">Total Budget:</td>
                <td class="value">BDT {{ number_format($budgetTotal, 2) }}</td>
            </tr>
            <tr>
                <td class="label">Total Actual Expenses:</td>
                <td class="value">BDT {{ number_format($totalExpenses, 2) }}</td>
            </tr>
            <tr>
                <td class="label">Variance:</td>
                <td class="value {{ $variance > 0 ? 'variance-positive' : 'variance-negative' }}">
                    BDT {{ number_format(abs($variance), 2) }} 
                    ({{ $variance > 0 ? 'OVER' : 'UNDER' }} BUDGET - {{ number_format(abs($variancePercentage), 2) }}%)
                </td>
            </tr>
        </table>
    </div>

    <!-- Payment Method Breakdown -->
    <div class="summary-box">
        <table>
            <tr>
                <td class="label">Cash Payments:</td>
                <td class="value">BDT {{ number_format($cashExpenses, 2) }}</td>
            </tr>
            <tr>
                <td class="label">Advance Settlements:</td>
                <td class="value">BDT {{ number_format($advanceExpenses, 2) }}</td>
            </tr>
        </table>
    </div>

    <!-- Detailed Expenses Section -->
    <div class="section-title">DETAILED EXPENSES</div>
    
    @if($expenses->count() > 0)
    <table class="data-table">
        <thead>
            <tr>
                <th>Date</th>
                <th>Description</th>
                <th>Category</th>
                <th>Type</th>
                <th>Payment</th>
                <th class="right">Budgeted (BDT)</th>
                <th class="right">Actual (BDT)</th>
                <th class="right">Variance (BDT)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($expenses as $expense)
            <tr>
                <td>{{ \Carbon\Carbon::parse($expense->expense_date)->format('d-M-Y') }}</td>
                <td>{{ $expense->description ?: 'N/A' }}</td>
                <td>{{ $expense->category?->name ?? 'Miscellaneous' }}</td>
                <td class="center">
                    @if($expense->isBudgetedItem())
                        Item
                    @elseif($expense->isBudgetedService())
                        Service
                    @else
                        Misc
                    @endif
                </td>
                <td class="center">
                    <span class="badge badge-{{ $expense->payment_method }}">
                        {{ strtoupper($expense->payment_method) }}
                    </span>
                </td>
                <td class="right">
                    @if($expense->isBudgetedItem())
                        {{ number_format($expense->budgetItem->quantity * $expense->budgetItem->estimated_unit_price, 2) }}
                    @elseif($expense->isBudgetedService())
                        {{ number_format($expense->budgetService->estimated_cost, 2) }}
                    @else
                        -
                    @endif
                </td>
                <td class="right bold">{{ number_format($expense->amount, 2) }}</td>
                <td class="right bold {{ $expense->getVariance() !== null && $expense->getVariance() > 0 ? 'variance-positive' : 'variance-negative' }}">
                    @if($expense->getVariance() !== null)
                        {{ $expense->getVariance() > 0 ? '+' : '' }}{{ number_format($expense->getVariance(), 2) }}
                    @else
                        -
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <div class="no-data">No expenses recorded for this event</div>
    @endif

    <!-- Expenses by Category Summary -->
    @if($expensesByCategory->count() > 0)
    <div class="section-title">EXPENSES BY CATEGORY</div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Category</th>
                <th class="right">Number of Expenses</th>
                <th class="right">Total Amount (BDT)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($expensesByCategory as $categoryName => $categoryExpenses)
            <tr>
                <td class="bold">{{ $categoryName ?: 'Miscellaneous' }}</td>
                <td class="right">{{ $categoryExpenses->count() }}</td>
                <td class="right bold">{{ number_format($categoryExpenses->sum('amount'), 2) }}</td>
            </tr>
            @endforeach
            <tr class="subtotal-row">
                <td colspan="2" class="right">Total:</td>
                <td class="right">BDT {{ number_format($totalExpenses, 2) }}</td>
            </tr>
        </tbody>
    </table>
    @endif

    <!-- Budget Items with Variance -->
    @if($budgetItems->count() > 0)
    <div class="section-title">BUDGET ITEMS - VARIANCE ANALYSIS</div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Item</th>
                <th class="right">Budgeted Qty</th>
                <th class="right">Budget Price</th>
                <th class="right">Budget Total</th>
                <th class="right">Actual Total</th>
                <th class="right">Variance</th>
            </tr>
        </thead>
        <tbody>
            @foreach($budgetItems as $budgetItem)
            @php
                $budgetAmount = $budgetItem->quantity * $budgetItem->estimated_unit_price;
                $actualAmount = $budgetItem->expenses->sum('amount');
                $itemVariance = $actualAmount - $budgetAmount;
            @endphp
            <tr>
                <td class="bold">{{ $budgetItem->item->name }}</td>
                <td class="right">{{ number_format($budgetItem->quantity, 2) }}</td>
                <td class="right">{{ number_format($budgetItem->estimated_unit_price, 2) }}</td>
                <td class="right">{{ number_format($budgetAmount, 2) }}</td>
                <td class="right bold">{{ number_format($actualAmount, 2) }}</td>
                <td class="right bold {{ $itemVariance > 0 ? 'variance-positive' : 'variance-negative' }}">
                    {{ $itemVariance > 0 ? '+' : '' }}{{ number_format($itemVariance, 2) }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif

    <!-- Budget Services with Variance -->
    @if($budgetServices->count() > 0)
    <div class="section-title">BUDGET SERVICES - VARIANCE ANALYSIS</div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Service</th>
                <th>Description</th>
                <th class="right">Budgeted</th>
                <th class="right">Actual</th>
                <th class="right">Variance</th>
            </tr>
        </thead>
        <tbody>
            @foreach($budgetServices as $budgetService)
            @php
                $actualAmount = $budgetService->expenses->sum('amount');
                $serviceVariance = $actualAmount - $budgetService->estimated_cost;
            @endphp
            <tr>
                <td class="bold">{{ $budgetService->category->name }}</td>
                <td>{{ $budgetService->description }}</td>
                <td class="right">{{ number_format($budgetService->estimated_cost, 2) }}</td>
                <td class="right bold">{{ number_format($actualAmount, 2) }}</td>
                <td class="right bold {{ $serviceVariance > 0 ? 'variance-positive' : 'variance-negative' }}">
                    {{ $serviceVariance > 0 ? '+' : '' }}{{ number_format($serviceVariance, 2) }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif

    <!-- Grand Total -->
    <table class="data-table">
        <tbody>
            <tr class="grand-total-row">
                <td>GRAND TOTAL EXPENSES</td>
                <td class="right">BDT {{ number_format($totalExpenses, 2) }}</td>
            </tr>
            <tr class="grand-total-row {{ $variance > 0 ? 'variance-positive' : 'variance-negative' }}">
                <td>NET VARIANCE ({{ $variance > 0 ? 'OVER' : 'UNDER' }} BUDGET)</td>
                <td class="right">BDT {{ number_format(abs($variance), 2) }}</td>
            </tr>
        </tbody>
    </table>

    <!-- Signatures -->
    <div class="signatures">
        <table>
            <tr>
                <td>
                    <div class="signature-line">
                        <div>Treasurer</div>
                        <div class="signature-title">Prepared By</div>
                    </div>
                </td>
                <td>
                    <div class="signature-line">
                        <div>President</div>
                        <div class="signature-title">Reviewed By</div>
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>IUT CS Finance | Generated on {{ $generatedDate }} | Expense Report - {{ $event->name }}</p>
    </div>
</body>
</html>
