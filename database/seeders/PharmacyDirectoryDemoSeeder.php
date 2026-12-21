<?php

namespace Database\Seeders;

use App\Services\StockFreshnessService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Demo data for the pharmacy directory and the medicine availability
 * filters (Module 3, Features 8 and 9).
 *
 * - Adds stock freshness settings if they do not exist yet.
 * - Adds opening hours to active branches that have none published.
 * - Adds a demo admin account to change the freshness settings.
 *
 * It never changes pharmacies, branches, medicines or stock records,
 * and it is safe to run more than once.
 */
class PharmacyDirectoryDemoSeeder extends Seeder
{
    /**
     * Weekly patterns: [day_of_week => [opens, closes] or null for closed].
     * day_of_week: 0 = Sunday ... 5 = Friday, 6 = Saturday.
     */
    private const PATTERNS = [
        // Saturday to Thursday 9 AM - 10 PM, Friday 3 PM - 10 PM
        [6 => ['09:00', '22:00'], 0 => ['09:00', '22:00'], 1 => ['09:00', '22:00'], 2 => ['09:00', '22:00'],
         3 => ['09:00', '22:00'], 4 => ['09:00', '22:00'], 5 => ['15:00', '22:00']],
        // Every day 8 AM - 11 PM
        [6 => ['08:00', '23:00'], 0 => ['08:00', '23:00'], 1 => ['08:00', '23:00'], 2 => ['08:00', '23:00'],
         3 => ['08:00', '23:00'], 4 => ['08:00', '23:00'], 5 => ['08:00', '23:00']],
        // Open 24 hours, every day
        [6 => ['00:00', '00:00'], 0 => ['00:00', '00:00'], 1 => ['00:00', '00:00'], 2 => ['00:00', '00:00'],
         3 => ['00:00', '00:00'], 4 => ['00:00', '00:00'], 5 => ['00:00', '00:00']],
        // Saturday to Thursday 10 AM - 9 PM, closed on Friday
        [6 => ['10:00', '21:00'], 0 => ['10:00', '21:00'], 1 => ['10:00', '21:00'], 2 => ['10:00', '21:00'],
         3 => ['10:00', '21:00'], 4 => ['10:00', '21:00'], 5 => null],
        // Every day 10 AM - 2 AM (open past midnight)
        [6 => ['10:00', '02:00'], 0 => ['10:00', '02:00'], 1 => ['10:00', '02:00'], 2 => ['10:00', '02:00'],
         3 => ['10:00', '02:00'], 4 => ['10:00', '02:00'], 5 => ['10:00', '02:00']],
    ];

    public function run(): void
    {
        $now = now();

        DB::transaction(function () use ($now) {

            // 1. Stock freshness settings (only if missing).
            $settings = [
                StockFreshnessService::CONFIRMED_HOURS_KEY => [
                    'value' => '24',
                    'type' => 'integer',
                    'description' => 'Stock updated within this many hours is shown as confirmed.',
                ],
                StockFreshnessService::FILTER_OPTIONS_KEY => [
                    'value' => json_encode([24, 72, 168]),
                    'type' => 'json',
                    'description' => 'Stock freshness choices (in hours) offered to customers when filtering search results.',
                ],
            ];

            foreach ($settings as $key => $setting) {
                if (!DB::table('system_settings')->where('key', $key)->exists()) {
                    DB::table('system_settings')->insert([
                        'key' => $key,
                        'value' => $setting['value'],
                        'type' => $setting['type'],
                        'description' => $setting['description'],
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            }

            // 2. Opening hours for active branches with none published.
            $branchIds = DB::table('pharmacy_branches')
                ->where('listing_status', 'active')
                ->whereNotExists(function ($query) {
                    $query->select(DB::raw(1))
                        ->from('branch_opening_hours')
                        ->whereColumn('branch_opening_hours.branch_id', 'pharmacy_branches.id');
                })
                ->orderBy('id')
                ->pluck('id');

            foreach ($branchIds as $branchId) {
                $pattern = self::PATTERNS[$branchId % count(self::PATTERNS)];

                foreach ($pattern as $dayOfWeek => $hours) {
                    DB::table('branch_opening_hours')->insert([
                        'branch_id' => $branchId,
                        'day_of_week' => $dayOfWeek,
                        'opens_at' => $hours ? $hours[0] . ':00' : null,
                        'closes_at' => $hours ? $hours[1] . ':00' : null,
                        'is_closed' => $hours === null,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            }

            // 3. Demo admin account for the stock freshness settings page.
            if (!DB::table('users')->where('email', 'admin@medifind.test')->exists()) {
                DB::table('users')->insert([
                    'name' => 'MediFind Admin',
                    'email' => 'admin@medifind.test',
                    'phone' => '01700000099',
                    'password' => Hash::make('password123'),
                    'role' => 'admin',
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            // 4. Demo MediFind staff account, assigned to several approved branches,
            //    so the staff dashboard and branch switching can be shown.
            if (!DB::table('users')->where('email', 'staff@medifind.test')->exists()) {
                DB::table('users')->insert([
                    'name' => 'MediFind Staff',
                    'email' => 'staff@medifind.test',
                    'phone' => '01700000098',
                    'password' => Hash::make('password123'),
                    'role' => 'pharmacy_staff',
                    'is_active' => true,
                    'email_verified_at' => $now,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            $staffId = DB::table('users')->where('email', 'staff@medifind.test')->value('id');

            // Branch 3 is used in the team's existing demo data; add up to two more.
            $branchIds = DB::table('pharmacy_branches as pb')
                ->join('pharmacies as p', 'p.id', '=', 'pb.pharmacy_id')
                ->where('p.status', 'approved')
                ->where('pb.listing_status', 'active')
                ->orderByRaw('case when pb.id = 3 then 0 else 1 end')
                ->orderBy('pb.id')
                ->limit(3)
                ->pluck('pb.id');

            foreach ($branchIds as $branchId) {
                if ($staffId && !DB::table('branch_staff')->where('branch_id', $branchId)->where('user_id', $staffId)->exists()) {
                    DB::table('branch_staff')->insert([
                        'branch_id' => $branchId,
                        'user_id' => $staffId,
                        'is_active' => true,
                        'assigned_at' => $now,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            }
        });

        $this->command?->info('Pharmacy directory demo data is ready.');
    }
}
