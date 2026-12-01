@extends('master')

@section('heading')
<div class="page-header-left d-flex align-items-center">
    <div class="page-header-title">
        <h5 class="m-b-10 text-dark fw-bold">Gas Type Configuration</h5>
    </div>
    <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
        <li class="breadcrumb-item">Gas Types</li>
    </ul>
</div>
<div class="page-header-right ms-auto">
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createGasModal">
        <i class="feather-plus me-2"></i> Add New Gas Type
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
        <h5 class="card-title mb-0 fw-bold"><i class="feather-disc text-primary me-2"></i>Configured Gas Types</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Gas Name</th>
                        <th>Code</th>
                        <th>Measurement Type</th>
                        <th>Default Rate (Cylinder)</th>
                        <th>Default Rate (KG)</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($gasTypes as $gas)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="fw-bold text-dark">{{ $gas->name }}</td>
                        <td><span class="badge bg-secondary">{{ $gas->code ?? '-' }}</span></td>
                        <td>
                            @if($gas->measurement_type === 'cylinder')
                            <span class="badge bg-soft-primary text-primary">Cylinder Based</span>
                            @elseif($gas->measurement_type === 'kg')
                            <span class="badge bg-soft-success text-success">KG Weight Based (LPG)</span>
                            @else
                            <span class="badge bg-soft-info text-info">Both (Cylinder & KG)</span>
                            @endif
                        </td>
                        <td>PKR {{ number_format($gas->default_rate_per_cylinder, 2) }}</td>
                        <td>PKR {{ number_format($gas->default_rate_per_kg, 2) }}</td>
                        <td>
                            @if($gas->is_active)
                            <span class="badge bg-success">Active</span>
                            @else
                            <span class="badge bg-danger">Inactive</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editGasModal{{ $gas->id }}">
                                <i class="feather-edit"></i>
                            </button>
                            <form action="{{ route('gas-types.destroy', $gas->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="feather-trash-2"></i></button>
                            </form>
                        </td>
                    </tr>

                    <!-- Edit Modal -->
                    <div class="modal fade" id="editGasModal{{ $gas->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <form method="POST" action="{{ route('gas-types.update', $gas->id) }}" class="modal-content">
                                @csrf @method('PUT')
                                <div class="modal-header">
                                    <h5 class="modal-title fw-bold">Edit Gas Type</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Gas Name</label>
                                        <input type="text" name="name" class="form-control" value="{{ $gas->name }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Code / Symbol</label>
                                        <input type="text" name="code" class="form-control" value="{{ $gas->code }}">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Measurement System</label>
                                        <select name="measurement_type" class="form-select" required>
                                            <option value="cylinder" {{ $gas->measurement_type === 'cylinder' ? 'selected' : '' }}>Cylinder Based (Industrial Gas)</option>
                                            <option value="kg" {{ $gas->measurement_type === 'kg' ? 'selected' : '' }}>KG Based (LPG)</option>
                                            <option value="both" {{ $gas->measurement_type === 'both' ? 'selected' : '' }}>Both</option>
                                        </select>
                                    </div>
                                    <div class="row">
                                        <div class="col-6 mb-3">
                                            <label class="form-label fw-bold">Default Rate (Cylinder) (PKR)</label>
                                            <input type="number" step="0.01" name="default_rate_per_cylinder" class="form-control" value="{{ $gas->default_rate_per_cylinder }}">
                                        </div>
                                        <div class="col-6 mb-3">
                                            <label class="form-label fw-bold">Default Rate (Per KG) (PKR)</label>
                                            <input type="number" step="0.01" name="default_rate_per_kg" class="form-control" value="{{ $gas->default_rate_per_kg }}">
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Description</label>
                                        <textarea name="description" class="form-control" rows="2">{{ $gas->description }}</textarea>
                                    </div>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="is_active" id="active{{ $gas->id }}" {{ $gas->is_active ? 'checked' : '' }}>
                                        <label class="form-check-label" for="active{{ $gas->id }}">Active Status</label>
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
                        <td colspan="8" class="text-center py-4 text-muted">No gas types registered yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Create Modal -->
<div class="modal fade" id="createGasModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('gas-types.store') }}" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Add New Gas Type</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-bold">Gas Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" placeholder="e.g. Argon, Acetylene, Helium" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Code / Symbol</label>
                    <input type="text" name="code" class="form-control" placeholder="e.g. AR, C2H2">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Measurement System <span class="text-danger">*</span></label>
                    <select name="measurement_type" class="form-select" required>
                        <option value="cylinder">Cylinder Based (Industrial Gas)</option>
                        <option value="kg">KG Based (LPG)</option>
                        <option value="both">Both</option>
                    </select>
                </div>
                <div class="row">
                    <div class="col-6 mb-3">
                        <label class="form-label fw-bold">Default Rate (Per Cyl) (PKR)</label>
                        <input type="number" step="0.01" name="default_rate_per_cylinder" class="form-control" value="0.00">
                    </div>
                    <div class="col-6 mb-3">
                        <label class="form-label fw-bold">Default Rate (Per KG) (PKR)</label>
                        <input type="number" step="0.01" name="default_rate_per_kg" class="form-control" value="0.00">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Description / Notes</label>
                    <textarea name="description" class="form-control" rows="2" placeholder="Optional notes..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Create Gas Type</button>
            </div>
        </form>
    </div>
</div>
@endsection