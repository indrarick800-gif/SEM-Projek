<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ApiLogSeeder extends Seeder
{
    public function run(): void
    {
        if (! Schema::hasTable('apilog')) {
            return;
        }

        $logs = [
            [
                'supplierID' => 1,
                'apiAction' => 'GET_VENDOR_LIST',
                'apiStatus' => 'Success',
                'errorMessage' => null,
                'apiDetails' => 'Retrieved 1 vendor record from KTM Vendor Master Database. Response time: 120ms.',
                'timestamp' => '2026-06-18 10:00:00',
            ],
            [
                'supplierID' => 1,
                'apiAction' => 'GET_VENDOR_DETAILS',
                'apiStatus' => 'Success',
                'errorMessage' => null,
                'apiDetails' => 'Vendor details retrieved successfully for supplierID 1. Fields: companyName, vendorNumber, status.',
                'timestamp' => '2026-06-18 10:05:00',
            ],
            [
                'supplierID' => 2,
                'apiAction' => 'SYNC_VENDOR_STATUS',
                'apiStatus' => 'Failed',
                'errorMessage' => 'Connection timeout: Unable to reach KTM Vendor Master Database API endpoint.',
                'apiDetails' => null,
                'timestamp' => '2026-06-18 09:30:00',
            ],
            [
                'supplierID' => 1,
                'apiAction' => 'VALIDATE_VENDOR',
                'apiStatus' => 'Failed',
                'errorMessage' => 'Vendor validation failed: supplierID 1 returned inactive status from master database.',
                'apiDetails' => null,
                'timestamp' => '2026-06-17 16:45:00',
            ],
        ];

        foreach ($logs as $log) {
            DB::table('apilog')->insert($log);
        }
    }
}
