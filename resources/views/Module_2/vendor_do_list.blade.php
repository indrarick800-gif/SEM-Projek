@extends('layouts.vendor_delivery_order_layout', [
    'title' => 'Vendor Delivery Orders',
    'pageTitle' => 'Vendor Delivery Orders'
])

@section('content')

<div class="vendor-hero">
    <div>
        <h1>Vendor Homepage</h1>
        <p>Manage Delivery Order submission easily.</p>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="m2-page-title">Delivery Order Status</h1>
        <p class="m2-subtitle">Track submitted delivery orders and review their approval status.</p>
    </div>

    <a href="{{ route('module2.do-delivering.do.create') }}" class="btn btn-primary">
        <i class="bi bi-upload me-1"></i> Submit DO
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card m2-stat-card m2-bg-gradient-warning shadow">
            <div class="card-body">
                <h6>Submitted / Under Review</h6>
                <h2>{{ $submittedCount }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card m2-stat-card m2-bg-gradient-success shadow">
            <div class="card-body">
                <h6>Approved</h6>
                <h2>{{ $approvedCount }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card m2-stat-card m2-bg-gradient-danger shadow">
            <div class="card-body">
                <h6>Rejected</h6>
                <h2>{{ $rejectedCount }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="card shadow border-0">
    <div class="card-header bg-white py-3">
        <h6 class="m-0 fw-bold text-primary">Delivery Order List</h6>
    </div>

    <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>DO Number</th>
                    <th>PO Number</th>
                    <th>Supplier</th>
                    <th>Project Reference</th>
                    <th>Status</th>
                    <th>Reason</th>
                    <th width="160">Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse($allDeliveryOrders as $do)
                    <tr>
                        <td class="fw-bold">{{ $do->DONumber }}</td>

                        <td>{{ $do->PONumber ?? 'N/A' }}</td>

                        <td>
                            {{ optional($do->supplier)->supplierName ?? 'N/A' }}
                        </td>

                        <td>{{ $do->projectReference ?? 'N/A' }}</td>

                        <td>
                            @if($do->status === 'Approved')
                                <span class="badge bg-success">{{ $do->status }}</span>
                            @elseif($do->status === 'Rejected')
                                <span class="badge bg-danger">{{ $do->status }}</span>
                            @elseif($do->status === 'Under Review')
                                <span class="badge bg-info text-dark">{{ $do->status }}</span>
                            @elseif($do->status === 'Draft')
                                <span class="badge bg-secondary">{{ $do->status }}</span>
                            @else
                                <span class="badge bg-warning text-dark">{{ $do->status }}</span>
                            @endif
                        </td>

                        <td>{{ $do->reason ?? 'N/A' }}</td>

                        <td>
    @if (strtolower((string) $do->status) === 'draft')
        <a href="{{ route('module2.do-delivering.do.edit', $do->DOID) }}"
           class="btn btn-warning btn-sm">
            Continue Draft
        </a>
    @else
        <a href="{{ route('module2.do-delivering.show', $do->DOID) }}"
           class="btn btn-primary btn-sm">
            View
        </a>
    @endif
</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            No delivery orders found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection