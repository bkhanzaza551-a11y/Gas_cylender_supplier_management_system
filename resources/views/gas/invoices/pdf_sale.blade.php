<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Customer Invoice #{{ $sale->invoice_number }}</title>
    <style>
        body { font-family: 'DejaVu Sans', 'Helvetica Neue', Arial, sans-serif; margin: 20px; color: #333; font-size: 13px; }
        .header { border-bottom: 2px solid #198754; padding-bottom: 10px; margin-bottom: 20px; }
        .title { font-size: 20px; font-weight: bold; color: #198754; text-transform: uppercase; }
        .info-table { width: 100%; margin-bottom: 20px; }
        .info-table td { vertical-align: top; }
        .data-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .data-table th, .data-table td { border: 1px solid #ccc; padding: 8px; text-align: center; }
        .data-table th { background-color: #f2f9f4; color: #198754; }
        .text-start { text-align: left !important; }
        .text-end { text-align: right !important; }
        .fw-bold { font-weight: bold; }
        .footer-signs { margin-top: 50px; width: 100%; }
        .sign-box { border-top: 1px solid #777; width: 200px; text-align: center; padding-top: 5px; margin: 0 auto; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom: 15px;">
        <button onclick="window.print()" style="padding: 8px 16px; background: #198754; color: #fff; border: none; cursor: pointer; border-radius: 4px;">Print Invoice</button>
        <button onclick="window.close()" style="padding: 8px 16px; background: #888; color: #fff; border: none; cursor: pointer; border-radius: 4px;">Close</button>
    </div>

    <div class="header">
        <table style="width: 100%;">
            <tr>
                <td>
                    <div class="title">{{ $sale->company->name ?? 'Gas Distribution Agency' }}</div>
                    @if($sale->dealer)
                    <div>Branch: {{ $sale->dealer->shop_name ?? '' }} ({{ $sale->dealer->name ?? '' }})</div>
                    <div>Phone: {{ $sale->dealer->phone ?? '-' }}</div>
                    @else
                    <div><strong>Direct Company Supply</strong></div>
                    <div>Phone: {{ $sale->company->phone ?? '-' }}</div>
                    @endif
                </td>
                <td class="text-end">
                    <h2 style="margin: 0; color: #198754;">COMMERCIAL INVOICE</h2>
                    <div><strong>Invoice #:</strong> {{ $sale->invoice_number }}</div>
                    <div><strong>Date:</strong> {{ $sale->date->format('d-m-Y') }}</div>
                </td>
            </tr>
        </table>
    </div>

    <table class="info-table">
        <tr>
            <td style="width: 55%;">
                <strong>CUSTOMER DETAILS:</strong><br>
                <span class="fw-bold">{{ $sale->customer->name ?? '-' }}</span><br>
                Contact: {{ $sale->customer->contact_person ?? '-' }}<br>
                Address: {{ $sale->customer->address ?? '-' }}<br>
                Phone: {{ $sale->customer->phone ?? '-' }}
            </td>
            <td style="width: 45%;" class="text-end">
                <strong>TERMS:</strong><br>
                Status: {{ strtoupper($sale->payment_status) }}<br>
                Method: {{ strtoupper($sale->payment_method) }}<br>
                Cylinders Issued: +{{ $sale->total_cylinders_issued }}<br>
                Empties Returned: -{{ $sale->total_cylinders_returned }}
            </td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th>#</th>
                <th class="text-start">Gas Type</th>
                <th>Cylinder Size</th>
                <th>Issued (Qty)</th>
                <th>Returned (Empty)</th>
                <th class="text-end">Rate (PKR)</th>
                <th class="text-end">Total Amount (PKR)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sale->items as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td class="text-start fw-bold">{{ $item->gasType->name ?? '-' }}</td>
                <td>{{ $item->cylinderSize->size_label ?? '-' }}</td>
                <td class="fw-bold">+{{ $item->quantity_issued }}</td>
                <td>-{{ $item->empty_returned_qty }}</td>
                <td class="text-end">{{ number_format($item->unit_rate, 2) }}</td>
                <td class="text-end fw-bold">{{ number_format($item->total_amount, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="fw-bold">
                <td colspan="5" class="text-end">Total Amount:</td>
                <td colspan="2" class="text-end">PKR {{ number_format($sale->net_amount, 2) }}</td>
            </tr>
            <tr>
                <td colspan="5" class="text-end fw-bold">Amount Paid:</td>
                <td colspan="2" class="text-end fw-bold">PKR {{ number_format($sale->paid_amount, 2) }}</td>
            </tr>
            <tr>
                <td colspan="5" class="text-end fw-bold">Outstanding Balance:</td>
                <td colspan="2" class="text-end fw-bold">PKR {{ number_format($sale->net_amount - $sale->paid_amount, 2) }}</td>
            </tr>
        </tfoot>
    </table>

    <table class="footer-signs">
        <tr>
            <td style="width: 50%;">
                <div class="sign-box">Customer's Signature</div>
            </td>
            <td style="width: 50%;">
                <div class="sign-box">Authorized Cashier / Stamp</div>
            </td>
        </tr>
    </table>
</body>
</html>