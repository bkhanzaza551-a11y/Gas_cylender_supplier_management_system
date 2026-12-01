@extends('master')

@section('heading')
<div class="page-header-left d-flex align-items-center">
    <div class="page-header-title">
        <h5 class="m-b-10 text-dark fw-bold">Multi-Status Cylinder Inventory</h5>
    </div>
    <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
        <li class="breadcrumb-item">Inventory</li>
    </ul>
</div>
<div class="page-header-right ms-auto">
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('inventory.movements') }}" class="btn btn-outline-secondary">
            <i class="feather-activity me-1"></i> Movement Log
        </a>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#adjustStockModal">
            <i class="feather-sliders me-1"></i> Stock Adjustment
        </button>
    </div>
</div>
@endsection

@section('main')
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <strong>Success!</strong> {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<!-- Filter Bar -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('inventory.index') }}" class="row g-3 align-items-end">
            @if(!$isDealer)
            <div class="col-md-3">
                <label class="form-label fw-bold">Dealer Location:</label>
                <select name="dealer_id" class="form-select">
                    <option value="">All Locations / Main Store</option>
                    @foreach($dealers as $d)
                    <option value="{{ $d->id }}" {{ request('dealer_id') == $d->id ? 'selected' : '' }}>{{ $d->name }}</option>
                    @endforeach
                </select>
            </div>
            @endif
            <div class="{{ $isDealer ? 'col-md-5' : 'col-md-3' }}">
                <label class="form-label fw-bold">Gas Type:</label>
                <select name="gas_type_id" class="form-select">
                    <option value="">All Gases</option>
                    @foreach($gasTypes as $g)
                    <option value="{{ $g->id }}" {{ request('gas_type_id') == $g->id ? 'selected' : '' }}>{{ $g->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="{{ $isDealer ? 'col-md-5' : 'col-md-3' }}">
                <label class="form-label fw-bold">Cylinder Size:</label>
                <select name="cylinder_size_id" class="form-select">
                    <option value="">All Sizes</option>
                    @foreach($cylinderSizes as $s)
                    <option value="{{ $s->id }}" {{ request('cylinder_size_id') == $s->id ? 'selected' : '' }}>{{ $s->size_label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="{{ $isDealer ? 'col-md-2' : 'col-md-3' }} d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100"><i class="feather-filter me-1"></i> Filter</button>
                <a href="{{ route('inventory.index') }}" class="btn btn-light"><i class="feather-refresh-cw"></i></a>
            </div>
        </form>
    </div>
</div>

<!-- Stock Table -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0 fw-bold">
            <i class="feather-box text-primary me-2"></i>{{ $isDealer ? 'Agency Cylinders Stock Position' : 'Stock Position By Gas & Cylinder Size' }}
        </h5>
        <span class="fs-12 text-muted">Real-time status breakdown</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 text-center">
                <thead class="table-light text-uppercase fs-11">
                    <tr>
                        @if(!$isDealer)
                        <th class="text-start">Location / Store</th>
                        @endif
                        <th class="text-start">Gas Type</th>
                        <th>Size</th>
                        <th class="bg-soft-secondary">Total Owned</th>
                        <th class="bg-soft-success text-success">Filled (Available)</th>
                        <th class="bg-soft-warning text-warning">Empty (Warehouse)</th>
                        <th class="bg-soft-primary text-primary">At Company (Refill)</th>
                        <th class="bg-soft-info text-info">With Customers</th>
                        <th class="bg-soft-danger text-danger">Damaged / Lost</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($inventories as $inv)
                    <tr>
                        @if(!$isDealer)
                        <td class="text-start fw-semibold">{{ $inv->dealer->name ?? 'Main Plant / Store' }}</td>
                        @endif
                        <td class="text-start fw-bold text-dark">{{ $inv->gasType->name ?? '-' }}</td>
                        <td><span class="badge bg-primary fs-12">{{ $inv->cylinderSize->size_label ?? '-' }}</span></td>
                        <td class="fw-bold fs-14">{{ $inv->total_owned_qty }}</td>
                        <td class="fw-bold text-success fs-14">{{ $inv->filled_qty }}</td>
                        <td class="fw-bold text-warning fs-14">{{ $inv->empty_qty }}</td>
                        <td class="fw-bold text-primary fs-14">{{ $inv->at_company_qty }}</td>
                        <td class="fw-bold text-info fs-14">{{ $inv->with_customers_qty }}</td>
                        <td class="fw-bold text-danger fs-14">{{ $inv->damaged_qty }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ $isDealer ? 8 : 9 }}" class="text-center py-4 text-muted">No inventory records found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Stock Adjustment Modal -->
<div class="modal fade" id="adjustStockModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('inventory.adjust') }}" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Manual Stock Adjustment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                @if($isDealer)
                <input type="hidden" name="dealer_id" value="{{ auth()->user()->dealer_id }}">
                @else
                <div class="mb-3">
                    <label class="form-label fw-bold">Warehouse / Dealer Location</label>
                    <select name="dealer_id" class="form-select">
                        <option value="">Main Store / Company Plant</option>
                        @foreach($dealers as $d)
                        <option value="{{ $d->id }}">{{ $d->name }}</option>
                        @endforeach
                    </select>
                </div>
                @endif
                <div class="row">
                    <div class="col-6 mb-3">
                        <label class="form-label fw-bold">Gas Type <span class="text-danger">*</span></label>
                        <select name="gas_type_id" class="form-select" required>
                            @foreach($gasTypes as $g)
                            <option value="{{ $g->id }}">{{ $g->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6 mb-3">
                        <label class="form-label fw-bold">Cylinder Size <span class="text-danger">*</span></label>
                        <select name="cylinder_size_id" class="form-select" required>
                            @foreach($cylinderSizes as $s)
                            <option value="{{ $s->id }}">{{ $s->size_label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div class="col-6 mb-3">
                        <label class="form-label fw-bold">Actual Filled Count</label>
                        <input type="number" name="filled_qty" class="form-control" value="0" min="0" required>
                    </div>
                    <div class="col-6 mb-3">
                        <label class="form-label fw-bold">Actual Empty Count</label>
                        <input type="number" name="empty_qty" class="form-control" value="0" min="0" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Damaged / Condemned Count</label>
                    <input type="number" name="damaged_qty" class="form-control" value="0" min="0">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Reason / Notes</label>
                    <textarea name="notes" class="form-control" rows="2" placeholder="e.g. Physical stock count audit..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Apply Adjustment</button>
            </div>
        </form>
    </div>
</div>
@endsection