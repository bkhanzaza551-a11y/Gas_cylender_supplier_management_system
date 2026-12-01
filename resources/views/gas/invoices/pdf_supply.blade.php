<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Supply Challan - DC #{{ $supply->dc_number }}</title>
    <style>
        body { font-family: 'DejaVu Sans', 'Helvetica Neue', Arial, sans-serif; margin: 20px; color: #333; font-size: 13px; }
        .header { border-bottom: 2px solid #204080; padding-bottom: 10px; margin-bottom: 20px; }
        .title { font-size: 20px; font-weight: bold; color: #204080; text-transform: uppercase; }
        .info-table { width: 100%; margin-bottom: 20px; }
        .info-table td { vertical-align: top; }
        .data-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .data-table th, .data-table td { border: 1px solid #ccc; padding: 8px; text-align: center; }
        .data-table th { background-color: #f2f5f9; color: #204080; }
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
        <button onclick="window.print()" style="padding: 8px 16px; background: #204080; color: #fff; border: none; cursor: pointer; border-radius: 4px;">Print Challan</button>
        <button onclick="window.close()" style="padding: 8px 16px; background: #888; color: #fff; border: none; cursor: pointer; border-radius: 4px;">Close</button>
    </div>

    <div class="header">
        <table style="width: 100%;">
            <tr>
                <td>
                    <div class="title">{{ $supply->company->name ?? 'Gas Distribution Solutions' }}</div>
                    <div>{{ $supply->company->address ?? '' }}</div>
                    <div>Phone: {{ $supply->company->phone ?? '' }} | NTN: {{ $supply->company->ntn_tax_no ?? '-' }}</div>
                </td>
                <td class="text-end">
                    <h2 style="margin: 0; color: #204080;">DELIVERY CHALLAN</h2>
                    <div><strong>DC #:</strong> {{ $supply->dc_number }}</div>
                    <div><strong>Date:</strong> {{ $supply->date->format('d-m-Y') }}</div>
                </td>
            </tr>
        </table>
    </div>

    <table class="info-table">
        <tr>
            <td style="width: 55%;">
                <strong>DELIVERED TO (DEALER):</strong><br>
                <span class="fw-bold">{{ $supply->dealer->name ?? '-' }}</span><br>
                {{ $supply->dealer->shop_name ?? '' }}<br>
                {{ $supply->dealer->address ?? '' }}<br>
                Phone: {{ $supply->dealer->phone ?? '-' }}
            </td>
            <td style="width: 45%;" class="text-end">
                <strong>TERMS & DISPATCH:</strong><br>
                Payment: {{ strtoupper($supply->payment_method) }}<br>
                Total Cylinders: {{ $supply->total_cylinders }}<br>
                Reference Notes: {{ $supply->notes ?? '-' }}
            </td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th>#</th>
                <th class="text-start">Gas Type</th>
                <th>Size</th>
                <th>Filled Supplied</th>
                <th>Empty Returned</th>
                <th class="text-end">Rate (PKR)</th>
                <th class="text-end">Amount (PKR)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($supply->items as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td class="text-start fw-bold">{{ $item->gasType->name ?? '-' }}</td>
                <td>{{ $item->cylinderSize->size_label ?? '-' }}</td>
                <td class="fw-bold">{{ $item->filled_qty_supplied }}</td>
                <td>{{ $item->empty_qty_returned }}</td>
                <td class="text-end">{{ number_format($item->unit_rate, 2) }}</td>
                <td class="text-end fw-bold">{{ number_format($item->total_amount, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="fw-bold">
                <td colspan="3" class="text-end">TOTALS:</td>
                <td>{{ $supply->total_cylinders }}</td>
                <td>{{ $supply->items->sum('empty_qty_returned') }}</td>
                <td class="text-end">Total Amount:</td>
                <td class="text-end">PKR {{ number_format($supply->net_amount, 2) }}</td>
            </tr>
            @if($supply->paid_amount > 0)
            <tr>
                <td colspan="6" class="text-end fw-bold">Amount Paid:</td>
                <td class="text-end fw-bold">PKR {{ number_format($supply->paid_amount, 2) }}</td>
            </tr>
            <tr>
                <td colspan="6" class="text-end fw-bold">Net Balance Due:</td>
                <td class="text-end fw-bold">PKR {{ number_format($supply->net_amount - $supply->paid_amount, 2) }}</td>
            </tr>
            @endif
        </tfoot>
    </table>

    <table class="footer-signs">
        <tr>
            <td style="width: 50%;">
                <div class="sign-box">Receiver's Signature & Stamp</div>
            </td>
            <td style="width: 50%;">
                <div class="sign-box">Authorized Signatory / Plant</div>
            </td>
        </tr>
    </table>
</body>
</html>