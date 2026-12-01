@extends('master')

@section('heading')
<div class="page-header-left d-flex align-items-center">
    <div class="page-header-title">
        <h5 class="m-b-10 text-dark fw-bold">
            @if($isDealer)
                <i class="feather-home text-primary me-2"></i>{{ $dealer->name ?? 'Shop' }} — Agency Dashboard
            @else
                Gas & Cylinder Operations Dashboard
            @endif
        </h5>
    </div>
    <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ $isDealer ? 'Agency' : 'Home' }}</a></li>
        <li class="breadcrumb-item">{{ $isDealer ? 'Shop Operations' : 'Operations Overview' }}</li>
    </ul>
</div>
<div class="page-header-right ms-auto">
    <div class="d-flex align-items-center gap-2">
        @if(!$isDealer)
        <a href="{{ route('dynamic-register.index') }}" class="btn btn-md btn-primary">
            <i class="feather-grid me-2"></i> Dynamic Register
        </a>
        <a href="{{ route('supplies.create') }}" class="btn btn-md btn-success">
            <i class="feather-plus me-2"></i> New DC Supply
        </a>
        @else
        <a href="{{ route('filling-orders.create') }}" class="btn btn-md btn-warning text-dark">
            <i class="feather-refresh-cw me-2"></i> Send for Refill
        </a>
        <a href="{{ route('customer-returns.create') }}" class="btn btn-md btn-secondary">
            <i class="feather-corner-down-left me-2"></i> Return Cylinders
        </a>
        @endif
        <a href="{{ route('sales.create') }}" class="btn btn-md btn-info text-white">
            <i class="feather-shopping-cart me-2"></i> New Sale
        </a>
    </div>
</div>
@endsection

@section('main')
<div class="row">
    <!-- Stat 1: Total Cylinders Owned -->
    <div class="col-xxl-3 col-md-6 mb-4">
        <div class="card stretch stretch-full border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="fs-12 text-muted fw-bold text-uppercase mb-1">
                            {{ $isDealer ? 'Shop Assigned Cylinders' : 'Total Owned Cylinders' }}
                        </div>
                        <h3 class="fw-bolder mb-1 text-primary">{{ number_format($inventoryStats->total_owned ?? 0) }}</h3>
                        <span class="fs-11 text-muted">{{ $isDealer ? 'Cylinders Under This Agency' : 'Capital Assets in Circulation' }}</span>
                    </div>
                    <div class="avatar-text avatar-lg bg-soft-primary text-primary rounded-circle">
                        <i class="feather-box fs-24"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stat 2: Filled In Stock (Available for Sale) -->
    <div class="col-xxl-3 col-md-6 mb-4">
        <div class="card stretch stretch-full border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="fs-12 text-muted fw-bold text-uppercase mb-1">
                            {{ $isDealer ? 'Filled Stock in Shop' : 'Filled Cylinders (In Stock)' }}
                        </div>
                        <h3 class="fw-bolder mb-1 text-success">{{ number_format($inventoryStats->total_filled ?? 0) }}</h3>
                        <span class="badge bg-soft-success text-success fs-11">Available for Delivery</span>
                    </div>
                    <div class="avatar-text avatar-lg bg-soft-success text-success rounded-circle">
                        <i class="feather-check-circle fs-24"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stat 3: Empty In Warehouse -->
    <div class="col-xxl-3 col-md-6 mb-4">
        <div class="card stretch stretch-full border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="fs-12 text-muted fw-bold text-uppercase mb-1">
                            {{ $isDealer ? 'Empty in Shop' : 'Empty Cylinders (Warehouse)' }}
                        </div>
                        <h3 class="fw-bolder mb-1 text-warning">{{ number_format($inventoryStats->total_empty ?? 0) }}</h3>
                        <span class="badge bg-soft-warning text-warning fs-11">Waiting for Refill</span>
                    </div>
                    <div class="avatar-text avatar-lg bg-soft-warning text-warning rounded-circle">
                        <i class="feather-refresh-ccw fs-24"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stat 4: Cylinders With Customers -->
    <div class="col-xxl-3 col-md-6 mb-4">
        <div class="card stretch stretch-full border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="fs-12 text-muted fw-bold text-uppercase mb-1">
                            {{ $isDealer ? 'With My Customers' : 'With Customers' }}
                        </div>
                        <h3 class="fw-bolder mb-1 text-info">{{ number_format($inventoryStats->total_with_customers ?? 0) }}</h3>
                        <span class="badge bg-soft-info text-info fs-11">Holding Balance</span>
                    </div>
                    <div class="avatar-text avatar-lg bg-soft-info text-info rounded-circle">
                        <i class="feather-users fs-24"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Financial Snapshot -->
    <div class="col-xxl-6 col-lg-6 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header border-bottom bg-white d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0 fw-bold"><i class="feather-dollar-sign text-primary me-2"></i>Financial & Outstanding Summary</h5>
                <span class="badge bg-soft-primary text-primary">Live Balances</span>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="p-3 bg-light rounded text-center">
                            <span class="fs-12 text-muted fw-semibold d-block">{{ $isDealer ? 'Today\'s Sales' : 'Today\'s Supplies (B2B)' }}</span>
                            <span class="fs-20 fw-bold text-dark">PKR {{ number_format($isDealer ? $todaySales : $todaySupplies, 2) }}</span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 bg-light rounded text-center">
                            <span class="fs-12 text-muted fw-semibold d-block">{{ $isDealer ? 'Supplies Received' : 'Today\'s Sales (B2C)' }}</span>
                            <span class="fs-20 fw-bold text-dark">PKR {{ number_format($isDealer ? $todaySupplies : $todaySales, 2) }}</span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 bg-soft-danger rounded text-center">
                            <span class="fs-12 text-danger fw-semibold d-block">
                                {{ $isDealer ? 'My Customers Owe Me' : 'Customer Receivables' }}
                            </span>
                            <span class="fs-20 fw-bold text-danger">PKR {{ number_format($totalReceivables, 2) }}</span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 bg-soft-warning rounded text-center">
                            <span class="fs-12 text-warning fw-semibold d-block">
                                {{ $isDealer ? 'My Payable to Company' : 'Company / Dealer Payables' }}
                            </span>
                            <span class="fs-20 fw-bold text-warning">PKR {{ number_format($totalDealerPayables, 2) }}</span>
                        </div>
                    </div>
                </div>
                <div class="mt-4 d-flex justify-content-between">
                    <a href="{{ route('ledgers.company') }}" class="btn btn-outline-primary btn-sm"><i class="feather-external-link me-1"></i> {{ $isDealer ? 'My Company Ledger' : 'View Company Ledger' }}</a>
                    <a href="{{ route('ledgers.customer') }}" class="btn btn-outline-info btn-sm"><i class="feather-external-link me-1"></i> View Customer Ledger</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Active Gas Configuration Matrix -->
    <div class="col-xxl-6 col-lg-6 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header border-bottom bg-white d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0 fw-bold"><i class="feather-disc text-success me-2"></i>{{ $isDealer ? 'Available Gases & Retail Rates' : 'Active Gases & Measurement Types' }}</h5>
                @if(!$isDealer)
                <a href="{{ route('gas-types.index') }}" class="btn btn-sm btn-light">Manage Gases</a>
                @endif
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Gas Name</th>
                                <th>Code</th>
                                <th>Measurement</th>
                                <th>Default Rate</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($gasTypes as $gas)
                            <tr>
                                <td class="fw-bold">{{ $gas->name }}</td>
                                <td><span class="badge bg-secondary">{{ $gas->code ?? '-' }}</span></td>
                                <td>
                                    @if($gas->measurement_type === 'cylinder')
                                    <span class="badge bg-soft-primary text-primary">Cylinder Size</span>
                                    @elseif($gas->measurement_type === 'kg')
                                    <span class="badge bg-soft-success text-success">KG Weight</span>
                                    @else
                                    <span class="badge bg-soft-info text-info">Cylinder & KG</span>
                                    @endif
                                </td>
                                <td>PKR {{ number_format($gas->default_rate_per_cylinder > 0 ? $gas->default_rate_per_cylinder : $gas->default_rate_per_kg, 2) }}</td>
                                <td><span class="badge bg-success">Active</span></td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-3 text-muted">No gas types configured.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Detailed Stock Overview Table -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header border-bottom bg-white d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0 fw-bold"><i class="feather-box text-primary me-2"></i>{{ $isDealer ? 'Shop Cylinder Stock Status' : 'Real-time Multi-State Cylinder Inventory' }}</h5>
        <div>
            <a href="{{ route('inventory.index') }}" class="btn btn-sm btn-primary">Full Stock View</a>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Gas Type</th>
                        <th>Cylinder Size</th>
                        <th class="text-center">Total Owned</th>
                        <th class="text-center text-success">Filled (In Stock)</th>
                        <th class="text-center text-warning">Empty (Warehouse)</th>
                        <th class="text-center text-primary">At Company (Filling)</th>
                        <th class="text-center text-info">With Customers</th>
                        <th class="text-center text-danger">Damaged</th>
                        <th class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($inventories as $inv)
                    <tr>
                        <td class="fw-bold">{{ $inv->gasType->name ?? '-' }}</td>
                        <td><span class="badge bg-light text-dark border fs-12">{{ $inv->cylinderSize->size_label ?? '-' }}</span></td>
                        <td class="text-center fw-bold fs-14">{{ $inv->total_owned_qty }}</td>
                        <td class="text-center fw-bold text-success fs-14">{{ $inv->filled_qty }}</td>
                        <td class="text-center fw-bold text-warning fs-14">{{ $inv->empty_qty }}</td>
                        <td class="text-center fw-bold text-primary fs-14">{{ $inv->at_company_qty }}</td>
                        <td class="text-center fw-bold text-info fs-14">{{ $inv->with_customers_qty }}</td>
                        <td class="text-center fw-bold text-danger fs-14">{{ $inv->damaged_qty }}</td>
                        <td class="text-center">
                            @if($inv->filled_qty > 10)
                            <span class="badge bg-soft-success text-success">Good Stock</span>
                            @elseif($inv->filled_qty > 0)
                            <span class="badge bg-soft-warning text-warning">Low Stock</span>
                            @else
                            <span class="badge bg-soft-danger text-danger">Out of Stock</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-4 text-muted">No inventory records found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Recent Transactions Row -->
<div class="row">
    <!-- Recent Supplies (B2B) -->
    <div class="col-xxl-6 col-lg-6 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header border-bottom bg-white d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0 fw-bold"><i class="feather-truck text-primary me-2"></i>{{ $isDealer ? 'Recent Supplies Received (DC)' : 'Recent B2B Supplies (DC)' }}</h5>
                <a href="{{ route('supplies.index') }}" class="btn btn-sm btn-light">View All</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>DC #</th>
                                <th>Date</th>
                                @if(!$isDealer)
                                <th>Dealer</th>
                                @endif
                                <th class="text-center">Total Cyl</th>
                                <th class="text-end">Net Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentSupplies as $sup)
                            <tr>
                                <td><a href="{{ route('supplies.show', $sup->id) }}" class="fw-bold text-primary">{{ $sup->dc_number }}</a></td>
                                <td>{{ $sup->date->format('d M Y') }}</td>
                                @if(!$isDealer)
                                <td>{{ $sup->dealer->name ?? '-' }}</td>
                                @endif
                                <td class="text-center"><span class="badge bg-soft-primary text-primary">{{ $sup->total_cylinders }}</span></td>
                                <td class="text-end fw-bold">PKR {{ number_format($sup->net_amount, 2) }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="{{ $isDealer ? 4 : 5 }}" class="text-center py-3 text-muted">No supplies recorded.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Sales (B2C) -->
    <div class="col-xxl-6 col-lg-6 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header border-bottom bg-white d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0 fw-bold"><i class="feather-shopping-bag text-success me-2"></i>Recent B2C Customer Sales</h5>
                <a href="{{ route('sales.index') }}" class="btn btn-sm btn-light">View All</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Invoice #</th>
                                <th>Date</th>
                                <th>Customer</th>
                                <th class="text-center">Issued / Ret</th>
                                <th class="text-end">Net Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentSales as $sale)
                            <tr>
                                <td><a href="{{ route('sales.show', $sale->id) }}" class="fw-bold text-success">{{ $sale->invoice_number }}</a></td>
                                <td>{{ $sale->date->format('d M Y') }}</td>
                                <td>{{ $sale->customer->name ?? '-' }}</td>
                                <td class="text-center">
                                    <span class="badge bg-soft-success text-success">+{{ $sale->total_cylinders_issued }}</span>
                                    <span class="badge bg-soft-warning text-warning">-{{ $sale->total_cylinders_returned }}</span>
                                </td>
                                <td class="text-end fw-bold">PKR {{ number_format($sale->net_amount, 2) }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-3 text-muted">No sales recorded.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection