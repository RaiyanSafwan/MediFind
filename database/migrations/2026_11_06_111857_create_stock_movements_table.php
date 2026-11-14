
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();

            $table->foreignId('inventory_batch_id')
                ->constrained('inventory_batches')
                ->restrictOnDelete();

            $table->foreignId('performed_by')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('movement_type', 30);

            $table->integer('quantity_change');

            $table->unsignedInteger('quantity_before');

            $table->unsignedInteger('quantity_after');

            $table->string('reference_type', 100)
                ->nullable();

            $table->unsignedBigInteger('reference_id')
                ->nullable();

            $table->text('notes')
                ->nullable();

            $table->timestamp('created_at')
                ->useCurrent();

            $table->index(
                ['inventory_batch_id', 'created_at'],
                'stock_movement_history_index'
            );

            $table->index(
                ['reference_type', 'reference_id'],
                'stock_movement_reference_index'
            );
        });

        DB::statement(
            'ALTER TABLE stock_movements
             ADD CONSTRAINT chk_stock_movement_balance
             CHECK (
                 quantity_after =
                 quantity_before + quantity_change
             )'
        );

        DB::statement(
            "ALTER TABLE stock_movements
             ADD CONSTRAINT chk_stock_movement_type
             CHECK (
                 movement_type IN (
                     'restock',
                     'sale',
                     'adjustment',
                     'expired',
                     'damaged'
                 )
             )"
        );

        DB::statement(
            "ALTER TABLE stock_movements
             ADD CONSTRAINT chk_stock_movement_direction
             CHECK (
                 (
                     movement_type = 'restock'
                     AND quantity_change > 0
                 )
                 OR
                 (
                     movement_type IN (
                         'sale',
                         'expired',
                         'damaged'
                     )
                     AND quantity_change < 0
                 )
                 OR
                 (
                     movement_type = 'adjustment'
                     AND quantity_change <> 0
                 )
             )"
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};
