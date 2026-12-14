@extends('layouts.vendor_delivery_order_layout', [
    'title' => 'Continue Delivery Order Draft',
    'pageTitle' => 'Continue Delivery Order Draft'
])

@section('content')

<h1 class="m2-page-title">Continue Delivery Order Draft</h1>

<p class="m2-subtitle">
    Complete the saved Delivery Order information, save it again as a draft,
    or submit it for review.
</p>

<div class="card shadow border-0">

    <div class="card-header bg-white py-3">
        <h6 class="m-0 fw-bold text-primary">
            Edit Delivery Order Draft
        </h6>
    </div>

    <div class="card-body">

        {{-- Display validation errors --}}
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

        {{-- Display success message --}}
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form
            action="{{ route(
                'module2.do-delivering.do.update',
                $deliveryOrder->DOID
            ) }}"
            method="POST"
            enctype="multipart/form-data"
        >

            @csrf
            @method('PUT')

            <div class="row">

                {{-- DO Number --}}
                <div class="col-md-6 mb-3">

                    <label for="DONumber" class="form-label fw-bold">
                        DO Number
                    </label>

                    <input
                        type="text"
                        id="DONumber"
                        name="DONumber"
                        class="form-control @error('DONumber') is-invalid @enderror"
                        value="{{ old('DONumber', $deliveryOrder->DONumber) }}"
                        placeholder="Example: DO-1001"
                        maxlength="10"
                    >

                    @error('DONumber')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                {{-- PO Number --}}
                <div class="col-md-6 mb-3">

                    <label for="PONumber" class="form-label fw-bold">
                        PO Number
                    </label>

                    <input
                        type="text"
                        id="PONumber"
                        name="PONumber"
                        class="form-control @error('PONumber') is-invalid @enderror"
                        value="{{ old('PONumber', $deliveryOrder->PONumber) }}"
                        placeholder="Example: PO-1001"
                        maxlength="80"
                    >

                    <small class="text-muted">
                        The PO Number must exist in the purchaseorder table
                        and belong to your supplier account.
                    </small>

                    @error('PONumber')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                {{-- Supplier --}}
                <div class="col-md-12 mb-3">

                    <label class="form-label fw-bold">
                        Supplier
                    </label>

                    <input
                        type="text"
                        class="form-control"
                        value="{{ $supplier->supplierName }}
                            | Vendor No: {{ $supplier->vendorNumber }}
                            | Status: {{ $supplier->status }}"
                        readonly
                    >

                    <small class="text-muted">
                        The supplier is automatically linked to the currently
                        logged-in vendor account.
                    </small>

                </div>

                {{-- Project Reference --}}
                <div class="col-md-12 mb-3">

                    <label for="projectReference" class="form-label fw-bold">
                        Project Reference
                    </label>

                    <input
                        type="text"
                        id="projectReference"
                        name="projectReference"
                        class="form-control @error('projectReference') is-invalid @enderror"
                        value="{{ old(
                            'projectReference',
                            $deliveryOrder->projectReference
                        ) }}"
                        placeholder="Example: PRJ-2026-001"
                        maxlength="50"
                    >

                    @error('projectReference')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                {{-- Existing DO Document --}}
                <div class="col-md-6 mb-3">

                    <label class="form-label fw-bold">
                        DO Document
                    </label>

                    @if (!empty($deliveryOrder->DOLink))
                        <div class="alert alert-light border mb-2">

                            <span class="d-block mb-1">
                                Current DO document:
                            </span>

                            <a
                                href="{{ route('module2.do-delivering.document', $deliveryOrder->DOID) }}"
                                target="_blank"
                                rel="noopener"
                                class="btn btn-sm btn-outline-primary"
                            >
                                View Current DO Document
                            </a>

                        </div>
                    @else
                        <div class="alert alert-warning py-2">
                            No DO document has been uploaded.
                        </div>
                    @endif

                    <input
                        type="file"
                        id="DO_file"
                        name="DO_file"
                        class="form-control @error('DO_file') is-invalid @enderror"
                        accept=".pdf,.jpg,.jpeg,.png"
                    >

                    <small class="text-muted">
                        Leave this empty to keep the existing document.
                        Upload a new file only when you want to replace it.
                        Accepted: PDF, JPG, JPEG, PNG. Maximum: 4MB.
                    </small>

                    @error('DO_file')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                {{-- Existing Proof of Delivery --}}
                <div class="col-md-6 mb-3">

                    <label class="form-label fw-bold">
                        Proof of Delivery
                    </label>

                    @if (!empty($deliveryOrder->proofLink))
                        <div class="alert alert-light border mb-2">

                            <span class="d-block mb-1">
                                Current proof of delivery:
                            </span>

                            <a
                                href="{{ route('module2.do-delivering.proof', $deliveryOrder->DOID) }}"
                                target="_blank"
                                rel="noopener"
                                class="btn btn-sm btn-outline-primary"
                            >
                                View Current Proof
                            </a>

                        </div>
                    @else
                        <div class="alert alert-warning py-2">
                            No proof of delivery has been uploaded.
                        </div>
                    @endif

                    <input
                        type="file"
                        id="Proof_file"
                        name="Proof_file"
                        class="form-control @error('Proof_file') is-invalid @enderror"
                        accept=".pdf,.jpg,.jpeg,.png"
                    >

                    <small class="text-muted">
                        Leave this empty to keep the existing document.
                        Upload a new file only when you want to replace it.
                        Accepted: PDF, JPG, JPEG, PNG. Maximum: 4MB.
                    </small>

                    @error('Proof_file')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

            </div>

            <div class="alert alert-info mt-3">

                <strong>Save as Draft:</strong>
                The Delivery Order remains editable.

                <br>

                <strong>Submit DO:</strong>
                The status changes to Submitted and the Delivery Order
                can no longer be edited as a draft.

            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">

                <a
                    href="{{ route('module2.do-delivering.index') }}"
                    class="btn btn-secondary"
                >
                    Cancel
                </a>

                <button
                    type="submit"
                    name="action"
                    value="draft"
                    class="btn btn-outline-primary"
                >
                    Save as Draft
                </button>

                <button
                    type="submit"
                    name="action"
                    value="submit"
                    class="btn btn-primary"
                >
                    Submit DO
                </button>

            </div>

        </form>

    </div>
</div>

@endsection