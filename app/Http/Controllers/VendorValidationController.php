<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Services\APIMiddleware;
use Illuminate\Support\Facades\Schema;

class VendorValidationController extends Controller
{
    public function __construct(
        private readonly APIMiddleware $apiMiddleware
    ) {}

    /**
     * Check vendor status from the KTM Vendor Master Database and create
     * a Module 1 notification when the vendor opens NotificationUI.
     *
     * @return array{success: bool, status: ?string, error: ?string, notification: ?Notification}
     */
    public function validateAndNotify(int $supplierID): array
    {
        $result = $this->apiMiddleware->checkVendorStatus($supplierID);

        if (! $result['success']) {
            return [
                'success' => false,
                'status' => null,
                'error' => $result['error'] ?? 'Unable to verify vendor status with the KTM Vendor Master database.',
                'notification' => null,
            ];
        }

        $content = $this->contentForStatus($result['status']);

        if ($content === null || ! Schema::hasTable('notification')) {
            return [
                'success' => true,
                'status' => $result['status'],
                'error' => null,
                'notification' => null,
            ];
        }

        $notification = $this->createStatusNotification($supplierID, $content);

        return [
            'success' => true,
            'status' => $result['status'],
            'error' => null,
            'notification' => $notification,
        ];
    }

    private function contentForStatus(?string $status): ?string
    {
        if (APIMiddleware::isActive($status)) {
            return 'Your vendor account is active and verified. You may continue using the KTMB eDOIS system.';
        }

        if (APIMiddleware::isVerified($status)) {
            return 'Your vendor profile has been verified successfully.';
        }

        if (APIMiddleware::isInactive($status)) {
            return 'Your vendor account has been marked as inactive. Please contact KTMB Officer for assistance.';
        }

        return null;
    }

    private function createStatusNotification(int $supplierID, string $content): Notification
    {
        $existing = Notification::query()
            ->where('supplierID', $supplierID)
            ->where('type', 'Vendor Status')
            ->where('content', $content)
            ->where('status', 'Unread')
            ->first();

        if ($existing) {
            return $existing;
        }

        return Notification::create([
            'supplierID' => $supplierID,
            'userID' => null,
            'type' => 'Vendor Status',
            'content' => $content,
            'status' => 'Unread',
            'createdAt' => now(),
        ]);
    }
}
