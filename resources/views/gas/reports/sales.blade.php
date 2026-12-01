@extends('master')

@section('heading')
<div class="page-header-left d-flex align-items-center">
    <div class="page-header-title">
        <h5 class="m-b-10 text-dark fw-bold">Sales Analysis & Revenue Report</h5>
    </div>
    <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
        <li class="breadcrumb-item">Sales Report</li>
    </ul>
</div>
<div class="page-header-right ms-auto">
    <button onclick="window.print()" class="btn btn-outline-secondary">
        <i class="feather-printer me-1"></i> Print Report
    </button>
</div>
@endsection

@section('main')
<!-- Filter bar -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('reports.sales') }}" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label fw-bold">Customer:</label>
                <select name="customer_id" class="form-select">
                    <option value="">-- All Customers --</option>
                    @foreach($customers as $c)
                    <option value="{{ $c->id }}" {{ request('customer_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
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
                <a href="{{ route('reports.sales') }}" class="btn btn-light"><i class="feather-refresh-cw"></i></a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0 fw-bold"><i class="feather-trending-up text-primary me-2"></i>Sales Records</h5>
        <div>
            <span class="badge bg-soft-primary text-primary fs-13 px-3 py-2 me-2">Total Sales: PKR {{ number_format($totalSalesAmount, 2) }}</span>
            <span class="badge bg-soft-success text-success fs-13 px-3 py-2">Paid: PKR {{ number_format($totalPaid, 2) }}</span>
        </div>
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
                        <th class="text-end">Net Amount (PKR)</th>
                        <th class="text-end">Paid Amount (PKR)</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sales as $s)
                    <tr>
                        <td><a href="{{ route('sales.show', $s->id) }}" class="fw-bold text-primary">#{{ $s->invoice_number }}</a></td>
                        <td>{{ $s->date->format('d M Y') }}</td>
                        <td>{{ $s->customer->name ?? '-' }}</td>
                        <td class="text-center"><span class="badge bg-soft-success text-success">+{{ $s->total_cylinders_issued }}</span></td>
                        <td class="text-center"><span class="badge bg-soft-warning text-warning">-{{ $s->total_cylinders_returned }}</span></td>
                        <td class="text-end fw-bold">PKR {{ number_format($s->net_amount, 2) }}</td>
                        <td class="text-end text-success fw-bold">PKR {{ number_format($s->paid_amount, 2) }}</td>
                        <td>
                            @if($s->payment_status === 'paid')
                            <span class="badge bg-success">Paid</span>
                            @elseif($s->payment_status === 'partial')
                            <span class="badge bg-warning">Partial</span>
                            @else
                            <span class="badge bg-danger">Unpaid</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">No sales found for selected period.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $sales->links() }}</div>
    </div>
</div>
@endsection