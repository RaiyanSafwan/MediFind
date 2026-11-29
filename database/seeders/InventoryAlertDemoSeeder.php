<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class InventoryAlertDemoSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $now = now();

            // Prevent duplicate demo records.
            $email = 'demo.inventory.alerts@example.test';

            if (DB::table('users')->where('email', $email)->exists()) {
                $this->command?->warn('Demo records already exist. Skipping.');
                return;
            }

            // Demo pharmacy owner
            $ownerId = DB::table('users')->insertGetId([
                'name' => 'Demo Pharmacy Owner',
                'email' => $email,
                'password' => Hash::make(Str::random(40)),
                'role' => 'pharmacy_owner',
                'is_active' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            // Pharmacy and branch
            $pharmacyId = DB::table('pharmacies')->insertGetId([
                'owner_id' => $ownerId,
                'name' => 'Demo Inventory Pharmacy',
                'status' => 'pending',
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            $branchId = DB::table('pharmacy_branches')->insertGetId([
                'pharmacy_id' => $pharmacyId,
                'name' => 'Demo Main Branch',
                'address' => 'Demo Address, Dhaka',
                'listing_status' => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            // Generic and manufacturer
            $genericId = DB::table('medicine_generics')->insertGetId([
                'name' => 'Demo Paracetamol',
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            $generic2Id = DB::table('medicine_generics')->insertGetId([
                'name' => 'Demo Omeprazole',
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            $manufacturerId = DB::table('manufacturers')->insertGetId([
                'name' => 'Demo Pharma Manufacturer',
                'country' => 'Bangladesh',
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            // Medicine 1: low stock and near expiry
            $medicine1Id = DB::table('medicines')->insertGetId([
                'generic_id' => $genericId,
                'manufacturer_id' => $manufacturerId,
                'brand_name' => 'Demo Paracetamol 500',
                'strength' => '500 mg',
                'dosage_form' => 'Tablet',
                'is_active' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            // Medicine 2: normal stock
            $medicine2Id = DB::table('medicines')->insertGetId([
                'generic_id' => $generic2Id,
                'manufacturer_id' => $manufacturerId,
                'brand_name' => 'Demo Omeprazole 20',
                'strength' => '20 mg',
                'dosage_form' => 'Capsule',
                'is_active' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            // Packs
            $pack1Id = DB::table('medicine_packs')->insertGetId([
                'medicine_id' => $medicine1Id,
                'pack_quantity' => 10,
                'unit_name' => 'tablet',
                'pack_label' => '10 Tablets',
                'is_active' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            $pack2Id = DB::table('medicine_packs')->insertGetId([
                'medicine_id' => $medicine2Id,
                'pack_quantity' => 10,
                'unit_name' => 'capsule',
                'pack_label' => '10 Capsules',
                'is_active' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            // Inventory records
            $inventory1Id = DB::table('inventories')->insertGetId([
                'branch_id' => $branchId,
                'medicine_pack_id' => $pack1Id,
                'displayed_price' => 50.00,
                'low_stock_threshold' => 10,
                'is_listed' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            $inventory2Id = DB::table('inventories')->insertGetId([
                'branch_id' => $branchId,
                'medicine_pack_id' => $pack2Id,
                'displayed_price' => 80.00,
                'low_stock_threshold' => 5,
                'is_listed' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            // Inventory 1: 4 available + 6 expired.
            // Available stock should be 4, not 10.
            DB::table('inventory_batches')->insert([
                [
                    'inventory_id' => $inventory1Id,
                    'batch_number' => 'DEMO-NEAR-EXPIRY-001',
                    'quantity_on_hand' => 4,
                    'expiry_date' => today()->addDays(10)->toDateString(),
                    'received_at' => $now,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'inventory_id' => $inventory1Id,
                    'batch_number' => 'DEMO-EXPIRED-001',
                    'quantity_on_hand' => 6,
                    'expiry_date' => today()->subDays(5)->toDateString(),
                    'received_at' => $now,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'inventory_id' => $inventory2Id,
                    'batch_number' => 'DEMO-NORMAL-001',
                    'quantity_on_hand' => 25,
                    'expiry_date' => today()->addDays(60)->toDateString(),
                    'received_at' => $now,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
            ]);
        });

        $this->command?->info('Inventory Alert demo data created successfully.');
    }
}
