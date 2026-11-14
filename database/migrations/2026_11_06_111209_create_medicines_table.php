
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medicines', function (Blueprint $table) {
            $table->id();

            $table->foreignId('generic_id')
                ->constrained('medicine_generics')
                ->restrictOnDelete();

            $table->foreignId('manufacturer_id')
                ->constrained('manufacturers')
                ->restrictOnDelete();

            $table->string('brand_name', 200);
            $table->string('strength', 100);
            $table->string('dosage_form', 100);

            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->index('brand_name');
            $table->index(['generic_id', 'strength', 'dosage_form']);

            $table->unique(
                [
                    'manufacturer_id',
                    'brand_name',
                    'strength',
                    'dosage_form'
                ],
                'medicines_variant_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medicines');
    }
};
