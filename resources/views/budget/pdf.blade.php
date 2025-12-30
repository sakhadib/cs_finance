<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Budget Report - {{ $event->name }}</title>
    <style>
        @page {
            margin: 20mm 15mm;
        }
        
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 11pt;
            color: #000;
            line-height: 1.3;
            padding-bottom: 40mm;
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
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>EVENT BUDGET REPORT</h1>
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
                <td>{{ \Carbon\Carbon::parse($event->start_date)->format('F d, Y') }}</td>
                <td>Generated:</td>
                <td>{{ $generatedDate }}</td>
            </tr>
        </table>
    </div>

    <!-- Person Types Section -->
    @if($personTypes->count() > 0)
    <div class="section-title">PERSON TYPES</div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Person Type</th>
                <th class="right">Minimum Count</th>
                <th class="right">Maximum Count</th>
            </tr>
        </thead>
        <tbody>
            @foreach($personTypes as $personType)
            <tr>
                <td class="bold">{{ $personType->name }}</td>
                <td class="right">{{ number_format($personType->min_count) }}</td>
                <td class="right">{{ number_format($personType->max_count) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif

    <!-- Expected Income Section -->
    @if($budgetIncomes->count() > 0)
    <div class="section-title">EXPECTED INCOME</div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Source</th>
                <th>Description</th>
                <th class="right">Expected Amount (BDT)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($budgetIncomes as $income)
            <tr>
                <td class="bold">{{ $income->source_name }}</td>
                <td>{{ $income->description ?? '-' }}</td>
                <td class="right bold">{{ number_format($income->expected_amount, 2) }}</td>
            </tr>
            @endforeach
            <tr class="subtotal-row">
                <td colspan="2" class="right">Expected Income Total:</td>
                <td class="right">BDT {{ number_format($expectedIncomeTotal, 2) }}</td>
            </tr>
        </tbody>
    </table>
    @endif

    <!-- Budget Items Section -->
    <div class="section-title">BUDGET ITEMS</div>
    
    @if($budgetItems->count() > 0)
    <table class="data-table">
        <thead>
            <tr>
                <th>Item</th>
                <th>Category</th>
                <th>Person Mapping</th>
                <th class="right">Unit Price (BDT)</th>
                <th class="right">Min Total (BDT)</th>
                <th class="right">Max Total (BDT)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($budgetItems as $item)
            <tr>
                <td class="bold">{{ $item->item->name }}</td>
                <td>{{ $item->item->category ? $item->item->category->name : '-' }}</td>
                <td style="font-size: 9pt;">
                    @if($item->personMappings->count() > 0)
                        @foreach($item->personMappings as $mapping)
                            {{ $mapping->personType->name }}: {{ number_format($mapping->quantity_per_person, 2) }}/person<br>
                        @endforeach
                    @else
                        Fixed: {{ number_format($item->quantity, 2) }} units
                    @endif
                </td>
                <td class="right">{{ number_format($item->estimated_unit_price, 2) }}</td>
                <td class="right bold">{{ number_format($item->min_total, 2) }}</td>
                <td class="right bold">{{ number_format($item->max_total, 2) }}</td>
            </tr>
            @endforeach
            <tr class="subtotal-row">
                <td colspan="4" class="right">Items Subtotal:</td>
                <td class="right">BDT {{ number_format($minItemsTotal, 2) }}</td>
                <td class="right">BDT {{ number_format($maxItemsTotal, 2) }}</td>
            </tr>
        </tbody>
    </table>
    @else
    <div class="no-data">No budget items recorded</div>
    @endif

    <!-- Budget Services Section -->
    <div class="section-title">BUDGET SERVICES</div>
    
    @if($budgetServices->count() > 0)
    <table class="data-table">
        <thead>
            <tr>
                <th>Category</th>
                <th>Description</th>
                <th>Person Mapping</th>
                <th class="right">Min Cost (BDT)</th>
                <th class="right">Max Cost (BDT)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($budgetServices as $service)
            <tr>
                <td>{{ $service->category->name }}</td>
                <td>{{ $service->description }}</td>
                <td style="font-size: 9pt;">
                    @if($service->personMappings->count() > 0)
                        @foreach($service->personMappings as $mapping)
                            {{ $mapping->personType->name }}: BDT {{ number_format($mapping->cost_per_person, 2) }}/person<br>
                        @endforeach
                    @else
                        Fixed Cost
                    @endif
                </td>
                <td class="right bold">{{ number_format($service->min_cost, 2) }}</td>
                <td class="right bold">{{ number_format($service->max_cost, 2) }}</td>
            </tr>
            @endforeach
            <tr class="subtotal-row">
                <td colspan="3" class="right">Services Subtotal:</td>
                <td class="right">BDT {{ number_format($minServicesTotal, 2) }}</td>
                <td class="right">BDT {{ number_format($maxServicesTotal, 2) }}</td>
            </tr>
        </tbody>
    </table>
    @else
    <div class="no-data">No budget services recorded</div>
    @endif

    <!-- Summary Box -->
    <div class="summary-box">
        <table>
            @if($budgetIncomes->count() > 0)
            <tr>
                <td class="label">Total Expected Income:</td>
                <td class="value">BDT {{ number_format($expectedIncomeTotal, 2) }}</td>
            </tr>
            @endif
            <tr>
                <td class="label">Minimum Items Budget:</td>
                <td class="value">BDT {{ number_format($minItemsTotal, 2) }}</td>
            </tr>
            <tr>
                <td class="label">Maximum Items Budget:</td>
                <td class="value">BDT {{ number_format($maxItemsTotal, 2) }}</td>
            </tr>
            <tr>
                <td class="label">Minimum Services Budget:</td>
                <td class="value">BDT {{ number_format($minServicesTotal, 2) }}</td>
            </tr>
            <tr>
                <td class="label">Maximum Services Budget:</td>
                <td class="value">BDT {{ number_format($maxServicesTotal, 2) }}</td>
            </tr>
        </table>
    </div>

    <!-- Grand Total -->
    <table class="data-table">
        <tbody>
            <tr class="grand-total-row">
                <td>MINIMUM TOTAL BUDGET</td>
                <td class="right">BDT {{ number_format($minGrandTotal, 2) }}</td>
            </tr>
            <tr class="grand-total-row">
                <td>MAXIMUM TOTAL BUDGET</td>
                <td class="right">BDT {{ number_format($maxGrandTotal, 2) }}</td>
            </tr>
            @if($budgetIncomes->count() > 0)
            <tr class="grand-total-row" style="background-color: #f0f9ff;">
                <td>NET POSITION (Max Budget - Expected Income)</td>
                <td class="right">BDT {{ number_format($maxGrandTotal - $expectedIncomeTotal, 2) }}</td>
            </tr>
            @endif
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
