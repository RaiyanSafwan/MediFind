<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MorePharmaciesComparisonSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $now = now();

            $ownerId = DB::table('users')->where('role', 'pharmacy_owner')->value('id')
                ?? DB::table('users')->min('id');

            if (!$ownerId) {
                $this->command->warn('No user found to assign as pharmacy owner.');
                return;
            }

            $extraBranches = [
                [
                    'reg' => 'MF-DEMO-103',
                    'pharmacy_name' => 'CarePlus Pharmacy',
                    'email' => 'careplus@medifind.test',
                    'phone' => '01811000103',
                    'branch_name' => 'Gulshan Avenue Branch',
                    'address' => 'House 42, Gulshan Ave, Dhaka 1212',
                    'lat' => 23.7925000,
                    'lng' => 90.4078000,
                    'verified' => true,
                    'price_factor' => 0.90,
                    'stock_base' => 140,
                    'hours_ago' => 1,
                ],
                [
                    'reg' => 'MF-DEMO-104',
                    'pharmacy_name' => 'WellCare Drug House',
                    'email' => 'wellcare@medifind.test',
                    'phone' => '01811000104',
                    'branch_name' => 'Banani Road 11 Branch',
                    'address' => 'Road 11, Banani, Dhaka 1213',
                    'lat' => 23.7937000,
                    'lng' => 90.4066000,
                    'verified' => true,
                    'price_factor' => 1.15,
                    'stock_base' => 35,
                    'hours_ago' => 4,
                ],
                [
                    'reg' => 'MF-DEMO-105',
                    'pharmacy_name' => 'LifeLine Medico',
                    'email' => 'lifeline@medifind.test',
                    'phone' => '01811000105',
                    'branch_name' => 'Uttara Sector 7 Branch',
                    'address' => 'Sector 7, Uttara, Dhaka 1230',
                    'lat' => 23.8697000,
                    'lng' => 90.4003000,
                    'verified' => true,
                    'price_factor' => 1.05,
                    'stock_base' => 80,
                    'hours_ago' => 9,
                ],
                [
                    'reg' => 'MF-DEMO-106',
                    'pharmacy_name' => 'CityCure Pharmacy',
                    'email' => 'citycure@medifind.test',
                    'phone' => '01811000106',
                    'branch_name' => 'East Rampura Branch',
                    'address' => 'Main Road, East Rampura, Dhaka 1219',
                    'lat' => 23.7618000,
                    'lng' => 90.4255000,
                    'verified' => false,
                    'price_factor' => 0.95,
                    'stock_base' => 20,
                    'hours_ago' => 18,
                ],
            ];

            $newBranchIds = [];

            foreach ($extraBranches as $idx => $b) {
                DB::table('pharmacies')->updateOrInsert(
                    [
                        'owner_id' => $ownerId,
                        'registration_number' => $b['reg'],
                    ],
                    [
                        'name' => $b['pharmacy_name'],
                        'contact_email' => $b['email'],
                        'contact_phone' => $b['phone'],
                        'status' => 'approved',
                        'approved_by' => $ownerId,
                        'approved_at' => $now,
                        'updated_at' => $now,
                        'created_at' => $now,
                    ]
                );

                $pharmacyId = DB::table('pharmacies')
                    ->where('owner_id', $ownerId)
                    ->where('registration_number', $b['reg'])
                    ->value('id');

                DB::table('pharmacy_branches')->updateOrInsert(
                    ['pharmacy_id' => $pharmacyId],
                    [
                        'name' => $b['branch_name'],
                        'address' => $b['address'],
                        'contact_phone' => $b['phone'],
                        'listing_status' => 'active',
                        'latitude' => $b['lat'],
                        'longitude' => $b['lng'],
                        'location_source' => 'manual',
                        'location_verified_at' => $b['verified'] ? $now : null,
                        'updated_at' => $now,
                        'created_at' => $now,
                    ]
                );

                $branchId = DB::table('pharmacy_branches')
                    ->where('pharmacy_id', $pharmacyId)
                    ->value('id');

                $newBranchIds[] = [
                    'branch_id' => $branchId,
                    'meta' => $b,
                    'idx' => $idx,
                ];
            }

            $packs = DB::table('medicine_packs as mp')
                ->join('medicines as m', 'm.id', '=', 'mp.medicine_id')
                ->where('mp.is_active', true)
                ->select('mp.id as pack_id', 'm.brand_name')
                ->get();

            foreach ($packs as $pIdx => $pack) {
                // Base price per pack: 100.00 for Napa 10 Tablets, otherwise derived cleanly
                $basePrice = ($pack->brand_name === 'Napa')
                    ? 100.00
                    : round(45.00 + (($pIdx * 17) % 160), 2);

                foreach ($newBranchIds as $entry) {
                    $branchId = $entry['branch_id'];
                    $b = $entry['meta'];
                    $idx = $entry['idx'];

                    // Leave some items out-of-stock/unlisted so "Out of Stock / Unlisted" shows up too
                    if (($pIdx + $idx) % 4 === 3) {
                        continue;
                    }

                    $variedPrice = round($basePrice * $b['price_factor'] + ($pIdx % 3) * 2, 2);
                    $qtyOnHand = max(5, $b['stock_base'] + (($pIdx * 11 - $idx * 9) % 40));
                    $updatedAt = $now->copy()->subHours($b['hours_ago'] + ($pIdx % 3));

                    DB::table('inventories')->updateOrInsert(
                        [
                            'branch_id' => $branchId,
                            'medicine_pack_id' => $pack->pack_id,
                        ],
                        [
                            'displayed_price' => $variedPrice,
                            'low_stock_threshold' => 5,
                            'is_listed' => true,
                            'last_stock_updated_at' => $updatedAt,
                            'updated_at' => $updatedAt,
                            'created_at' => $now,
                        ]
                    );

                    $inventoryId = DB::table('inventories')
                        ->where('branch_id', $branchId)
                        ->where('medicine_pack_id', $pack->pack_id)
                        ->value('id');

                    DB::table('inventory_batches')->updateOrInsert(
                        [
                            'inventory_id' => $inventoryId,
                            'batch_number' => 'MF-M2-B' . $branchId . '-P' . $pack->pack_id,
                        ],
                        [
                            'quantity_on_hand' => $qtyOnHand,
                            'expiry_date' => now()->addMonths(15)->toDateString(),
                            'received_at' => $updatedAt,
                            'updated_at' => $updatedAt,
                            'created_at' => $now,
                        ]
                    );
                }
            }

            $this->command->info('Added 4 pharmacy branches with varied prices, stock levels, and update times.');
        });
    }
}