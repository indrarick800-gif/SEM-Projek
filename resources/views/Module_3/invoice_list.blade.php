@extends('layouts.vendor_delivery_order_layout', [
    'title' => 'Invoice Management',
    'pageTitle' => 'Invoice Management'
])

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="m2-page-title">Invoice Management</h1>
        <p class="m2-subtitle">Manage invoices, track claim status, and view payment history.</p>
    </div>

    <div>
        <a href="{{ route('module3.invoice.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i> Create Invoice
        </a>
        <a href="{{ route('module3.invoice.export') }}" class="btn btn-success">
            <i class="bi bi-file-earmark-spreadsheet me-1"></i> Export CSV
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($errors->has('access'))
    <div class="alert alert-warning alert-dismissible fade show">
        {{ $errors->first('access') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-2 col-6">
        <div class="card m2-stat-card m2-bg-gradient-primary shadow">
            <div class="card-body">
                <h6>Total</h6>
                <h2>{{ $stats['total'] }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-2 col-6">
        <div class="card m2-stat-card m2-bg-gradient-secondary shadow" style="background: linear-gradient(45deg, #6c757d, #4a4f55);">
            <div class="card-body">
                <h6>Draft</h6>
                <h2>{{ $stats['draft'] }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-2 col-6">
        <div class="card m2-stat-card m2-bg-gradient-info shadow">
            <div class="card-body">
                <h6>Submitted</h6>
                <h2>{{ $stats['submitted'] }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-2 col-6">
        <div class="card m2-stat-card m2-bg-gradient-warning shadow">
            <div class="card-body">
                <h6>Under Review</h6>
                <h2>{{ $stats['underReview'] }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-2 col-6">
        <div class="card m2-stat-card m2-bg-gradient-success shadow">
            <div class="card-body">
                <h6>Approved</h6>
                <h2>{{ $stats['approved'] }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-2 col-6">
        <div class="card m2-stat-card m2-bg-gradient-danger shadow">
            <div class="card-body">
                <h6>Rejected</h6>
                <h2>{{ $stats['rejected'] }}</h2>
            </div>
        </div>
    </div>
</div>

<!-- Filter Section -->
<div class="card shadow border-0 mb-4">
    <div class="card-body">
        <form action="{{ route('module3.invoice.index') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label for="search" class="form-label fw-bold">Search</label>
                <input type="text"
                       id="search"
                       name="search"
                       class="form-control"
                       value="{{ request('search') }}"
                       placeholder="Search by invoice #, supplier...">
            </div>
            <div class="col-md-2">
                <label for="status" class="form-label fw-bold">Status</label>
                <select id="status" name="status" class="form-select">
                    <option value="">All Status</option>
                    <option value="Draft" {{ request('status') == 'Draft' ? 'selected' : '' }}>Draft</option>
                    <option value="Submitted" {{ request('status') == 'Submitted' ? 'selected' : '' }}>Submitted</option>
                    <option value="Finance Review" {{ request('status') == 'Finance Review' ? 'selected' : '' }}>Finance Review</option>
                    <option value="Approved" {{ request('status') == 'Approved' ? 'selected' : '' }}>Approved</option>
                    <option value="Paid" {{ request('status') == 'Paid' ? 'selected' : '' }}>Paid</option>
                    <option value="Rejected" {{ request('status') == 'Rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>
            <div class="col-md-2">
                <label for="date_from" class="form-label fw-bold">Date From</label>
                <input type="date" id="date_from" name="date_from" class="form-control" value="{{ request('date_from') }}">
            </div>
            <div class="col-md-2">
                <label for="date_to" class="form-label fw-bold">Date To</label>
                <input type="date" id="date_to" name="date_to" class="form-control" value="{{ request('date_to') }}">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-50">Filter</button>
                <a href="{{ route('module3.invoice.index') }}" class="btn btn-secondary w-50">Reset</a>
            </div>
        </form>
    </div>
</div>

<!-- Invoice Table -->
<div class="card shadow border-0">
    <div class="card-header bg-white py-3">
        <h6 class="m-0 fw-bold text-primary">Invoice List</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Invoice #</th>
                        <th>Supplier</th>
                        <th>DO #</th>
                        <th>Issue Date</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($invoices as $invoice)
                        <tr>
                            <td class="fw-bold">{{ $invoice->getFormattedInvoiceNumber() }}</td>
                            <td>{{ optional($invoice->supplier)->supplierName ?? 'N/A' }}</td>
                            <td>{{ optional($invoice->deliveryOrder)->DONumber ?? 'N/A' }}</td>
                            <td>{{ $invoice->issueDate ? $invoice->issueDate->format('d/m/Y') : 'N/A' }}</td>
                            <td><strong>RM {{ number_format($invoice->total, 2) }}</strong></td>
                            <td>
                                <span class="badge {{ $invoice->getStatusBadgeClass() }}">
                                    {{ $invoice->getStatusLabel() }}
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('module3.invoice.show', $invoice->invoiceID) }}"
                                   class="btn btn-sm btn-info" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>
                                @if($invoice->isEditable())
                                <a href="{{ route('module3.invoice.edit', $invoice->invoiceID) }}"
                                   class="btn btn-sm btn-warning" title="Continue Draft">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                @endif
                                <a href="{{ route('module3.invoice.preview', $invoice->invoiceID) }}"
                                   class="btn btn-sm btn-success" title="Preview PDF" target="_blank">
                                    <i class="bi bi-file-pdf"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                No invoices found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white">
        {{ $invoices->links() }}
    </div>
</div>

@endsection
