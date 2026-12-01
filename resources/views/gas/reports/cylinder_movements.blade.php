@extends('master')

@section('heading')
<div class="page-header-left d-flex align-items-center">
    <div class="page-header-title">
        <h5 class="m-b-10 text-dark fw-bold">Cylinder Movement Lifecycle Report</h5>
    </div>
    <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
        <li class="breadcrumb-item">Movement Audit</li>
    </ul>
</div>
<div class="page-header-right ms-auto">
    <button onclick="window.print()" class="btn btn-outline-secondary">
        <i class="feather-printer me-1"></i> Print Audit Trail
    </button>
</div>
@endsection

@section('main')
<!-- Filter bar -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('reports.movements') }}" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label fw-bold">Movement Type:</label>
                <select name="movement_type" class="form-select">
                    <option value="">All Types</option>
                    <option value="SUPPLY_IN" {{ request('movement_type') === 'SUPPLY_IN' ? 'selected' : '' }}>Company → Dealer (Supply)</option>
                    <option value="SEND_FILLING" {{ request('movement_type') === 'SEND_FILLING' ? 'selected' : '' }}>Dealer → Plant (Send Refill)</option>
                    <option value="RECEIVE_FILLING" {{ request('movement_type') === 'RECEIVE_FILLING' ? 'selected' : '' }}>Plant → Dealer (Recv Refill)</option>
                    <option value="SALE_OUT" {{ request('movement_type') === 'SALE_OUT' ? 'selected' : '' }}>Dealer → Customer (Sale)</option>
                    <option value="RETURN_IN" {{ request('movement_type') === 'RETURN_IN' ? 'selected' : '' }}>Customer → Dealer (Return)</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold">From Date:</label>
                <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold">To Date:</label>
                <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100"><i class="feather-filter me-1"></i> Filter</button>
                <a href="{{ route('reports.movements') }}" class="btn btn-light"><i class="feather-refresh-cw"></i></a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-bottom">
        <h5 class="card-title mb-0 fw-bold">
            <i class="feather-git-commit text-primary me-2"></i>Full Lifecycle: Company ↓ Dealer ↓ Customer ↓ Dealer ↓ Company
        </h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size: 13px;">
                <thead class="table-light">
                    <tr>
                        <th>Date & Time</th>
                        <th>Cycle Step</th>
                        <th>Gas & Cylinder Size</th>
                        <th>Location</th>
                        <th class="text-center">Filled Delta</th>
                        <th class="text-center">Empty Delta</th>
                        <th class="text-center">Plant Delta</th>
                        <th class="text-center">Customer Delta</th>
                        <th>Audit Reference</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($movements as $m)
                    <tr>
                        <td>{{ $m->created_at->format('d M Y, h:i A') }}</td>
                        <td><span class="badge bg-soft-primary text-primary font-monospace">{{ $m->movement_type }}</span></td>
                        <td class="fw-bold">{{ $m->inventory->gasType->name ?? '-' }} ({{ $m->inventory->cylinderSize->size_label ?? '-' }})</td>
                        <td>{{ $m->inventory->dealer->name ?? 'Plant' }}</td>
                        <td class="text-center fw-bold {{ $m->filled_change > 0 ? 'text-success' : ($m->filled_change < 0 ? 'text-danger' : 'text-muted') }}">
                            {{ $m->filled_change > 0 ? '+'.$m->filled_change : ($m->filled_change < 0 ? $m->filled_change : '-') }}
                        </td>
                        <td class="text-center fw-bold {{ $m->empty_change > 0 ? 'text-success' : ($m->empty_change < 0 ? 'text-danger' : 'text-muted') }}">
                            {{ $m->empty_change > 0 ? '+'.$m->empty_change : ($m->empty_change < 0 ? $m->empty_change : '-') }}
                        </td>
                        <td class="text-center fw-bold {{ $m->at_company_change > 0 ? 'text-primary' : ($m->at_company_change < 0 ? 'text-warning' : 'text-muted') }}">
                            {{ $m->at_company_change > 0 ? '+'.$m->at_company_change : ($m->at_company_change < 0 ? $m->at_company_change : '-') }}
                        </td>
                        <td class="text-center fw-bold {{ $m->with_customers_change > 0 ? 'text-info' : ($m->with_customers_change < 0 ? 'text-secondary' : 'text-muted') }}">
                            {{ $m->with_customers_change > 0 ? '+'.$m->with_customers_change : ($m->with_customers_change < 0 ? $m->with_customers_change : '-') }}
                        </td>
                        <td><small class="text-muted">{{ $m->notes ?? '-' }}</small></td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-4 text-muted">No cylinder movement records found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $movements->links() }}</div>
    </div>
</div>
@endsection