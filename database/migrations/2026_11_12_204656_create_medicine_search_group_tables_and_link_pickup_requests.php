
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | 1. Medicine Searches
        |--------------------------------------------------------------------------
        */

        Schema::create('medicine_searches', function (Blueprint $table) {
            $table->id();

            $table->foreignId('customer_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('status', 30)->default('submitted');

            $table->unsignedTinyInteger('max_pharmacies')->default(2);

            $table->timestamp('submitted_at')->useCurrent();

            $table->timestamp('completed_at')->nullable();

            $table->timestamps();

            $table->unique(
                ['id', 'customer_id'],
                'medicine_search_customer_unique'
            );

            $table->index(
                ['customer_id', 'created_at'],
                'medicine_search_customer_history_index'
            );
        });

        DB::statement("
            ALTER TABLE medicine_searches
            ADD CONSTRAINT chk_medicine_search_status
            CHECK (
                status IN (
                    'submitted',
                    'results_ready',
                    'pickup_requested',
                    'completed',
                    'cancelled'
                )
            )
        ");

        DB::statement("
            ALTER TABLE medicine_searches
            ADD CONSTRAINT chk_medicine_search_max_pharmacies
            CHECK (max_pharmacies BETWEEN 1 AND 2)
        ");

        DB::statement("
            ALTER TABLE medicine_searches
            ADD CONSTRAINT chk_medicine_search_completion
            CHECK (
                (status = 'completed' AND completed_at IS NOT NULL)
                OR
                (status <> 'completed' AND completed_at IS NULL)
            )
        ");

        /*
        |--------------------------------------------------------------------------
        | 2. Medicine Search Items
        |--------------------------------------------------------------------------
        */

        Schema::create('medicine_search_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('medicine_search_id')
                ->constrained('medicine_searches')
                ->cascadeOnDelete();

            $table->foreignId('medicine_pack_id')
                ->nullable()
                ->constrained('medicine_packs')
                ->restrictOnDelete();

            $table->string('entered_medicine_name', 200);
            $table->string('entered_strength', 100)->nullable();
            $table->string('entered_dosage_form', 100)->nullable();
            $table->string('entered_pack_unit', 100)->nullable();

            $table->unsignedInteger('requested_quantity');

            $table->timestamps();

            $table->unique(
                ['id', 'medicine_search_id'],
                'medicine_search_item_identity_unique'
            );

            $table->unique(
                ['id', 'medicine_search_id', 'medicine_pack_id'],
                'medicine_search_item_pack_identity_unique'
            );

            $table->index(
                ['medicine_search_id', 'medicine_pack_id'],
                'medicine_search_item_pack_index'
            );
        });

        DB::statement("
            ALTER TABLE medicine_search_items
            ADD CONSTRAINT chk_search_item_quantity
            CHECK (requested_quantity > 0)
        ");

        /*
        |--------------------------------------------------------------------------
        | 3. Link Pickup Requests to Medicine Searches
        |--------------------------------------------------------------------------
        */

        Schema::table('pickup_requests', function (Blueprint $table) {
            $table->unsignedBigInteger('medicine_search_id')
                ->after('id');

            $table->unique(
                ['id', 'medicine_search_id'],
                'pickup_request_search_unique'
            );

            $table->foreign(
                ['medicine_search_id', 'customer_id'],
                'pickup_request_search_customer_fk'
            )
                ->references(['id', 'customer_id'])
                ->on('medicine_searches')
                ->restrictOnDelete();
        });

        /*
        |--------------------------------------------------------------------------
        | 4. Link Pickup Request Items to Original Search Items
        |--------------------------------------------------------------------------
        */

        Schema::table('pickup_request_items', function (Blueprint $table) {
            $table->unsignedBigInteger('medicine_search_id')
                ->after('pickup_request_id');

            $table->unsignedBigInteger('medicine_search_item_id')
                ->after('medicine_search_id');

            $table->foreign(
                ['pickup_request_id', 'medicine_search_id'],
                'pickup_item_request_search_fk'
            )
                ->references(['id', 'medicine_search_id'])
                ->on('pickup_requests')
                ->restrictOnDelete();

            $table->foreign(
                ['medicine_search_item_id', 'medicine_search_id'],
                'pickup_item_search_item_fk'
            )
                ->references(['id', 'medicine_search_id'])
                ->on('medicine_search_items')
                ->restrictOnDelete();

            $table->foreign(
                [
                    'medicine_search_item_id',
                    'medicine_search_id',
                    'medicine_pack_id'
                ],
                'pickup_item_exact_pack_fk'
            )
                ->references([
                    'id',
                    'medicine_search_id',
                    'medicine_pack_id'
                ])
                ->on('medicine_search_items')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        /*
        |--------------------------------------------------------------------------
        | 1. Remove Pickup Request Item Foreign Keys
        |--------------------------------------------------------------------------
        */

        Schema::table('pickup_request_items', function (Blueprint $table) {
            $table->dropForeign('pickup_item_exact_pack_fk');

            $table->dropForeign('pickup_item_request_search_fk');

            $table->dropForeign('pickup_item_search_item_fk');

            $table->dropColumn([
                'medicine_search_id',
                'medicine_search_item_id'
            ]);
        });

        /*
        |--------------------------------------------------------------------------
        | 2. Remove Pickup Request Foreign Key
        |--------------------------------------------------------------------------
        */

        Schema::table('pickup_requests', function (Blueprint $table) {
            $table->dropForeign(
                'pickup_request_search_customer_fk'
            );

            $table->dropUnique(
                'pickup_request_search_unique'
            );

            $table->dropColumn('medicine_search_id');
        });

        /*
        |--------------------------------------------------------------------------
        | 3. Remove New Tables
        |--------------------------------------------------------------------------
        */

        Schema::dropIfExists('medicine_search_items');

        Schema::dropIfExists('medicine_searches');
    }
};
