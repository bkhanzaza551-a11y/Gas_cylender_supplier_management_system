@extends('master')

@section('heading')
<div class="page-header-left d-flex align-items-center">
    <div class="page-header-title">
        <h5 class="m-b-10 text-dark fw-bold">Create Supply Delivery Challan (DC)</h5>
    </div>
    <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('supplies.index') }}">Supplies</a></li>
        <li class="breadcrumb-item">New DC</li>
    </ul>
</div>
@endsection

@section('main')
<form action="{{ route('supplies.store') }}" method="POST" id="supplyForm">
    @csrf
    <div class="row">
        <!-- Challan Details Header -->
        <div class="col-lg-12 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="card-title mb-0 fw-bold"><i class="feather-truck text-primary me-2"></i>Challan & Dealer Info</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Dealer / Agency <span class="text-danger">*</span></label>
                            <select name="dealer_id" class="form-select" required>
                                <option value="">-- Choose Dealer --</option>
                                @foreach($dealers as $d)
                                <option value="{{ $d->id }}">{{ $d->name }} ({{ $d->shop_name }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">DC Number <span class="text-danger">*</span></label>
                            <input type="text" name="dc_number" class="form-control" value="{{ $nextDc }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Date <span class="text-danger">*</span></label>
                            <input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Payment Method</label>
                            <select name="payment_method" class="form-select" id="payMethodSelect">
                                <option value="credit">Credit (Add to Ledger)</option>
                                <option value="cash">Cash</option>
                                <option value="cheque">Cheque</option>
                                <option value="bank_transfer">Bank Transfer</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Supply Line Items -->
        <div class="col-lg-12 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0 fw-bold"><i class="feather-list text-primary me-2"></i>Gas Supply Line Items</h5>
                    <button type="button" class="btn btn-sm btn-success" id="addRowBtn">
                        <i class="feather-plus me-1"></i> Add Cylinder Row
                    </button>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered mb-0 align-middle text-center" id="itemsTable">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 25%;">Gas Type</th>
                                    <th style="width: 20%;">Cylinder Size</th>
                                    <th style="width: 15%;">Filled Supplied Qty</th>
                                    <th style="width: 15%;">Empty Returned Qty</th>
                                    <th style="width: 12%;">Rate (PKR)</th>
                                    <th style="width: 13%;">Total Amount (PKR)</th>
                                    <th style="width: 5%;">Action</th>
                                </tr>
                            </thead>
                            <tbody id="itemsBody">
                                <tr>
                                    <td>
                                        <select name="items[0][gas_type_id]" class="form-select gas-select" required>
                                            @foreach($gasTypes as $g)
                                            <option value="{{ $g->id }}" data-rate="{{ $g->default_rate_per_cylinder }}">{{ $g->name }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <select name="items[0][cylinder_size_id]" class="form-select size-select" required>
                                            @foreach($cylinderSizes as $s)
                                            <option value="{{ $s->id }}" data-cum="{{ $s->volume_cum }}">{{ $s->size_label }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <input type="number" name="items[0][filled_qty_supplied]" class="form-control text-center qty-input" value="1" min="1" required>
                                    </td>
                                    <td>
                                        <input type="number" name="items[0][empty_qty_returned]" class="form-control text-center empty-input" value="0" min="0">
                                    </td>
                                    <td>
                                        <input type="number" step="0.01" name="items[0][unit_rate]" class="form-control text-end rate-input" value="895.00" required>
                                    </td>
                                    <td>
                                        <input type="text" class="form-control text-end fw-bold row-total" value="895.00" readonly>
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-outline-danger remove-row"><i class="feather-trash-2"></i></button>
                                    </td>
                                </tr>
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <th colspan="2" class="text-end">Summary:</th>
                                    <th id="totalCylindersCell" class="text-center text-primary fs-14">1 Cylinders</th>
                                    <th id="totalEmptyCell" class="text-center text-warning fs-14">0 Empties</th>
                                    <th class="text-end">Grand Total:</th>
                                    <th class="text-end text-success fs-15" id="grandTotalCell">PKR 895.00</th>
                                    <th></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment & Notes Footer -->
        <div class="col-lg-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="row g-3 align-items-center">
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Advance / Paid Amount (PKR)</label>
                            <input type="number" step="0.01" name="paid_amount" id="paidInput" class="form-control" value="0.00">
                        </div>
                        <div class="col-md-5">
                            <label class="form-label fw-bold">Notes / Vehicle Reference</label>
                            <input type="text" name="notes" class="form-control" placeholder="e.g. Delivered via Truck #LES-891">
                        </div>
                        <div class="col-md-3 text-end pt-3">
                            <button type="submit" class="btn btn-primary btn-lg w-100">
                                <i class="feather-check-circle me-1"></i> Save & Post Supply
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
    let rowIndex = 1;
    const itemsBody = document.getElementById('itemsBody');
    const addRowBtn = document.getElementById('addRowBtn');

    function calculateTotals() {
        let totalQty = 0;
        let totalEmpty = 0;
        let grandTotal = 0;

        document.querySelectorAll('#itemsBody tr').forEach(row => {
            const qty = parseFloat(row.querySelector('.qty-input').value) || 0;
            const empty = parseFloat(row.querySelector('.empty-input').value) || 0;
            const rate = parseFloat(row.querySelector('.rate-input').value) || 0;
            const lineTotal = qty * rate;

            row.querySelector('.row-total').value = lineTotal.toFixed(2);
            totalQty += qty;
            totalEmpty += empty;
            grandTotal += lineTotal;
        });

        document.getElementById('totalCylindersCell').innerText = totalQty + ' Cylinders';
        document.getElementById('totalEmptyCell').innerText = totalEmpty + ' Empties';
        document.getElementById('grandTotalCell').innerText = 'PKR ' + grandTotal.toLocaleString('en-US', {minimumFractionDigits: 2});
    }

    addRowBtn.addEventListener('click', function() {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>
                <select name="items[${rowIndex}][gas_type_id]" class="form-select gas-select" required>
                    @foreach($gasTypes as $g)
                    <option value="{{ $g->id }}" data-rate="{{ $g->default_rate_per_cylinder }}">{{ $g->name }}</option>
                    @endforeach
                </select>
            </td>
            <td>
                <select name="items[${rowIndex}][cylinder_size_id]" class="form-select size-select" required>
                    @foreach($cylinderSizes as $s)
                    <option value="{{ $s->id }}" data-cum="{{ $s->volume_cum }}">{{ $s->size_label }}</option>
                    @endforeach
                </select>
            </td>
            <td>
                <input type="number" name="items[${rowIndex}][filled_qty_supplied]" class="form-control text-center qty-input" value="1" min="1" required>
            </td>
            <td>
                <input type="number" name="items[${rowIndex}][empty_qty_returned]" class="form-control text-center empty-input" value="0" min="0">
            </td>
            <td>
                <input type="number" step="0.01" name="items[${rowIndex}][unit_rate]" class="form-control text-end rate-input" value="895.00" required>
            </td>
            <td>
                <input type="text" class="form-control text-end fw-bold row-total" value="895.00" readonly>
            </td>
            <td>
                <button type="button" class="btn btn-sm btn-outline-danger remove-row"><i class="feather-trash-2"></i></button>
            </td>
        `;
        itemsBody.appendChild(tr);
        rowIndex++;
        calculateTotals();
    });

    itemsBody.addEventListener('input', function(e) {
        if (e.target.classList.contains('qty-input') || e.target.classList.contains('rate-input') || e.target.classList.contains('empty-input')) {
            calculateTotals();
        }
    });

    itemsBody.addEventListener('click', function(e) {
        if (e.target.closest('.remove-row')) {
            if (document.querySelectorAll('#itemsBody tr').length > 1) {
                e.target.closest('tr').remove();
                calculateTotals();
            } else {
                alert('At least one item row is required.');
            }
        }
    });

    calculateTotals();
});
</script>
@endsection