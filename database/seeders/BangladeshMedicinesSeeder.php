<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BangladeshMedicinesSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $now = now();

            $branchIds = DB::table('pharmacy_branches')
                ->where('listing_status', 'active')
                ->pluck('id')
                ->all();

            if (empty($branchIds)) {
                $this->command->warn('No active pharmacy branches found. Run MediFindTestSeeder first.');
                return;
            }

            $medicines = [
                // 1
                ['brand' => 'Seclo', 'generic' => 'Omeprazole', 'mfg' => 'Square Pharmaceuticals PLC', 'strength' => '20 mg', 'form' => 'Capsule', 'pack_qty' => 10, 'unit' => 'capsule', 'pack_label' => '10 Capsules', 'price' => 60.00],
                // 2
                ['brand' => 'Sergel', 'generic' => 'Esomeprazole', 'mfg' => 'Healthcare Pharmaceuticals Ltd.', 'strength' => '20 mg', 'form' => 'Capsule', 'pack_qty' => 10, 'unit' => 'capsule', 'pack_label' => '10 Capsules', 'price' => 70.00],
                // 3
                ['brand' => 'Ace', 'generic' => 'Paracetamol', 'mfg' => 'Square Pharmaceuticals PLC', 'strength' => '500 mg', 'form' => 'Tablet', 'pack_qty' => 10, 'unit' => 'tablet', 'pack_label' => '10 Tablets', 'price' => 12.00],
                // 4
                ['brand' => 'Napa Extra', 'generic' => 'Paracetamol + Caffeine', 'mfg' => 'Beximco Pharmaceuticals Ltd.', 'strength' => '500 mg + 65 mg', 'form' => 'Tablet', 'pack_qty' => 10, 'unit' => 'tablet', 'pack_label' => '10 Tablets', 'price' => 25.00],
                // 5
                ['brand' => 'Monas', 'generic' => 'Montelukast', 'mfg' => 'ACME Laboratories Ltd.', 'strength' => '10 mg', 'form' => 'Tablet', 'pack_qty' => 10, 'unit' => 'tablet', 'pack_label' => '10 Tablets', 'price' => 160.00],
                // 6
                ['brand' => 'Zimax', 'generic' => 'Azithromycin', 'mfg' => 'Square Pharmaceuticals PLC', 'strength' => '500 mg', 'form' => 'Tablet', 'pack_qty' => 6, 'unit' => 'tablet', 'pack_label' => '6 Tablets', 'price' => 210.00],
                // 7
                ['brand' => 'Ceevit', 'generic' => 'Ascorbic Acid (Vitamin C)', 'mfg' => 'Square Pharmaceuticals PLC', 'strength' => '250 mg', 'form' => 'Chewable Tablet', 'pack_qty' => 10, 'unit' => 'tablet', 'pack_label' => '10 Chewable Tablets', 'price' => 19.00],
                // 8
                ['brand' => 'Alatrol', 'generic' => 'Cetirizine Hydrochloride', 'mfg' => 'Square Pharmaceuticals PLC', 'strength' => '10 mg', 'form' => 'Tablet', 'pack_qty' => 10, 'unit' => 'tablet', 'pack_label' => '10 Tablets', 'price' => 30.00],
                // 9
                ['brand' => 'Tofen', 'generic' => 'Ketotifen', 'mfg' => 'Beximco Pharmaceuticals Ltd.', 'strength' => '1 mg', 'form' => 'Tablet', 'pack_qty' => 10, 'unit' => 'tablet', 'pack_label' => '10 Tablets', 'price' => 30.00],
                // 10
                ['brand' => 'Maxpro', 'generic' => 'Esomeprazole', 'mfg' => 'Renata PLC', 'strength' => '20 mg', 'form' => 'Tablet', 'pack_qty' => 14, 'unit' => 'tablet', 'pack_label' => '14 Tablets', 'price' => 98.00],
                // 11
                ['brand' => 'Pantonix', 'generic' => 'Pantoprazole', 'mfg' => 'Incepta Pharmaceuticals Ltd.', 'strength' => '20 mg', 'form' => 'Tablet', 'pack_qty' => 14, 'unit' => 'tablet', 'pack_label' => '14 Tablets', 'price' => 98.00],
                // 12
                ['brand' => 'Fimoxyl', 'generic' => 'Amoxicillin', 'mfg' => 'Sanofi Bangladesh Ltd.', 'strength' => '500 mg', 'form' => 'Capsule', 'pack_qty' => 10, 'unit' => 'capsule', 'pack_label' => '10 Capsules', 'price' => 68.00],
                // 13
                ['brand' => 'Cef-3', 'generic' => 'Cefixime', 'mfg' => 'Square Pharmaceuticals PLC', 'strength' => '200 mg', 'form' => 'Capsule', 'pack_qty' => 6, 'unit' => 'capsule', 'pack_label' => '6 Capsules', 'price' => 210.00],
                // 14
                ['brand' => 'Amodis', 'generic' => 'Metronidazole', 'mfg' => 'Square Pharmaceuticals PLC', 'strength' => '400 mg', 'form' => 'Tablet', 'pack_qty' => 10, 'unit' => 'tablet', 'pack_label' => '10 Tablets', 'price' => 17.00],
                // 15
                ['brand' => 'Motigut', 'generic' => 'Domperidone', 'mfg' => 'Square Pharmaceuticals PLC', 'strength' => '10 mg', 'form' => 'Tablet', 'pack_qty' => 10, 'unit' => 'tablet', 'pack_label' => '10 Tablets', 'price' => 35.00],
                // 16
                ['brand' => 'Losectil', 'generic' => 'Omeprazole', 'mfg' => 'Eskayef Pharmaceuticals Ltd.', 'strength' => '20 mg', 'form' => 'Capsule', 'pack_qty' => 10, 'unit' => 'capsule', 'pack_label' => '10 Capsules', 'price' => 60.00],
                // 17
                ['brand' => 'Bizoran', 'generic' => 'Amlodipine + Olmesartan', 'mfg' => 'Beximco Pharmaceuticals Ltd.', 'strength' => '5 mg + 20 mg', 'form' => 'Tablet', 'pack_qty' => 10, 'unit' => 'tablet', 'pack_label' => '10 Tablets', 'price' => 180.00],
                // 18
                ['brand' => 'Comet', 'generic' => 'Metformin Hydrochloride', 'mfg' => 'Square Pharmaceuticals PLC', 'strength' => '500 mg', 'form' => 'Tablet', 'pack_qty' => 10, 'unit' => 'tablet', 'pack_label' => '10 Tablets', 'price' => 40.00],
                // 19
                ['brand' => 'Adovas', 'generic' => 'Herbal Cough Expectorant', 'mfg' => 'Square Pharmaceuticals PLC', 'strength' => '100 ml', 'form' => 'Syrup', 'pack_qty' => 1, 'unit' => 'bottle', 'pack_label' => '100 ml Bottle', 'price' => 85.00],
                // 20
                ['brand' => 'Gavisol', 'generic' => 'Sodium Alginate + Sodium Bicarbonate', 'mfg' => 'Incepta Pharmaceuticals Ltd.', 'strength' => '200 ml', 'form' => 'Oral Suspension', 'pack_qty' => 1, 'unit' => 'bottle', 'pack_label' => '200 ml Bottle', 'price' => 150.00],
                // 21
                ['brand' => 'Sultolin', 'generic' => 'Salbutamol', 'mfg' => 'Square Pharmaceuticals PLC', 'strength' => '100 mcg/puff', 'form' => 'Inhaler', 'pack_qty' => 1, 'unit' => 'canister', 'pack_label' => '200 Puffs Inhaler', 'price' => 260.00],
                // 22
                ['brand' => 'ORSaline-N', 'generic' => 'Oral Rehydration Salts (ORS)', 'mfg' => 'SMC Enterprise Ltd.', 'strength' => '10.25 g', 'form' => 'Oral Powder', 'pack_qty' => 10, 'unit' => 'sachet', 'pack_label' => '10 Sachets Box', 'price' => 60.00],
            ];

            foreach ($medicines as $itemIndex => $med) {
                DB::table('manufacturers')->updateOrInsert(
                    ['name' => $med['mfg']],
                    ['country' => 'Bangladesh', 'updated_at' => $now, 'created_at' => $now]
                );
                $manufacturerId = DB::table('manufacturers')->where('name', $med['mfg'])->value('id');

                DB::table('medicine_generics')->updateOrInsert(
                    ['name' => $med['generic']],
                    ['updated_at' => $now, 'created_at' => $now]
                );
                $genericId = DB::table('medicine_generics')->where('name', $med['generic'])->value('id');

                DB::table('medicines')->updateOrInsert(
                    [
                        'manufacturer_id' => $manufacturerId,
                        'brand_name' => $med['brand'],
                        'strength' => $med['strength'],
                        'dosage_form' => $med['form'],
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
                    ->where('brand_name', $med['brand'])
                    ->where('strength', $med['strength'])
                    ->where('dosage_form', $med['form'])
                    ->value('id');

                DB::table('medicine_packs')->updateOrInsert(
                    [
                        'medicine_id' => $medicineId,
                        'pack_quantity' => $med['pack_qty'],
                        'unit_name' => $med['unit'],
                    ],
                    [
                        'pack_label' => $med['pack_label'],
                        'is_active' => true,
                        'updated_at' => $now,
                        'created_at' => $now,
                    ]
                );
                $packId = DB::table('medicine_packs')
                    ->where('medicine_id', $medicineId)
                    ->where('pack_quantity', $med['pack_qty'])
                    ->where('unit_name', $med['unit'])
                    ->value('id');

                // Vary stock across branches so both single-pharmacy and two-pharmacy combos demo nicely
                foreach ($branchIds as $bIdx => $branchId) {
                    // Leave a few items out of stock in one branch to demonstrate Two-Pharmacy Combination
                    if (($itemIndex + $bIdx) % 5 === 0) {
                        continue;
                    }

                    DB::table('inventories')->updateOrInsert(
                        [
                            'branch_id' => $branchId,
                            'medicine_pack_id' => $packId,
                        ],
                        [
                            'displayed_price' => $med['price'],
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
                            'batch_number' => 'BD-SEED-' . ($itemIndex + 1) . '-B' . ($bIdx + 1),
                        ],
                        [
                            'quantity_on_hand' => 60 + (($itemIndex * 7 + $bIdx * 15) % 80),
                            'expiry_date' => now()->addMonths(14)->toDateString(),
                            'received_at' => $now,
                            'updated_at' => $now,
                            'created_at' => $now,
                        ]
                    );
                }
            }

            $this->command->info('22 Bangladeshi medicines seeded across ' . count($branchIds) . ' active branch(es).');
        });
    }
}