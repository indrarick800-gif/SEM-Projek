@extends('layouts.vendor_delivery_order_layout', [
    'title' => 'Submit Delivery Order',
    'pageTitle' => 'Submit Delivery Order'
])

@section('content')

<h1 class="m2-page-title">Submit Delivery Order</h1>
<p class="m2-subtitle">Upload delivery order document and proof of delivery.</p>

<div class="card shadow border-0">
    <div class="card-header bg-white py-3">
        <h6 class="m-0 fw-bold text-primary">Delivery Order Form</h6>
    </div>

    <div class="card-body">

        {{-- Show validation errors --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Please fix the following errors:</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('module2.do-delivering.do.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row">

                {{-- DO Number --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">DO Number</label>
                    <input type="text"
                           name="DONumber"
                           class="form-control @error('DONumber') is-invalid @enderror"
                           value="{{ old('DONumber') }}"
                           placeholder="Example: DO-1001"
                           maxlength="10"
                           required>

                    @error('DONumber')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- PO Number --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">PO Number</label>
                    <input type="text"
                           name="PONumber"
                           class="form-control @error('PONumber') is-invalid @enderror"
                           value="{{ old('PONumber') }}"
                           placeholder="Example: PO-1001"
                           maxlength="80"
                           required>

                    <small class="text-muted">
                        The PO Number must already exist in the purchaseorder table.
                    </small>

                    @error('PONumber')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Supplier is taken from the authenticated vendor account --}}
                <div class="col-md-12 mb-3">
                    <label class="form-label fw-bold">Supplier</label>
                    <input type="text"
                           class="form-control"
                           value="{{ $supplier->supplierName }} | Vendor No: {{ $supplier->vendorNumber }} | Status: {{ $supplier->status }}"
                           readonly>
                    <small class="text-muted">
                        The supplier is automatically linked to the currently logged-in vendor account.
                    </small>
                </div>

                {{-- Project Reference --}}
                <div class="col-md-12 mb-3">
                    <label class="form-label fw-bold">Project Reference</label>
                    <input type="text"
                           name="projectReference"
                           class="form-control @error('projectReference') is-invalid @enderror"
                           value="{{ old('projectReference') }}"
                           placeholder="Example: PRJ-2026-001"
                           maxlength="50"
                           required>

                    @error('projectReference')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- DO Document --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">DO Document</label>
                    <input type="file"
                           name="DO_file"
                           class="form-control @error('DO_file') is-invalid @enderror"
                           accept=".pdf,.jpg,.jpeg,.png">

                    <small class="text-muted">Accepted: PDF, JPG, JPEG, PNG. Max: 4MB</small>

                    @error('DO_file')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Proof of Delivery --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Proof of Delivery</label>
                    <input type="file"
                           name="Proof_file"
                           class="form-control @error('Proof_file') is-invalid @enderror"
                           accept=".pdf,.jpg,.jpeg,.png">

                    <small class="text-muted">Accepted: PDF, JPG, JPEG, PNG. Max: 4MB</small>

                    @error('Proof_file')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <div class="alert alert-info mt-3">
                After submission, the Delivery Order status will become
                <strong>Submitted</strong>.
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
    <a href="{{ route('module2.do-delivering.index') }}" class="btn btn-secondary">
        Cancel
    </a>

    <button type="submit"
            name="action"
            value="draft"
            class="btn btn-outline-primary">
        Save as Draft
    </button>

    <button type="submit"
            name="action"
            value="submit"
            class="btn btn-primary">
        Submit DO
    </button>
</div>

        </form>
    </div>
</div>

@endsection