@extends('master')

@section('heading')
<div class="page-header-left d-flex align-items-center">
    <div class="page-header-title">
        <h5 class="m-b-10 text-dark fw-bold">New Customer Sale & Cylinder Delivery</h5>
    </div>
    <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('sales.index') }}">Sales</a></li>
        <li class="breadcrumb-item">New Invoice</li>
    </ul>
</div>
@endsection

@section('main')
<form action="{{ route('sales.store') }}" method="POST" id="saleForm">
    @csrf
    <div class="row">
        <!-- Sale Header -->
        <div class="col-lg-12 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="card-title mb-0 fw-bold"><i class="feather-user-check text-primary me-2"></i>Invoice & Customer Selection</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Customer <span class="text-danger">*</span></label>
                            <select name="customer_id" class="form-select" required>
                                <option value="">-- Choose Customer --</option>
                                @foreach($customers as $c)
                                <option value="{{ $c->id }}">{{ $c->name }} ({{ $c->contact_person ?? 'Direct' }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Dispatch / Supplier</label>
                            @if($isDealer)
                            <input type="text" class="form-control bg-light" value="{{ $dealers->first()->name ?? 'Agency Shop' }}" readonly>
                            <input type="hidden" name="dealer_id" value="{{ auth()->user()->dealer_id }}">
                            @else
                            <select name="dealer_id" class="form-select">
                                <option value="" selected>Direct Supply (Main Godown)</option>
                                @foreach($dealers as $d)
                                <option value="{{ $d->id }}">{{ $d->name }} (Agency)</option>
                                @endforeach
                            </select>
                            @endif
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Invoice Number <span class="text-danger">*</span></label>
                            <input type="text" name="invoice_number" class="form-control" value="{{ $nextInv }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Date <span class="text-danger">*</span></label>
                            <input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Line Items -->
        <div class="col-lg-12 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0 fw-bold"><i class="feather-shopping-bag text-primary me-2"></i>Cylinders Issued & Empties Returned</h5>
                    <button type="button" class="btn btn-sm btn-success" id="addSaleRowBtn"><i class="feather-plus me-1"></i> Add Row</button>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered mb-0 align-middle text-center" id="saleItemsTable">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 25%;">Gas Type</th>
                                    <th style="width: 20%;">Cylinder Size</th>
                                    <th style="width: 15%;">Quantity Issued</th>
                                    <th style="width: 15%;">Empty Returned</th>
                                    <th style="width: 12%;">Unit Rate (PKR)</th>
                                    <th style="width: 13%;">Total Amount (PKR)</th>
                                    <th style="width: 5%;">Action</th>
                                </tr>
                            </thead>
                            <tbody id="saleItemsBody">
                                <tr>
                                    <td>
                                        <select name="items[0][gas_type_id]" class="form-select" required>
                                            @foreach($gasTypes as $g)
                                            <option value="{{ $g->id }}">{{ $g->name }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <select name="items[0][cylinder_size_id]" class="form-select" required>
                                            @foreach($cylinderSizes as $s)
                                            <option value="{{ $s->id }}">{{ $s->size_label }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <input type="number" name="items[0][quantity_issued]" class="form-control text-center sale-qty" value="1" min="1" required>
                                    </td>
                                    <td>
                                        <input type="number" name="items[0][empty_returned_qty]" class="form-control text-center sale-empty" value="0" min="0">
                                    </td>
                                    <td>
                                        <input type="number" step="0.01" name="items[0][unit_rate]" class="form-control text-end sale-rate" value="1200.00" required>
                                    </td>
                                    <td>
                                        <input type="text" class="form-control text-end fw-bold sale-total" value="1200.00" readonly>
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-outline-danger remove-sale-row"><i class="feather-trash-2"></i></button>
                                    </td>
                                </tr>
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <th colspan="2" class="text-end">Summary:</th>
                                    <th id="totalSaleIssuedCell" class="text-center text-success fs-14">+1 Cylinders</th>
                                    <th id="totalSaleReturnedCell" class="text-center text-warning fs-14">-0 Empties</th>
                                    <th class="text-end">Total Payable:</th>
                                    <th class="text-end text-primary fs-15" id="grandSaleTotalCell">PKR 1,200.00</th>
                                    <th></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment & Submit -->
        <div class="col-lg-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="row g-3 align-items-center">
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Payment Method</label>
                            <select name="payment_method" class="form-select">
                                <option value="cash">Cash</option>
                                <option value="credit">Credit (Bill on Account)</option>
                                <option value="cheque">Cheque</option>
                                <option value="bank_transfer">Bank Transfer</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Amount Paid (PKR)</label>
                            <input type="number" step="0.01" name="paid_amount" class="form-control" value="0.00">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Notes</label>
                            <input type="text" name="notes" class="form-control" placeholder="Optional delivery notes...">
                        </div>
                        <div class="col-md-3 text-end pt-3">
                            <button type="submit" class="btn btn-primary btn-lg w-100">
                                <i class="feather-check me-1"></i> Save Invoice & Update Ledger
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let rowIdx = 1;
    const body = document.getElementById('saleItemsBody');

    function updateTotals() {
        let totalIssued = 0;
        let totalRet = 0;
        let grandTotal = 0;

        document.querySelectorAll('#saleItemsBody tr').forEach(row => {
            const qty = parseFloat(row.querySelector('.sale-qty').value) || 0;
            const empty = parseFloat(row.querySelector('.sale-empty').value) || 0;
            const rate = parseFloat(row.querySelector('.sale-rate').value) || 0;
            const lineTotal = qty * rate;

            row.querySelector('.sale-total').value = lineTotal.toFixed(2);
            totalIssued += qty;
            totalRet += empty;
            grandTotal += lineTotal;
        });

        document.getElementById('totalSaleIssuedCell').innerText = '+' + totalIssued + ' Cylinders';
        document.getElementById('totalSaleReturnedCell').innerText = '-' + totalRet + ' Empties';
        document.getElementById('grandSaleTotalCell').innerText = 'PKR ' + grandTotal.toLocaleString('en-US', {minimumFractionDigits: 2});
    }

    document.getElementById('addSaleRowBtn').addEventListener('click', function() {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>
                <select name="items[${rowIdx}][gas_type_id]" class="form-select" required>
                    @foreach($gasTypes as $g)
                    <option value="{{ $g->id }}">{{ $g->name }}</option>
                    @endforeach
                </select>
            </td>
            <td>
                <select name="items[${rowIdx}][cylinder_size_id]" class="form-select" required>
                    @foreach($cylinderSizes as $s)
                    <option value="{{ $s->id }}">{{ $s->size_label }}</option>
                    @endforeach
                </select>
            </td>
            <td>
                <input type="number" name="items[${rowIdx}][quantity_issued]" class="form-control text-center sale-qty" value="1" min="1" required>
            </td>
            <td>
                <input type="number" name="items[${rowIdx}][empty_returned_qty]" class="form-control text-center sale-empty" value="0" min="0">
            </td>
            <td>
                <input type="number" step="0.01" name="items[${rowIdx}][unit_rate]" class="form-control text-end sale-rate" value="1200.00" required>
            </td>
            <td>
                <input type="text" class="form-control text-end fw-bold sale-total" value="1200.00" readonly>
            </td>
            <td>
                <button type="button" class="btn btn-sm btn-outline-danger remove-sale-row"><i class="feather-trash-2"></i></button>
            </td>
        `;
        body.appendChild(tr);
        rowIdx++;
        updateTotals();
    });

    body.addEventListener('input', updateTotals);
    body.addEventListener('click', function(e) {
        if (e.target.closest('.remove-sale-row')) {
            if (document.querySelectorAll('#saleItemsBody tr').length > 1) {
                e.target.closest('tr').remove();
                updateTotals();
            }
        }
    });

    updateTotals();
});
</script>
@endsection