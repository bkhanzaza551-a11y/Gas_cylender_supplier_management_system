@extends('master')

@section('heading')
<div class="page-header-left d-flex align-items-center">
    <div class="page-header-title">
        <h5 class="m-b-10 text-dark fw-bold">Customer Cylinder Returns</h5>
    </div>
    <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
        <li class="breadcrumb-item">Cylinder Returns</li>
    </ul>
</div>
<div class="page-header-right ms-auto">
    <a href="{{ route('customer-returns.create') }}" class="btn btn-primary">
        <i class="feather-plus me-1"></i> Receive Empty Cylinders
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

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-bottom">
        <h5 class="card-title mb-0 fw-bold"><i class="feather-corner-down-left text-primary me-2"></i>Empty Cylinders Received from Customers</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Return Slip #</th>
                        <th>Date</th>
                        <th>Customer</th>
                        <th>Returned Cylinders Breakdown</th>
                        <th class="text-center">Total Received</th>
                        <th>Notes</th>
                        <th>Received By</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($returns as $ret)
                    <tr>
                        <td class="fw-bold text-primary font-monospace">{{ $ret->return_number }}</td>
                        <td>{{ $ret->date->format('d M Y') }}</td>
                        <td class="fw-bold">{{ $ret->customer->name ?? '-' }}</td>
                        <td>
                            @foreach($ret->items as $item)
                            <span class="badge bg-light text-dark border mb-1">
                                {{ $item->gasType->name ?? '' }} ({{ $item->cylinderSize->size_label ?? '' }}): <strong>{{ $item->empty_qty_returned }}</strong>
                            </span>
                            @endforeach
                        </td>
                        <td class="text-center"><span class="badge bg-soft-success text-success fs-13">{{ $ret->total_cylinders_returned }} Empties</span></td>
                        <td><small class="text-muted">{{ $ret->notes ?? '-' }}</small></td>
                        <td><small>{{ $ret->creator->name ?? 'Staff' }}</small></td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">No cylinder returns recorded yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $returns->links() }}</div>
    </div>
</div>
@endsection