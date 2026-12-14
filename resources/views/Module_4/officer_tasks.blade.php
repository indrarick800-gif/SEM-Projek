@extends('layouts.module4_layout', [
    'title' => 'Module 4 - Officer Tasks',
    'pageTitle' => 'Officer Review Tasks'
])

@section('content')
<div class="card m4-card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-9">
                <label class="form-label">Search Assigned Task</label>
                <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="DO number, PO number, supplier">
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button class="btn btn-primary w-100" type="submit"><i class="bi bi-search me-1"></i>Search</button>
            </div>
        </form>
    </div>
</div>

<div class="card m4-card">
    <div class="card-header bg-white"><strong>Assigned Delivery Orders</strong></div>
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>DO No.</th>
                    <th>PO No.</th>
                    <th>Supplier</th>
                    <th>Status</th>
                    <th>Created Date</th>
                    <th>Invoices</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tasks as $do)
                    <tr>
                        <td><strong>{{ $do->DONumber }}</strong></td>
                        <td>{{ $do->PONumber }}</td>
                        <td>{{ optional($do->supplier)->supplierName ?? optional($do->supplier)->companyName ?? 'N/A' }}</td>
                        <td><span class="badge bg-secondary">{{ $do->status }}</span></td>
                        <td>{{ $do->createdDate }}</td>
                        <td>{{ $do->invoices->count() }}</td>
                        <td><a href="{{ route('module4.do.review', $do->DOID) }}" class="btn btn-sm btn-primary">Open Review</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted">No assigned task found.</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $tasks->withQueryString()->links() }}
    </div>
</div>
@endsection
