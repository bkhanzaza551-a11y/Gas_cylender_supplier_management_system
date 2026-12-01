@extends('master')

@section('heading')
<div class="page-header-left d-flex align-items-center">
    <div class="page-header-title">
        <h5 class="m-b-10 text-dark fw-bold">Delivery Challan DC #{{ $supply->dc_number }}</h5>
    </div>
    <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('supplies.index') }}">Supplies</a></li>
        <li class="breadcrumb-item">DC #{{ $supply->dc_number }}</li>
    </ul>
</div>
<div class="page-header-right ms-auto">
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('invoices.supply.print', $supply->id) }}" target="_blank" class="btn btn-outline-secondary">
            <i class="feather-printer me-1"></i> Print Challan
        </a>
        <a href="{{ route('invoices.supply.pdf', $supply->id) }}" class="btn btn-outline-danger">
            <i class="feather-download me-1"></i> PDF
        </a>
        <a href="{{ route('supplies.create') }}" class="btn btn-primary">
            <i class="feather-plus me-1"></i> New Supply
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
                <h3 class="fw-bold text-primary mb-1">{{ $supply->company->name ?? 'Gas & Industrial Distribution' }}</h3>
                <p class="text-muted mb-0">{{ $supply->company->address ?? '' }}</p>
                <p class="text-muted mb-0">Phone: {{ $supply->company->phone ?? '' }} | NTN: {{ $supply->company->ntn_tax_no ?? '-' }}</p>
            </div>
            <div class="text-end">
                <span class="badge bg-primary fs-14 px-3 py-2 mb-2">DELIVERY CHALLAN</span>
                <h4 class="fw-bold mb-0 text-dark">DC #: {{ $supply->dc_number }}</h4>
                <span class="text-muted">Date: {{ $supply->date->format('d-m-Y') }}</span>
            </div>
        </div>

        <!-- Dealer Info -->
        <div class="row mb-4">
            <div class="col-sm-6">
                <h6 class="text-muted text-uppercase fs-12 fw-bold mb-2">Supplied To (Dealer):</h6>
                <h5 class="fw-bold text-dark mb-1">{{ $supply->dealer->name ?? '-' }}</h5>
                <p class="mb-1 text-muted">{{ $supply->dealer->shop_name ?? '' }}</p>
                <p class="mb-1 text-muted">{{ $supply->dealer->address ?? '' }}</p>
                <p class="mb-0 text-muted">Phone: {{ $supply->dealer->phone ?? '-' }}</p>
            </div>
            <div class="col-sm-6 text-sm-end">
                <h6 class="text-muted text-uppercase fs-12 fw-bold mb-2">Dispatch Details:</h6>
                <p class="mb-1"><strong>Payment Terms:</strong> <span class="badge bg-secondary text-uppercase">{{ $supply->payment_method }}</span></p>
                <p class="mb-1"><strong>Total Cylinders:</strong> <span class="badge bg-soft-primary text-primary fs-13">{{ $supply->total_cylinders }}</span></p>
                @if($supply->notes)
                <p class="mb-0 text-muted"><strong>Notes:</strong> {{ $supply->notes }}</p>
                @endif
            </div>
        </div>

        <!-- Table of Items -->
        <div class="table-responsive mb-4">
            <table class="table table-bordered align-middle text-center">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th class="text-start">Gas / Product</th>
                        <th>Cylinder Size</th>
                        <th>Supplied (Filled)</th>
                        <th>Returned (Empty)</th>
                        <th class="text-end">Rate (PKR)</th>
                        <th class="text-end">Total (PKR)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($supply->items as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="text-start fw-bold">{{ $item->gasType->name ?? '-' }}</td>
                        <td><span class="badge bg-primary fs-12">{{ $item->cylinderSize->size_label ?? '-' }}</span></td>
                        <td class="fw-bold fs-14 text-success">{{ $item->filled_qty_supplied }}</td>
                        <td class="fw-bold fs-14 text-warning">{{ $item->empty_qty_returned }}</td>
                        <td class="text-end">PKR {{ number_format($item->unit_rate, 2) }}</td>
                        <td class="text-end fw-bold">PKR {{ number_format($item->total_amount, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="table-light fw-bold">
                    <tr>
                        <td colspan="3" class="text-end">Grand Totals:</td>
                        <td class="text-success fs-14">{{ $supply->total_cylinders }} Cylinders</td>
                        <td class="text-warning fs-14">{{ $supply->items->sum('empty_qty_returned') }} Empties</td>
                        <td class="text-end">Net Payable:</td>
                        <td class="text-end fs-15 text-primary">PKR {{ number_format($supply->net_amount, 2) }}</td>
                    </tr>
                    @if($supply->paid_amount > 0)
                    <tr>
                        <td colspan="6" class="text-end text-success">Amount Paid / Advance:</td>
                        <td class="text-end text-success">PKR {{ number_format($supply->paid_amount, 2) }}</td>
                    </tr>
                    <tr>
                        <td colspan="6" class="text-end text-danger">Remaining Balance:</td>
                        <td class="text-end text-danger fs-14">PKR {{ number_format($supply->net_amount - $supply->paid_amount, 2) }}</td>
                    </tr>
                    @endif
                </tfoot>
            </table>
        </div>

        <div class="row pt-4 mt-4 border-top">
            <div class="col-6 text-center">
                <br><br>
                <div class="border-top d-inline-block px-5 pt-1 text-muted">Receiver's Signature & Stamp</div>
            </div>
            <div class="col-6 text-center">
                <br><br>
                <div class="border-top d-inline-block px-5 pt-1 text-muted">Authorized Signature & Stamp</div>
            </div>
        </div>
    </div>
</div>
@endsection