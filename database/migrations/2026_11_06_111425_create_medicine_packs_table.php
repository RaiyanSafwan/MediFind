
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medicine_packs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('medicine_id')
                ->constrained('medicines')
                ->restrictOnDelete();

            $table->unsignedInteger('pack_quantity');

            $table->string('unit_name', 50);

            $table->string('pack_label', 100);

            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->unique(
                ['medicine_id', 'pack_quantity', 'unit_name'],
                'medicine_pack_identity_unique'
            );
        });

        DB::statement(
            'ALTER TABLE medicine_packs
             ADD CONSTRAINT chk_medicine_pack_quantity
             CHECK (pack_quantity > 0)'
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('medicine_packs');
    }
};
