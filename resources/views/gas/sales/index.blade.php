@extends('master')

@section('heading')
<div class="page-header-left d-flex align-items-center">
    <div class="page-header-title">
        <h5 class="m-b-10 text-dark fw-bold">Customer Sales & Cylinder Issues</h5>
    </div>
    <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
        <li class="breadcrumb-item">Sales</li>
    </ul>
</div>
<div class="page-header-right ms-auto">
    <a href="{{ route('sales.create') }}" class="btn btn-primary">
        <i class="feather-plus me-1"></i> New Customer Invoice
    </a>
</div>
@endsection

@section('main')
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <strong>Success!</strong> {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('sales.index') }}" class="row g-3 align-items-end">
            <div class="col-md-5">
                <label class="form-label fw-bold">Customer:</label>
                <select name="customer_id" class="form-select">
                    <option value="">-- All Customers --</option>
                    @foreach($customers as $c)
                    <option value="{{ $c->id }}" {{ request('customer_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-5">
                <label class="form-label fw-bold">Search Invoice #:</label>
                <input type="text" name="search" class="form-control" placeholder="e.g. INV-5001" value="{{ request('search') }}">
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100"><i class="feather-search me-1"></i> Search</button>
                <a href="{{ route('sales.index') }}" class="btn btn-light"><i class="feather-refresh-cw"></i></a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-bottom">
        <h5 class="card-title mb-0 fw-bold"><i class="feather-shopping-cart text-primary me-2"></i>Sales & Delivery Records</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Invoice #</th>
                        <th>Date</th>
                        <th>Customer</th>
                        <th class="text-center">Issued Cylinders</th>
                        <th class="text-center">Returned Empties</th>
                        <th class="text-end">Sale Amount</th>
                        <th class="text-end">Paid Amount</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sales as $s)
                    <tr>
                        <td>
                            <a href="{{ route('sales.show', $s->id) }}" class="fw-bold text-primary">
                                #{{ $s->invoice_number }}
                            </a>
                        </td>
                        <td>{{ $s->date->format('d M Y') }}</td>
                        <td>
                            <div class="fw-bold text-dark">{{ $s->customer->name ?? '-' }}</div>
                            <small class="text-muted">{{ $s->customer->phone ?? '' }}</small>
                        </td>
                        <td class="text-center"><span class="badge bg-soft-success text-success fs-13">+{{ $s->total_cylinders_issued }}</span></td>
                        <td class="text-center"><span class="badge bg-soft-warning text-warning fs-13">-{{ $s->total_cylinders_returned }}</span></td>
                        <td class="text-end fw-bold">PKR {{ number_format($s->net_amount, 2) }}</td>
                        <td class="text-end text-success fw-bold">PKR {{ number_format($s->paid_amount, 2) }}</td>
                        <td>
                            @if($s->payment_status === 'paid')
                            <span class="badge bg-success">Paid</span>
                            @elseif($s->payment_status === 'partial')
                            <span class="badge bg-warning">Partial</span>
                            @else
                            <span class="badge bg-danger">Unpaid (Credit)</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('sales.show', $s->id) }}" class="btn btn-sm btn-outline-primary me-1" title="View Invoice">
                                <i class="feather-eye"></i>
                            </a>
                            <a href="{{ route('invoices.sale.print', $s->id) }}" target="_blank" class="btn btn-sm btn-outline-secondary me-1" title="Print Invoice">
                                <i class="feather-printer"></i>
                            </a>
                            <a href="{{ route('invoices.sale.pdf', $s->id) }}" class="btn btn-sm btn-outline-danger" title="PDF">
                                <i class="feather-download"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-4 text-muted">No customer sales recorded yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $sales->links() }}</div>
    </div>
</div>
@endsection