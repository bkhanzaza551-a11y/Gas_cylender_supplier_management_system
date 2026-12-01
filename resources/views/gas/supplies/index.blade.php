@extends('master')

@section('heading')
<div class="page-header-left d-flex align-items-center">
    <div class="page-header-title">
        <h5 class="m-b-10 text-dark fw-bold">B2B Gas Supplies (Delivery Challans)</h5>
    </div>
    <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
        <li class="breadcrumb-item">Supplies</li>
    </ul>
</div>
<div class="page-header-right ms-auto">
    @if(!$isDealer)
    <a href="{{ route('supplies.create') }}" class="btn btn-primary">
        <i class="feather-plus me-1"></i> New Supply DC
    </a>
    @endif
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
        <form method="GET" action="{{ route('supplies.index') }}" class="row g-3 align-items-end">
            @if(!$isDealer)
            <div class="col-md-5">
                <label class="form-label fw-bold">Filter by Dealer:</label>
                <select name="dealer_id" class="form-select">
                    <option value="">-- All Dealers --</option>
                    @foreach($dealers as $d)
                    <option value="{{ $d->id }}" {{ request('dealer_id') == $d->id ? 'selected' : '' }}>{{ $d->name }}</option>
                    @endforeach
                </select>
            </div>
            @endif
            <div class="{{ $isDealer ? 'col-md-10' : 'col-md-5' }}">
                <label class="form-label fw-bold">Search DC Number:</label>
                <input type="text" name="search" class="form-control" placeholder="e.g. 3320" value="{{ request('search') }}">
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100"><i class="feather-search me-1"></i> Search</button>
                <a href="{{ route('supplies.index') }}" class="btn btn-light"><i class="feather-refresh-cw"></i></a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-bottom">
        <h5 class="card-title mb-0 fw-bold"><i class="feather-truck text-primary me-2"></i>{{ $isDealer ? 'Delivery Challans Received From Plant' : 'Supply Delivery Challans' }}</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>DC Number</th>
                        <th>Date</th>
                        @if(!$isDealer)
                        <th>Dealer / Agency</th>
                        @endif
                        <th>Items Breakdown</th>
                        <th class="text-center">Total Cylinders</th>
                        <th class="text-end">Invoice Amount</th>
                        <th class="text-end">Paid Amount</th>
                        <th>Payment Mode</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($supplies as $s)
                    <tr>
                        <td>
                            <a href="{{ route('supplies.show', $s->id) }}" class="fw-bold text-primary">
                                #{{ $s->dc_number }}
                            </a>
                        </td>
                        <td>{{ $s->date->format('d M Y') }}</td>
                        @if(!$isDealer)
                        <td class="fw-bold">{{ $s->dealer->name ?? '-' }}</td>
                        @endif
                        <td>
                            @foreach($s->items as $item)
                            <span class="badge bg-light text-dark border mb-1">
                                {{ $item->gasType->name ?? '' }} ({{ $item->cylinderSize->size_label ?? '' }}): <strong>{{ $item->filled_qty_supplied }}</strong>
                            </span>
                            @endforeach
                        </td>
                        <td class="text-center"><span class="badge bg-soft-primary text-primary fs-13">{{ $s->total_cylinders }}</span></td>
                        <td class="text-end fw-bold">PKR {{ number_format($s->net_amount, 2) }}</td>
                        <td class="text-end text-success fw-bold">PKR {{ number_format($s->paid_amount, 2) }}</td>
                        <td><span class="badge bg-secondary text-uppercase">{{ $s->payment_method }}</span></td>
                        <td class="text-end">
                            <a href="{{ route('supplies.show', $s->id) }}" class="btn btn-sm btn-outline-primary me-1" title="View Challan">
                                <i class="feather-eye"></i>
                            </a>
                            <a href="{{ route('invoices.supply.print', $s->id) }}" target="_blank" class="btn btn-sm btn-outline-secondary me-1" title="Print DC">
                                <i class="feather-printer"></i>
                            </a>
                            <a href="{{ route('invoices.supply.pdf', $s->id) }}" class="btn btn-sm btn-outline-danger" title="Download PDF">
                                <i class="feather-download"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-4 text-muted">No supplies recorded yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $supplies->links() }}</div>
    </div>
</div>
@endsection