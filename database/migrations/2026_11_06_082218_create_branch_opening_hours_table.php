
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('branch_opening_hours', function (Blueprint $table) {
            $table->id();

            $table->foreignId('branch_id')
                ->constrained('pharmacy_branches')
                ->cascadeOnDelete();

            $table->unsignedTinyInteger('day_of_week');

            $table->time('opens_at')->nullable();
            $table->time('closes_at')->nullable();

            $table->boolean('is_closed')->default(false);

            $table->timestamps();


            $table->unique(
            ['branch_id', 'day_of_week'],
            'branch_opening_day_unique'
            );


            $table->index(['branch_id', 'day_of_week']);
        });

        DB::statement(
            'ALTER TABLE branch_opening_hours
            ADD CONSTRAINT chk_opening_day_range
            CHECK (day_of_week BETWEEN 0 AND 6)'
        );

        DB::statement(
            'ALTER TABLE branch_opening_hours
            ADD CONSTRAINT chk_opening_hours_consistency
            CHECK (
                (is_closed = 1 AND opens_at IS NULL AND closes_at IS NULL)
                OR (is_closed = 0 AND opens_at IS NOT NULL AND closes_at IS NOT NULL)
            )'
        );

    }

    public function down(): void
    {
        Schema::dropIfExists('branch_opening_hours');
    }
};
