
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notification_attempts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('notification_id')
                ->constrained('notifications')
                ->restrictOnDelete();

            $table->string('provider', 50)
                ->default('resend');

            $table->unsignedInteger('attempt_number');

            $table->string('status', 30)
                ->default('pending');

            $table->string('provider_message_id')
                ->nullable();

            $table->unsignedSmallInteger('http_status_code')
                ->nullable();

            $table->text('error_message')
                ->nullable();

            $table->timestamp('attempted_at')
                ->useCurrent();

            $table->timestamps();

            $table->unique(
                ['notification_id', 'attempt_number'],
                'notification_attempt_sequence_unique'
            );

            $table->index(
                ['provider', 'provider_message_id'],
                'notification_provider_message_index'
            );
        });

        DB::statement(
            'ALTER TABLE notification_attempts
             ADD CONSTRAINT chk_notification_attempt_number
             CHECK (attempt_number > 0)'
        );

        DB::statement(
            "ALTER TABLE notification_attempts
             ADD CONSTRAINT chk_notification_attempt_status
             CHECK (
                 status IN (
                     'pending',
                     'sent',
                     'failed'
                 )
             )"
        );

        DB::statement(
            "ALTER TABLE notification_attempts
             ADD CONSTRAINT chk_notification_provider
             CHECK (provider IN ('resend'))"
        );

        DB::statement(
            'ALTER TABLE notification_attempts
             ADD CONSTRAINT chk_notification_http_status
             CHECK (
                 http_status_code IS NULL
                 OR http_status_code BETWEEN 100 AND 599
             )'
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('notification_attempts');
    }
};
