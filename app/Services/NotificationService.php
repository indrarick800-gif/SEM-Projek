<?php

namespace App\Services;

use App\Models\Supplier;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;

class NotificationService
{
    public function notifySupplier(
        Supplier $supplier,
        string $subject,
        string $message,
        string $type = 'Module 4',
        ?int $userID = null
    ): array {
        return $this->sendAndStore(
            supplierID: (int) $supplier->supplierID,
            userID: $userID,
            email: $supplier->email ?? null,
            phone: $supplier->phoneNum ?? null,
            subject: $subject,
            message: $message,
            type: $type
        );
    }

    public function notifyUser(
        User $user,
        ?Supplier $supplierContext,
        string $subject,
        string $message,
        string $type = 'Module 4'
    ): array {
        return $this->sendAndStore(
            supplierID: $supplierContext ? (int) $supplierContext->supplierID : $this->fallbackSupplierID(),
            userID: (int) $user->userID,
            email: $user->email ?? null,
            phone: $user->phoneNum ?? null,
            subject: $subject,
            message: $message,
            type: $type
        );
    }

    public function sendAndStore(
        int $supplierID,
        ?int $userID,
        ?string $email,
        ?string $phone,
        string $subject,
        string $message,
        string $type = 'Module 4'
    ): array {
        $emailResult = $this->sendEmail($email, $subject, $message);

        $this->storeNotification(
            supplierID: $supplierID,
            userID: $userID,
            type: $type,
            content: $message,
            email: $email,
            phone: $phone,
            emailStatus: $emailResult['status'],
            errorMessage: $emailResult['error'] ?? null
        );

        return [
            'status' => $emailResult['status'],
            'email' => $emailResult,
        ];
    }

    private function sendEmail(?string $email, string $subject, string $message): array
    {
        if (! filter_var((string) $email, FILTER_VALIDATE_EMAIL)) {
            return [
                'status' => 'Skipped',
                'error' => 'Email address is missing or invalid.',
            ];
        }

        if (! filter_var((string) env('EMAIL_NOTIFICATIONS_ENABLED', false), FILTER_VALIDATE_BOOLEAN)) {
            return [
                'status' => 'Pending',
                'error' => 'Email notification is disabled in .env. System alert was still saved.',
            ];
        }

        try {
            Mail::raw($message, function ($mail) use ($email, $subject) {
                $mail->to($email)->subject($subject);
            });

            return [
                'status' => 'Sent',
                'error' => null,
            ];
        } catch (\Throwable $exception) {
            Log::warning('Module 4 email notification failed', [
                'email' => $email,
                'error' => $exception->getMessage(),
            ]);

            return [
                'status' => 'Failed',
                'error' => 'Email failed: ' . $exception->getMessage(),
            ];
        }
    }

    private function storeNotification(
        int $supplierID,
        ?int $userID,
        string $type,
        string $content,
        ?string $email,
        ?string $phone,
        string $emailStatus,
        ?string $errorMessage
    ): void {
        if (! Schema::hasTable('notification')) {
            return;
        }

        $data = [
            'supplierID' => $supplierID,
            'userID' => $userID,
            'type' => $type,
            'content' => $content,
            'status' => 'Unread',
            'createdAt' => now(),
        ];

        $optionalColumns = [
            'recipientEmail' => $email,
            'recipientPhone' => $phone,
            'emailStatus' => $emailStatus,
            'errorMessage' => $errorMessage,
            'sentAt' => now(),
        ];

        foreach ($optionalColumns as $column => $value) {
            if (Schema::hasColumn('notification', $column)) {
                $data[$column] = $value;
            }
        }

        DB::table('notification')->insert($data);
    }

    private function fallbackSupplierID(): int
    {
        if (! Schema::hasTable('supplier')) {
            return 1;
        }

        return (int) (DB::table('supplier')->value('supplierID') ?? 1);
    }
}
