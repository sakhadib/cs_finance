<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Income Invoice #{{ $income->id }}</title>
    <style>
        @page {
            margin: 20mm;
        }
        
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 11pt;
            color: #000;
            line-height: 1.4;
        }
        
        .header {
            position: relative;
            margin-bottom: 30px;
            border-bottom: 2px solid #000;
            padding-bottom: 15px;
        }
        
        .header h1 {
            font-size: 18pt;
            font-weight: bold;
            margin: 0 0 5px 0;
            text-transform: uppercase;
        }
        
        .header h2 {
            font-size: 12pt;
            font-weight: normal;
            margin: 0 0 3px 0;
        }
        
        .header p {
            font-size: 9pt;
            margin: 2px 0;
            color: #333;
        }
        
        .header-content {
            text-align: center;
        }
        
        .invoice-box {
            position: absolute;
            top: 0;
            right: 0;
            border: 2px solid #000;
            padding: 8px 15px;
            font-size: 14pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .invoice-info {
            margin-bottom: 25px;
        }
        
        .invoice-info table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .invoice-info td {
            padding: 4px 0;
            font-size: 11pt;
        }
        
        .invoice-info td:first-child {
            width: 30%;
            font-weight: bold;
        }
        
        .details-table {
            width: 100%;
            border-collapse: collapse;
            margin: 25px 0;
        }
        
        .details-table th {
            background-color: #fff;
            color: #000;
            padding: 10px;
            text-align: left;
            font-weight: bold;
            font-size: 11pt;
            border: 1px solid #000;
        }
        
        .details-table td {
            padding: 10px;
            border: 1px solid #000;
            font-size: 11pt;
        }
        
        .details-table .text-right {
            text-align: right;
        }
        
        .total-row {
            font-weight: bold;
        }
        
        .amount-words {
            margin: 20px 0;
            padding: 10px;
            border: 1px solid #000;
            font-style: italic;
            font-size: 11pt;
        }
        
        .signatures {
            margin-top: 60px;
            display: table;
            width: 100%;
        }
        
        .signature-block {
            display: table-cell;
            width: 45%;
            text-align: center;
        }
        
        .signature-block.left {
            text-align: left;
        }
        
        .signature-block.right {
            text-align: right;
        }
        
        .signature-line {
            border-top: 1px solid #000;
            padding-top: 5px;
            margin-top: 50px;
            font-size: 11pt;
            width: 200px;
            display: inline-block;
        }
        
        .signature-label {
            font-weight: bold;
            margin-top: 3px;
            font-size: 11pt;
        }
        
        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 9pt;
            color: #666;
            border-top: 1px solid #ccc;
            padding-top: 10px;
        }
        
        .badge {
            display: inline-block;
            padding: 3px 8px;
            border: 1px solid #000;
            font-size: 10pt;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <!-- Header -->
    <div class="header">
        <div class="invoice-box">INVOICE</div>
        <div class="header-content">
            <h1>IUT Computer Society</h1>
            <h2>Islamic University of Technology</h2>
            <p>Board Bazar, Gazipur-1704, Dhaka, Bangladesh</p>
            <p>Email: iutcs@iut-dhaka.edu</p>
        </div>
    </div>

    <!-- Invoice Information -->
    <div class="invoice-info">
        <table>
            <tr>
                <td>Invoice Number:</td>
                <td><strong>INC-{{ str_pad($income->id, 6, '0', STR_PAD_LEFT) }}</strong></td>
            </tr>
            <tr>
                <td>Invoice Date:</td>
                <td>{{ now()->format('F d, Y') }}</td>
            </tr>
            <tr>
                <td>Income Date:</td>
                <td>{{ $income->received_date->format('F d, Y') }}</td>
            </tr>
            <tr>
                <td>Income Source:</td>
                <td><span class="badge">{{ strtoupper($income->source_name) }}</span></td>
            </tr>
            @if($income->event)
            <tr>
                <td>Event:</td>
                <td>{{ $income->event->name }}</td>
            </tr>
            @endif
            <tr>
                <td>Transaction ID:</td>
                <td>TX-{{ str_pad($income->transaction->id ?? 0, 6, '0', STR_PAD_LEFT) }}</td>
            </tr>
        </table>
    </div>

    <!-- Details Table -->
    <table class="details-table">
        <thead>
            <tr>
                <th style="width: 10%;">S/N</th>
                <th style="width: 50%;">Description</th>
                <th style="width: 20%;" class="text-right">Quantity</th>
                <th style="width: 20%;" class="text-right">Amount (BDT)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td>
                    <strong>{{ $income->source_name }}</strong>
                    @if($income->description)
                    <br><small>{{ $income->description }}</small>
                    @endif
                </td>
                <td class="text-right">1</td>
                <td class="text-right">{{ number_format($income->amount, 2) }}</td>
            </tr>
            <tr class="total-row">
                <td colspan="3" class="text-right"><strong>TOTAL AMOUNT</strong></td>
                <td class="text-right"><strong>BDT {{ number_format($income->amount, 2) }}</strong></td>
            </tr>
        </tbody>
    </table>

    <!-- Amount in Words -->
    <div class="amount-words">
        <strong>Amount in Words:</strong> {{ $amountInWords }} Taka Only
    </div>

    <!-- Signatures -->
    <div class="signatures">
        <div class="signature-block left">
            <div class="signature-line">
                
            </div>
            <div class="signature-label">
                Treasurer<br>
                IUT Computer Society
            </div>
        </div>
        <div style="display: table-cell; width: 10%;"></div>
        <div class="signature-block right">
            <div class="signature-line">
                
            </div>
            <div class="signature-label">
                President<br>
                IUT Computer Society
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>This is a computer-generated invoice and does not require a physical signature.</p>
        <p>Generated on {{ now()->format('F d, Y \a\t h:i A') }}</p>
    </div>

</body>
</html>
