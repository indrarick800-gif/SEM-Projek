@extends('layouts.module4_layout', [
    'title' => 'Module 4 - Notifications',
    'pageTitle' => 'Module 4 Notifications'
])

@section('content')
<div class="card m4-card">
    <div class="card-header bg-white"><strong>Email and System Alerts</strong></div>
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
            <thead><tr><th>Date</th><th>Type</th><th>Recipient</th><th>Content</th><th>Status</th><th>Email</th></tr></thead>
            <tbody>
                @forelse($notifications as $notification)
                    <tr>
                        <td>{{ $notification->createdAt }}</td>
                        <td>{{ $notification->type }}</td>
                        <td>{{ $notification->supplierName ?? $notification->companyName ?? $notification->userName ?? 'N/A' }}</td>
                        <td>{{ $notification->content }}</td>
                        <td><span class="badge bg-info">{{ $notification->status }}</span></td>
                        <td>{{ $notification->emailStatus ?? 'N/A' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted">No notification found.</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $notifications->links() }}
    </div>
</div>
@endsection
