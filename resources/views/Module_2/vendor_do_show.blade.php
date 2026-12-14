@extends('layouts.vendor_delivery_order_layout', [
    'title' => 'Delivery Order Details',
    'pageTitle' => 'Delivery Order Details'
])

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="m2-page-title">Delivery Order Details</h1>
        <p class="m2-subtitle">View delivery order information and uploaded documents.</p>
    </div>

    <a href="{{ route('module2.do-delivering.index') }}" class="btn btn-secondary">
        Back
    </a>
</div>

<div class="card shadow border-0">
    <div class="card-body">
        <div class="row">

            {{-- DO Number --}}
            <div class="col-md-6 mb-3">
                <strong>DO Number:</strong>
                <p>{{ $deliveryOrder->DONumber }}</p>
            </div>

            {{-- PO Number --}}
            <div class="col-md-6 mb-3">
                <strong>PO Number:</strong>
                <p>{{ $deliveryOrder->PONumber ?? 'N/A' }}</p>
            </div>

            {{-- Supplier Name --}}
            <div class="col-md-6 mb-3">
                <strong>Supplier Name:</strong>
                <p>{{ optional($deliveryOrder->supplier)->supplierName ?? 'N/A' }}</p>
            </div>

            {{-- Vendor Number --}}
            <div class="col-md-6 mb-3">
                <strong>Vendor Number:</strong>
                <p>{{ optional($deliveryOrder->supplier)->vendorNumber ?? 'N/A' }}</p>
            </div>

            {{-- Supplier Status --}}
            <div class="col-md-6 mb-3">
                <strong>Supplier Status:</strong>
                <p>{{ optional($deliveryOrder->supplier)->status ?? 'N/A' }}</p>
            </div>

            {{-- Project Reference --}}
            <div class="col-md-6 mb-3">
                <strong>Project Reference:</strong>
                <p>{{ $deliveryOrder->projectReference ?? 'N/A' }}</p>
            </div>

            {{-- Created Date --}}
            <div class="col-md-6 mb-3">
                <strong>Created Date:</strong>
                <p>{{ $deliveryOrder->createdDate ?? 'N/A' }}</p>
            </div>

            {{-- DO Status --}}
            <div class="col-md-6 mb-3">
                <strong>DO Status:</strong>
                <p>
                    @if($deliveryOrder->status === 'Approved')
                        <span class="badge bg-success">{{ $deliveryOrder->status }}</span>
                    @elseif($deliveryOrder->status === 'Rejected')
                        <span class="badge bg-danger">{{ $deliveryOrder->status }}</span>
                    @elseif($deliveryOrder->status === 'Under Review')
                        <span class="badge bg-info text-dark">{{ $deliveryOrder->status }}</span>
                    @else
                        <span class="badge bg-warning text-dark">{{ $deliveryOrder->status }}</span>
                    @endif
                </p>
            </div>

            {{-- DO Reason --}}
            <div class="col-md-12 mb-3">
                <strong>DO Reason:</strong>
                <p>{{ $deliveryOrder->reason ?? 'N/A' }}</p>
            </div>

            {{-- DO Document --}}
            <div class="col-md-6 mb-3">
                <strong>DO Document:</strong>
                <p>
                    @if($deliveryOrder->DOLink)
                        <a href="{{ route('module2.do-delivering.document', $deliveryOrder->DOID) }}"
                           target="_blank"
                           class="btn btn-sm btn-outline-primary">
                            View DO Document
                        </a>
                    @else
                        N/A
                    @endif
                </p>
            </div>

            {{-- Proof of Delivery --}}
            <div class="col-md-6 mb-3">
                <strong>Proof of Delivery:</strong>
                <p>
                    @if($deliveryOrder->proofLink)
                        <a href="{{ route('module2.do-delivering.proof', $deliveryOrder->DOID) }}"
                           target="_blank"
                           class="btn btn-sm btn-outline-primary">
                            View Proof
                        </a>
                    @else
                        N/A
                    @endif
                </p>
            </div>

        </div>
    </div>
</div>

@endsection