
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventories', function (Blueprint $table) {
            $table->id();

            $table->foreignId('branch_id')
                ->constrained('pharmacy_branches')
                ->restrictOnDelete();

            $table->foreignId('medicine_pack_id')
                ->constrained('medicine_packs')
                ->restrictOnDelete();

            $table->decimal('displayed_price', 12, 2);

            $table->unsignedInteger('low_stock_threshold')
                ->default(5);

            $table->timestamp('last_stock_updated_at')
                ->nullable();

            $table->boolean('is_listed')
                ->default(true);

            $table->timestamps();


            $table->unique(
            ['id', 'branch_id', 'medicine_pack_id'],
            'inventory_id_branch_pack_unique'
            );


            $table->unique(
                ['branch_id', 'medicine_pack_id'],
                'inventory_branch_pack_unique'
            );

            $table->index(
                [
                    'medicine_pack_id',
                    'is_listed',
                    'last_stock_updated_at'
                ],
                'inventory_search_index'
            );
        });

        DB::statement(
            'ALTER TABLE inventories
             ADD CONSTRAINT chk_inventory_price
             CHECK (displayed_price >= 0)'
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('inventories');
    }
};
