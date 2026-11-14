<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('branch_opening_hours', function (Blueprint $table) {
            $table->dropIndex(
                'branch_opening_hours_branch_id_day_of_week_index'
            );
        });
    }

    public function down(): void
    {
        Schema::table('branch_opening_hours', function (Blueprint $table) {
            $table->index(
                ['branch_id', 'day_of_week'],
                'branch_opening_hours_branch_id_day_of_week_index'
            );
        });
    }
};