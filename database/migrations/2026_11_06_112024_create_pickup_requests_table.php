
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pickup_requests', function (Blueprint $table) {
            $table->id();

            $table->foreignId('customer_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('branch_id')
                ->constrained('pharmacy_branches')
                ->restrictOnDelete();

            $table->string('status', 30)
                ->default('pending');

            $table->foreignId('reviewed_by')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamp('reviewed_at')
                ->nullable();

            $table->timestamp('confirmed_at')
                ->nullable();

            $table->text('decline_reason')
                ->nullable();

            $table->text('customer_notes')
                ->nullable();

            $table->timestamps();

            $table->unique(
                ['id', 'branch_id'],
                'pickup_request_branch_unique'
            );

            $table->index(
                ['branch_id', 'status', 'created_at'],
                'pickup_branch_status_index'
            );

            $table->index(
                ['customer_id', 'created_at'],
                'pickup_customer_history_index'
            );
        });

        DB::statement(
            "ALTER TABLE pickup_requests
             ADD CONSTRAINT chk_pickup_request_status
             CHECK (
                 status IN (
                     'pending',
                     'confirmed',
                     'ready',
                     'collected',
                     'expired',
                     'cancelled',
                     'declined'
                 )
             )"
        );

        DB::statement(
            'ALTER TABLE pickup_requests
             ADD CONSTRAINT chk_pickup_review_pair
             CHECK (
                 (reviewed_by IS NULL AND reviewed_at IS NULL)
                 OR
                 (reviewed_by IS NOT NULL AND reviewed_at IS NOT NULL)
             )'
        );

        DB::statement(
            "ALTER TABLE pickup_requests
             ADD CONSTRAINT chk_pickup_status_timestamps
             CHECK (
                 (
                     status = 'pending'
                     AND reviewed_by IS NULL
                     AND reviewed_at IS NULL
                     AND confirmed_at IS NULL
                 )
                 OR
                 (
                     status IN ('confirmed', 'ready', 'collected')
                     AND reviewed_by IS NOT NULL
                     AND reviewed_at IS NOT NULL
                     AND confirmed_at IS NOT NULL
                 )
                 OR
                 (
                     status = 'declined'
                     AND reviewed_by IS NOT NULL
                     AND reviewed_at IS NOT NULL
                     AND confirmed_at IS NULL
                 )
                 OR
                 (
                     status IN ('expired', 'cancelled')
                 )
             )"
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('pickup_requests');
    }
};
