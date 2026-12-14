@extends('layouts.module4_layout', [
    'title' => 'Module 4 - Finance Invoices',
    'pageTitle' => 'Finance Invoice Review'
])

@section('content')
<div class="row mb-4">
    <div class="col-md-3"><div class="card m4-card"><div class="card-body"><h6>Finance Review</h6><h3>{{ $stats['financeReview'] }}</h3></div></div></div>
    <div class="col-md-3"><div class="card m4-card"><div class="card-body"><h6>Payment Processing</h6><h3>{{ $stats['paymentProcessing'] }}</h3></div></div></div>
    <div class="col-md-3"><div class="card m4-card"><div class="card-body"><h6>Paid</h6><h3>{{ $stats['paid'] }}</h3></div></div></div>
    <div class="col-md-3"><div class="card m4-card"><div class="card-body"><h6>Rejected</h6><h3>{{ $stats['rejected'] }}</h3></div></div></div>
</div>

<div class="card m4-card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-5"><label class="form-label">Search</label><input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="Invoice, DO, supplier"></div>
            <div class="col-md-4">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">All Status</option>
                    @foreach(['Finance Review','Payment Processing','Paid','Rejected'] as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end"><button class="btn btn-primary w-100" type="submit">Filter</button></div>
        </form>
    </div>
</div>

<div class="card m4-card">
    <div class="card-header bg-white"><strong>Invoices Forwarded to Finance</strong></div>
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
            <thead><tr><th>Invoice No.</th><th>DO No.</th><th>Supplier</th><th>Status</th><th>Total</th><th>Issue Date</th><th>Action</th></tr></thead>
            <tbody>
                @forelse($invoices as $invoice)
                    <tr>
                        <td><strong>{{ $invoice->getFormattedInvoiceNumber() }}</strong></td>
                        <td>{{ optional($invoice->deliveryOrder)->DONumber ?? 'N/A' }}</td>
                        <td>{{ optional($invoice->supplier)->supplierName ?? optional($invoice->supplier)->companyName ?? 'N/A' }}</td>
                        <td><span class="badge bg-secondary">{{ $invoice->status }}</span></td>
                        <td>RM {{ number_format($invoice->total, 2) }}</td>
                        <td>{{ optional($invoice->issueDate)->format('d/m/Y') ?? $invoice->issueDate }}</td>
                        <td><a href="{{ route('module4.finance.invoice.show', $invoice->invoiceID) }}" class="btn btn-sm btn-primary">Review</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted">No finance invoices found.</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $invoices->withQueryString()->links() }}
    </div>
</div>
@endsection
