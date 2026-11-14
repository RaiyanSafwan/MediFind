
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('system_settings', function (Blueprint $table) {
            $table->id();

            $table->string('key', 100)->unique();

            $table->text('value');

            $table->string('type', 20);

            $table->string('description')
                ->nullable();

            $table->foreignId('updated_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();
        });

        DB::statement(
            "ALTER TABLE system_settings
             ADD CONSTRAINT chk_system_setting_type
             CHECK (
                 type IN (
                     'string',
                     'integer',
                     'boolean',
                     'json'
                 )
             )"
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('system_settings');
    }
};
