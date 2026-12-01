@extends('master')

@section('heading')
<div class="page-header-left d-flex align-items-center">
    <div class="page-header-title">
        <h5 class="m-b-10 text-dark fw-bold">
            <i class="feather-shield text-danger me-2"></i> Super Admin Dashboard
        </h5>
    </div>
    <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Platform</a></li>
        <li class="breadcrumb-item">Super Admin Overview</li>
    </ul>
</div>
<div class="page-header-right ms-auto">
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('admin.quick-onboarding.index') }}" class="btn btn-warning text-dark fw-bold">
            <i class="feather-zap me-1"></i> Quick 1-Step Onboard Client
        </a>
        <a href="{{ route('admin.companies.index') }}" class="btn btn-primary">
            <i class="feather-plus me-1"></i> Add Company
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

<!-- Stat Cards -->
<div class="row">
    <!-- Stat 1: Total Companies -->
    <div class="col-xxl-3 col-md-6 mb-4">
        <div class="card stretch stretch-full border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="fs-12 text-muted fw-bold text-uppercase mb-1">Registered Companies</div>
                        <h3 class="fw-bolder mb-1 text-primary">{{ number_format($totalCompanies) }}</h3>
                        <span class="badge bg-soft-success text-success fs-11">{{ $activeCompanies }} Active Companies</span>
                    </div>
                    <div class="avatar-text avatar-lg bg-soft-primary text-primary rounded-circle">
                        <i class="feather-briefcase fs-24"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stat 2: Total Users -->
    <div class="col-xxl-3 col-md-6 mb-4">
        <div class="card stretch stretch-full border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="fs-12 text-muted fw-bold text-uppercase mb-1">Total System Users</div>
                        <h3 class="fw-bolder mb-1 text-success">{{ number_format($totalUsers) }}</h3>
                        <span class="fs-11 text-muted">Across all companies & portals</span>
                    </div>
                    <div class="avatar-text avatar-lg bg-soft-success text-success rounded-circle">
                        <i class="feather-users fs-24"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stat 3: Total Dealers -->
    <div class="col-xxl-3 col-md-6 mb-4">
        <div class="card stretch stretch-full border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="fs-12 text-muted fw-bold text-uppercase mb-1">Total Dealers / Shops</div>
                        <h3 class="fw-bolder mb-1 text-warning">{{ number_format($totalDealers) }}</h3>
                        <span class="fs-11 text-muted">Agencies managed by companies</span>
                    </div>
                    <div class="avatar-text avatar-lg bg-soft-warning text-warning rounded-circle">
                        <i class="feather-home fs-24"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stat 4: Total Customers -->
    <div class="col-xxl-3 col-md-6 mb-4">
        <div class="card stretch stretch-full border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="fs-12 text-muted fw-bold text-uppercase mb-1">Total End Customers</div>
                        <h3 class="fw-bolder mb-1 text-info">{{ number_format($totalCustomers) }}</h3>
                        <span class="fs-11 text-muted">Factories, hospitals, retailers</span>
                    </div>
                    <div class="avatar-text avatar-lg bg-soft-info text-info rounded-circle">
                        <i class="feather-user-check fs-24"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Main Section: Companies & How Many Dealers They Have -->
<div class="row">
    <div class="col-lg-8 mb-4">
        <div class="card stretch stretch-full border-0 shadow-sm">
            <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="card-title fw-bold text-dark mb-0">Companies & Their Dealers</h6>
                    <small class="text-muted">Overview of clients and dealer agencies under each company</small>
                </div>
                <a href="{{ route('admin.companies.index') }}" class="btn btn-sm btn-outline-primary">
                    View All Companies
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Company Name</th>
                                <th>Admin Contact</th>
                                <th>Dealers Count</th>
                                <th>Users Count</th>
                                <th>Status</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($companies as $comp)
                            @php
                                $adminUser = $comp->users->first();
                            @endphp
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="avatar-text avatar-md bg-soft-primary text-primary rounded-circle">
                                            <i class="feather-briefcase fs-16"></i>
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark fs-14">{{ $comp->name }}</div>
                                            <span class="badge bg-soft-info text-info text-uppercase fs-10">{{ $comp->business_type }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if($adminUser)
                                        <div class="fs-13 fw-semibold text-dark">{{ $adminUser->name }}</div>
                                        <div class="fs-11 font-monospace text-muted">{{ $adminUser->email }}</div>
                                        @if($adminUser->phone)
                                            @php $clPhone = preg_replace('/[^0-9]/', '', $adminUser->phone); @endphp
                                            <a href="https://api.whatsapp.com/send?phone={{ $clPhone }}" target="_blank" class="fs-11 text-success d-inline-flex align-items-center">
                                                <i class="feather-message-circle me-1"></i> {{ $adminUser->phone }}
                                            </a>
                                        @endif
                                    @else
                                        <span class="text-muted fs-12">No Admin Assigned</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-soft-warning text-dark fs-12 px-2 py-1">
                                        <i class="feather-home me-1 text-warning"></i> {{ $comp->dealers_count }} Dealers
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('admin.users.index', ['company_id' => $comp->id]) }}" class="badge bg-soft-primary text-primary fs-12 px-2 py-1">
                                        <i class="feather-users me-1"></i> {{ $comp->users_count }} Users
                                    </a>
                                </td>
                                <td>
                                    @if($comp->is_active)
                                        <span class="badge bg-soft-success text-success">Active</span>
                                    @else
                                        <span class="badge bg-soft-danger text-danger">Suspended</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    <div class="d-flex justify-content-end gap-1">
                                        <a href="{{ route('admin.users.create', ['company_id' => $comp->id]) }}" class="btn btn-sm btn-soft-primary" title="Add User for this Company">
                                            <i class="feather-user-plus fs-12"></i>
                                        </a>
                                        <form action="{{ route('admin.companies.toggle', $comp->id) }}" method="POST" class="d-inline">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="btn btn-sm {{ $comp->is_active ? 'btn-outline-danger' : 'btn-outline-success' }}" title="{{ $comp->is_active ? 'Suspend Company' : 'Activate Company' }}">
                                                <i class="feather-power fs-12"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    No companies found. Click "Quick 1-Step Onboard Client" to add your first company.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Secondary Section: Recent Users Created -->
    <div class="col-lg-4 mb-4">
        <div class="card stretch stretch-full border-0 shadow-sm h-100">
            <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="card-title fw-bold text-dark mb-0">Recent Users</h6>
                    <small class="text-muted">Newly created user credentials</small>
                </div>
                <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-secondary">
                    All Users
                </a>
            </div>
            <div class="card-body p-3">
                <div class="list-group list-group-flush">
                    @forelse($recentUsers as $ru)
                    <div class="list-group-item px-0 py-2 d-flex align-items-center justify-content-between border-bottom">
                        <div class="d-flex align-items-center gap-2">
                            <div class="avatar-text avatar-sm bg-soft-primary text-primary rounded-circle fw-bold">
                                {{ strtoupper(substr($ru->name, 0, 1)) }}
                            </div>
                            <div>
                                <div class="fw-bold text-dark fs-13">{{ $ru->name }}</div>
                                <div class="fs-11 text-muted">{{ $ru->company->name ?? 'Global' }}</div>
                            </div>
                        </div>
                        <div class="text-end">
                            @if($ru->role === 'company_admin')
                                <span class="badge bg-soft-primary text-primary fs-10">Company Admin</span>
                            @elseif($ru->role === 'dealer_owner')
                                <span class="badge bg-soft-warning text-warning fs-10">Dealer</span>
                            @elseif($ru->role === 'super_admin')
                                <span class="badge bg-soft-danger text-danger fs-10">Super Admin</span>
                            @else
                                <span class="badge bg-soft-secondary text-secondary fs-10">{{ $ru->role }}</span>
                            @endif

                            @if($ru->phone)
                                @php $rPhone = preg_replace('/[^0-9]/', '', $ru->phone); @endphp
                                <div>
                                    <a href="https://api.whatsapp.com/send?phone={{ $rPhone }}" target="_blank" class="fs-11 text-success">
                                        <i class="feather-message-circle"></i> WhatsApp
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-4 text-muted fs-13">
                        No users recorded yet.
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
