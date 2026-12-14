@extends('layouts.vendor_delivery_order_layout', ['title' => 'Notifications'])

@section('content')

<h1 class="m2-page-title">Notifications</h1>
<p class="m2-subtitle">View notifications related to your vendor account.</p>

@if($errors->has('notification'))
    <div class="alert alert-danger" role="alert">{{ $errors->first('notification') }}</div>
@endif

@if($validationError ?? false)
    <div class="alert alert-danger" role="alert">{{ $validationError }}</div>
@endif

@if($selectedNotification ?? false)
    <div class="mb-3">
        <a href="{{ route('vendor.notifications') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back to Notification List
        </a>
    </div>

    <div class="card shadow border-0">
        <div class="card-header bg-white py-3">
            <h6 class="m-0 fw-bold text-primary">Notification Details</h6>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label fw-bold text-muted">Notification ID</label>
                    <p class="mb-0">{{ $selectedNotification->notificationID }}</p>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold text-muted">Type</label>
                    <p class="mb-0">{{ $selectedNotification->type ?? '—' }}</p>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold text-muted">Status</label>
                    <p class="mb-0">
                        <span class="badge {{ strcasecmp($selectedNotification->status ?? '', 'Unread') === 0 ? 'bg-warning text-dark' : 'bg-success' }}">
                            {{ $selectedNotification->status ?? '—' }}
                        </span>
                    </p>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold text-muted">Created At</label>
                <p class="mb-0">
                    {{ $selectedNotification->createdAt
                        ? $selectedNotification->createdAt->format('d M Y, h:i A')
                        : '—' }}
                </p>
            </div>
            <div>
                <label class="form-label fw-bold text-muted">Full Content</label>
                <div class="p-3 bg-light rounded border">{{ $selectedNotification->content ?? '—' }}</div>
            </div>
        </div>
    </div>
@else
    @if($noNotifications ?? false)
        <div class="alert alert-info" role="alert">No notification available.</div>
    @else
        <div class="card shadow border-0">
            <div class="card-header bg-white py-3">
                <h6 class="m-0 fw-bold text-primary">Notification List</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Notification ID</th>
                                <th>Type</th>
                                <th>Content Summary</th>
                                <th>Status</th>
                                <th>Created At</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($notifications as $notification)
                                <tr>
                                    <td>{{ $notification->notificationID }}</td>
                                    <td>{{ $notification->type ?? '—' }}</td>
                                    <td>{{ $notification->contentSummary }}</td>
                                    <td>
                                        <span class="badge {{ strcasecmp($notification->status ?? '', 'Unread') === 0 ? 'bg-warning text-dark' : 'bg-success' }}">
                                            {{ $notification->status ?? '—' }}
                                        </span>
                                    </td>
                                    <td>
                                        {{ $notification->createdAt
                                            ? $notification->createdAt->format('d M Y, h:i A')
                                            : '—' }}
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('vendor.notifications.show', $notification->notificationID) }}"
                                           class="btn btn-sm btn-primary">
                                            View
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif
@endif

@endsection
