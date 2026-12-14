@extends('layouts.module4_layout', [
    'title' => 'KTM eDOIS - Invoice Review',
    'pageTitle' => 'Finance Invoice Review'
])

@section('content')
<div class="row">
    <div class="col-lg-7">
        <div class="card m4-card mb-4">
            <div class="card-header bg-white"><strong>Invoice Details</strong></div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr><th width="35%">Invoice Number</th><td>{{ $invoice->getFormattedInvoiceNumber() }}</td></tr>
                    <tr><th>Status</th><td><span class="badge bg-secondary">{{ $invoice->status }}</span></td></tr>
                    <tr><th>Supplier</th><td>{{ optional($invoice->supplier)->supplierName ?? optional($invoice->supplier)->companyName ?? 'N/A' }}</td></tr>
                    <tr><th>Delivery Order</th><td>{{ optional($invoice->deliveryOrder)->DONumber ?? 'N/A' }}</td></tr>
                    <tr><th>PO Number</th><td>{{ optional($invoice->deliveryOrder)->PONumber ?? 'N/A' }}</td></tr>
                    <tr><th>Issue Date</th><td>{{ optional($invoice->issueDate)->format('d/m/Y') ?? $invoice->issueDate }}</td></tr>
                    <tr><th>Description</th><td>{{ $invoice->description ?? '-' }}</td></tr>
                    <tr><th>Reason</th><td>{{ $invoice->reason ?? '-' }}</td></tr>
                </table>
                @php
                    $deliveryOrderProof = optional($invoice->deliveryOrder)->proofLink;
                    $invoiceProofFallback = $invoice->proofofDelivery;
                    $hasProofOfDelivery = !empty($deliveryOrderProof) || !empty($invoiceProofFallback);
                @endphp

                @if($hasProofOfDelivery)
                    <a class="btn btn-outline-success" href="{{ route('module4.finance.invoice.proof', $invoice->invoiceID) }}" target="_blank">
                        View Delivery Order Proof
                    </a>
                    <div class="small text-muted mt-2">
                        Proof of Delivery is retrieved from the related Delivery Order record.
                    </div>
                @else
                    <div class="alert alert-warning mb-0">
                        No Proof of Delivery is available for the related Delivery Order.
                    </div>
                @endif
            </div>
        </div>

        <div class="card m4-card">
            <div class="card-header bg-white"><strong>Calculation Details</strong></div>
            <div class="card-body">
                <table class="table">
                    <tr><th>Subtotal</th><td class="text-end">RM {{ number_format($invoice->subTotal, 2) }}</td></tr>
                    <tr><th>Tax</th><td class="text-end">RM {{ number_format($invoice->tax, 2) }}</td></tr>
                    <tr><th>Discount</th><td class="text-end">RM {{ number_format($invoice->discount, 2) }}</td></tr>
                    <tr><th>Penalty</th><td class="text-end">RM {{ number_format($invoice->penalties, 2) }}</td></tr>
                    <tr class="table-primary"><th>Total</th><td class="text-end"><strong>RM {{ number_format($invoice->total, 2) }}</strong></td></tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card m4-card">
            <div class="card-header bg-white"><strong>Finance Actions</strong></div>
            <div class="card-body">
                @if($invoice->status === 'Finance Review')
                    <form method="POST" action="{{ route('module4.finance.invoice.approve', $invoice->invoiceID) }}" class="mb-2">
                        @csrf
                        <button class="btn btn-success w-100" type="submit">Approve for Payment Processing</button>
                    </form>
                    <form method="POST" action="{{ route('module4.finance.invoice.reject', $invoice->invoiceID) }}" class="mb-3">
                        @csrf
                        <label class="form-label">Reject Reason</label>
                        <textarea name="reason" class="form-control mb-2" rows="3" required></textarea>
                        <button class="btn btn-danger w-100" type="submit">Reject Invoice</button>
                    </form>
                @elseif($invoice->status === 'Payment Processing')
                    <form method="POST" action="{{ route('module4.finance.invoice.paid', $invoice->invoiceID) }}">
                        @csrf
                        <button class="btn btn-primary w-100" type="submit">Mark as Paid</button>
                    </form>
                    <div class="small-muted mt-2">This invoice has already been approved and is waiting for payment completion.</div>
                @elseif($invoice->status === 'Paid')
                    <div class="alert alert-success mb-0">
                        This invoice has been marked as Paid. No further finance action is required.
                    </div>
                @elseif($invoice->status === 'Rejected')
                    <div class="alert alert-danger mb-0">
                        This invoice has been rejected. No further finance action is available.
                    </div>
                @else
                    <div class="alert alert-warning mb-0">
                        This invoice has not been forwarded to Finance yet.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
