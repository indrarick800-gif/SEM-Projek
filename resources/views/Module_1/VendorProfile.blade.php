@extends('layouts.vendor_delivery_order_layout', ['title' => 'Vendor Profile'])

@section('content')

<h1 class="m2-page-title">Vendor Profile</h1>
<p class="m2-subtitle">View your registered vendor information (read-only).</p>

@if($notFound ?? false)
    <div class="alert alert-danger" role="alert">Vendor record not found.</div>
@else
    @if($isInactive ?? false)
        <div class="alert alert-warning" role="alert">Access restricted. Vendor is inactive.</div>
    @elseif($isVerified ?? false)
        <div class="alert alert-success" role="alert">Vendor status: Verified.</div>
    @elseif($isActive ?? false)
        <div class="alert alert-success" role="alert">Vendor status: Active.</div>
    @endif

    <div class="card shadow border-0">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 fw-bold text-primary">Vendor Profile Details</h6>
            <span class="badge bg-secondary">Read Only</span>
        </div>

        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Supplier ID</label>
                    <input type="text" class="form-control" value="{{ $supplier->supplierID }}" readonly>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Company Registration No.</label>
                    <input type="text" class="form-control" value="{{ $supplier->supplierCompRegNo ?? '—' }}" readonly>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Company Name</label>
                    <input type="text" class="form-control" value="{{ $supplier->supplierCompName ?? '—' }}" readonly>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Contact Number</label>
                    <input type="text" class="form-control" value="{{ $supplier->supplierCtcNo ?? '—' }}" readonly>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Contact Person</label>
                    <input type="text" class="form-control" value="{{ $supplier->supplierCtcPerson ?? '—' }}" readonly>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Email Address</label>
                    <input type="text" class="form-control" value="{{ $supplier->supplierEmailAdd ?? '—' }}" readonly>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Expired Date</label>
                    <input type="text" class="form-control"
                           value="{{ $supplier->supplierExpiredDate ? \Illuminate\Support\Carbon::parse($supplier->supplierExpiredDate)->format('d M Y, h:i A') : '—' }}"
                           readonly>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Contact Status</label>
                    <input type="text" class="form-control" value="{{ $supplier->supplierCtcStatus ?? '—' }}" readonly>
                </div>
            </div>
        </div>
    </div>
@endif

@endsection
