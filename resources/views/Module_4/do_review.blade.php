@extends('layouts.module4_layout', [
    'title' => 'Review & Approval - Review Delivery Order',
    'pageTitle' => 'Review Delivery Order'
])

@section('content')
@php
    $hasSubmittedInvoice = $deliveryOrder->invoices->contains(function ($invoice) {
        return $invoice->status === 'Submitted';
    });

    $canForwardToFinance = $deliveryOrder->status === 'Approved' && $hasSubmittedInvoice;
    $canReviewDO = in_array($deliveryOrder->status, ['Submitted', 'Under Review'], true);
@endphp

<div class="row">
    <div class="col-lg-7">
        <div class="card m4-card mb-4">
            <div class="card-header bg-white"><strong>Delivery Order Details</strong></div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr><th width="35%">DO Number</th><td>{{ $deliveryOrder->DONumber }}</td></tr>
                    <tr><th>PO Number</th><td>{{ $deliveryOrder->PONumber }}</td></tr>
                    <tr><th>Supplier</th><td>{{ optional($deliveryOrder->supplier)->supplierName ?? optional($deliveryOrder->supplier)->companyName ?? 'N/A' }}</td></tr>
                    <tr><th>Project Reference</th><td>{{ $deliveryOrder->projectReference }}</td></tr>
                    <tr><th>Status</th><td><span class="badge bg-secondary">{{ $deliveryOrder->status }}</span></td></tr>
                    <tr><th>Assigned Reviewer</th><td>{{ optional($deliveryOrder->customer)->name ?? 'Not Assigned' }}</td></tr>
                    <tr><th>Reason</th><td>{{ $deliveryOrder->reason ?? '-' }}</td></tr>
                    <tr><th>Created Date</th><td>{{ $deliveryOrder->createdDate }}</td></tr>
                </table>
                <div class="d-flex flex-wrap gap-2">
                    @if($deliveryOrder->DOLink)
                        <a class="btn btn-outline-primary" href="{{ route('module4.do.document', $deliveryOrder->DOID) }}" target="_blank">Open DO Document</a>
                    @endif
                    @if($deliveryOrder->proofLink)
                        <a class="btn btn-outline-success" href="{{ route('module4.do.proof', $deliveryOrder->DOID) }}" target="_blank">Open Proof of Delivery</a>
                    @endif
                </div>
            </div>
        </div>

        <div class="card m4-card">
            <div class="card-header bg-white"><strong>Linked Invoices</strong></div>
            <div class="card-body table-responsive">
                <table class="table table-hover align-middle">
                    <thead><tr><th>Invoice No.</th><th>Status</th><th>Total</th><th>Action</th></tr></thead>
                    <tbody>
                        @forelse($deliveryOrder->invoices as $invoice)
                            <tr>
                                <td>{{ $invoice->getFormattedInvoiceNumber() }}</td>
                                <td><span class="badge bg-info">{{ $invoice->status }}</span></td>
                                <td>RM {{ number_format($invoice->total, 2) }}</td>
                                <td>
                                    <a href="{{ route('module4.finance.invoice.show', $invoice->invoiceID) }}" class="btn btn-sm btn-outline-primary">View</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted">No invoice linked to this DO yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card m4-card mb-4">
            <div class="card-header bg-white"><strong>Review Actions</strong></div>
            <div class="card-body">
                @if($canReviewDO)
                    @if($deliveryOrder->status === 'Submitted')
                        <form method="POST" action="{{ route('module4.do.pending', $deliveryOrder->DOID) }}" class="mb-2">
                            @csrf
                            <button class="btn btn-warning w-100" type="submit">Mark as Under Review</button>
                        </form>
                    @endif

                    <form method="POST" action="{{ route('module4.do.approve', $deliveryOrder->DOID) }}" class="mb-2">
                        @csrf
                        <button class="btn btn-success w-100" type="submit">Approve Delivery Order</button>
                    </form>
                    <form method="POST" action="{{ route('module4.do.reject', $deliveryOrder->DOID) }}" class="mb-3">
                        @csrf
                        <label class="form-label">Reject Reason</label>
                        <textarea name="reason" class="form-control mb-2" rows="3" required></textarea>
                        <button class="btn btn-danger w-100" type="submit">Reject Delivery Order</button>
                    </form>
                @else
                    <div class="alert alert-info mb-3">
                        Review action is closed because this Delivery Order status is {{ $deliveryOrder->status }}.
                    </div>
                @endif
                <hr>
                @if($canForwardToFinance)
                    <form method="POST" action="{{ route('module4.do.forward-finance', $deliveryOrder->DOID) }}">
                        @csrf
                        <button class="btn btn-primary w-100" type="submit">
                            Forward Submitted Invoice to Finance
                        </button>
                        <div class="small-muted mt-2">
                            This action will forward the submitted invoice to the Finance Department for review.
                        </div>
                    </form>
                @else
                    <button class="btn btn-secondary w-100" type="button" disabled>
                        Forward Submitted Invoice to Finance
                    </button>

                    @if($deliveryOrder->status !== 'Approved')
                        <div class="small-muted mt-2">
                            This button will become active after the Delivery Order status is Approved.
                        </div>
                    @elseif(!$hasSubmittedInvoice)
                        <div class="small-muted mt-2">
                            This button will become active when this approved Delivery Order has a Submitted invoice.
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
