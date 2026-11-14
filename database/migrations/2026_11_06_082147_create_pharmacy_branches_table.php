
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pharmacy_branches', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pharmacy_id')
                ->constrained('pharmacies')
                ->restrictOnDelete();

            $table->string('name', 150);

            $table->text('address');

            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            $table->string('location_source', 30)
                ->nullable();

            $table->timestamp('location_verified_at')
                ->nullable();

            $table->string('contact_phone', 30)
                ->nullable();

            $table->string('contact_email')
                ->nullable();

            $table->string('listing_status', 30)
                ->default('draft');

            $table->timestamps();

            $table->index(['pharmacy_id', 'listing_status']);
            $table->index('location_verified_at');
        });

        DB::statement(
            "ALTER TABLE pharmacy_branches
            ADD CONSTRAINT chk_branch_listing_status
            CHECK (listing_status IN ('draft', 'active', 'inactive', 'suspended'))"
        );

        DB::statement(
            "ALTER TABLE pharmacy_branches
            ADD CONSTRAINT chk_branch_latitude
            CHECK (latitude IS NULL OR latitude BETWEEN -90 AND 90)"
        );

        DB::statement(
            "ALTER TABLE pharmacy_branches
            ADD CONSTRAINT chk_branch_longitude
            CHECK (longitude IS NULL OR longitude BETWEEN -180 AND 180)"
        );

        DB::statement(
            "ALTER TABLE pharmacy_branches
            ADD CONSTRAINT chk_branch_coordinate_pair
            CHECK (
                (latitude IS NULL AND longitude IS NULL)
                OR
                (latitude IS NOT NULL AND longitude IS NOT NULL)
                )"
        );

        DB::statement(
            "ALTER TABLE pharmacy_branches
            ADD CONSTRAINT chk_branch_location_source
            CHECK (location_source IS NULL OR location_source IN ('nominatim', 'manual', 'admin'))"
        );

        DB::statement(
            "ALTER TABLE pharmacy_branches
            ADD CONSTRAINT chk_branch_location_verification
            CHECK (
                (location_verified_at IS NULL OR (latitude IS NOT NULL AND longitude IS NOT NULL AND location_source IS NOT NULL))
                )"
        );

    }

    public function down(): void
    {
        Schema::dropIfExists('pharmacy_branches');
    }
};
