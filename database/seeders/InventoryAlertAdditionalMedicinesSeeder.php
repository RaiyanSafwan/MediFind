<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class InventoryAlertAdditionalMedicinesSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {

            $branch = DB::table('pharmacy_branches')
                ->join('pharmacies', 'pharmacies.id', '=', 'pharmacy_branches.pharmacy_id')
                ->where('pharmacies.name', 'Demo Inventory Pharmacy')
                ->where('pharmacy_branches.name', 'Demo Main Branch')
                ->select('pharmacy_branches.id')
                ->first();

            if (!$branch) {
                throw new \RuntimeException('Pharmacy branch not found.');
            }

            $manufacturer = DB::table('manufacturers')
                ->where('name', 'Demo Pharma Manufacturer')
                ->first();

            if (!$manufacturer) {
                throw new \RuntimeException('Manufacturer not found.');
            }

            $medicines = [
                [
                    'generic' => 'Vitamin C',
                    'brand' => 'Vitamin C 500',
                    'strength' => '500 mg',
                    'form' => 'Tablet',
                    'unit' => 'tablet',
                    'label' => '10 Tablets',
                    'price' => 40,
                    'threshold' => 10,
                    'quantity' => 3,
                    'batch' => 'ADDITIONAL-VITAMINC-001',
                    'days' => 90,
                ],
                [
                    'generic' => 'Amoxicillin',
                    'brand' => 'Amoxicillin 500',
                    'strength' => '500 mg',
                    'form' => 'Capsule',
                    'unit' => 'capsule',
                    'label' => '10 Capsules',
                    'price' => 120,
                    'threshold' => 5,
                    'quantity' => 20,
                    'batch' => 'ADDITIONAL-AMOXICILLIN-001',
                    'days' => 20,
                ],
                [
                    'generic' => 'Cetirizine',
                    'brand' => 'Cetirizine 10',
                    'strength' => '10 mg',
                    'form' => 'Tablet',
                    'unit' => 'tablet',
                    'label' => '10 Tablets',
                    'price' => 30,
                    'threshold' => 10,
                    'quantity' => 2,
                    'batch' => 'ADDITIONAL-CETIRIZINE-001',
                    'days' => 25,
                ],
            ];

            foreach ($medicines as $item) {

                $genericId = DB::table('medicine_generics')
                    ->where('name', $item['generic'])
                    ->value('id');

                if (!$genericId) {
                    $genericId = DB::table('medicine_generics')->insertGetId([
                        'name' => $item['generic'],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                $medicine = DB::table('medicines')
                    ->where('manufacturer_id', $manufacturer->id)
                    ->where('brand_name', $item['brand'])
                    ->where('strength', $item['strength'])
                    ->where('dosage_form', $item['form'])
                    ->first();

                if (!$medicine) {
                    $medicineId = DB::table('medicines')->insertGetId([
                        'generic_id' => $genericId,
                        'manufacturer_id' => $manufacturer->id,
                        'brand_name' => $item['brand'],
                        'strength' => $item['strength'],
                        'dosage_form' => $item['form'],
                        'is_active' => 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                } else {
                    $medicineId = $medicine->id;
                }

                $packId = DB::table('medicine_packs')
                    ->where('medicine_id', $medicineId)
                    ->where('pack_quantity', 10)
                    ->where('unit_name', $item['unit'])
                    ->value('id');

                if (!$packId) {
                    $packId = DB::table('medicine_packs')->insertGetId([
                        'medicine_id' => $medicineId,
                        'pack_quantity' => 10,
                        'unit_name' => $item['unit'],
                        'pack_label' => $item['label'],
                        'is_active' => 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                $inventory = DB::table('inventories')
                    ->where('branch_id', $branch->id)
                    ->where('medicine_pack_id', $packId)
                    ->first();

                if (!$inventory) {
                    $inventoryId = DB::table('inventories')->insertGetId([
                        'branch_id' => $branch->id,
                        'medicine_pack_id' => $packId,
                        'displayed_price' => $item['price'],
                        'low_stock_threshold' => $item['threshold'],
                        'is_listed' => 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                } else {
                    $inventoryId = $inventory->id;
                }

                $exists = DB::table('inventory_batches')
                    ->where('inventory_id', $inventoryId)
                    ->where('batch_number', $item['batch'])
                    ->exists();

                if (!$exists) {
                    DB::table('inventory_batches')->insert([
                        'inventory_id' => $inventoryId,
                        'batch_number' => $item['batch'],
                        'quantity_on_hand' => $item['quantity'],
                        'expiry_date' => today()->addDays($item['days'])->toDateString(),
                        'received_at' => now(),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        });

        $this->command?->info('Additional medicines created successfully.');
    }
}
