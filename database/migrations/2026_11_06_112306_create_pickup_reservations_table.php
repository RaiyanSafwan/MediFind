
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pickup_reservations', function (Blueprint $table) {
            $table->id();

            // Requested pickup item and parent request
            $table->unsignedBigInteger('pickup_request_item_id');
            $table->unsignedBigInteger('pickup_request_id');

            // Selected pharmacy branch and exact medicine pack
            $table->unsignedBigInteger('branch_id');
            $table->unsignedBigInteger('medicine_pack_id');

            // Actual inventory listing and stock batch
            $table->unsignedBigInteger('inventory_id');
            $table->unsignedBigInteger('inventory_batch_id');

            $table->unsignedInteger('reserved_quantity');

            $table->string('status', 30)->default('active');


            $table->timestamp('reserved_at')->useCurrent();
            $table->timestamp('released_at')->nullable();
            $table->timestamp('fulfilled_at')->nullable();


            $table->timestamps();

            // Ensure the item belongs to the request and pack
            $table->foreign(
                [
                    'pickup_request_item_id',
                    'pickup_request_id',
                    'medicine_pack_id'
                ],
                'reservation_item_identity_fk'
            )
                ->references([
                    'id',
                    'pickup_request_id',
                    'medicine_pack_id'
                ])
                ->on('pickup_request_items')
                ->restrictOnDelete();

            // Ensure the request belongs to the selected branch
            $table->foreign(
                ['pickup_request_id', 'branch_id'],
                'reservation_request_branch_fk'
            )
                ->references(['id', 'branch_id'])
                ->on('pickup_requests')
                ->restrictOnDelete();

            // Ensure the inventory matches branch and pack
            $table->foreign(
                ['inventory_id', 'branch_id', 'medicine_pack_id'],
                'reservation_inventory_identity_fk'
            )
                ->references(['id', 'branch_id', 'medicine_pack_id'])
                ->on('inventories')
                ->restrictOnDelete();

            // Ensure the batch belongs to that inventory
            $table->foreign(
                ['inventory_batch_id', 'inventory_id'],
                'reservation_batch_inventory_fk'
            )
                ->references(['id', 'inventory_id'])
                ->on('inventory_batches')
                ->restrictOnDelete();

            $table->unique(
                ['pickup_request_item_id', 'inventory_batch_id'],
                'pickup_item_batch_unique'
            );

            $table->index(
                ['inventory_batch_id', 'status'],
                'reservation_batch_status_index'
            );
        });

        DB::statement(
            'ALTER TABLE pickup_reservations
             ADD CONSTRAINT chk_reserved_quantity
             CHECK (reserved_quantity > 0)'
        );

        DB::statement(
            "ALTER TABLE pickup_reservations
             ADD CONSTRAINT chk_reservation_status
             CHECK (status IN ('active', 'released', 'fulfilled'))"
        );

        DB::statement(
            "ALTER TABLE pickup_reservations
             ADD CONSTRAINT chk_reservation_lifecycle
             CHECK (
                (status = 'active' AND released_at IS NULL AND fulfilled_at IS NULL)
                OR
                (status = 'released' AND released_at IS NOT NULL AND fulfilled_at IS NULL)
                OR
                (status = 'fulfilled' AND released_at IS NULL AND fulfilled_at IS NOT NULL)
             )"
        );

    }

    public function down(): void
    {
        Schema::dropIfExists('pickup_reservations');
    }
};
