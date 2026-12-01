@extends('master')

@section('heading')
<div class="page-header-left d-flex align-items-center">
    <div class="page-header-title">
        <h5 class="m-b-10 text-dark fw-bold">Receive Empty Cylinders from Customer</h5>
    </div>
    <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('customer-returns.index') }}">Returns</a></li>
        <li class="breadcrumb-item">New Return Slip</li>
    </ul>
</div>
@endsection

@section('main')
<form action="{{ route('customer-returns.store') }}" method="POST">
    @csrf
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white border-bottom">
            <h5 class="card-title mb-0 fw-bold"><i class="feather-corner-down-left text-primary me-2"></i>Return Slip Info</h5>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label fw-bold">Customer <span class="text-danger">*</span></label>
                    <select name="customer_id" class="form-select" required>
                        <option value="">-- Choose Customer --</option>
                        @foreach($customers as $c)
                        <option value="{{ $c->id }}">{{ $c->name }} ({{ $c->contact_person ?? '' }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold">Receiving Warehouse</label>
                    @if($isDealer)
                    <input type="text" class="form-control bg-light" value="{{ $dealers->first()->name ?? 'Agency Shop' }}" readonly>
                    <input type="hidden" name="dealer_id" value="{{ auth()->user()->dealer_id }}">
                    @else
                    <select name="dealer_id" class="form-select">
                        <option value="" selected>Direct Company (Main Godown)</option>
                        @foreach($dealers as $d)
                        <option value="{{ $d->id }}">{{ $d->name }} (Agency)</option>
                        @endforeach
                    </select>
                    @endif
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold">Return Slip # <span class="text-danger">*</span></label>
                    <input type="text" name="return_number" class="form-control" value="{{ $nextRet }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold">Date <span class="text-danger">*</span></label>
                    <input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0 fw-bold"><i class="feather-box text-primary me-2"></i>Returned Cylinders</h5>
            <button type="button" class="btn btn-sm btn-success" id="addReturnRowBtn"><i class="feather-plus me-1"></i> Add Row</button>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered mb-0 align-middle text-center" id="returnTable">
                    <thead class="table-light">
                        <tr>
                            <th>Gas Type</th>
                            <th>Cylinder Size</th>
                            <th>Quantity Returned (Empty)</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="returnBody">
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
                                <input type="number" name="items[0][empty_qty_returned]" class="form-control text-center" value="1" min="1" required>
                            </td>
                            <td>
                                <button type="button" class="btn btn-sm btn-outline-danger remove-ret-row"><i class="feather-trash-2"></i></button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <input type="text" name="notes" class="form-control" placeholder="Notes (e.g. Returned from workshop, all cylinders in good condition)">
                </div>
                <div class="col-md-4 text-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="feather-check-circle me-1"></i> Confirm & Reduce Customer Balance
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let rIdx = 1;
    document.getElementById('addReturnRowBtn').addEventListener('click', function() {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>
                <select name="items[${rIdx}][gas_type_id]" class="form-select" required>
                    @foreach($gasTypes as $g)
                    <option value="{{ $g->id }}">{{ $g->name }}</option>
                    @endforeach
                </select>
            </td>
            <td>
                <select name="items[${rIdx}][cylinder_size_id]" class="form-select" required>
                    @foreach($cylinderSizes as $s)
                    <option value="{{ $s->id }}">{{ $s->size_label }}</option>
                    @endforeach
                </select>
            </td>
            <td>
                <input type="number" name="items[${rIdx}][empty_qty_returned]" class="form-control text-center" value="1" min="1" required>
            </td>
            <td>
                <button type="button" class="btn btn-sm btn-outline-danger remove-ret-row"><i class="feather-trash-2"></i></button>
            </td>
        `;
        document.getElementById('returnBody').appendChild(tr);
        rIdx++;
    });

    document.getElementById('returnBody').addEventListener('click', function(e) {
        if (e.target.closest('.remove-ret-row')) {
            if (document.querySelectorAll('#returnBody tr').length > 1) {
                e.target.closest('tr').remove();
            }
        }
    });
});
</script>
@endsection