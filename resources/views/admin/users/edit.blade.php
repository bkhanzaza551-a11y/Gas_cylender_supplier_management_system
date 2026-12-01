@extends('master')

@section('heading')
<div class="page-header-left d-flex align-items-center">
    <div class="page-header-title">
        <h5 class="m-b-10 text-dark fw-bold">
            <i class="feather-edit-2 text-primary me-2"></i> Edit User: {{ $user->name }}
        </h5>
    </div>
    <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}">Super Admin</a></li>
        <li class="breadcrumb-item">Edit User</li>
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
            <div class="card-header bg-white py-3 border-bottom">
                <h6 class="card-title fw-bold text-dark mb-0">Update User Profile & Access</h6>
            </div>

            <form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="card-body p-4">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Full Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Login Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Phone / WhatsApp Number</label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Company</label>
                        <select name="company_id" class="form-select">
                            <option value="">-- Global / No Company --</option>
                            @foreach($companies as $company)
                                <option value="{{ $company->id }}" {{ old('company_id', $user->company_id) == $company->id ? 'selected' : '' }}>
                                    {{ $company->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">System Role <span class="text-danger">*</span></label>
                        <select name="role" class="form-select" required>
                            <option value="super_admin" {{ old('role', $user->role) == 'super_admin' ? 'selected' : '' }}>Super Admin</option>
                            <option value="company_admin" {{ old('role', $user->role) == 'company_admin' ? 'selected' : '' }}>Company Admin</option>
                            <option value="company_staff" {{ old('role', $user->role) == 'company_staff' ? 'selected' : '' }}>Company Staff</option>
                            <option value="dealer_owner" {{ old('role', $user->role) == 'dealer_owner' ? 'selected' : '' }}>Dealer Owner</option>
                            <option value="dealer_staff" {{ old('role', $user->role) == 'dealer_staff' ? 'selected' : '' }}>Dealer Staff</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Account Status <span class="text-danger">*</span></label>
                        <select name="is_active" class="form-select" required>
                            <option value="1" {{ old('is_active', $user->is_active) ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ !old('is_active', $user->is_active) ? 'selected' : '' }}>Suspended / Inactive</option>
                        </select>
                    </div>

                    <div class="col-12">
                        <div class="card bg-light border p-3">
                            <label class="form-label fw-bold">Change Password (Leave blank to keep existing password)</label>
                            <input type="password" name="password" class="form-control" placeholder="Enter new password (min 6 characters)">
                        </div>
                    </div>

                    <div class="col-12 mt-4 pt-2 border-top d-flex justify-content-between">
                        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary fw-bold px-4">
                            <i class="feather-save me-1"></i> Save Changes
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
