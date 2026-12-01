@extends('master')

@section('heading')
<div class="page-header-left d-flex align-items-center">
    <div class="page-header-title">
        <h5 class="m-b-10 text-dark fw-bold">Dispatch Empty Cylinders for Refilling</h5>
    </div>
    <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('filling-orders.index') }}">Filling Orders</a></li>
        <li class="breadcrumb-item">New Dispatch</li>
    </ul>
</div>
@endsection

@section('main')
<form action="{{ route('filling-orders.store') }}" method="POST">
    @csrf
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white border-bottom">
            <h5 class="card-title mb-0 fw-bold"><i class="feather-truck text-primary me-2"></i>Refill Order Details</h5>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-bold">Shop / Agency Location <span class="text-danger">*</span></label>
                    @if($isDealer)
                    <input type="text" class="form-control bg-light" value="{{ $dealers->first()->name ?? 'My Agency' }}" readonly>
                    <input type="hidden" name="dealer_id" value="{{ auth()->user()->dealer_id }}">
                    @else
                    <select name="dealer_id" class="form-select">
                        <option value="">Main Warehouse / Company Direct</option>
                        @foreach($dealers as $d)
                        <option value="{{ $d->id }}">{{ $d->name }}</option>
                        @endforeach
                    </select>
                    @endif
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">Reference / Gate Pass # <span class="text-danger">*</span></label>
                    <input type="text" name="ref_number" class="form-control" value="{{ $nextRef }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">Dispatch Date <span class="text-danger">*</span></label>
                    <input type="date" name="order_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>
            </div>
        </div>
    </div>

    <!-- Lines table -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0 fw-bold"><i class="feather-list text-primary me-2"></i>Empty Cylinders Dispatched</h5>
            <button type="button" class="btn btn-sm btn-success" id="addFillingRowBtn"><i class="feather-plus me-1"></i> Add Row</button>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered mb-0 align-middle text-center" id="fillingItemsTable">
                    <thead class="table-light">
                        <tr>
                            <th>Gas Type</th>
                            <th>Cylinder Size</th>
                            <th>Empty Quantity Dispatched</th>
                            <th>Expected Refill Charge / Cyl (PKR)</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="fillingBody">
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
                                <input type="number" name="items[0][sent_empty_qty]" class="form-control text-center" value="10" min="1" required>
                            </td>
                            <td>
                                <input type="number" step="0.01" name="items[0][unit_filling_charge]" class="form-control text-end" value="150.00">
                            </td>
                            <td>
                                <button type="button" class="btn btn-sm btn-outline-danger remove-filling-row"><i class="feather-trash-2"></i></button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <input type="text" name="notes" class="form-control" placeholder="Notes (Driver name, vehicle #, plant destination...)">
                </div>
                <div class="col-md-4 text-end">
                    <button type="submit" class="btn btn-primary w-100"><i class="feather-check-circle me-1"></i> Confirm Dispatch</button>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let rowIdx = 1;
    document.getElementById('addFillingRowBtn').addEventListener('click', function() {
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
                <input type="number" name="items[${rowIdx}][sent_empty_qty]" class="form-control text-center" value="10" min="1" required>
            </td>
            <td>
                <input type="number" step="0.01" name="items[${rowIdx}][unit_filling_charge]" class="form-control text-end" value="150.00">
            </td>
            <td>
                <button type="button" class="btn btn-sm btn-outline-danger remove-filling-row"><i class="feather-trash-2"></i></button>
            </td>
        `;
        document.getElementById('fillingBody').appendChild(tr);
        rowIdx++;
    });

    document.getElementById('fillingBody').addEventListener('click', function(e) {
        if (e.target.closest('.remove-filling-row')) {
            if (document.querySelectorAll('#fillingBody tr').length > 1) {
                e.target.closest('tr').remove();
            }
        }
    });
});
</script>
@endsection