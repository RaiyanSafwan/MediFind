<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pickup_requests', function (Blueprint $table) {
            $table->foreignId('inventory_item_id')
                ->nullable()
                ->constrained('inventory_items')
                ->restrictOnDelete();

            $table->unsignedInteger('requested_quantity')
                ->nullable();

            $table->timestamp('expires_at')
                ->nullable();

            $table->index(['inventory_item_id', 'status']);
            $table->index(['status', 'expires_at']);
        });
    }

    public function down(): void
    {
        Schema::table('pickup_requests', function (Blueprint $table) {
            $table->dropForeign(['inventory_item_id']);

            $table->dropIndex(['inventory_item_id', 'status']);
            $table->dropIndex(['status', 'expires_at']);

            $table->dropColumn([
                'inventory_item_id',
                'requested_quantity',
                'expires_at',
            ]);
        });
    }
};
