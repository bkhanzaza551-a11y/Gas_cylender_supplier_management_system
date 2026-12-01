@extends('master')

@section('heading')
<div class="page-header-left d-flex align-items-center">
    <div class="page-header-title">
        <h5 class="m-b-10 text-dark fw-bold">Refilling Orders Management</h5>
    </div>
    <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
        <li class="breadcrumb-item">Filling Orders</li>
    </ul>
</div>
<div class="page-header-right ms-auto">
    <a href="{{ route('filling-orders.create') }}" class="btn btn-primary">
        <i class="feather-plus me-1"></i> Send Cylinders for Filling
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

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0 fw-bold"><i class="feather-refresh-cw text-primary me-2"></i>Refilling Dispatches & Receipts</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Ref #</th>
                        <th>Order Date</th>
                        @if(!$isDealer)
                        <th>Dealer / Branch</th>
                        @endif
                        <th>Cylinders Sent</th>
                        <th class="text-center">Sent (Empty)</th>
                        <th class="text-center">Received (Filled)</th>
                        <th>Status</th>
                        <th class="text-end">Refilling Cost</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                    <tr>
                        <td class="fw-bold text-primary font-monospace">{{ $order->ref_number }}</td>
                        <td>{{ $order->order_date->format('d M Y') }}</td>
                        @if(!$isDealer)
                        <td>{{ $order->dealer->name ?? 'Main Warehouse (Company)' }}</td>
                        @endif
                        <td>
                            @foreach($order->items as $item)
                            <span class="badge bg-light text-dark border mb-1">
                                {{ $item->gasType->name ?? '' }} ({{ $item->cylinderSize->size_label ?? '' }}): <strong>{{ $item->sent_empty_qty }}</strong>
                            </span>
                            @endforeach
                        </td>
                        <td class="text-center fw-bold text-warning fs-13">{{ $order->total_sent_empty }}</td>
                        <td class="text-center fw-bold text-success fs-13">{{ $order->total_received_filled }}</td>
                        <td>
                            @if($order->status === 'completed')
                            <span class="badge bg-success">Completed</span>
                            @elseif($order->status === 'partially_received')
                            <span class="badge bg-warning">Partial</span>
                            @else
                            <span class="badge bg-danger">Sent (At Plant)</span>
                            @endif
                        </td>
                        <td class="text-end fw-bold">PKR {{ number_format($order->filling_charge_total, 2) }}</td>
                        <td class="text-end">
                            @if($order->status !== 'completed')
                            <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#receiveModal{{ $order->id }}">
                                <i class="feather-check-circle me-1"></i> Receive Filled
                            </button>
                            @else
                            <span class="badge bg-soft-success text-success"><i class="feather-check"></i> Received</span>
                            @endif
                        </td>
                    </tr>

                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-4 text-muted">No refilling orders recorded.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $orders->links() }}</div>
    </div>
</div>

@foreach($orders as $order)
@if($order->status !== 'completed')
<!-- Receive Modal -->
<div class="modal fade" id="receiveModal{{ $order->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form method="POST" action="{{ route('filling-orders.receive', $order->id) }}" class="modal-content bg-white">
            @csrf
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold text-dark">Receive Filled Cylinders (Ref #{{ $order->ref_number }})</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-4">
                    <label class="form-label fw-bold">Date Received Back <span class="text-danger">*</span></label>
                    <input type="date" name="received_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered align-middle text-center mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Gas Type</th>
                                <th>Size</th>
                                <th>Sent</th>
                                <th>Already Recv</th>
                                <th>Receiving Now (Filled)</th>
                                <th>Unit Filling Rate (PKR)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $idx => $item)
                            <tr>
                                <td>{{ $item->gasType->name ?? '-' }}</td>
                                <td><span class="badge bg-primary">{{ $item->cylinderSize->size_label ?? '-' }}</span></td>
                                <td class="fw-bold">{{ $item->sent_empty_qty }}</td>
                                <td class="text-success">{{ $item->received_filled_qty }}</td>
                                <td>
                                    <input type="hidden" name="items[{{ $idx }}][item_id]" value="{{ $item->id }}">
                                    <input type="number" name="items[{{ $idx }}][received_qty]" class="form-control text-center" 
                                           value="{{ max(0, $item->sent_empty_qty - $item->received_filled_qty) }}" 
                                           min="0" max="{{ max(0, $item->sent_empty_qty - $item->received_filled_qty) }}" required>
                                </td>
                                <td>
                                    <input type="number" step="0.01" name="items[{{ $idx }}][unit_filling_charge]" class="form-control text-end" value="{{ $item->unit_filling_charge }}">
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer border-top bg-light">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-success fw-bold"><i class="feather-check me-1"></i> Confirm Receipt & Update Stock</button>
            </div>
        </form>
    </div>
</div>
@endif
@endforeach
@endsection