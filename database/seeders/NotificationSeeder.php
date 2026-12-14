<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NotificationSeeder extends Seeder
{
    public function run(): void
    {
        $notifications = [
            [
                'supplierID' => 1,
                'userID' => 1,
                'type' => 'Delivery Order',
                'content' => 'Your delivery order DO-1001 has been approved by KTMB Officer.',
                'status' => 'Unread',
                'createdAt' => '2026-06-18 09:00:00',
            ],
            [
                'supplierID' => 1,
                'userID' => 1,
                'type' => 'Invoice',
                'content' => 'Invoice INV-2026-001 is pending review. Please check your submission.',
                'status' => 'Read',
                'createdAt' => '2026-06-17 14:30:00',
            ],
            [
                'supplierID' => 1,
                'userID' => 1,
                'type' => 'System',
                'content' => 'Welcome to KTM eDOIS. Your vendor account is now active.',
                'status' => 'Unread',
                'createdAt' => '2026-06-16 08:15:00',
            ],
        ];

        foreach ($notifications as $notification) {
            DB::table('notification')->updateOrInsert(
                [
                    'supplierID' => $notification['supplierID'],
                    'type' => $notification['type'],
                    'content' => $notification['content'],
                ],
                $notification
            );
        }
    }
}
