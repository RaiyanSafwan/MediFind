<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddUniqueSearchBranchToPickupRequestsTable extends Migration
{
    public function up(): void
    {
        Schema::table('pickup_requests', function (Blueprint $table) {
            if (Schema::hasColumn('pickup_requests', 'medicine_search_id') && Schema::hasColumn('pickup_requests', 'branch_id')) {
                $table->unique(['medicine_search_id', 'branch_id'], 'pickup_search_branch_unique');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pickup_requests', function (Blueprint $table) {
            $table->dropUnique('pickup_search_branch_unique');
        });
    }
}
