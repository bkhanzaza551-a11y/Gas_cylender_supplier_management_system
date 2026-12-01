@extends('master')

@section('heading')
<div class="page-header-left d-flex align-items-center">
    <div class="page-header-title">
        <h5 class="m-b-10 text-dark fw-bold">Customer Management</h5>
    </div>
    <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
        <li class="breadcrumb-item">Customers</li>
    </ul>
</div>
<div class="page-header-right ms-auto">
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createCustomerModal">
        <i class="feather-plus me-2"></i> Register New Customer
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
        <h5 class="card-title mb-0 fw-bold"><i class="feather-users text-primary me-2"></i>Customer Directory</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Customer Name</th>
                        @if(!$isDealer)
                        <th>Associated Dealer</th>
                        @endif
                        <th>Contact Person</th>
                        <th>Phone</th>
                        <th>Address</th>
                        <th>Credit Limit</th>
                        <th>Financial Balance</th>
                        <th class="text-center">Cylinders Holding</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $customer)
                    <tr>
                        <td>
                            <div class="fw-bold text-dark">{{ $customer->name }}</div>
                            <small class="text-muted">{{ $customer->email }}</small>
                        </td>
                        @if(!$isDealer)
                        <td><span class="badge bg-soft-primary text-primary">{{ $customer->dealer->name ?? 'Direct' }}</span></td>
                        @endif
                        <td>{{ $customer->contact_person ?? '-' }}</td>
                        <td>{{ $customer->phone ?? '-' }}</td>
                        <td><small class="text-muted">{{ Str::limit($customer->address, 25) }}</small></td>
                        <td>PKR {{ number_format($customer->credit_limit, 2) }}</td>
                        <td>
                            <span class="fw-bold {{ $customer->current_balance > 0 ? 'text-danger' : 'text-success' }}">
                                PKR {{ number_format($customer->current_balance, 2) }}
                            </span>
                        </td>
                        <td class="text-center">
                            @php $holding = $customer->cylinderBalances->sum('holding_balance_qty'); @endphp
                            @if($holding > 0)
                            <a href="{{ route('ledgers.customer', ['customer_id' => $customer->id]) }}" class="badge bg-soft-danger text-danger fs-12 fw-bolder text-decoration-none px-2 py-1" title="Click to view details in ledger">
                                <i class="feather-box me-1"></i>{{ $holding }} Cyl
                            </a>
                            @else
                            <span class="badge bg-soft-success text-success fs-12 px-2 py-1">0 Cyl (Clear)</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('ledgers.customer', ['customer_id' => $customer->id]) }}" class="btn btn-sm btn-outline-info me-1" title="Ledger & Cylinder Balance">
                                <i class="feather-user-check"></i>
                            </a>
                            <button class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="modal" data-bs-target="#editCustModal{{ $customer->id }}">
                                <i class="feather-edit"></i>
                            </button>
                            <form action="{{ route('customers.destroy', $customer->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="feather-trash-2"></i></button>
                            </form>
                        </td>
                    </tr>

                    <!-- Edit Modal -->
                    <div class="modal fade" id="editCustModal{{ $customer->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <form method="POST" action="{{ route('customers.update', $customer->id) }}" class="modal-content">
                                @csrf @method('PUT')
                                <div class="modal-header">
                                    <h5 class="modal-title fw-bold">Edit Customer</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Customer Name <span class="text-danger">*</span></label>
                                        <input type="text" name="name" class="form-control" value="{{ $customer->name }}" required>
                                    </div>
                                    @if(!$isDealer)
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Associated Dealer</label>
                                        <select name="dealer_id" class="form-select">
                                            <option value="">-- None (Company Direct) --</option>
                                            @foreach($dealers as $dealer)
                                            <option value="{{ $dealer->id }}" {{ $customer->dealer_id == $dealer->id ? 'selected' : '' }}>
                                                {{ $dealer->name }}
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @endif
                                    <div class="row">
                                        <div class="col-6 mb-3">
                                            <label class="form-label fw-bold">Contact Person</label>
                                            <input type="text" name="contact_person" class="form-control" value="{{ $customer->contact_person }}">
                                        </div>
                                        <div class="col-6 mb-3">
                                            <label class="form-label fw-bold">Phone</label>
                                            <input type="text" name="phone" class="form-control" value="{{ $customer->phone }}">
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Email</label>
                                        <input type="email" name="email" class="form-control" value="{{ $customer->email }}">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Address</label>
                                        <textarea name="address" class="form-control" rows="2">{{ $customer->address }}</textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Credit Limit</label>
                                        <input type="number" step="0.01" name="credit_limit" class="form-control" value="{{ $customer->credit_limit }}">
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
                        <td colspan="{{ $isDealer ? 7 : 8 }}" class="text-center py-4 text-muted">No customers registered.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Create Modal -->
<div class="modal fade" id="createCustomerModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('customers.store') }}" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Register New Customer</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-bold">Customer / Company Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" placeholder="e.g. Ahmed Fabrication" required>
                </div>
                @if($isDealer)
                <input type="hidden" name="dealer_id" value="{{ auth()->user()->dealer_id }}">
                @else
                <div class="mb-3">
                    <label class="form-label fw-bold">Associated Dealer</label>
                    <select name="dealer_id" class="form-select">
                        <option value="">-- Direct Customer --</option>
                        @foreach($dealers as $dealer)
                        <option value="{{ $dealer->id }}">{{ $dealer->name }} ({{ $dealer->shop_name }})</option>
                        @endforeach
                    </select>
                </div>
                @endif
                <div class="row">
                    <div class="col-6 mb-3">
                        <label class="form-label fw-bold">Contact Person</label>
                        <input type="text" name="contact_person" class="form-control" placeholder="Representative">
                    </div>
                    <div class="col-6 mb-3">
                        <label class="form-label fw-bold">Phone</label>
                        <input type="text" name="phone" class="form-control" placeholder="Mobile #">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Email</label>
                    <input type="email" name="email" class="form-control" placeholder="Optional">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Address</label>
                    <textarea name="address" class="form-control" rows="2" placeholder="Site / Workshop address"></textarea>
                </div>
                <div class="row">
                    <div class="col-6 mb-3">
                        <label class="form-label fw-bold">Opening Balance (PKR)</label>
                        <input type="number" step="0.01" name="opening_balance" class="form-control" value="0.00">
                    </div>
                    <div class="col-6 mb-3">
                        <label class="form-label fw-bold">Credit Limit (PKR)</label>
                        <input type="number" step="0.01" name="credit_limit" class="form-control" value="0.00">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Register Customer</button>
            </div>
        </form>
    </div>
</div>
@endsection