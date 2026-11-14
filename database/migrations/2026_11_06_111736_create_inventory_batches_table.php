
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventory_batches', function (Blueprint $table) {
            $table->id();

            $table->foreignId('inventory_id')
                ->constrained('inventories')
                ->restrictOnDelete();

            $table->string('batch_number', 100);

            $table->unsignedInteger('quantity_on_hand')
                ->default(0);

            $table->date('expiry_date')
                ->nullable();

            $table->timestamp('received_at')
                ->nullable();

            $table->timestamps();


            $table->unique(
            ['id', 'inventory_id'],
            'inventory_batch_parent_unique'
            );


            $table->unique(
                ['inventory_id', 'batch_number'],
                'inventory_batch_unique'
            );

            $table->index(
                ['expiry_date', 'quantity_on_hand'],
                'inventory_batch_expiry_index'
            );
        });

        DB::statement(
            'ALTER TABLE inventory_batches
             ADD CONSTRAINT chk_batch_quantity
             CHECK (quantity_on_hand >= 0)'
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_batches');
    }
};
