
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pharmacy_registration_requests', function (Blueprint $table) {
            $table->id();

            $table->foreignId('applicant_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('pharmacy_name', 150);

            $table->string('registration_number', 100)
                ->nullable();

            $table->string('contact_email')
                ->nullable();

            $table->string('contact_phone', 30)
                ->nullable();

            $table->text('address');

            $table->string('status', 30)
                ->default('pending');

            $table->foreignId('reviewed_by')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamp('reviewed_at')
                ->nullable();

            $table->text('review_notes')
                ->nullable();

            $table->foreignId('pharmacy_id')
                ->nullable()
                ->constrained('pharmacies')
                ->restrictOnDelete();

            $table->timestamps();

            $table->index(
                ['applicant_id', 'status']
            );

            $table->index(
                ['status', 'created_at']
            );
        });

        DB::statement(
            "ALTER TABLE pharmacy_registration_requests
             ADD CONSTRAINT chk_pharmacy_registration_status
             CHECK (
                 status IN (
                     'pending',
                     'approved',
                     'rejected'
                 )
             )"
        );

        DB::statement(
            "ALTER TABLE pharmacy_registration_requests
             ADD CONSTRAINT chk_pharmacy_registration_review
             CHECK (
                 (
                     status = 'pending'
                     AND reviewed_by IS NULL
                     AND reviewed_at IS NULL
                     AND pharmacy_id IS NULL
                 )
                 OR
                 (
                     status = 'approved'
                     AND reviewed_by IS NOT NULL
                     AND reviewed_at IS NOT NULL
                     AND pharmacy_id IS NOT NULL
                 )
                 OR
                 (
                     status = 'rejected'
                     AND reviewed_by IS NOT NULL
                     AND reviewed_at IS NOT NULL
                     AND pharmacy_id IS NULL
                 )
             )"
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('pharmacy_registration_requests');
    }
};
