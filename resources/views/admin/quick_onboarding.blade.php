@extends('master')

@section('heading')
<div class="page-header-left d-flex align-items-center">
    <div class="page-header-title">
        <h5 class="m-b-10 text-dark fw-bold">
            <i class="feather-zap text-warning me-2"></i> Quick Client Onboarding
        </h5>
    </div>
    <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.companies.index') }}">Super Admin</a></li>
        <li class="breadcrumb-item">1-Step Client Setup</li>
    </ul>
</div>
<div class="page-header-right ms-auto">
    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">
        <i class="feather-users me-1"></i> View All Users
    </a>
    <a href="{{ route('admin.companies.index') }}" class="btn btn-outline-primary ms-2">
        <i class="feather-briefcase me-1"></i> View Companies
    </a>
</div>
@endsection

@section('main')
@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <i class="feather-alert-circle me-2"></i> {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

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

<form action="{{ route('admin.quick-onboarding.store') }}" method="POST" id="onboardingForm">
    @csrf
    <div class="row">
        <!-- Company Information -->
        <div class="col-lg-6 mb-4">
            <div class="card stretch stretch-full border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3 border-bottom d-flex align-items-center">
                    <div class="avatar-text avatar-sm bg-soft-primary text-primary rounded-circle me-2">
                        <i class="feather-briefcase fs-16"></i>
                    </div>
                    <div>
                        <h6 class="card-title fw-bold text-dark mb-0">1. Company Profile</h6>
                        <small class="text-muted">Business details for the new client</small>
                    </div>
                </div>
                <div class="card-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Company / Agency Name <span class="text-danger">*</span></label>
                        <input type="text" name="company_name" class="form-control" value="{{ old('company_name') }}" placeholder="e.g. Al-Rehman Gas & Cylinder Distributors" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Business Type <span class="text-danger">*</span></label>
                        <select name="business_type" class="form-select" required>
                            <option value="hybrid" {{ old('business_type', 'hybrid') == 'hybrid' ? 'selected' : '' }}>Hybrid (Industrial Gases & LPG)</option>
                            <option value="lpg" {{ old('business_type') == 'lpg' ? 'selected' : '' }}>LPG Distribution Only</option>
                            <option value="industrial" {{ old('business_type') == 'industrial' ? 'selected' : '' }}>Industrial Gases Only (O2, N2, CO2)</option>
                        </select>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Company Phone</label>
                            <input type="text" name="company_phone" class="form-control" value="{{ old('company_phone') }}" placeholder="e.g. 03001234567">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Company Email</label>
                            <input type="email" name="company_email" class="form-control" value="{{ old('company_email') }}" placeholder="info@company.com">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Physical Address / Plant Location</label>
                        <textarea name="company_address" class="form-control" rows="2" placeholder="Plot / Street / Industrial Area">{{ old('company_address') }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">NTN / STRN / Tax Registration No.</label>
                        <input type="text" name="ntn_tax_no" class="form-control" value="{{ old('ntn_tax_no') }}" placeholder="e.g. NTN-1234567-8">
                    </div>

                    <div class="p-3 bg-soft-info border border-info-subtle rounded mt-4">
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" name="seed_defaults" id="seedDefaultsCheck" value="1" checked>
                            <label class="form-check-label fw-bold text-dark" for="seedDefaultsCheck">
                                Automatically setup default Gas Types & Cylinder Sizes
                            </label>
                            <div class="fs-12 text-muted mt-1">
                                Seeds standard gases (Oxygen, Nitrogen, CO2, LPG) & sizes (350, 240, 200, 11.8 KG, etc.) so the client can begin right away.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Admin User Account & Credentials -->
        <div class="col-lg-6 mb-4">
            <div class="card stretch stretch-full border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3 border-bottom d-flex align-items-center">
                    <div class="avatar-text avatar-sm bg-soft-success text-success rounded-circle me-2">
                        <i class="feather-user-check fs-16"></i>
                    </div>
                    <div>
                        <h6 class="card-title fw-bold text-dark mb-0">2. Company Admin Credentials</h6>
                        <small class="text-muted">Direct user credentials to share with the owner</small>
                    </div>
                </div>
                <div class="card-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Admin Full Name <span class="text-danger">*</span></label>
                        <input type="text" name="admin_name" class="form-control" value="{{ old('admin_name') }}" placeholder="e.g. Muhammad Aslam (Owner/Director)" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Login Email <span class="text-danger">*</span></label>
                        <input type="email" name="admin_email" class="form-control" value="{{ old('admin_email') }}" placeholder="e.g. aslam@gascompany.com" required>
                        <div class="fs-11 text-muted mt-1">This will be used by the client to sign into the system.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Mobile / WhatsApp Number</label>
                        <input type="text" name="admin_phone" id="adminPhoneInput" class="form-control" value="{{ old('admin_phone') }}" placeholder="e.g. 03211234567">
                        <div class="fs-11 text-muted mt-1">Required to generate a 1-click WhatsApp share link.</div>
                    </div>

                    <div class="card bg-light border p-3 mb-3">
                        <label class="form-label fw-bold d-flex justify-content-between align-items-center">
                            <span>Account Password</span>
                            <button type="button" class="btn btn-xs btn-outline-primary py-0 px-2" onclick="generateQuickPassword()">
                                <i class="feather-refresh-cw me-1 fs-11"></i> Generate Password
                            </button>
                        </label>
                        <div class="input-group">
                            <input type="text" name="admin_password" id="adminPasswordInput" class="form-control font-monospace fw-bold" placeholder="Auto-generated if left blank">
                            <button type="button" class="btn btn-outline-secondary" onclick="togglePasswordVisibility()">
                                <i class="feather-eye" id="passEyeIcon"></i>
                            </button>
                        </div>
                        <div class="form-check mt-2">
                            <input class="form-check-input" type="checkbox" name="auto_password" id="autoPassCheck" value="1" checked onchange="handleAutoPassToggle(this)">
                            <label class="form-check-label fs-12 text-muted" for="autoPassCheck">
                                Automatically generate a secure temporary password
                            </label>
                        </div>
                    </div>

                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" name="send_email" id="sendEmailCheck" value="1" checked>
                        <label class="form-check-label fs-13 text-dark fw-semibold" for="sendEmailCheck">
                            Send credentials via Email notification
                        </label>
                    </div>

                    <div class="alert alert-info py-2 px-3 fs-12 mb-4 d-flex align-items-center">
                        <i class="feather-share-2 fs-18 text-info me-2 flex-shrink-0"></i>
                        <span>
                            As soon as you click <strong>Create & Share Credentials</strong>, an instant share card will pop up with <strong>1-Click Copy</strong> and <strong>WhatsApp Share</strong> buttons.
                        </span>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-lg btn-primary fw-bold py-3 shadow-sm">
                            <i class="feather-check-circle me-2"></i> Create Company & Generate Credentials
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
    function generateQuickPassword() {
        const chars = 'abcdefghjkmnpqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ23456789!@#$%';
        let pass = '';
        for (let i = 0; i < 10; i++) {
            pass += chars.charAt(Math.floor(Math.random() * chars.length));
        }
        document.getElementById('adminPasswordInput').value = pass;
        document.getElementById('autoPassCheck').checked = false;
    }

    function togglePasswordVisibility() {
        const input = document.getElementById('adminPasswordInput');
        const icon = document.getElementById('passEyeIcon');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('feather-eye-off');
            icon.classList.add('feather-eye');
        } else {
            input.type = 'password';
            icon.classList.remove('feather-eye');
            icon.classList.add('feather-eye-off');
        }
    }

    function handleAutoPassToggle(checkbox) {
        const input = document.getElementById('adminPasswordInput');
        if (checkbox.checked) {
            input.placeholder = "Auto-generated if left blank";
            input.value = "";
        } else {
            input.placeholder = "Enter custom password";
            input.focus();
        }
    }
</script>
@endsection
