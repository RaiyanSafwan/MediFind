<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

return new class extends Migration
{
    public function up(): void
    {
        $this->changeSearchColumn(true);
    }

    public function down(): void
    {
        if (DB::table('pickup_requests')
            ->whereNull('medicine_search_id')
            ->exists()) {
            throw new RuntimeException(
                'Direct pickup requests exist. Resolve them before rollback.'
            );
        }

        $this->changeSearchColumn(false);
    }

    private function changeSearchColumn(bool $nullable): void
    {
        Schema::table('pickup_request_items', function (Blueprint $table) {
            $table->dropForeign('pickup_item_request_search_fk');
        });

        Schema::table('pickup_requests', function (Blueprint $table) {
            $table->dropForeign('pickup_request_search_customer_fk');
        });

        Schema::table('pickup_requests', function (Blueprint $table) use ($nullable) {
            $table->unsignedBigInteger('medicine_search_id')
                ->nullable($nullable)
                ->change();
        });

        Schema::table('pickup_requests', function (Blueprint $table) {
            $table->foreign(
                ['medicine_search_id', 'customer_id'],
                'pickup_request_search_customer_fk'
            )
                ->references(['id', 'customer_id'])
                ->on('medicine_searches')
                ->restrictOnDelete();
        });

        Schema::table('pickup_request_items', function (Blueprint $table) {
            $table->foreign(
                ['pickup_request_id', 'medicine_search_id'],
                'pickup_item_request_search_fk'
            )
                ->references(['id', 'medicine_search_id'])
                ->on('pickup_requests')
                ->restrictOnDelete();
        });
    }
};
