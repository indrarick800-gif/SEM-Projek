@extends('layouts.vendor_delivery_order_layout', ['title' => 'Vendor Registry Details'])

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="m2-page-title">Vendor Registry Details</h1>
        <p class="m2-subtitle">Vendor details retrieved from KTM Vendor Master Database via APIMiddleware.</p>
    </div>
    <a href="{{ route('officer.vendor-registry') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-1"></i> Back
    </a>
</div>

@if($notFound ?? false)
    <div class="alert alert-danger" role="alert">Vendor details not found.</div>
@else
    @if($isActive ?? false)
        <div class="alert alert-success" role="alert">Vendor is active and allowed to access eDOIS.</div>
    @elseif($isVerified ?? false)
        <div class="alert alert-success" role="alert">Vendor is verified and allowed to access eDOIS.</div>
    @elseif($isInactive ?? false)
        <div class="alert alert-warning" role="alert">Vendor is restricted from accessing eDOIS.</div>
    @endif

    <div class="card shadow border-0">
        <div class="card-header bg-white py-3">
            <h6 class="m-0 fw-bold text-primary">Vendor Details</h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Supplier ID</label>
                    <input type="text" class="form-control" value="{{ $vendor->supplierID }}" readonly>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Company Registration No.</label>
                    <input type="text" class="form-control" value="{{ $vendor->supplierCompRegNo ?? '—' }}" readonly>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Company Name</label>
                    <input type="text" class="form-control" value="{{ $vendor->supplierCompName ?? '—' }}" readonly>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Contact Number</label>
                    <input type="text" class="form-control" value="{{ $vendor->supplierCtcNo ?? '—' }}" readonly>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Contact Person</label>
                    <input type="text" class="form-control" value="{{ $vendor->supplierCtcPerson ?? '—' }}" readonly>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Email Address</label>
                    <input type="text" class="form-control" value="{{ $vendor->supplierEmailAdd ?? '—' }}" readonly>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Expired Date</label>
                    <input type="text" class="form-control"
                           value="{{ $vendor->supplierExpiredDate ? \Illuminate\Support\Carbon::parse($vendor->supplierExpiredDate)->format('d M Y, h:i A') : '—' }}"
                           readonly>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Contact Status</label>
                    <input type="text" class="form-control" value="{{ $vendor->supplierCtcStatus ?? '—' }}" readonly>
                </div>
            </div>
        </div>
    </div>
@endif

@endsection
