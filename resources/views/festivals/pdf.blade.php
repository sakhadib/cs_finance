<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Festival Budget Summary - {{ $festival->name }}</title>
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
            width: 100px;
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
        }
        
        table.data-table th.right {
            text-align: right;
        }
        
        table.data-table td {
            padding: 5px 5px;
            font-size: 10pt;
            border: 1pt solid #000;
        }
        
        table.data-table td.right {
            text-align: right;
        }
        
        table.data-table td.bold {
            font-weight: bold;
        }
        
        .subtotal-row {
            font-weight: bold;
        }
        
        .subtotal-row td {
            padding: 8px 5px;
            font-size: 11pt;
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
        }
        
        .summary-box .value {
            text-align: right;
            font-weight: bold;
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
        
        .event-row {
            background-color: #f5f5f5;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>FESTIVAL BUDGET SUMMARY</h1>
        <h2>{{ $festival->name }} {{ $festival->year }}</h2>
        <div class="subtitle">Comprehensive Budget Report for All Events</div>
    </div>

    <!-- Festival Information -->
    <div class="info-box">
        <table>
            <tr>
                <td>Festival:</td>
                <td>{{ $festival->name }}</td>
                <td>Year:</td>
                <td>{{ $festival->year }}</td>
            </tr>
            <tr>
                <td>Total Events:</td>
                <td>{{ $events->count() }}</td>
                <td>Generated:</td>
                <td>{{ $generatedDate }}</td>
            </tr>
        </table>
    </div>

    <!-- Events Budget Summary -->
    <div class="section-title">EVENTS BUDGET BREAKDOWN</div>
    
    @if($events->count() > 0)
    <table class="data-table">
        <thead>
            <tr>
                <th>Event Name</th>
                <th>Date</th>
                <th class="right">Items (BDT)</th>
                <th class="right">Services (BDT)</th>
                <th class="right">Total Budget (BDT)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($events as $event)
            <tr>
                <td class="bold">{{ $event->name }}</td>
                <td>{{ \Carbon\Carbon::parse($event->start_date)->format('M d, Y') }}</td>
                <td class="right">{{ number_format($event->itemsTotal, 2) }}</td>
                <td class="right">{{ number_format($event->servicesTotal, 2) }}</td>
                <td class="right bold">{{ number_format($event->grandTotal, 2) }}</td>
            </tr>
            @endforeach
            <tr class="subtotal-row">
                <td colspan="2" class="right">Festival Subtotals:</td>
                <td class="right">{{ number_format($totalItems, 2) }}</td>
                <td class="right">{{ number_format($totalServices, 2) }}</td>
                <td class="right">{{ number_format($grandTotal, 2) }}</td>
            </tr>
        </tbody>
    </table>
    @else
    <div class="no-data">No events recorded for this festival</div>
    @endif

    <!-- Detailed Breakdown Section -->
    @if($events->count() > 0)
    <div style="page-break-before: always;"></div>
    
    <div class="section-title">DETAILED EVENT BUDGETS</div>
    
    @foreach($events as $index => $event)
        @if($index > 0)
        <div style="page-break-before: always;"></div>
        @endif
        
        <!-- Event Header -->
        <div class="info-box">
            <table>
                <tr>
                    <td>Event:</td>
                    <td colspan="3"><strong>{{ $event->name }}</strong></td>
                </tr>
                <tr>
                    <td>Date:</td>
                    <td>{{ \Carbon\Carbon::parse($event->start_date)->format('F d, Y') }}</td>
                    <td>Status:</td>
                    <td>{{ ucfirst($event->status) }}</td>
                </tr>
            </table>
        </div>

        <!-- Event Budget Items -->
        @php
            $eventBudgetItems = \App\Models\EventBudgetItem::where('event_id', $event->id)
                ->with('item.category')
                ->get();
        @endphp
        
        @if($eventBudgetItems->count() > 0)
        <div style="margin-top: 10px; margin-bottom: 5px; font-weight: bold; font-size: 11pt;">Budget Items</div>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Category</th>
                    <th>Unit</th>
                    <th class="right">Qty</th>
                    <th class="right">Unit Price</th>
                    <th class="right">Total (BDT)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($eventBudgetItems as $item)
                <tr>
                    <td>{{ $item->item->name }}</td>
                    <td>{{ $item->item->category ? $item->item->category->name : '-' }}</td>
                    <td>{{ $item->item->unit ?? '-' }}</td>
                    <td class="right">{{ number_format($item->quantity, 2) }}</td>
                    <td class="right">{{ number_format($item->estimated_unit_price, 2) }}</td>
                    <td class="right bold">{{ number_format($item->quantity * $item->estimated_unit_price, 2) }}</td>
                </tr>
                @endforeach
                <tr class="subtotal-row">
                    <td colspan="5" class="right">Items Subtotal:</td>
                    <td class="right">BDT {{ number_format($event->itemsTotal, 2) }}</td>
                </tr>
            </tbody>
        </table>
        @endif

        <!-- Event Budget Services -->
        @php
            $eventBudgetServices = \App\Models\EventBudgetService::where('event_id', $event->id)
                ->with('category')
                ->get();
        @endphp
        
        @if($eventBudgetServices->count() > 0)
        <div style="margin-top: 10px; margin-bottom: 5px; font-weight: bold; font-size: 11pt;">Budget Services</div>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Category</th>
                    <th>Description</th>
                    <th class="right">Estimated Cost (BDT)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($eventBudgetServices as $service)
                <tr>
                    <td>{{ $service->category->name }}</td>
                    <td>{{ $service->description }}</td>
                    <td class="right bold">{{ number_format($service->estimated_cost, 2) }}</td>
                </tr>
                @endforeach
                <tr class="subtotal-row">
                    <td colspan="2" class="right">Services Subtotal:</td>
                    <td class="right">BDT {{ number_format($event->servicesTotal, 2) }}</td>
                </tr>
            </tbody>
        </table>
        @endif

        <!-- Event Total -->
        <table class="data-table">
            <tbody>
                <tr class="grand-total-row">
                    <td>EVENT TOTAL: {{ $event->name }}</td>
                    <td class="right">BDT {{ number_format($event->grandTotal, 2) }}</td>
                </tr>
            </tbody>
        </table>
    @endforeach
    @endif

    <!-- Overall Summary -->
    <div style="page-break-before: always;"></div>
    
    <div class="section-title">FESTIVAL BUDGET SUMMARY</div>
    
    <!-- Summary Box -->
    <div class="summary-box">
        <table>
            <tr>
                <td class="label">Total Events:</td>
                <td class="value">{{ $events->count() }}</td>
            </tr>
            <tr>
                <td class="label">Total Items Budget:</td>
                <td class="value">BDT {{ number_format($totalItems, 2) }}</td>
            </tr>
            <tr>
                <td class="label">Total Services Budget:</td>
                <td class="value">BDT {{ number_format($totalServices, 2) }}</td>
            </tr>
        </table>
    </div>

    <!-- Grand Total -->
    <table class="data-table">
        <tbody>
            <tr class="grand-total-row">
                <td colspan="2">GRAND TOTAL BUDGET - {{ $festival->name }} {{ $festival->year }}</td>
                <td class="right">BDT {{ number_format($grandTotal, 2) }}</td>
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
                        <div class="signature-title">Approved By</div>
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>IUT CS Finance | Generated on {{ $generatedDate }} | This is a system-generated document</p>
    </div>
</body>
</html>
