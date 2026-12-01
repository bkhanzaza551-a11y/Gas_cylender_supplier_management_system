@extends('master')

@section('heading')
<div class="page-header-left d-flex align-items-center">
    <div class="page-header-title">
        <h5 class="m-b-10 text-dark fw-bold">Customer Ledger & Cylinder Balance</h5>
    </div>
    <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
        <li class="breadcrumb-item">Customer Ledger</li>
    </ul>
</div>
<div class="page-header-right ms-auto">
    <button onclick="window.print()" class="btn btn-outline-secondary">
        <i class="feather-printer me-1"></i> Print Statement
    </button>
</div>
@endsection

@section('main')
<!-- Customer selector and date filter -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('ledgers.customer') }}" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label fw-bold">Select Customer:</label>
                <select name="customer_id" class="form-select" onchange="this.form.submit()">
                    @foreach($customers as $c)
                    <option value="{{ $c->id }}" {{ $selectedCustomerId == $c->id ? 'selected' : '' }}>
                        {{ $c->name }} ({{ $c->contact_person ?? 'Direct' }})
                    </option>
                    @endforeach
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
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100"><i class="feather-filter me-1"></i> Filter</button>
                <a href="{{ route('ledgers.customer') }}" class="btn btn-light"><i class="feather-refresh-cw"></i></a>
            </div>
        </form>
    </div>
</div>

@if($selectedCustomer)
<div class="row mb-4">
    <!-- Customer Info & Financial Balance -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="fw-bold text-dark mb-1">{{ $selectedCustomer->name }}</h4>
                    <p class="text-muted mb-0">Contact: {{ $selectedCustomer->contact_person ?? '-' }} | Phone: {{ $selectedCustomer->phone ?? '-' }}</p>
                    <small class="text-muted">{{ $selectedCustomer->address ?? '' }}</small>
                </div>
                <div class="text-end">
                    <span class="fs-12 text-muted fw-bold text-uppercase d-block">Receivable Balance</span>
                    <h3 class="fw-bold mb-0 {{ $selectedCustomer->current_balance > 0 ? 'text-danger' : 'text-success' }}">
                        PKR {{ number_format($selectedCustomer->current_balance, 2) }}
                    </h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Cylinder Holding Possession Balance -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-bottom py-2">
                <h6 class="card-title mb-0 fw-bold"><i class="feather-box text-primary me-2"></i>Cylinders in Customer's Possession</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm table-hover align-middle mb-0 text-center">
                        <thead class="table-light">
                            <tr>
                                <th>Gas Type</th>
                                <th>Size</th>
                                <th>Total Issued</th>
                                <th>Total Returned</th>
                                <th class="text-danger">Current Holding</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($cylinderBalances as $cb)
                            <tr>
                                <td>{{ $cb->gasType->name ?? '-' }}</td>
                                <td><span class="badge bg-primary">{{ $cb->cylinderSize->size_label ?? '-' }}</span></td>
                                <td class="text-success fw-bold">+{{ $cb->total_issued_qty }}</td>
                                <td class="text-warning fw-bold">-{{ $cb->total_returned_qty }}</td>
                                <td class="text-danger fw-bolder fs-14">{{ $cb->holding_balance_qty }} Cylinders</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-2 text-muted">No cylinder balance on record.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Financial Running Ledger -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0 fw-bold"><i class="feather-dollar-sign text-primary me-2"></i>Customer Financial Account Statement</h5>
        <span class="fs-12 text-muted">Automatic running balance calculation</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle mb-0 font-monospace" style="font-size: 13px;">
                <thead class="table-light text-center border-bottom">
                    <tr>
                        <th style="width: 100px;">Date</th>
                        <th style="width: 120px;">Invoice / Rec #</th>
                        <th style="width: 130px;">Type</th>
                        <th class="text-start">Description</th>
                        <th class="text-end" style="width: 130px;">Debit (Sale)</th>
                        <th class="text-end" style="width: 130px;">Credit (Payment)</th>
                        <th class="text-end" style="width: 140px;">Running Balance</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($entries as $entry)
                    <tr>
                        <td class="text-center fw-semibold">{{ $entry->date->format('d M Y') }}</td>
                        <td class="text-center fw-bold text-primary">{{ $entry->voucher_no ?? '-' }}</td>
                        <td class="text-center"><span class="badge bg-secondary font-monospace">{{ $entry->voucher_type }}</span></td>
                        <td class="text-start">
                            <div class="fw-semibold text-dark">{{ $entry->description }}</div>
                            @if($entry->notes)
                            <small class="text-muted">{{ $entry->notes }}</small>
                            @endif
                        </td>
                        <td class="text-end fw-bold {{ $entry->debit > 0 ? 'text-danger' : 'text-muted' }}">
                            {{ $entry->debit > 0 ? number_format($entry->debit, 2) : '-' }}
                        </td>
                        <td class="text-end fw-bold {{ $entry->credit > 0 ? 'text-success' : 'text-muted' }}">
                            {{ $entry->credit > 0 ? number_format($entry->credit, 2) : '-' }}
                        </td>
                        <td class="text-end fw-bolder fs-14 {{ $entry->running_balance > 0 ? 'text-danger' : 'text-success' }}">
                            PKR {{ number_format($entry->running_balance, 2) }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">No transactions found for this customer.</td>
                    </tr>
                    @endforelse
                </tbody>
                @if(count($entries) > 0)
                <tfoot class="table-light fw-bold text-end">
                    <tr class="border-top-2 border-dark">
                        <td colspan="4">PERIOD TOTALS:</td>
                        <td class="text-danger">PKR {{ number_format($entries->sum('debit'), 2) }}</td>
                        <td class="text-success">PKR {{ number_format($entries->sum('credit'), 2) }}</td>
                        <td class="text-dark fs-14">PKR {{ number_format($entries->last()->running_balance ?? 0, 2) }}</td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    </div>
</div>
@endsection