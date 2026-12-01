@extends('master')

@section('heading')
<div class="page-header-left d-flex align-items-center">
    <div class="page-header-title">
        <h5 class="m-b-10 text-dark fw-bold">Dynamic Register / Digital Excel Sheet</h5>
    </div>
    <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
        <li class="breadcrumb-item">Dynamic Register</li>
    </ul>
</div>
<div class="page-header-right ms-auto">
    <div class="d-flex align-items-center gap-2">
        <button onclick="window.print()" class="btn btn-md btn-outline-secondary">
            <i class="feather-printer me-2"></i> Print Sheet
        </button>
        <a href="{{ route('supplies.create') }}" class="btn btn-md btn-primary">
            <i class="feather-plus me-2"></i> Add Supply (DC)
        </a>
    </div>
</div>
@endsection

@section('main')
<!-- Filter bar -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('dynamic-register.index') }}" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label fw-bold">Select Dealer / Agency:</label>
                <select name="dealer_id" class="form-select" onchange="this.form.submit()">
                    @foreach($dealers as $dealer)
                    <option value="{{ $dealer->id }}" {{ $selectedDealerId == $dealer->id ? 'selected' : '' }}>
                        {{ $dealer->name }} ({{ $dealer->code ?? 'No Code' }})
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold">From Date:</label>
                <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold">To Date:</label>
                <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100"><i class="feather-filter me-1"></i> Filter</button>
                <a href="{{ route('dynamic-register.index') }}" class="btn btn-light"><i class="feather-refresh-cw"></i></a>
            </div>
        </form>
    </div>
</div>

<!-- Dynamic Matrix Table -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-3">
        <div>
            <h5 class="card-title fw-bolder mb-1">
                <i class="feather-file-text text-primary me-2"></i>Dynamic Supply & Transaction Register
            </h5>
            <span class="text-muted fs-12">Dynamic columns generated dynamically from database configuration.</span>
        </div>
        <div>
            <span class="badge bg-soft-success text-success fs-13 px-3 py-2">
                Current Balance: <strong>PKR {{ number_format($runningBalance, 2) }}</strong>
            </span>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive" style="max-height: 75vh;">
            <table class="table table-bordered table-sm table-hover align-middle mb-0 text-center font-monospace" style="font-size: 12px;">
                <thead class="table-light sticky-top border-bottom">
                    <tr>
                        <th class="py-2 px-2" style="min-width: 90px;">Date</th>
                        <th class="py-2 px-2" style="min-width: 80px;">DC #</th>
                        <th class="py-2 px-2" style="min-width: 80px;">Code</th>
                        <!-- Dynamic Cylinder Size Headers -->
                        @foreach($sizes as $size)
                        <th class="py-2 px-1 bg-primary text-white" style="min-width: 42px;" title="{{ $size->size_label }}">
                            {{ $size->size_label }}
                        </th>
                        @endforeach
                        <th class="py-2 px-2 bg-success text-white" style="min-width: 70px;">Total Cyl</th>
                        <th class="py-2 px-2" style="min-width: 65px;">CUM</th>
                        <th class="py-2 px-2" style="min-width: 70px;">Rate (PKR)</th>
                        <th class="py-2 px-2 bg-warning text-dark fw-bolder" style="min-width: 90px;">Amount (PKR)</th>
                        <th class="py-2 px-2 text-info" style="min-width: 80px;">Cheque (PKR)</th>
                        <th class="py-2 px-2 text-success" style="min-width: 80px;">Cash (PKR)</th>
                        <th class="py-2 px-2 bg-danger text-white fw-bolder" style="min-width: 95px;">Balance (PKR)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($matrixRows as $row)
                    <tr>
                        <td class="fw-semibold">{{ $row['date'] }}</td>
                        <td>
                            <a href="{{ route('supplies.show', $row['id']) }}" class="text-primary fw-bold text-decoration-underline">
                                {{ $row['dc_number'] }}
                            </a>
                        </td>
                        <td><span class="badge bg-light text-dark border">{{ $row['party_code'] }}</span></td>
                        <!-- Dynamic Size Column Values -->
                        @foreach($sizes as $size)
                        @php $qty = $row['sizes'][$size->id] ?? 0; @endphp
                        <td class="{{ $qty > 0 ? 'fw-bold bg-soft-primary text-primary' : 'text-muted' }}">
                            {{ $qty > 0 ? $qty : '-' }}
                        </td>
                        @endforeach
                        <td class="fw-bold bg-soft-success text-success fs-13">{{ $row['total_cyl'] }}</td>
                        <td class="text-muted">{{ $row['cum'] > 0 ? number_format($row['cum'], 2) : '-' }}</td>
                        <td>{{ number_format($row['rate'], 2) }}</td>
                        <td class="fw-bold text-dark">{{ number_format($row['amount'], 2) }}</td>
                        <td class="text-info">{{ $row['cheque'] > 0 ? number_format($row['cheque'], 2) : '-' }}</td>
                        <td class="text-success">{{ $row['cash'] > 0 ? number_format($row['cash'], 2) : '-' }}</td>
                        <td class="fw-bolder {{ $row['balance'] >= 0 ? 'text-danger' : 'text-success' }}">
                            {{ number_format($row['balance'], 2) }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ count($sizes) + 11 }}" class="text-center py-4 text-muted">
                            <i class="feather-inbox fs-24 d-block mb-2"></i>
                            No supply register entries found for this dealer.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
                @if(count($matrixRows) > 0)
                <tfoot class="table-light fw-bold">
                    <tr class="border-top-2 border-dark">
                        <td colspan="3" class="text-end pe-2">TOTALS:</td>
                        @foreach($sizes as $size)
                        @php
                            $colTotal = 0;
                            foreach($matrixRows as $r) {
                                $colTotal += ($r['sizes'][$size->id] ?? 0);
                            }
                        @endphp
                        <td class="bg-soft-primary text-primary">{{ $colTotal > 0 ? $colTotal : '-' }}</td>
                        @endforeach
                        <td class="bg-soft-success text-success">{{ array_sum(array_column($matrixRows, 'total_cyl')) }}</td>
                        <td>{{ number_format(array_sum(array_column($matrixRows, 'cum')), 2) }}</td>
                        <td>-</td>
                        <td class="bg-soft-warning text-dark">{{ number_format(array_sum(array_column($matrixRows, 'amount')), 2) }}</td>
                        <td class="text-info">{{ number_format(array_sum(array_column($matrixRows, 'cheque')), 2) }}</td>
                        <td class="text-success">{{ number_format(array_sum(array_column($matrixRows, 'cash')), 2) }}</td>
                        <td class="bg-soft-danger text-danger">{{ number_format($runningBalance, 2) }}</td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    </div>
</div>
@endsection