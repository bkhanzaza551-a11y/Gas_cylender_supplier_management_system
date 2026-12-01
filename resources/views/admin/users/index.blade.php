@extends('master')

@section('heading')
<div class="page-header-left d-flex align-items-center">
    <div class="page-header-title">
        <h5 class="m-b-10 text-dark fw-bold">
            <i class="feather-users text-primary me-2"></i> All System Users & Credentials
        </h5>
    </div>
    <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item">Super Admin</li>
        <li class="breadcrumb-item">Users & Access</li>
    </ul>
</div>
<div class="page-header-right ms-auto">
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('admin.quick-onboarding.index') }}" class="btn btn-warning text-dark fw-bold">
            <i class="feather-zap me-1"></i> Quick 1-Step Onboarding
        </a>
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
            <i class="feather-user-plus me-1"></i> Add New User
        </a>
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

<!-- Filters Card -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('admin.users.index') }}" class="row g-2 align-items-center">
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="feather-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Search name, email, phone..." value="{{ $search }}">
                </div>
            </div>
            <div class="col-md-3">
                <select name="company_id" class="form-select" onchange="this.form.submit()">
                    <option value="">-- All Companies --</option>
                    @foreach($companies as $c)
                        <option value="{{ $c->id }}" {{ $companyId == $c->id ? 'selected' : '' }}>
                            {{ $c->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="role" class="form-select" onchange="this.form.submit()">
                    <option value="">-- All Roles --</option>
                    <option value="super_admin" {{ $role == 'super_admin' ? 'selected' : '' }}>Super Admin</option>
                    <option value="company_admin" {{ $role == 'company_admin' ? 'selected' : '' }}>Company Admin</option>
                    <option value="company_staff" {{ $role == 'company_staff' ? 'selected' : '' }}>Company Staff</option>
                    <option value="dealer_owner" {{ $role == 'dealer_owner' ? 'selected' : '' }}>Dealer Owner</option>
                    <option value="dealer_staff" {{ $role == 'dealer_staff' ? 'selected' : '' }}>Dealer Staff</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-secondary w-100">Filter</button>
                @if($search || $companyId || $role)
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-danger" title="Clear Filters">
                        <i class="feather-x"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- Users Table -->
<div class="card stretch stretch-full border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
        <div>
            <h6 class="card-title fw-bold text-dark mb-0">System Users ({{ $users->total() }})</h6>
            <small class="text-muted">Manage logins, reset passwords, and share credentials directly</small>
        </div>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">User Details</th>
                        <th>Assigned Company</th>
                        <th>System Role</th>
                        <th>Phone / WhatsApp</th>
                        <th>Status</th>
                        <th>Created Date</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $u)
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar-text avatar-md bg-soft-primary text-primary rounded-circle fw-bold">
                                    {{ strtoupper(substr($u->name, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="fw-bold text-dark fs-14">{{ $u->name }}</div>
                                    <div class="fs-12 text-muted font-monospace">{{ $u->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            @if($u->company)
                                <span class="fw-semibold text-dark fs-13">
                                    <i class="feather-briefcase text-primary me-1"></i> {{ $u->company->name }}
                                </span>
                            @else
                                <span class="badge bg-soft-secondary text-secondary">Global / System</span>
                            @endif
                            @if($u->dealer)
                                <div class="fs-11 text-muted">Shop: {{ $u->dealer->name }}</div>
                            @endif
                        </td>
                        <td>
                            @if($u->role === 'super_admin')
                                <span class="badge bg-danger text-white">Super Admin</span>
                            @elseif($u->role === 'company_admin')
                                <span class="badge bg-primary text-white">Company Admin</span>
                            @elseif($u->role === 'company_staff')
                                <span class="badge bg-info text-white">Company Staff</span>
                            @elseif($u->role === 'dealer_owner')
                                <span class="badge bg-warning text-dark">Dealer Owner</span>
                            @else
                                <span class="badge bg-secondary text-white">{{ ucwords(str_replace('_', ' ', $u->role)) }}</span>
                            @endif
                        </td>
                        <td>
                            @if($u->phone)
                                @php
                                    $cleanPhone = preg_replace('/[^0-9]/', '', $u->phone);
                                @endphp
                                <div class="d-flex align-items-center gap-1">
                                    <span class="fs-13">{{ $u->phone }}</span>
                                    <a href="https://api.whatsapp.com/send?phone={{ $cleanPhone }}" target="_blank" class="text-success ms-1" title="Chat on WhatsApp">
                                        <i class="feather-message-circle fs-14"></i>
                                    </a>
                                </div>
                            @else
                                <span class="text-muted fs-13">-</span>
                            @endif
                        </td>
                        <td>
                            @if($u->is_active)
                                <span class="badge bg-soft-success text-success">Active</span>
                            @else
                                <span class="badge bg-soft-danger text-danger">Suspended</span>
                            @endif
                        </td>
                        <td>
                            <span class="fs-12 text-muted">{{ $u->created_at ? $u->created_at->format('d M Y') : '-' }}</span>
                        </td>
                        <td class="text-end pe-4">
                            <div class="d-flex justify-content-end gap-1">
                                <!-- Reset Password & Share Modal Trigger -->
                                <button type="button" class="btn btn-sm btn-outline-warning" onclick="openResetPasswordModal({{ $u->id }}, '{{ addslashes($u->name) }}', '{{ $u->email }}', '{{ $u->phone }}')" title="Reset Password & Share Credentials">
                                    <i class="feather-key fs-13"></i>
                                </button>

                                <!-- Edit User -->
                                <a href="{{ route('admin.users.edit', $u->id) }}" class="btn btn-sm btn-light-brand" title="Edit User">
                                    <i class="feather-edit-2 fs-13"></i>
                                </a>

                                <!-- Toggle Active / Inactive -->
                                @if($u->id !== auth()->id())
                                <form action="{{ route('admin.users.toggle', $u->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to change this user status?');">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm {{ $u->is_active ? 'btn-outline-danger' : 'btn-outline-success' }}" title="{{ $u->is_active ? 'Suspend User' : 'Activate User' }}">
                                        <i class="feather-power fs-13"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="feather-user-x fs-36 d-block mb-2 text-muted"></i>
                            No users matched your criteria.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($users->hasPages())
    <div class="card-footer bg-white py-3 border-top">
        {{ $users->links() }}
    </div>
    @endif
</div>

<!-- Modal: Reset Password & Instant Share -->
<div class="modal fade" id="resetPasswordModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form id="resetPasswordForm" method="POST">
                @csrf
                <div class="modal-header bg-warning-subtle text-dark py-3">
                    <div class="d-flex align-items-center gap-2">
                        <i class="feather-key fs-18 text-warning"></i>
                        <h5 class="modal-title fw-bold text-dark mb-0">Reset Password & Share</h5>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <p class="fs-13 text-muted mb-3">
                        Set a new password for <strong id="resetUserName" class="text-dark"></strong> (<span id="resetUserEmail"></span>).
                    </p>

                    <div class="mb-3">
                        <label class="form-label fw-bold d-flex justify-content-between">
                            <span>New Password</span>
                            <a href="javascript:void(0)" class="fs-12 text-primary" onclick="generateResetModalPassword()">Generate Random</a>
                        </label>
                        <input type="text" name="password" id="resetPasswordInput" class="form-control font-monospace fw-bold" placeholder="Leave blank to auto-generate random password">
                    </div>

                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="send_email" id="resetSendEmailCheck" value="1" checked>
                        <label class="form-check-label fs-13 text-dark" for="resetSendEmailCheck">
                            Send updated credentials to user via Email
                        </label>
                    </div>

                    <div class="alert alert-info py-2 px-3 fs-12 mb-0">
                        <i class="feather-info me-1"></i>
                        After resetting, the credentials card will pop up immediately so you can copy and WhatsApp it to the user.
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning text-dark fw-bold">
                        <i class="feather-refresh-cw me-1"></i> Reset & Generate Credentials
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function openResetPasswordModal(userId, name, email, phone) {
        document.getElementById('resetPasswordForm').action = "/admin/users/" + userId + "/reset-password";
        document.getElementById('resetUserName').textContent = name;
        document.getElementById('resetUserEmail').textContent = email;
        document.getElementById('resetPasswordInput').value = '';

        const modal = new bootstrap.Modal(document.getElementById('resetPasswordModal'));
        modal.show();
    }

    function generateResetModalPassword() {
        const chars = 'abcdefghjkmnpqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ23456789!@#$%';
        let pass = '';
        for (let i = 0; i < 10; i++) {
            pass += chars.charAt(Math.floor(Math.random() * chars.length));
        }
        document.getElementById('resetPasswordInput').value = pass;
    }
</script>
@endsection
