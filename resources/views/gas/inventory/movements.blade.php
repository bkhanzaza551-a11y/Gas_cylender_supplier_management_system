@extends('master')

@section('heading')
<div class="page-header-left d-flex align-items-center">
    <div class="page-header-title">
        <h5 class="m-b-10 text-dark fw-bold">Inventory Movement Audit Trail</h5>
    </div>
    <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('inventory.index') }}">Inventory</a></li>
        <li class="breadcrumb-item">Movements</li>
    </ul>
</div>
<div class="page-header-right ms-auto">
    <a href="{{ route('inventory.index') }}" class="btn btn-outline-primary">
        <i class="feather-box me-1"></i> Stock Overview
    </a>
</div>
@endsection

@section('main')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-bottom">
        <h5 class="card-title mb-0 fw-bold"><i class="feather-activity text-primary me-2"></i>Physical Movement History</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size: 13px;">
                <thead class="table-light">
                    <tr>
                        <th>Date & Time</th>
                        <th>Movement Type</th>
                        <th>Gas & Size</th>
                        <th>Store Location</th>
                        <th class="text-center">Filled Chg</th>
                        <th class="text-center">Empty Chg</th>
                        <th class="text-center">At Company Chg</th>
                        <th class="text-center">With Cust Chg</th>
                        <th>Reference / Notes</th>
                        <th>User</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($movements as $m)
                    <tr>
                        <td>{{ $m->created_at->format('d M Y, h:i A') }}</td>
                        <td>
                            <span class="badge bg-soft-primary text-primary font-monospace">{{ $m->movement_type }}</span>
                        </td>
                        <td class="fw-bold">
                            {{ $m->inventory->gasType->name ?? '-' }} ({{ $m->inventory->cylinderSize->size_label ?? '-' }})
                        </td>
                        <td>{{ $m->inventory->dealer->name ?? 'Main Plant' }}</td>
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
                        <td><small>{{ $m->creator->name ?? 'System' }}</small></td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="text-center py-4 text-muted">No movement records recorded.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">
            {{ $movements->links() }}
        </div>
    </div>
</div>
@endsection