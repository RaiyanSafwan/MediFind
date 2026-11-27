<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class MediFindTestSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {

            $now = now();

            // 1. Create test customer
            DB::table('users')->updateOrInsert(
                ['email' => 'customer@medifind.test'],
                [
                    'name' => 'Test Customer',
                    'phone' => '01700000001',
                    'password' => Hash::make('password123'),
                    'role' => 'customer',
                    'is_active' => true,
                    'updated_at' => $now,
                    'created_at' => $now,
                ]
            );

            $customerId = DB::table('users')
                ->where('email', 'customer@medifind.test')
                ->value('id');

            // 2. Create pharmacy owner
            DB::table('users')->updateOrInsert(
                ['email' => 'owner@medifind.test'],
                [
                    'name' => 'Test Pharmacy Owner',
                    'phone' => '01700000002',
                    'password' => Hash::make('password123'),
                    'role' => 'pharmacy_owner',
                    'is_active' => true,
                    'updated_at' => $now,
                    'created_at' => $now,
                ]
            );

            $ownerId = DB::table('users')
                ->where('email', 'owner@medifind.test')
                ->value('id');

            // 3. Create two approved demo pharmacies with one branch each.
            // Feature 4: coordinates in Dhaka so the map and route finder
            // have something to show. The first branch is verified, the
            // second is not (used to demo unverified locations).
            $demoPharmacies = [
                1 => [
                    'name' => 'Nirapod Pharmacy',
                    'branch' => 'Dhanmondi Branch',
                    'address' => 'Road 27, Dhanmondi, Dhaka 1209',
                    'lat' => 23.7465000,
                    'lng' => 90.3760000,
                    'verified' => true,
                ],
                2 => [
                    'name' => 'Shushastho Pharmacy',
                    'branch' => 'Mohakhali Branch',
                    'address' => 'Mohakhali C/A, Dhaka 1212',
                    'lat' => 23.7808000,
                    'lng' => 90.4067000,
                    'verified' => false,
                ],
            ];

            $pharmacies = [];

            foreach ($demoPharmacies as $number => $demo) {

                // Keyed by registration number, so running the seeder
                // again renames old rows instead of adding duplicates.
                $registrationNumber = "MF-TEST-00{$number}";

                DB::table('pharmacies')->updateOrInsert(
                    [
                        'owner_id' => $ownerId,
                        'registration_number' => $registrationNumber,
                    ],
                    [
                        'name' => $demo['name'],
                        'contact_email' => "pharmacy{$number}@medifind.test",
                        'contact_phone' => "0180000000{$number}",
                        'status' => 'approved',
                        'approved_by' => $ownerId,
                        'approved_at' => $now,
                        'updated_at' => $now,
                        'created_at' => $now,
                    ]
                );

                $pharmacyId = DB::table('pharmacies')
                    ->where('owner_id', $ownerId)
                    ->where('registration_number', $registrationNumber)
                    ->value('id');

                // 4. Create one active branch per pharmacy.
                // Keyed by pharmacy, so old "Test Branch" rows are renamed.
                DB::table('pharmacy_branches')->updateOrInsert(
                    [
                        'pharmacy_id' => $pharmacyId,
                    ],
                    [
                        'name' => $demo['branch'],
                        'address' => $demo['address'],
                        'contact_phone' => "0180000000{$number}",
                        'listing_status' => 'active',
                        'latitude' => $demo['lat'],
                        'longitude' => $demo['lng'],
                        'location_source' => 'manual',
                        'location_verified_at' => $demo['verified'] ? $now : null,
                        'updated_at' => $now,
                        'created_at' => $now,
                    ]
                );

                $pharmacies[] = DB::table('pharmacy_branches')
                    ->where('pharmacy_id', $pharmacyId)
                    ->value('id');
            }

            // 5. Create manufacturer
            DB::table('manufacturers')->updateOrInsert(
                ['name' => 'MediFind Test Manufacturer'],
                [
                    'country' => 'Bangladesh',
                    'updated_at' => $now,
                    'created_at' => $now,
                ]
            );

            $manufacturerId = DB::table('manufacturers')
                ->where('name', 'MediFind Test Manufacturer')
                ->value('id');

            // 6. Create medicine generic
            DB::table('medicine_generics')->updateOrInsert(
                ['name' => 'Paracetamol'],
                [
                    'updated_at' => $now,
                    'created_at' => $now,
                ]
            );

            $genericId = DB::table('medicine_generics')
                ->where('name', 'Paracetamol')
                ->value('id');

            // 7. Create medicine
            DB::table('medicines')->updateOrInsert(
                [
                    'manufacturer_id' => $manufacturerId,
                    'brand_name' => 'Napa',
                    'strength' => '500 mg',
                    'dosage_form' => 'Tablet',
                ],
                [
                    'generic_id' => $genericId,
                    'is_active' => true,
                    'updated_at' => $now,
                    'created_at' => $now,
                ]
            );

            $medicineId = DB::table('medicines')
                ->where('manufacturer_id', $manufacturerId)
                ->where('brand_name', 'Napa')
                ->where('strength', '500 mg')
                ->where('dosage_form', 'Tablet')
                ->value('id');

            // 8. Create medicine pack
            DB::table('medicine_packs')->updateOrInsert(
                [
                    'medicine_id' => $medicineId,
                    'pack_quantity' => 10,
                    'unit_name' => 'tablet',
                ],
                [
                    'pack_label' => '10 Tablets',
                    'is_active' => true,
                    'updated_at' => $now,
                    'created_at' => $now,
                ]
            );

            $packId = DB::table('medicine_packs')
                ->where('medicine_id', $medicineId)
                ->where('pack_quantity', 10)
                ->where('unit_name', 'tablet')
                ->value('id');

            // 9. Add stock to both pharmacies
            foreach ($pharmacies as $index => $branchId) {

                DB::table('inventories')->updateOrInsert(
                    [
                        'branch_id' => $branchId,
                        'medicine_pack_id' => $packId,
                    ],
                    [
                        'displayed_price' => 100.00,
                        'low_stock_threshold' => 5,
                        'is_listed' => true,
                        'last_stock_updated_at' => $now,
                        'updated_at' => $now,
                        'created_at' => $now,
                    ]
                );

                $inventoryId = DB::table('inventories')
                    ->where('branch_id', $branchId)
                    ->where('medicine_pack_id', $packId)
                    ->value('id');

                DB::table('inventory_batches')->updateOrInsert(
                    [
                        'inventory_id' => $inventoryId,
                        'batch_number' => 'MF-TEST-BATCH-' . ($index + 1),
                    ],
                    [
                        'quantity_on_hand' => 100,
                        'expiry_date' => now()->addYear()->toDateString(),
                        'received_at' => $now,
                        'updated_at' => $now,
                        'created_at' => $now,
                    ]
                );
            }

            $this->command->info('MediFind test data created successfully.');

            $this->command->info("Customer ID: {$customerId}");
            $this->command->info("Medicine ID: {$medicineId}");
            $this->command->info("Medicine Pack ID: {$packId}");

            $this->command->info('Active pharmacy branches: ' . count($pharmacies));
        });
    }
}
