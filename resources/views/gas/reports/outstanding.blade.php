@extends('master')

@section('heading')
<div class="page-header-left d-flex align-items-center">
    <div class="page-header-title">
        <h5 class="m-b-10 text-dark fw-bold">Outstanding Balances & Aging Summary</h5>
    </div>
    <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
        <li class="breadcrumb-item">Outstanding Balances</li>
    </ul>
</div>
<div class="page-header-right ms-auto">
    <button onclick="window.print()" class="btn btn-outline-secondary">
        <i class="feather-printer me-1"></i> Print Summary
    </button>
</div>
@endsection

@section('main')
<div class="row">
    <!-- Customer Receivables -->
    <div class="col-lg-6 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0 fw-bold text-danger"><i class="feather-arrow-up-right me-2"></i>Customer Receivables</h5>
                <span class="badge bg-soft-danger text-danger fs-14">Total: PKR {{ number_format($totalCustomerReceivable, 2) }}</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Customer Name</th>
                                <th>Contact / Phone</th>
                                <th class="text-end">Balance Due</th>
                                <th class="text-end">Ledger</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($customers as $c)
                            <tr>
                                <td class="fw-bold text-dark">{{ $c->name }}</td>
                                <td>{{ $c->phone ?? '-' }}</td>
                                <td class="text-end fw-bold text-danger">PKR {{ number_format($c->current_balance, 2) }}</td>
                                <td class="text-end">
                                    <a href="{{ route('ledgers.customer', ['customer_id' => $c->id]) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="feather-file-text"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-3 text-muted">No customers with outstanding balance.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Dealer Payables -->
    <div class="col-lg-6 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0 fw-bold text-warning"><i class="feather-arrow-down-left me-2"></i>Dealer Accounts Outstanding</h5>
                <span class="badge bg-soft-warning text-warning fs-14">Total: PKR {{ number_format($totalDealerPayable, 2) }}</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Dealer Name</th>
                                <th>Code</th>
                                <th class="text-end">Outstanding Balance</th>
                                <th class="text-end">Ledger</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($dealers as $d)
                            <tr>
                                <td class="fw-bold text-dark">{{ $d->name }}</td>
                                <td><span class="badge bg-secondary">{{ $d->code ?? '-' }}</span></td>
                                <td class="text-end fw-bold {{ $d->current_balance > 0 ? 'text-danger' : 'text-success' }}">
                                    PKR {{ number_format($d->current_balance, 2) }}
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('ledgers.company', ['dealer_id' => $d->id]) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="feather-file-text"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-3 text-muted">No dealers with outstanding balances.</td>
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