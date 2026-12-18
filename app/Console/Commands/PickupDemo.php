<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PickupDemo extends Command
{
    protected $signature = 'pickups:demo';
    protected $description = 'Create local sample accounts, inventory and submitted pickup requests';

    public function handle(): int
    {
        if (! app()->environment('local')) {
            $this->error('Run this demo in the local environment.');
            return self::FAILURE;
        }

        $owner = 'owner@pickup-demo.test';
        $staff = 'staff@pickup-demo.test';
        $customer = 'customer@pickup-demo.test';

        if (User::whereIn('email', [$owner, $staff, $customer])->exists()) {
            $this->warn('Demo account emails already exist. Existing accounts and requests were kept.');
            return self::SUCCESS;
        }

        $password = $this->secret('Choose a password for the staff and customer demo logins (at least 8 characters)');
        if (! is_string($password) || strlen($password) < 8 || strlen($password) > 72) {
            $this->error('Choose a password between 8 and 72 bytes.');
            return self::FAILURE;
        }

        DB::transaction(function () use ($owner, $staff, $customer, $password) {
            $ownerUser = $this->account('Demo shop owner', $owner, Str::random(40), 'owner');
            $staffUser = $this->account('Demo pharmacy staff', $staff, $password, 'customer');
            $buyer = $this->account('Demo pickup customer', $customer, $password, 'customer');

            $now = now();
            $shopId = DB::table('pharmacies')->insertGetId([
                'owner_id' => $ownerUser->id, 'name' => 'Pickup Demo Pharmacy',
                'phone' => '00000000000', 'address' => 'Demo address', 'city' => 'Dhaka', 'area' => 'Demo area',
                'trade_license_number' => 'PICKUP-DEMO-TRADE', 'trade_license_path' => '',
                'drug_license_number' => 'PICKUP-DEMO-DRUG', 'drug_license_path' => '',
                'drug_license_expiry' => $now->copy()->addYear()->toDateString(), 'status' => 'approved',
                'submitted_at' => $now, 'created_at' => $now, 'updated_at' => $now,
            ]);
            DB::table('pharmacy_staff')->insert(['pharmacy_id' => $shopId, 'user_id' => $staffUser->id]);

            $itemId = DB::table('inventory_items')->insertGetId([
                'pharmacy_id' => $shopId, 'medicine_name' => 'Demo item A', 'available_quantity' => 10,
                'created_at' => $now, 'updated_at' => $now,
            ]);
            foreach ([3, 12, 1] as $quantity) {
                DB::table('pickup_requests')->insert([
                    'customer_id' => $buyer->id, 'inventory_item_id' => $itemId, 'requested_quantity' => $quantity,
                    'created_at' => $now, 'updated_at' => $now,
                ]);
            }
        });

        $this->info('Demo created. Use your chosen password for both logins.');
        $this->line('Staff: '.$staff);
        $this->line('Customer: '.$customer);
        return self::SUCCESS;
    }

    private function account(string $name, string $email, string $password, string $role): User
    {
        $user = new User(compact('name', 'email', 'password'));
        $user->role = $role;
        $user->save();
        return $user;
    }
}
