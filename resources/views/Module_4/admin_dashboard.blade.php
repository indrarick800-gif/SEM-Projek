@extends('layouts.module4_layout', [
    'title' => 'Review & Approval - Assign Reviewer',
    'pageTitle' => 'Assign Reviewer Dashboard'
])

@section('content')
<div class="row mb-4">
    <div class="col-md-3"><div class="card m4-card"><div class="card-body"><h6>Submitted</h6><h3>{{ $stats['submitted'] }}</h3></div></div></div>
    <div class="col-md-3"><div class="card m4-card"><div class="card-body"><h6>Under Review</h6><h3>{{ $stats['underReview'] }}</h3></div></div></div>
    <div class="col-md-3"><div class="card m4-card"><div class="card-body"><h6>Approved</h6><h3>{{ $stats['approved'] }}</h3></div></div></div>
    <div class="col-md-3"><div class="card m4-card"><div class="card-body"><h6>Rejected</h6><h3>{{ $stats['rejected'] }}</h3></div></div></div>
</div>

<div class="card m4-card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-5">
                <label class="form-label">Search</label>
                <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="DO number, PO number, supplier">
            </div>
            <div class="col-md-4">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">All Status</option>
                    @foreach(['Submitted','Under Review','Approved','Rejected'] as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button class="btn btn-primary w-100" type="submit"><i class="bi bi-search me-1"></i>Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="card m4-card">
    <div class="card-header bg-white"><strong>Delivery Orders</strong></div>
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>DO No.</th>
                    <th>PO No.</th>
                    <th>Supplier</th>
                    <th>Status</th>
                    <th>Assigned Reviewer</th>
                    <th>Assign Reviewer</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($deliveryOrders as $do)
                    <tr>
                        <td><strong>{{ $do->DONumber }}</strong></td>
                        <td>{{ $do->PONumber }}</td>
                        <td>{{ optional($do->supplier)->supplierName ?? optional($do->supplier)->companyName ?? 'N/A' }}</td>
                        <td><span class="badge bg-secondary">{{ $do->status }}</span></td>
                        <td>
                            @if(empty($do->userID))
                                <span class="text-muted">Not Assigned</span>
                            @else
                                <span class="badge bg-success">
                                    Assigned to {{ optional($do->customer)->name ?? optional($do->customer)->username ?? 'Reviewer' }}
                                </span>
                            @endif
                        </td>
                        <td style="min-width:260px;">
                            @if(empty($do->userID))
                                <form method="POST" action="{{ route('module4.admin.assign', $do->DOID) }}" class="d-flex gap-2">
                                    @csrf
                                    <select name="userID" class="form-select form-select-sm" required>
                                        <option value="">Select officer</option>
                                        @foreach($officers as $officer)
                                            <option value="{{ $officer->userID }}">
                                                {{ $officer->name ?? $officer->username }} ({{ $officer->role }})
                                            </option>
                                        @endforeach
                                    </select>
                                    <button class="btn btn-sm btn-primary" type="submit">Assign</button>
                                </form>
                            @else
                                <button class="btn btn-sm btn-outline-secondary" type="button" disabled>
                                    Already Assigned
                                </button>
                            @endif
                        </td>
                        <td><a href="{{ route('module4.do.review', $do->DOID) }}" class="btn btn-sm btn-outline-primary">Review</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted">No Delivery Orders found.</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $deliveryOrders->withQueryString()->links() }}
    </div>
</div>
@endsection
