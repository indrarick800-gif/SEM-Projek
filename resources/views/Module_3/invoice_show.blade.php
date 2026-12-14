@extends('layouts.vendor_delivery_order_layout', [
    'title' => 'Invoice Details - ' . $invoice->getFormattedInvoiceNumber(),
    'pageTitle' => 'Invoice Details'
])

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="m2-page-title">Invoice Details</h1>
        <p class="m2-subtitle">View invoice information and claim status.</p>
    </div>
    <div>
        <a href="{{ route('module3.invoice.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back
        </a>
        <a href="{{ route('module3.invoice.preview', $invoice->invoiceID) }}"
           class="btn btn-success" target="_blank">
            <i class="bi bi-file-pdf me-1"></i> Preview PDF
        </a>
        @if($invoice->isEditable())
        <a href="{{ route('module3.invoice.edit', $invoice->invoiceID) }}"
           class="btn btn-warning">
            <i class="bi bi-pencil-square me-1"></i> Continue Draft / Submit
        </a>
        @endif
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Status Alert -->
<div class="alert alert-{{ $invoice->status == 'Approved' ? 'success' : ($invoice->status == 'Rejected' ? 'danger' : 'info') }}">
    <strong>Status:</strong>
    <span class="badge {{ $invoice->getStatusBadgeClass() }}" style="font-size: 14px; padding: 8px 15px;">
        {{ $invoice->getStatusLabel() }}
    </span>
    @if($invoice->reason)
        <br><strong>Reason:</strong> {{ $invoice->reason }}
    @endif
</div>

<div class="row">
    <!-- Invoice Information -->
    <div class="col-md-6">
        <div class="card shadow border-0 mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="m-0 fw-bold text-primary">Invoice Information</h6>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="40%">Invoice Number</th>
                        <td><strong>{{ $invoice->getFormattedInvoiceNumber() }}</strong></td>
                    </tr>
                    <tr>
                        <th>Issue Date</th>
                        <td>{{ $invoice->issueDate ? $invoice->issueDate->format('d/m/Y') : 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Created At</th>
                        <td>{{ $invoice->createdAt ? date('d/m/Y', strtotime($invoice->createdAt)) : 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Created By</th>
                        <td>{{ optional($invoice->user)->name ?? 'System' }}</td>
                    </tr>
                    <tr>
                        <th>Delivery Order</th>
                        <td>{{ optional($invoice->deliveryOrder)->DONumber ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Purchase Order</th>
                        <td>{{ optional($invoice->deliveryOrder)->PONumber ?? 'N/A' }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <!-- Supplier Information -->
    <div class="col-md-6">
        <div class="card shadow border-0 mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="m-0 fw-bold text-primary">Supplier Information</h6>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="40%">Supplier Name</th>
                        <td>{{ optional($invoice->supplier)->supplierName ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Company Name</th>
                        <td>{{ optional($invoice->supplier)->companyName ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Vendor Number</th>
                        <td>{{ optional($invoice->supplier)->vendorNumber ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>{{ optional($invoice->supplier)->email ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Phone</th>
                        <td>{{ optional($invoice->supplier)->phoneNum ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Billing Address</th>
                        <td>{{ optional($invoice->supplier)->billingAddress ?? 'N/A' }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Financial Details -->
<div class="row">
    <div class="col-12">
        <div class="card shadow border-0 mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="m-0 fw-bold text-primary">Financial Details</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <div class="m3-info-box">
                            <div class="label">Sub Total</div>
                            <div class="value">RM {{ number_format($invoice->subTotal, 2) }}</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="m3-info-box">
                            <div class="label">Tax (6%)</div>
                            <div class="value">RM {{ number_format($invoice->tax, 2) }}</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="m3-info-box">
                            <div class="label">Deductions</div>
                            <div class="value">
                                RM {{ number_format(($invoice->discount ?? 0) + ($invoice->penalties ?? 0), 2) }}
                                @if(($invoice->discount ?? 0) > 0)
                                <br><small>Discount: RM {{ number_format($invoice->discount, 2) }}</small>
                                @endif
                                @if(($invoice->penalties ?? 0) > 0)
                                <br><small>Penalty (1%): RM {{ number_format($invoice->penalties, 2) }}</small>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="m3-info-box" style="border-left-color: #22c55e;">
                            <div class="label">Total Amount</div>
                            <div class="value" style="font-size: 24px; color: #22c55e;">
                                RM {{ number_format($invoice->total, 2) }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Description -->
@if($invoice->description)
<div class="row">
    <div class="col-12">
        <div class="card shadow border-0 mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="m-0 fw-bold text-primary">Description</h6>
            </div>
            <div class="card-body">
                {{ $invoice->description }}
            </div>
        </div>
    </div>
</div>
@endif

<!-- Proof of Delivery -->
@if($invoice->proofofDelivery)
<div class="row">
    <div class="col-12">
        <div class="card shadow border-0">
            <div class="card-header bg-white py-3">
                <h6 class="m-0 fw-bold text-primary">Proof of Delivery</h6>
            </div>
            <div class="card-body">
                <div class="alert alert-success mb-0">
                    <i class="bi bi-check-circle me-1"></i> Proof of Delivery has been uploaded.
                    The file will be reviewed by KTMB officer/admin.
                </div>
            </div>
        </div>
    </div>
</div>
@endif

@endsection
