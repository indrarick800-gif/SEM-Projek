@extends('layouts.module4_layout', [
    'title' => 'Module 4 - Audit Log',
    'pageTitle' => 'System Audit Log'
])

@section('content')
<div class="card m4-card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-7">
                <label class="form-label">Filter by Action</label>
                <input type="text" name="action" class="form-control" value="{{ request('action') }}" placeholder="APPROVE, REJECT, ASSIGN">
            </div>
            <div class="col-md-2 d-flex align-items-end"><button class="btn btn-primary w-100" type="submit">Filter</button></div>
            <div class="col-md-3 d-flex align-items-end"><a href="{{ route('module4.audit-log.download') }}" class="btn btn-success w-100">Download CSV</a></div>
        </form>
    </div>
</div>

<div class="card m4-card">
    <div class="card-header bg-white"><strong>Audit Records</strong></div>
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
            <thead><tr><th>Timestamp</th><th>Username</th><th>Module</th><th>Action</th><th>Description</th><th>Affected Record</th><th>Status</th></tr></thead>
            <tbody>
                @forelse($logs as $log)
                    <tr>
                        <td>{{ $log->timeStamp }}</td>
                        <td>{{ $log->username ?? $log->customerUsername ?? $log->userName ?? '-' }}</td>
                        <td>{{ $log->module ?? 'Module 4' }}</td>
                        <td>{{ $log->action }}</td>
                        <td>{{ $log->description ?? $log->action }}</td>
                        <td>{{ $log->affectedRecord }}</td>
                        <td><span class="badge bg-success">{{ $log->status ?? 'Success' }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted">No audit log found.</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $logs->withQueryString()->links() }}
    </div>
</div>
@endsection
