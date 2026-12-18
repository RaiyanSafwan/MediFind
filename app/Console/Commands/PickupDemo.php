<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class PickupDemo extends Command
{
    protected $signature = 'pickups:demo';

    protected $description =
        'Create sample accounts, inventory and pickup requests';

    public function handle(): int
    {
        if (
            !app()->environment('local')
            || DB::connection()->getDatabaseName()
                !== 'medifind_integration_test'
        ) {
            $this->error(
                'Use the local medifind_integration_test database.'
            );

            return self::FAILURE;
        }

        $emails = [
            'admin@pickup-demo.test',
            'owner@pickup-demo.test',
            'staff@pickup-demo.test',
            'customer@pickup-demo.test',
        ];

        if (User::whereIn('email', $emails)->exists()) {
            $this->warn('Demo accounts already exist.');

            return self::SUCCESS;
        }

        $password = $this->secret(
            'Choose a demo password (at least 8 characters)'
        );

        if (
            !is_string($password)
            || strlen($password) < 8
            || strlen($password) > 72
        ) {
            $this->error('Password must be 8 to 72 bytes.');

            return self::FAILURE;
        }

        DB::transaction(function () use ($emails, $password) {
            $now = now();

            $admin = $this->account(
                'Demo Admin',
                $emails[0],
                $password,
                'admin'
            );

            $owner = $this->account(
                'Demo Pharmacy Owner',
                $emails[1],
                $password,
                'pharmacy_owner'
            );

            $staff = $this->account(
                'Demo Pharmacy Staff',
                $emails[2],
                $password,
                'pharmacy_staff'
            );

            $customer = $this->account(
                'Demo Customer',
                $emails[3],
                $password,
                'customer'
            );

            $pharmacyId = DB::table('pharmacies')->insertGetId([
                'owner_id' => $owner->id,
                'name' => 'Demo Pharmacy',
                'registration_number' => 'DEMO-001',
                'contact_email' => $owner->email,
                'status' => 'approved',
                'approved_by' => $admin->id,
                'approved_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            $branchId = DB::table('pharmacy_branches')->insertGetId([
                'pharmacy_id' => $pharmacyId,
                'name' => 'Demo Branch',
                'address' => 'Sample address, Dhaka',
                'listing_status' => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            DB::table('branch_staff')->insert([
                'branch_id' => $branchId,
                'user_id' => $staff->id,
                'is_active' => true,
                'assigned_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            $itemId = DB::table('inventory_items')->insertGetId([
                'pharmacy_id' => $pharmacyId,
                'branch_id' => $branchId,
                'medicine_name' => 'Demo Medicine A',
                'pack_unit' => 'Box',
                'displayed_price' => 50.00,
                'available_quantity' => 10,
                'revision' => 0,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            foreach ([3, 12, 1] as $quantity) {
                DB::table('pickup_requests')->insert([
                    'medicine_search_id' => null,
                    'branch_id' => $branchId,
                    'inventory_item_id' => $itemId,
                    'customer_id' => $customer->id,
                    'requested_quantity' => $quantity,
                    'status' => 'pending',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        });

        $this->info('Demo accounts created successfully.');

        foreach ($emails as $email) {
            $this->line($email);
        }

        $this->info(
            'Use your chosen password for all demo accounts.'
        );

        return self::SUCCESS;
    }

    private function account(
        string $name,
        string $email,
        string $password,
        string $role
    ): User {
        return User::forceCreate([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'role' => $role,
            'is_active' => true,
            'pickup_email_consent' => false,
        ]);
    }
}