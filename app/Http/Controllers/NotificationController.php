<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function __construct(
        private readonly VendorValidationController $vendorValidationController
    ) {}

    public function index()
    {
        if (! Auth::guard('vendor')->check()) {
            return redirect()->route('login');
        }

        $supplierID = (int) Auth::guard('vendor')->id();

        $validation = $this->vendorValidationController->validateAndNotify($supplierID);

        $notifications = Notification::where('supplierID', $supplierID)
            ->orderByDesc('createdAt')
            ->get();

        return view('Module_1.Notification', [
            'notifications' => $notifications,
            'noNotifications' => $notifications->isEmpty(),
            'validationError' => $validation['success']
                ? null
                : ($validation['error'] ?? 'Unable to verify vendor status with the KTM Vendor Master database.'),
        ]);
    }

    public function show(int $notificationID)
    {
        if (! Auth::guard('vendor')->check()) {
            return redirect()->route('login');
        }

        $supplierID = (int) Auth::guard('vendor')->id();

        $notification = Notification::where('supplierID', $supplierID)
            ->where('notificationID', $notificationID)
            ->first();

        if (! $notification) {
            return redirect()
                ->route('vendor.notifications')
                ->withErrors(['notification' => 'Notification not found.']);
        }

        if (strcasecmp((string) $notification->status, 'Unread') === 0) {
            $notification->status = 'Read';
            $notification->save();
        }

        return view('Module_1.Notification', [
            'notifications' => Notification::where('supplierID', $supplierID)
                ->orderByDesc('createdAt')
                ->get(),
            'noNotifications' => false,
            'selectedNotification' => $notification,
        ]);
    }
}
