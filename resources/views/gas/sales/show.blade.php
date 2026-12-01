@extends('master')

@section('heading')
<div class="page-header-left d-flex align-items-center">
    <div class="page-header-title">
        <h5 class="m-b-10 text-dark fw-bold">Customer Invoice #{{ $sale->invoice_number }}</h5>
    </div>
    <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('sales.index') }}">Sales</a></li>
        <li class="breadcrumb-item">Invoice #{{ $sale->invoice_number }}</li>
    </ul>
</div>
<div class="page-header-right ms-auto">
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('invoices.sale.print', $sale->id) }}" target="_blank" class="btn btn-outline-secondary">
            <i class="feather-printer me-1"></i> Print Invoice
        </a>
        <a href="{{ route('invoices.sale.pdf', $sale->id) }}" class="btn btn-outline-danger">
            <i class="feather-download me-1"></i> PDF
        </a>
        <a href="{{ route('sales.create') }}" class="btn btn-primary">
            <i class="feather-plus me-1"></i> New Sale
        </a>
    </div>
</div>
@endsection

@section('main')
<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <!-- Header Info -->
        <div class="d-flex justify-content-between align-items-start border-bottom pb-4 mb-4">
            <div>
                <h3 class="fw-bold text-primary mb-1">{{ $sale->company->name ?? 'Gas Distribution Solutions' }}</h3>
                @if($sale->dealer)
                <p class="text-muted mb-0">{{ $sale->dealer->name }} (Agency: {{ $sale->dealer->shop_name ?? '' }})</p>
                <p class="text-muted mb-0">Phone: {{ $sale->dealer->phone ?? '-' }}</p>
                @else
                <p class="text-muted mb-0"><span class="badge bg-soft-primary text-primary">Direct Company Supply</span></p>
                <p class="text-muted mb-0">Phone: {{ $sale->company->phone ?? '-' }}</p>
                @endif
            </div>
            <div class="text-end">
                <span class="badge bg-success fs-14 px-3 py-2 mb-2">TAX & DELIVERY INVOICE</span>
                <h4 class="fw-bold mb-0 text-dark">Invoice #: {{ $sale->invoice_number }}</h4>
                <span class="text-muted">Date: {{ $sale->date->format('d-m-Y') }}</span>
            </div>
        </div>

        <!-- Customer Info -->
        <div class="row mb-4">
            <div class="col-sm-6">
                <h6 class="text-muted text-uppercase fs-12 fw-bold mb-2">Customer Details:</h6>
                <h5 class="fw-bold text-dark mb-1">{{ $sale->customer->name ?? '-' }}</h5>
                <p class="mb-1 text-muted">Contact: {{ $sale->customer->contact_person ?? '-' }}</p>
                <p class="mb-1 text-muted">Phone: {{ $sale->customer->phone ?? '-' }}</p>
                <p class="mb-0 text-muted">Address: {{ $sale->customer->address ?? '-' }}</p>
            </div>
            <div class="col-sm-6 text-sm-end">
                <h6 class="text-muted text-uppercase fs-12 fw-bold mb-2">Transaction Details:</h6>
                <p class="mb-1"><strong>Payment Status:</strong> 
                    @if($sale->payment_status === 'paid')
                    <span class="badge bg-success">Paid</span>
                    @elseif($sale->payment_status === 'partial')
                    <span class="badge bg-warning">Partially Paid</span>
                    @else
                    <span class="badge bg-danger">Unpaid</span>
                    @endif
                </p>
                <p class="mb-1"><strong>Payment Method:</strong> <span class="badge bg-secondary text-uppercase">{{ $sale->payment_method }}</span></p>
                <p class="mb-0"><strong>Cylinders Issued:</strong> <span class="badge bg-soft-success text-success fs-13">+{{ $sale->total_cylinders_issued }}</span></p>
                <p class="mb-0"><strong>Cylinders Returned:</strong> <span class="badge bg-soft-warning text-warning fs-13">-{{ $sale->total_cylinders_returned }}</span></p>
            </div>
        </div>

        <!-- Table of Items -->
        <div class="table-responsive mb-4">
            <table class="table table-bordered align-middle text-center">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th class="text-start">Gas Type</th>
                        <th>Cylinder Size</th>
                        <th>Issued Qty</th>
                        <th>Returned Empties</th>
                        <th class="text-end">Unit Rate (PKR)</th>
                        <th class="text-end">Line Amount (PKR)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sale->items as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="text-start fw-bold">{{ $item->gasType->name ?? '-' }}</td>
                        <td><span class="badge bg-primary fs-12">{{ $item->cylinderSize->size_label ?? '-' }}</span></td>
                        <td class="fw-bold fs-14 text-success">+{{ $item->quantity_issued }}</td>
                        <td class="fw-bold fs-14 text-warning">-{{ $item->empty_returned_qty }}</td>
                        <td class="text-end">PKR {{ number_format($item->unit_rate, 2) }}</td>
                        <td class="text-end fw-bold">PKR {{ number_format($item->total_amount, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="table-light fw-bold">
                    <tr>
                        <td colspan="5" class="text-end">Total Sale Amount:</td>
                        <td colspan="2" class="text-end fs-15 text-primary">PKR {{ number_format($sale->net_amount, 2) }}</td>
                    </tr>
                    <tr>
                        <td colspan="5" class="text-end text-success">Amount Received:</td>
                        <td colspan="2" class="text-end text-success">PKR {{ number_format($sale->paid_amount, 2) }}</td>
                    </tr>
                    <tr>
                        <td colspan="5" class="text-end text-danger">Outstanding Balance:</td>
                        <td colspan="2" class="text-end text-danger fs-14">PKR {{ number_format($sale->net_amount - $sale->paid_amount, 2) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="row pt-4 mt-4 border-top">
            <div class="col-6 text-center">
                <br><br>
                <div class="border-top d-inline-block px-5 pt-1 text-muted">Customer's Signature</div>
            </div>
            <div class="col-6 text-center">
                <br><br>
                <div class="border-top d-inline-block px-5 pt-1 text-muted">Authorized Cashier / Stamp</div>
            </div>
        </div>
    </div>
</div>
@endsection