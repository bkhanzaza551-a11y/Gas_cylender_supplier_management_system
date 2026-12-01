@extends('master')

@section('heading')
<div class="page-header-left d-flex align-items-center">
    <div class="page-header-title">
        <h5 class="m-b-10 text-dark fw-bold">Comprehensive Cylinder Stock Report</h5>
    </div>
    <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
        <li class="breadcrumb-item">Stock Report</li>
    </ul>
</div>
<div class="page-header-right ms-auto">
    <button onclick="window.print()" class="btn btn-outline-secondary">
        <i class="feather-printer me-1"></i> Print Report
    </button>
</div>
@endsection

@section('main')
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('reports.inventory') }}" class="row g-3 align-items-end">
            <div class="col-md-5">
                <label class="form-label fw-bold">Location / Dealer:</label>
                <select name="dealer_id" class="form-select">
                    <option value="">All Locations</option>
                    @foreach($dealers as $d)
                    <option value="{{ $d->id }}" {{ request('dealer_id') == $d->id ? 'selected' : '' }}>{{ $d->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-5">
                <label class="form-label fw-bold">Gas Type:</label>
                <select name="gas_type_id" class="form-select">
                    <option value="">All Gases</option>
                    @foreach($gasTypes as $g)
                    <option value="{{ $g->id }}" {{ request('gas_type_id') == $g->id ? 'selected' : '' }}>{{ $g->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100"><i class="feather-filter me-1"></i> Filter</button>
                <a href="{{ route('reports.inventory') }}" class="btn btn-light"><i class="feather-refresh-cw"></i></a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-bottom">
        <h5 class="card-title mb-0 fw-bold"><i class="feather-bar-chart-2 text-primary me-2"></i>Detailed Physical Inventory By Status</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-bordered align-middle mb-0 text-center">
                <thead class="table-light">
                    <tr>
                        <th class="text-start">Location</th>
                        <th class="text-start">Gas Type</th>
                        <th>Cylinder Size</th>
                        <th class="text-success">Filled (Available)</th>
                        <th class="text-warning">Empty (Warehouse)</th>
                        <th class="text-primary">Sent for Filling (Plant)</th>
                        <th class="text-info">With Customers</th>
                        <th class="text-danger">Damaged</th>
                        <th class="bg-secondary text-white">Total Owned</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($inventories as $inv)
                    <tr>
                        <td class="text-start fw-semibold">{{ $inv->dealer->name ?? 'Main Plant Store' }}</td>
                        <td class="text-start fw-bold">{{ $inv->gasType->name ?? '-' }}</td>
                        <td><span class="badge bg-primary fs-12">{{ $inv->cylinderSize->size_label ?? '-' }}</span></td>
                        <td class="fw-bold text-success fs-14">{{ $inv->filled_qty }}</td>
                        <td class="fw-bold text-warning fs-14">{{ $inv->empty_qty }}</td>
                        <td class="fw-bold text-primary fs-14">{{ $inv->at_company_qty }}</td>
                        <td class="fw-bold text-info fs-14">{{ $inv->with_customers_qty }}</td>
                        <td class="fw-bold text-danger fs-14">{{ $inv->damaged_qty }}</td>
                        <td class="fw-bold fs-14 bg-light">{{ $inv->total_owned_qty }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-4 text-muted">No stock data matching criteria.</td>
                    </tr>
                    @endforelse
                </tbody>
                @if(count($inventories) > 0)
                <tfoot class="table-light fw-bold">
                    <tr>
                        <td colspan="3" class="text-end">TOTALS:</td>
                        <td class="text-success fs-14">{{ $inventories->sum('filled_qty') }}</td>
                        <td class="text-warning fs-14">{{ $inventories->sum('empty_qty') }}</td>
                        <td class="text-primary fs-14">{{ $inventories->sum('at_company_qty') }}</td>
                        <td class="text-info fs-14">{{ $inventories->sum('with_customers_qty') }}</td>
                        <td class="text-danger fs-14">{{ $inventories->sum('damaged_qty') }}</td>
                        <td class="fs-15 bg-light">{{ $inventories->sum('total_owned_qty') }}</td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    </div>
</div>
@endsection