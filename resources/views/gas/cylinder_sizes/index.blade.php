@extends('master')

@section('heading')
<div class="page-header-left d-flex align-items-center">
    <div class="page-header-title">
        <h5 class="m-b-10 text-dark fw-bold">Dynamic Cylinder Size Management</h5>
    </div>
    <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
        <li class="breadcrumb-item">Cylinder Sizes</li>
    </ul>
</div>
<div class="page-header-right ms-auto">
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createSizeModal">
        <i class="feather-plus me-2"></i> Add Cylinder Size
    </button>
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
    <div class="card-header bg-white border-bottom">
        <h5 class="card-title mb-0 fw-bold"><i class="feather-layers text-primary me-2"></i>Configured Dynamic Sizes</h5>
        <span class="fs-12 text-muted">Columns in the Dynamic Register matrix are automatically rendered from these sizes.</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Order</th>
                        <th>Size Label</th>
                        <th>Volume (CUM)</th>
                        <th>Gas Capacity (KG)</th>
                        <th>Water Capacity (Liters)</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($cylinderSizes as $size)
                    <tr>
                        <td class="fw-bold">{{ $size->sort_order }}</td>
                        <td><span class="badge bg-primary fs-13 px-3 py-2">{{ $size->size_label }}</span></td>
                        <td>{{ $size->volume_cum ? number_format($size->volume_cum, 3) . ' CUM' : '-' }}</td>
                        <td>{{ $size->gas_capacity_kg ? number_format($size->gas_capacity_kg, 2) . ' KG' : '-' }}</td>
                        <td>{{ $size->water_capacity_liters ? number_format($size->water_capacity_liters, 2) . ' L' : '-' }}</td>
                        <td>
                            @if($size->is_active)
                            <span class="badge bg-success">Active</span>
                            @else
                            <span class="badge bg-danger">Inactive</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editSizeModal{{ $size->id }}">
                                <i class="feather-edit"></i>
                            </button>
                            <form action="{{ route('cylinder-sizes.destroy', $size->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="feather-trash-2"></i></button>
                            </form>
                        </td>
                    </tr>

                    <!-- Edit Modal -->
                    <div class="modal fade" id="editSizeModal{{ $size->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <form method="POST" action="{{ route('cylinder-sizes.update', $size->id) }}" class="modal-content">
                                @csrf @method('PUT')
                                <div class="modal-header">
                                    <h5 class="modal-title fw-bold">Edit Cylinder Size</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Size Label <span class="text-danger">*</span></label>
                                        <input type="text" name="size_label" class="form-control" value="{{ $size->size_label }}" required>
                                    </div>
                                    <div class="row">
                                        <div class="col-6 mb-3">
                                            <label class="form-label fw-bold">Volume (CUM)</label>
                                            <input type="number" step="0.001" name="volume_cum" class="form-control" value="{{ $size->volume_cum }}">
                                        </div>
                                        <div class="col-6 mb-3">
                                            <label class="form-label fw-bold">Capacity (KG for LPG)</label>
                                            <input type="number" step="0.01" name="gas_capacity_kg" class="form-control" value="{{ $size->gas_capacity_kg }}">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-6 mb-3">
                                            <label class="form-label fw-bold">Water Capacity (L)</label>
                                            <input type="number" step="0.01" name="water_capacity_liters" class="form-control" value="{{ $size->water_capacity_liters }}">
                                        </div>
                                        <div class="col-6 mb-3">
                                            <label class="form-label fw-bold">Sort Order</label>
                                            <input type="number" name="sort_order" class="form-control" value="{{ $size->sort_order }}">
                                        </div>
                                    </div>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="is_active" id="sizeActive{{ $size->id }}" {{ $size->is_active ? 'checked' : '' }}>
                                        <label class="form-check-label" for="sizeActive{{ $size->id }}">Active Status</label>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-primary">Save Changes</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">No cylinder sizes configured.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Create Modal -->
<div class="modal fade" id="createSizeModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('cylinder-sizes.store') }}" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Add Dynamic Cylinder Size</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-bold">Size Label <span class="text-danger">*</span></label>
                    <input type="text" name="size_label" class="form-control" placeholder="e.g. 180, 240, 11.8 KG" required>
                </div>
                <div class="row">
                    <div class="col-6 mb-3">
                        <label class="form-label fw-bold">Volume (CUM)</label>
                        <input type="number" step="0.001" name="volume_cum" class="form-control" placeholder="e.g. 5.100">
                    </div>
                    <div class="col-6 mb-3">
                        <label class="form-label fw-bold">Capacity (KG for LPG)</label>
                        <input type="number" step="0.01" name="gas_capacity_kg" class="form-control" placeholder="e.g. 11.8">
                    </div>
                </div>
                <div class="row">
                    <div class="col-6 mb-3">
                        <label class="form-label fw-bold">Water Capacity (L)</label>
                        <input type="number" step="0.01" name="water_capacity_liters" class="form-control" placeholder="e.g. 40.0">
                    </div>
                    <div class="col-6 mb-3">
                        <label class="form-label fw-bold">Sort Order</label>
                        <input type="number" name="sort_order" class="form-control" value="0">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Add Size</button>
            </div>
        </form>
    </div>
</div>
@endsection