@extends('master')

@section('heading')
<div class="page-header-left d-flex align-items-center">
    <div class="page-header-title">
        <h5 class="m-b-10 text-dark fw-bold">
            <i class="feather-briefcase text-primary me-2"></i> Companies Management
        </h5>
    </div>
    <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item">Super Admin</li>
        <li class="breadcrumb-item">Companies</li>
    </ul>
</div>
<div class="page-header-right ms-auto">
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('admin.quick-onboarding.index') }}" class="btn btn-warning text-dark fw-bold">
            <i class="feather-zap me-1"></i> Quick 1-Step Onboarding
        </a>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createCompanyModal">
            <i class="feather-plus me-1"></i> Add Company
        </button>
    </div>
</div>
@endsection

@section('main')
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="feather-check-circle me-2"></i> {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <i class="feather-alert-circle me-2"></i> {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="card stretch stretch-full border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-3 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <h6 class="card-title fw-bold text-dark mb-0">Registered Companies & Clients</h6>
            <small class="text-muted">Total: {{ $companies->total() }} companies</small>
        </div>
        <form method="GET" action="{{ route('admin.companies.index') }}" class="d-flex align-items-center gap-2">
            <div class="input-group input-group-sm">
                <input type="text" name="search" class="form-control" placeholder="Search company, email, phone..." value="{{ $search }}">
                <button class="btn btn-outline-secondary" type="submit">
                    <i class="feather-search"></i>
                </button>
                @if($search)
                    <a href="{{ route('admin.companies.index') }}" class="btn btn-outline-danger">Clear</a>
                @endif
            </div>
        </form>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Company Name</th>
                        <th>Business Type</th>
                        <th>Contact Details</th>
                        <th>Address</th>
                        <th>Metrics</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($companies as $company)
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar-text avatar-md bg-soft-primary text-primary rounded-circle">
                                    <i class="feather-briefcase fs-16"></i>
                                </div>
                                <div>
                                    <div class="fw-bold text-dark fs-14">{{ $company->name }}</div>
                                    @if($company->ntn_tax_no)
                                        <small class="text-muted">NTN: {{ $company->ntn_tax_no }}</small>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-soft-info text-info text-uppercase fs-11">
                                {{ $company->business_type }}
                            </span>
                        </td>
                        <td>
                            <div class="fs-13">
                                @if($company->phone)
                                    <div><i class="feather-phone fs-12 text-muted me-1"></i> {{ $company->phone }}</div>
                                @endif
                                @if($company->email)
                                    <div><i class="feather-mail fs-12 text-muted me-1"></i> {{ $company->email }}</div>
                                @endif
                            </div>
                        </td>
                        <td>
                            <span class="fs-13 text-muted text-truncate d-inline-block" style="max-width: 200px;">
                                {{ $company->address ?: '-' }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-1 flex-wrap">
                                <a href="{{ route('admin.users.index', ['company_id' => $company->id]) }}" class="badge bg-soft-primary text-primary" title="View Users">
                                    <i class="feather-users me-1"></i> {{ $company->users_count }} Users
                                </a>
                                <span class="badge bg-soft-secondary text-secondary">
                                    <i class="feather-home me-1"></i> {{ $company->dealers_count }} Dealers
                                </span>
                            </div>
                        </td>
                        <td>
                            @if($company->is_active)
                                <span class="badge bg-soft-success text-success">Active</span>
                            @else
                                <span class="badge bg-soft-danger text-danger">Inactive</span>
                            @endif
                        </td>
                        <td class="text-end pe-4">
                            <div class="d-flex justify-content-end gap-1">
                                <button type="button" class="btn btn-sm btn-light-brand" onclick="openEditCompanyModal({{ json_encode($company) }})" title="Edit Details">
                                    <i class="feather-edit-2 fs-13"></i>
                                </button>

                                <form action="{{ route('admin.companies.toggle', $company->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm {{ $company->is_active ? 'btn-outline-danger' : 'btn-outline-success' }}" title="{{ $company->is_active ? 'Deactivate Company' : 'Activate Company' }}">
                                        <i class="feather-power fs-13"></i>
                                    </button>
                                </form>

                                <a href="{{ route('admin.users.create', ['company_id' => $company->id]) }}" class="btn btn-sm btn-soft-primary" title="Create User for this Company">
                                    <i class="feather-user-plus fs-13"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="feather-inbox fs-36 d-block mb-2 text-muted"></i>
                            No companies found. Click "Add Company" or "Quick 1-Step Onboarding" to register your first client.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($companies->hasPages())
    <div class="card-footer bg-white py-3 border-top">
        {{ $companies->links() }}
    </div>
    @endif
</div>

<!-- Modal: Create Company -->
<div class="modal fade" id="createCompanyModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form action="{{ route('admin.companies.store') }}" method="POST">
                @csrf
                <div class="modal-header bg-light">
                    <h5 class="modal-title fw-bold text-dark">Add New Company</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Company Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required placeholder="e.g. Diamond Industrial Gases">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Business Type <span class="text-danger">*</span></label>
                        <select name="business_type" class="form-select" required>
                            <option value="hybrid">Hybrid (Industrial & LPG)</option>
                            <option value="lpg">LPG Only</option>
                            <option value="industrial">Industrial Gases Only</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Phone Number</label>
                        <input type="text" name="phone" class="form-control" placeholder="e.g. 03001234567">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email Address</label>
                        <input type="email" name="email" class="form-control" placeholder="e.g. info@diamondgas.com">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Address / Plant Location</label>
                        <textarea name="address" class="form-control" rows="2" placeholder="Industrial Estate..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">NTN / STRN</label>
                        <input type="text" name="ntn_tax_no" class="form-control" placeholder="e.g. NTN-9876543-1">
                    </div>
                    <div class="form-check form-switch p-3 bg-light rounded mt-3">
                        <input class="form-check-input" type="checkbox" name="seed_defaults" id="seedCompanyDefaultsCheck" value="1" checked>
                        <label class="form-check-label fw-bold" for="seedCompanyDefaultsCheck">
                            Initialize default Gas Types & Cylinder Sizes
                        </label>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary fw-bold">Save Company</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Edit Company -->
<div class="modal fade" id="editCompanyModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form id="editCompanyForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header bg-light">
                    <h5 class="modal-title fw-bold text-dark">Edit Company</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Company Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="edit_company_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Business Type <span class="text-danger">*</span></label>
                        <select name="business_type" id="edit_business_type" class="form-select" required>
                            <option value="hybrid">Hybrid (Industrial & LPG)</option>
                            <option value="lpg">LPG Only</option>
                            <option value="industrial">Industrial Gases Only</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Phone Number</label>
                        <input type="text" name="phone" id="edit_company_phone" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email Address</label>
                        <input type="email" name="email" id="edit_company_email" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Address</label>
                        <textarea name="address" id="edit_company_address" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">NTN / STRN</label>
                        <input type="text" name="ntn_tax_no" id="edit_ntn_tax_no" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Status</label>
                        <select name="is_active" id="edit_is_active" class="form-select" required>
                            <option value="1">Active</option>
                            <option value="0">Inactive / Suspended</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary fw-bold">Update Company</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function openEditCompanyModal(company) {
        document.getElementById('editCompanyForm').action = "/admin/companies/" + company.id;
        document.getElementById('edit_company_name').value = company.name || '';
        document.getElementById('edit_business_type').value = company.business_type || 'hybrid';
        document.getElementById('edit_company_phone').value = company.phone || '';
        document.getElementById('edit_company_email').value = company.email || '';
        document.getElementById('edit_company_address').value = company.address || '';
        document.getElementById('edit_ntn_tax_no').value = company.ntn_tax_no || '';
        document.getElementById('edit_is_active').value = company.is_active ? '1' : '0';

        const modal = new bootstrap.Modal(document.getElementById('editCompanyModal'));
        modal.show();
    }
</script>
@endsection
