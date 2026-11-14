
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pickup_request_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pickup_request_id')
                ->constrained('pickup_requests')
                ->restrictOnDelete();

            $table->foreignId('medicine_pack_id')
                ->constrained('medicine_packs')
                ->restrictOnDelete();

            $table->unsignedInteger('requested_quantity');

            $table->decimal('reported_unit_price', 12, 2)
                ->nullable();

            $table->timestamps();

            $table->unique(
                ['id', 'pickup_request_id', 'medicine_pack_id'],
                'pickup_item_request_pack_unique'
            );

            $table->unique(
                ['pickup_request_id', 'medicine_pack_id'],
                'pickup_request_pack_unique'
            );
        });

        DB::statement(
            'ALTER TABLE pickup_request_items
             ADD CONSTRAINT chk_pickup_requested_quantity
             CHECK (
                 requested_quantity > 0
             )'
        );

        DB::statement(
            'ALTER TABLE pickup_request_items
             ADD CONSTRAINT chk_pickup_reported_price
             CHECK (
                 reported_unit_price IS NULL
                 OR reported_unit_price >= 0
             )'
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('pickup_request_items');
    }
};
