@extends('master')

@section('heading')
<div class="page-header-left d-flex align-items-center">
    <div class="page-header-title">
        <h5 class="m-b-10 text-dark fw-bold">
            <i class="feather-user-plus text-primary me-2"></i> Create New System User
        </h5>
    </div>
    <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}">Super Admin</a></li>
        <li class="breadcrumb-item">Create User</li>
    </ul>
</div>
<div class="page-header-right ms-auto">
    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">
        <i class="feather-arrow-left me-1"></i> Back to Users
    </a>
</div>
@endsection

@section('main')
@if($errors->any())
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <strong>Please fix the errors below:</strong>
    <ul class="mb-0 mt-1">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card stretch stretch-full border-0 shadow-sm">
            <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="card-title fw-bold text-dark mb-0">User Account Details</h6>
                    <small class="text-muted">Enter credentials to grant access to the company portal</small>
                </div>
                <a href="{{ route('admin.quick-onboarding.index') }}" class="btn btn-sm btn-outline-warning text-dark">
                    <i class="feather-zap me-1"></i> Need New Company Too? Use 1-Step Setup
                </a>
            </div>

            <form action="{{ route('admin.users.store') }}" method="POST" class="card-body p-4">
                @csrf
                
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Select Company <span class="text-danger">*</span></label>
                        <select name="company_id" id="companySelect" class="form-select" required>
                            <option value="">-- Choose Company --</option>
                            @foreach($companies as $company)
                                <option value="{{ $company->id }}" {{ (old('company_id', request('company_id')) == $company->id) ? 'selected' : '' }}>
                                    {{ $company->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">User Role <span class="text-danger">*</span></label>
                        <select name="role" id="roleSelect" class="form-select" required onchange="handleRoleChange(this.value)">
                            <option value="company_admin" {{ old('role') == 'company_admin' ? 'selected' : '' }}>Company Admin (Full Company Access)</option>
                            <option value="company_staff" {{ old('role') == 'company_staff' ? 'selected' : '' }}>Company Staff (Operations Access)</option>
                            <option value="dealer_owner" {{ old('role') == 'dealer_owner' ? 'selected' : '' }}>Dealer Owner (Shop Portal Access)</option>
                            <option value="dealer_staff" {{ old('role') == 'dealer_staff' ? 'selected' : '' }}>Dealer Staff</option>
                            <option value="super_admin" {{ old('role') == 'super_admin' ? 'selected' : '' }}>Super Admin (System Owner)</option>
                        </select>
                    </div>

                    <div class="col-md-6" id="dealerGroup" style="display: none;">
                        <label class="form-label fw-bold">Assign to Dealer / Agency</label>
                        <select name="dealer_id" class="form-select">
                            <option value="">-- None / Select Dealer --</option>
                            @foreach($dealers as $dealer)
                                <option value="{{ $dealer->id }}" {{ old('dealer_id') == $dealer->id ? 'selected' : '' }}>
                                    {{ $dealer->name }} ({{ $dealer->company->name ?? 'Company' }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Full Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="e.g. Tariq Mehmood" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Login Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="e.g. tariq@gasagency.com" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Phone / WhatsApp Number</label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="e.g. 03211234567">
                        <div class="fs-11 text-muted">Used for direct 1-click WhatsApp credentials sharing.</div>
                    </div>

                    <div class="col-12">
                        <div class="card bg-light border p-3">
                            <label class="form-label fw-bold d-flex justify-content-between align-items-center">
                                <span>Initial Password</span>
                                <button type="button" class="btn btn-xs btn-outline-primary py-0 px-2" onclick="generateUserPassword()">
                                    <i class="feather-refresh-cw me-1 fs-11"></i> Generate Password
                                </button>
                            </label>
                            <div class="input-group mb-2">
                                <input type="text" name="password" id="userPasswordInput" class="form-control font-monospace fw-bold" placeholder="Auto-generated if left blank">
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="auto_password" id="userAutoPassCheck" value="1" checked onchange="toggleUserAutoPass(this)">
                                <label class="form-check-label fs-12 text-muted" for="userAutoPassCheck">
                                    Automatically generate a secure temporary password
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="send_email" id="userSendEmailCheck" value="1" checked>
                            <label class="form-check-label fs-13 text-dark fw-semibold" for="userSendEmailCheck">
                                Send credentials to user's email address
                            </label>
                        </div>
                    </div>

                    <div class="col-12 mt-4 pt-2 border-top d-flex justify-content-between align-items-center">
                        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary fw-bold px-4 py-2">
                            <i class="feather-check-circle me-1"></i> Create User & Share Credentials
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function handleRoleChange(role) {
        const dealerGroup = document.getElementById('dealerGroup');
        if (role === 'dealer_owner' || role === 'dealer_staff') {
            dealerGroup.style.display = 'block';
        } else {
            dealerGroup.style.display = 'none';
        }
    }

    function generateUserPassword() {
        const chars = 'abcdefghjkmnpqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ23456789!@#$%';
        let pass = '';
        for (let i = 0; i < 10; i++) {
            pass += chars.charAt(Math.floor(Math.random() * chars.length));
        }
        document.getElementById('userPasswordInput').value = pass;
        document.getElementById('userAutoPassCheck').checked = false;
    }

    function toggleUserAutoPass(checkbox) {
        const input = document.getElementById('userPasswordInput');
        if (checkbox.checked) {
            input.placeholder = "Auto-generated if left blank";
            input.value = "";
        } else {
            input.placeholder = "Enter custom password";
            input.focus();
        }
    }

    // Initialize on load
    document.addEventListener('DOMContentLoaded', function() {
        handleRoleChange(document.getElementById('roleSelect').value);
    });
</script>
@endsection
