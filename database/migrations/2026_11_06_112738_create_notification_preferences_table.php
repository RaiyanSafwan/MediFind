
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notification_preferences', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->boolean('email_enabled')
                ->default(false);

            $table->boolean('pickup_updates')
                ->default(false);

            $table->boolean('availability_updates')
                ->default(false);

            $table->boolean('expiry_updates')
                ->default(false);

            $table->timestamp('consented_at')
                ->nullable();

            $table->timestamps();

            $table->unique('user_id');
        });

        DB::statement(
            'ALTER TABLE notification_preferences
             ADD CONSTRAINT chk_notification_email_consent
             CHECK (
                 email_enabled = 0
                 OR consented_at IS NOT NULL
             )'
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('notification_preferences');
    }
};
