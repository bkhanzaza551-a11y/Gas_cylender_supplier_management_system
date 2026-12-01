@extends('master')

@section('heading')
<div class="page-header-left d-flex align-items-center">
    <div class="page-header-title">
        <h5 class="m-b-10 text-dark fw-bold">Payments & Receipts Central Register</h5>
    </div>
    <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
        <li class="breadcrumb-item">Payments</li>
    </ul>
</div>
<div class="page-header-right ms-auto">
    <a href="{{ route('payments.create') }}" class="btn btn-primary">
        <i class="feather-plus me-1"></i> Record Payment / Receipt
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
        <form method="GET" action="{{ route('payments.index') }}" class="row g-3 align-items-end">
            <div class="col-md-5">
                <label class="form-label fw-bold">Transaction Type:</label>
                <select name="payer_type" class="form-select">
                    @if($isDealer)
                    <option value="">All Payments & Receipts</option>
                    <option value="customer" {{ request('payer_type') === 'customer' ? 'selected' : '' }}>Customer Receipts</option>
                    <option value="dealer" {{ request('payer_type') === 'dealer' ? 'selected' : '' }}>Payments to Company</option>
                    @else
                    <option value="">All Payers (Dealers & Customers)</option>
                    <option value="dealer" {{ request('payer_type') === 'dealer' ? 'selected' : '' }}>Dealers</option>
                    <option value="customer" {{ request('payer_type') === 'customer' ? 'selected' : '' }}>Customers</option>
                    @endif
                </select>
            </div>
            <div class="col-md-5">
                <label class="form-label fw-bold">Payment Method:</label>
                <select name="payment_method" class="form-select">
                    <option value="">All Methods</option>
                    <option value="cash" {{ request('payment_method') === 'cash' ? 'selected' : '' }}>Cash</option>
                    <option value="cheque" {{ request('payment_method') === 'cheque' ? 'selected' : '' }}>Cheque</option>
                    <option value="bank_transfer" {{ request('payment_method') === 'bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
                    <option value="online" {{ request('payment_method') === 'online' ? 'selected' : '' }}>Online</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100"><i class="feather-filter me-1"></i> Filter</button>
                <a href="{{ route('payments.index') }}" class="btn btn-light"><i class="feather-refresh-cw"></i></a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-bottom">
        <h5 class="card-title mb-0 fw-bold"><i class="feather-dollar-sign text-primary me-2"></i>Payment Receipts & Cheque Registry</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Receipt #</th>
                        <th>Date</th>
                        <th>Party Name</th>
                        <th>Type</th>
                        <th class="text-end">Amount</th>
                        <th>Method</th>
                        <th>Cheque Details</th>
                        <th>Cheque Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $p)
                    <tr>
                        <td class="fw-bold text-primary font-monospace">{{ $p->receipt_number }}</td>
                        <td>{{ $p->payment_date->format('d M Y') }}</td>
                        <td>
                            @if($p->payer_type === 'dealer')
                            <span class="fw-bold">{{ $p->dealer->name ?? '-' }}</span>
                            @else
                            <span class="fw-bold">{{ $p->customer->name ?? '-' }}</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-soft-info text-info text-capitalize">{{ $p->payer_type }}</span>
                        </td>
                        <td class="text-end fw-bold fs-14 text-success">PKR {{ number_format($p->amount, 2) }}</td>
                        <td><span class="badge bg-secondary text-uppercase">{{ $p->payment_method }}</span></td>
                        <td>
                            @if($p->payment_method === 'cheque')
                            <small class="d-block"><strong>Chq #:</strong> {{ $p->cheque_number }}</small>
                            <small class="text-muted">{{ $p->bank_name }} ({{ $p->cheque_date ? $p->cheque_date->format('d-m-Y') : '' }})</small>
                            @else
                            <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            @if($p->payment_method === 'cheque')
                                @if($p->cheque_status === 'cleared')
                                <span class="badge bg-success">Cleared</span>
                                @elseif($p->cheque_status === 'bounced')
                                <span class="badge bg-danger">Bounced</span>
                                @else
                                <span class="badge bg-warning text-dark">Pending</span>
                                @endif
                            @else
                            <span class="badge bg-light text-muted">N/A</span>
                            @endif
                        </td>
                        <td>
                            @if($p->payment_method === 'cheque')
                            <div class="dropdown">
                                <button class="btn btn-sm btn-light dropdown-toggle" data-bs-toggle="dropdown">Status</button>
                                <ul class="dropdown-menu">
                                    <li>
                                        <form action="{{ route('payments.cheque-status', $p->id) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="cheque_status" value="cleared">
                                            <button type="submit" class="dropdown-item text-success"><i class="feather-check me-2"></i>Mark Cleared</button>
                                        </form>
                                    </li>
                                    <li>
                                        <form action="{{ route('payments.cheque-status', $p->id) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="cheque_status" value="pending">
                                            <button type="submit" class="dropdown-item text-warning"><i class="feather-clock me-2"></i>Mark Pending</button>
                                        </form>
                                    </li>
                                    <li>
                                        <form action="{{ route('payments.cheque-status', $p->id) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="cheque_status" value="bounced">
                                            <button type="submit" class="dropdown-item text-danger"><i class="feather-x-circle me-2"></i>Mark Bounced</button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-4 text-muted">No payments recorded yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $payments->links() }}</div>
    </div>
</div>
@endsection