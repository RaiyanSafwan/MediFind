<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
    public function up(): void {
        Schema::table('inventory_items', function(Blueprint $t) {
            $t->string('pack_unit',60)->default('unit');
            $t->decimal('displayed_price',10,2)->nullable();
            $t->unsignedInteger('revision')->default(0);
            $t->timestamp('removed_at')->nullable();
        });
        if (DB::getDriverName()==='sqlite') {
            foreach (['insert','update'] as $op) {
                DB::statement("CREATE TRIGGER inventory_nonnegative_$op BEFORE $op ON inventory_items WHEN NEW.available_quantity < 0 OR NEW.displayed_price < 0 BEGIN SELECT RAISE(ABORT, 'Negative amount'); END");
            }
        }
    }
    public function down(): void {
        if (DB::getDriverName()==='sqlite') {
            foreach (['insert','update'] as $op) DB::statement("DROP TRIGGER IF EXISTS inventory_nonnegative_$op");
        }
        Schema::table('inventory_items',fn(Blueprint $t)=>$t->dropColumn(['pack_unit','displayed_price','revision','removed_at']));
    }
};
