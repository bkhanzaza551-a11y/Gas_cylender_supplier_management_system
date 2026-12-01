@extends('master')

@section('heading')
<div class="page-header-left d-flex align-items-center">
    <div class="page-header-title">
        <h5 class="m-b-10 text-dark fw-bold">Dealers & Shops Directory</h5>
    </div>
    <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
        <li class="breadcrumb-item">Dealers</li>
    </ul>
</div>
<div class="page-header-right ms-auto">
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createDealerModal">
        <i class="feather-plus me-2"></i> Register New Dealer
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

@if($errors->any())
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <strong>Please fix the following:</strong>
    <ul class="mb-0 mt-1">
        @foreach($errors->all() as $err)
            <li>{{ $err }}</li>
        @endforeach
    </ul>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0 fw-bold"><i class="feather-home text-primary me-2"></i>Registered Dealers / Agencies</h5>
        <span class="fs-12 text-muted">Create dealers and generate their shop portal login to share via WhatsApp</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Code</th>
                        <th>Dealer / Shop Name</th>
                        <th>Phone</th>
                        <th>Portal Login</th>
                        <th>Credit Limit</th>
                        <th>Current Balance</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($dealers as $dealer)
                    @php
                        $dealerUser = $dealer->users->first();
                    @endphp
                    <tr>
                        <td><span class="badge bg-secondary font-monospace">{{ $dealer->code ?? '-' }}</span></td>
                        <td>
                            <div class="fw-bold text-dark">{{ $dealer->name }}</div>
                            <small class="text-muted">{{ $dealer->shop_name }}</small>
                        </td>
                        <td>
                            @if($dealer->phone)
                                @php $cleanPhone = preg_replace('/[^0-9]/', '', $dealer->phone); @endphp
                                <div class="d-flex align-items-center gap-1">
                                    <span>{{ $dealer->phone }}</span>
                                    <a href="https://api.whatsapp.com/send?phone={{ $cleanPhone }}" target="_blank" class="text-success" title="Chat on WhatsApp">
                                        <i class="feather-message-circle fs-13"></i>
                                    </a>
                                </div>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            @if($dealerUser)
                                <div class="d-flex align-items-center gap-2">
                                    <div>
                                        <span class="badge bg-soft-success text-success"><i class="feather-check-circle me-1"></i> Access Active</span>
                                        <div class="fs-11 font-monospace text-muted">{{ $dealerUser->email }}</div>
                                    </div>
                                    <button type="button" class="btn btn-xs btn-outline-warning py-0 px-2" 
                                            onclick="openDealerAccessModal({{ $dealer->id }}, '{{ addslashes($dealer->name) }}', '{{ $dealerUser->email }}', '{{ $dealer->phone }}', true)" 
                                            title="Reset & Share Password">
                                        <i class="feather-key fs-11"></i> Share
                                    </button>
                                </div>
                            @else
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-soft-secondary text-secondary">No Login</span>
                                    <button type="button" class="btn btn-xs btn-soft-primary py-0 px-2" 
                                            onclick="openDealerAccessModal({{ $dealer->id }}, '{{ addslashes($dealer->name) }}', '{{ $dealer->email }}', '{{ $dealer->phone }}', false)" 
                                            title="Grant Login Access">
                                        <i class="feather-user-plus fs-11"></i> Give Access
                                    </button>
                                </div>
                            @endif
                        </td>
                        <td>PKR {{ number_format($dealer->credit_limit, 2) }}</td>
                        <td>
                            <span class="fw-bold {{ $dealer->current_balance > 0 ? 'text-danger' : 'text-success' }}">
                                PKR {{ number_format($dealer->current_balance, 2) }}
                            </span>
                        </td>
                        <td>
                            @if($dealer->is_active)
                            <span class="badge bg-success">Active</span>
                            @else
                            <span class="badge bg-danger">Inactive</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('ledgers.company', ['dealer_id' => $dealer->id]) }}" class="btn btn-sm btn-outline-info me-1" title="View Ledger">
                                <i class="feather-file-text"></i>
                            </a>
                            <button class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="modal" data-bs-target="#editDealerModal{{ $dealer->id }}">
                                <i class="feather-edit"></i>
                            </button>
                            <form action="{{ route('dealers.destroy', $dealer->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="feather-trash-2"></i></button>
                            </form>
                        </td>
                    </tr>

                    <!-- Edit Modal -->
                    <div class="modal fade" id="editDealerModal{{ $dealer->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <form method="POST" action="{{ route('dealers.update', $dealer->id) }}" class="modal-content">
                                @csrf @method('PUT')
                                <div class="modal-header">
                                    <h5 class="modal-title fw-bold">Edit Dealer</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Dealer Name <span class="text-danger">*</span></label>
                                        <input type="text" name="name" class="form-control" value="{{ $dealer->name }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Shop / Business Name</label>
                                        <input type="text" name="shop_name" class="form-control" value="{{ $dealer->shop_name }}">
                                    </div>
                                    <div class="row">
                                        <div class="col-6 mb-3">
                                            <label class="form-label fw-bold">Code</label>
                                            <input type="text" name="code" class="form-control" value="{{ $dealer->code }}">
                                        </div>
                                        <div class="col-6 mb-3">
                                            <label class="form-label fw-bold">Phone</label>
                                            <input type="text" name="phone" class="form-control" value="{{ $dealer->phone }}">
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Email</label>
                                        <input type="email" name="email" class="form-control" value="{{ $dealer->email }}">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Address</label>
                                        <textarea name="address" class="form-control" rows="2">{{ $dealer->address }}</textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Credit Limit</label>
                                        <input type="number" step="0.01" name="credit_limit" class="form-control" value="{{ $dealer->credit_limit }}">
                                    </div>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="is_active" id="dlrActive{{ $dealer->id }}" {{ $dealer->is_active ? 'checked' : '' }}>
                                        <label class="form-check-label" for="dlrActive{{ $dealer->id }}">Active Status</label>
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
                        <td colspan="8" class="text-center py-4 text-muted">No dealers registered.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Create Dealer Modal -->
<div class="modal fade" id="createDealerModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <form method="POST" action="{{ route('dealers.store') }}" class="modal-content border-0 shadow">
            @csrf
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold text-dark">Register New Dealer & Shop</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Dealer / Contact Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="e.g. Tariq Mehmood" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Shop / Agency Name</label>
                        <input type="text" name="shop_name" class="form-control" placeholder="e.g. Al-Razi Gas Store">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Dealer Code</label>
                        <input type="text" name="code" class="form-control" placeholder="e.g. DLR-003">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Mobile / WhatsApp Number</label>
                        <input type="text" name="phone" id="dealerPhoneInput" class="form-control" placeholder="e.g. 03211234567">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email" id="dealerMainEmailInput" class="form-control" placeholder="dealer@agency.com" oninput="syncDealerEmail(this.value)">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Address</label>
                        <textarea name="address" class="form-control" rows="2" placeholder="Shop address, Market, City..."></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Opening Balance (PKR)</label>
                        <input type="number" step="0.01" name="opening_balance" class="form-control" value="0.00">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Credit Limit (PKR)</label>
                        <input type="number" step="0.01" name="credit_limit" class="form-control" value="0.00">
                    </div>
                </div>

                <!-- Dealer Portal Login Account Box -->
                <div class="card bg-light border p-3 mt-4">
                    <div class="form-check form-switch mb-2">
                        <input class="form-check-input" type="checkbox" name="create_login" id="createLoginSwitch" value="1" onchange="toggleDealerLoginFields(this)">
                        <label class="form-check-label fw-bold text-dark" for="createLoginSwitch">
                            🔑 Give this Dealer Portal Access (Login Account)
                        </label>
                    </div>
                    <div id="dealerLoginFields" style="display: none;">
                        <div class="row g-2 mt-1">
                            <div class="col-md-6">
                                <label class="form-label fs-12 fw-bold">Dealer Login Email <span class="text-danger">*</span></label>
                                <input type="email" name="login_email" id="dealerLoginEmailInput" class="form-control form-control-sm" placeholder="dealer@shop.com">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fs-12 fw-bold d-flex justify-content-between">
                                    <span>Password</span>
                                    <a href="javascript:void(0)" class="fs-11 text-primary" onclick="generateDealerCreatePassword()">Generate Random</a>
                                </label>
                                <input type="text" name="login_password" id="dealerCreatePasswordInput" class="form-control form-control-sm font-monospace" placeholder="Auto-generated if blank">
                            </div>
                        </div>
                        <div class="alert alert-info py-2 px-3 fs-11 mt-2 mb-0 d-flex align-items-center">
                            <i class="feather-info me-2 fs-14"></i>
                            <span>As soon as you click Register, credentials will pop up with <strong>1-Click Copy</strong> and <strong>WhatsApp Share</strong> buttons to send directly to the dealer.</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary fw-bold px-4">Register Dealer</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Give Access / Reset Dealer Password -->
<div class="modal fade" id="dealerAccessModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form id="dealerAccessForm" method="POST">
                @csrf
                <div class="modal-header bg-warning-subtle text-dark py-3">
                    <div class="d-flex align-items-center gap-2">
                        <i class="feather-key fs-18 text-warning"></i>
                        <h5 class="modal-title fw-bold text-dark mb-0" id="dealerAccessModalTitle">Dealer Portal Login</h5>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <p class="fs-13 text-muted mb-3">
                        Manage login credentials for <strong id="modalDealerName" class="text-dark"></strong>.
                    </p>

                    <div class="mb-3" id="modalEmailGroup">
                        <label class="form-label fw-bold">Login Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" id="modalDealerEmail" class="form-control" placeholder="dealer@agency.com">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold d-flex justify-content-between">
                            <span>Password</span>
                            <a href="javascript:void(0)" class="fs-12 text-primary" onclick="generateDealerAccessPassword()">Generate Random</a>
                        </label>
                        <input type="text" name="password" id="modalDealerPassword" class="form-control font-monospace fw-bold" placeholder="Auto-generated if left blank">
                    </div>

                    <div class="alert alert-info py-2 px-3 fs-12 mb-0">
                        <i class="feather-share-2 me-1"></i>
                        Credentials will pop up with <strong>1-Click Copy</strong> and <strong>WhatsApp Share</strong> buttons to send directly to this dealer's phone.
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning text-dark fw-bold px-4" id="modalSubmitBtn">
                        Save & Share Credentials
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function toggleDealerLoginFields(switchEl) {
        const fields = document.getElementById('dealerLoginFields');
        const emailInput = document.getElementById('dealerLoginEmailInput');
        const mainEmail = document.getElementById('dealerMainEmailInput').value;

        if (switchEl.checked) {
            fields.style.display = 'block';
            if (!emailInput.value && mainEmail) {
                emailInput.value = mainEmail;
            }
        } else {
            fields.style.display = 'none';
        }
    }

    function syncDealerEmail(val) {
        const loginEmail = document.getElementById('dealerLoginEmailInput');
        if (loginEmail && !loginEmail.value) {
            loginEmail.value = val;
        }
    }

    function generateDealerCreatePassword() {
        const chars = 'abcdefghjkmnpqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ23456789!@#$%';
        let pass = '';
        for (let i = 0; i < 10; i++) {
            pass += chars.charAt(Math.floor(Math.random() * chars.length));
        }
        document.getElementById('dealerCreatePasswordInput').value = pass;
    }

    function openDealerAccessModal(dealerId, dealerName, email, phone, hasUser) {
        document.getElementById('dealerAccessForm').action = "/dealers/" + dealerId + "/portal-access";
        document.getElementById('modalDealerName').textContent = dealerName;
        document.getElementById('modalDealerPassword').value = '';

        const title = document.getElementById('dealerAccessModalTitle');
        const submitBtn = document.getElementById('modalSubmitBtn');
        const emailGroup = document.getElementById('modalEmailGroup');
        const emailInput = document.getElementById('modalDealerEmail');

        if (hasUser) {
            title.textContent = "Reset & Share Dealer Login";
            submitBtn.textContent = "Reset & Share via WhatsApp";
            emailInput.value = email || '';
            emailInput.readOnly = true;
        } else {
            title.textContent = "Create Dealer Portal Access";
            submitBtn.textContent = "Create & Share via WhatsApp";
            emailInput.value = email || '';
            emailInput.readOnly = false;
        }

        const modal = new bootstrap.Modal(document.getElementById('dealerAccessModal'));
        modal.show();
    }

    function generateDealerAccessPassword() {
        const chars = 'abcdefghjkmnpqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ23456789!@#$%';
        let pass = '';
        for (let i = 0; i < 10; i++) {
            pass += chars.charAt(Math.floor(Math.random() * chars.length));
        }
        document.getElementById('modalDealerPassword').value = pass;
    }
</script>
@endsection