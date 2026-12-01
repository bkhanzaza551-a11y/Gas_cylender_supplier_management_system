@extends('master')

@section('heading')
<div class="page-header-left d-flex align-items-center">
    <div class="page-header-title">
        <h5 class="m-b-10 text-dark fw-bold">Record Payment / Receipt Voucher</h5>
    </div>
    <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('payments.index') }}">Payments</a></li>
        <li class="breadcrumb-item">New Voucher</li>
    </ul>
</div>
@endsection

@section('main')
<div class="card border-0 shadow-sm col-lg-8 mx-auto">
    <div class="card-header bg-white border-bottom">
        <h5 class="card-title mb-0 fw-bold"><i class="feather-dollar-sign text-primary me-2"></i>Payment Receipt Details</h5>
    </div>
    <form action="{{ route('payments.store') }}" method="POST" class="card-body">
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-bold">Payment Transaction <span class="text-danger">*</span></label>
                <select name="payer_type" id="payerTypeSelect" class="form-select" required>
                    @if($isDealer)
                    <option value="customer" selected>Customer Payment (Receipt from Customer)</option>
                    <option value="dealer">Pay Company (Payment Made to Plant)</option>
                    @else
                    <option value="dealer">Dealer Payment (Company Supply Payment)</option>
                    <option value="customer">Customer Payment (Customer Sale Payment)</option>
                    @endif
                </select>
            </div>
            <div class="col-md-6 {{ $isDealer ? 'd-none' : '' }}" id="dealerGroup">
                <label class="form-label fw-bold">Agency / Dealer Account <span class="text-danger">*</span></label>
                @if($isDealer)
                <input type="text" class="form-control bg-light" value="{{ $dealers->first()->name ?? 'My Agency' }}" readonly>
                <input type="hidden" name="dealer_id" value="{{ auth()->user()->dealer_id }}">
                @else
                <select name="dealer_id" class="form-select">
                    <option value="">-- Choose Dealer --</option>
                    @foreach($dealers as $d)
                    <option value="{{ $d->id }}">{{ $d->name }} (Balance: PKR {{ number_format($d->current_balance, 2) }})</option>
                    @endforeach
                </select>
                @endif
            </div>
            <div class="col-md-6 {{ $isDealer ? '' : 'd-none' }}" id="customerGroup">
                <label class="form-label fw-bold">Customer Account <span class="text-danger">*</span></label>
                <select name="customer_id" class="form-select">
                    <option value="">-- Choose Customer --</option>
                    @foreach($customers as $c)
                    <option value="{{ $c->id }}">{{ $c->name }} (Balance: PKR {{ number_format($c->current_balance, 2) }})</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Receipt / Voucher # <span class="text-danger">*</span></label>
                <input type="text" name="receipt_number" class="form-control" value="{{ $nextReceipt }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Payment Date <span class="text-danger">*</span></label>
                <input type="date" name="payment_date" class="form-control" value="{{ date('Y-m-d') }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Amount Received (PKR) <span class="text-danger">*</span></label>
                <input type="number" step="0.01" name="amount" class="form-control fs-16 fw-bold" placeholder="0.00" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Payment Mode <span class="text-danger">*</span></label>
                <select name="payment_method" id="payModeSelect" class="form-select" required>
                    <option value="cash">Cash</option>
                    <option value="cheque">Cheque</option>
                    <option value="bank_transfer">Bank Transfer</option>
                    <option value="online">Online / POS</option>
                    <option value="other">Other</option>
                </select>
            </div>
            
            <!-- Cheque fields (dynamically shown) -->
            <div class="col-12 d-none" id="chequeFields">
                <div class="p-3 bg-light rounded border">
                    <h6 class="fw-bold mb-3 text-primary"><i class="feather-credit-card me-2"></i>Cheque Details</h6>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Cheque Number</label>
                            <input type="text" name="cheque_number" class="form-control" placeholder="e.g. CHQ-89012">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Bank Name</label>
                            <input type="text" name="bank_name" class="form-control" placeholder="e.g. Meezan Bank, HBL">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Cheque Date</label>
                            <input type="date" name="cheque_date" class="form-control" value="{{ date('Y-m-d') }}">
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">Invoice / DC Reference</label>
                <input type="text" name="reference_no" class="form-control" placeholder="e.g. DC-3320 or INV-5001">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Notes / Remarks</label>
                <input type="text" name="notes" class="form-control" placeholder="Optional comments...">
            </div>
        </div>
        <div class="text-end mt-4 pt-3 border-top">
            <a href="{{ route('payments.index') }}" class="btn btn-light me-2">Cancel</a>
            <button type="submit" class="btn btn-primary btn-lg"><i class="feather-check-circle me-1"></i> Save Voucher & Update Ledger</button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const payerType = document.getElementById('payerTypeSelect');
    const dlrGroup = document.getElementById('dealerGroup');
    const custGroup = document.getElementById('customerGroup');
    const payMode = document.getElementById('payModeSelect');
    const chequeFields = document.getElementById('chequeFields');

    payerType.addEventListener('change', function() {
        if (this.value === 'dealer') {
            dlrGroup.classList.remove('d-none');
            custGroup.classList.add('d-none');
        } else {
            dlrGroup.classList.add('d-none');
            custGroup.classList.remove('d-none');
        }
    });

    payMode.addEventListener('change', function() {
        if (this.value === 'cheque') {
            chequeFields.classList.remove('d-none');
        } else {
            chequeFields.classList.add('d-none');
        }
    });
});
</script>
@endsection