<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pharmacies', function (Blueprint $table) {
            $table->string('phone', 20)->nullable();
            $table->text('address')->nullable();
            $table->string('city', 100)->nullable();
            $table->string('area', 100)->nullable();

            $table->string('trade_license_number', 100)->nullable();
            $table->string('trade_license_path')->nullable();

            $table->string('drug_license_number', 100)->nullable()->unique();
            $table->date('drug_license_expiry')->nullable();
            $table->string('drug_license_path')->nullable();

            $table->string('pharmacist_name')->nullable();

            $table->string('pharmacist_registration_number', 100)
                ->nullable();

            $table->time('opening_time')->nullable();
            $table->time('closing_time')->nullable();

            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            $table->timestamp('submitted_at')->nullable();

            $table->foreignId('reviewed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('reviewed_at')->nullable();

            $table->text('rejection_reason')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('pharmacies', function (Blueprint $table) {
            $table->dropForeign(['reviewed_by']);
            $table->dropUnique(['drug_license_number']);

            $table->dropColumn([
                'phone',
                'address',
                'city',
                'area',
                'trade_license_number',
                'trade_license_path',
                'drug_license_number',
                'drug_license_expiry',
                'drug_license_path',
                'pharmacist_name',
                'pharmacist_registration_number',
                'opening_time',
                'closing_time',
                'latitude',
                'longitude',
                'submitted_at',
                'reviewed_by',
                'reviewed_at',
                'rejection_reason',
            ]);
        });
    }
};
