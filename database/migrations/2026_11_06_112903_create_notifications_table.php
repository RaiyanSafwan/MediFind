
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('type', 50);

            $table->string('channel', 30)
                ->default('email');

            $table->string('subject')
                ->nullable();

            $table->text('message');

            $table->string('status', 30)
                ->default('pending');

            $table->string('related_type', 100)
                ->nullable();

            $table->unsignedBigInteger('related_id')
                ->nullable();

            $table->timestamp('sent_at')
                ->nullable();

            $table->timestamp('read_at')
                ->nullable();

            $table->timestamps();

            $table->index(
                ['user_id', 'created_at'],
                'notifications_user_history_index'
            );

            $table->index(
                ['status', 'created_at'],
                'notifications_status_index'
            );

            $table->index(
                ['related_type', 'related_id'],
                'notifications_related_index'
            );
        });

        DB::statement(
            "ALTER TABLE notifications
             ADD CONSTRAINT chk_notification_channel
             CHECK (channel IN ('email'))"
        );

        DB::statement(
            "ALTER TABLE notifications
             ADD CONSTRAINT chk_notification_status
             CHECK (
                 status IN (
                     'pending',
                     'sent',
                     'failed',
                     'cancelled'
                 )
             )"
        );

        DB::statement(
            'ALTER TABLE notifications
             ADD CONSTRAINT chk_notification_sent_timestamp
             CHECK (
                 (status = \'sent\' AND sent_at IS NOT NULL)
                 OR
                 (status <> \'sent\' AND sent_at IS NULL)
             )'
        );

        DB::statement(
            'ALTER TABLE notifications
             ADD CONSTRAINT chk_notification_related_pair
             CHECK (
                 (related_type IS NULL AND related_id IS NULL)
                 OR
                 (related_type IS NOT NULL AND related_id IS NOT NULL)
             )'
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
