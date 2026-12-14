<?php

namespace Database\Seeders;

use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class IntegrationSeeder extends Seeder
{
    public function run(): void
    {
        if (Schema::hasTable('customer')) {
            $users = [
                [
                    'name' => 'Ahmad Faiz',
                    'username' => 'faiz_admin',
                    'password' => 'admin123',
                    'email' => 'admin@ktmb.com.my',
                    'phoneNum' => '0123456789',
                    'role' => 'Admin',
                ],
                [
                    'name' => 'Nur Aisyah',
                    'username' => 'aisyah_officer',
                    'password' => 'officer123',
                    'email' => 'officer01@ktmb.com.my',
                    'phoneNum' => '0134567890',
                    'role' => 'Officer',
                ],
                [
                    'name' => 'Muhammad Hakim',
                    'username' => 'hakim_finance',
                    'password' => 'finance123',
                    'email' => 'finance01@ktmb.com.my',
                    'phoneNum' => '0145678901',
                    'role' => 'Finance',
                ],
            ];

            foreach ($users as $data) {
                User::updateOrCreate(
                    ['username' => $data['username']],
                    [
                        ...$data,
                        'password' => Hash::make($data['password']),
                        'status' => 'Active',
                        'lastLogin' => now(),
                    ]
                );
            }
        }

        if (Schema::hasTable('supplier')) {
            $supplier = Supplier::where('username', 'armand1')->first();

            if (! $supplier) {
                $supplier = Supplier::create([
                    'supplierName' => 'Armand',
                    'billingAddress' => 'Lot 833, Kampung Indah Server',
                    'vendorNumber' => 'VS-123',
                    'contactPerson' => 'Adam Kedah',
                    'phoneNum' => '01111111111',
                    'email' => 'armand@gmail.com',
                    'status' => 'Active',
                    'inactiveDate' => now(),
                    'companyName' => 'McKinsey',
                    'username' => 'armand1',
                    'password' => Hash::make('armand1'),
                ]);
            } elseif (! str_starts_with((string) $supplier->password, '$2y$')) {
                $supplier->password = Hash::make('armand1');
                $supplier->save();
            }
        }

        if (Schema::hasTable('purchaseorder') && Schema::hasTable('supplier')) {
            $supplierID = Supplier::where('username', 'armand1')->value('supplierID');

            if ($supplierID) {
                DB::table('purchaseorder')->updateOrInsert(
                    ['PONumber' => 'PO1'],
                    [
                        'details' => 'Beli itu ini',
                        'date' => now(),
                        'supplierID' => $supplierID,
                    ]
                );
            }
        }
    }
}
