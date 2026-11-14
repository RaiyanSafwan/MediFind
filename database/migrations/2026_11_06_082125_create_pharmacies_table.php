
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pharmacies', function (Blueprint $table) {
            $table->id();

            $table->foreignId('owner_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('name', 150);

            $table->string('registration_number', 100)
                ->nullable();

            $table->string('contact_email')
                ->nullable();

            $table->string('contact_phone', 30)
                ->nullable();

            $table->string('status', 30)
                ->default('pending');

            $table->foreignId('approved_by')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamp('approved_at')
                ->nullable();

            $table->timestamps();

            $table->index(['status', 'name']);
        });

        DB::statement(
            "ALTER TABLE pharmacies
             ADD CONSTRAINT chk_pharmacy_status
             CHECK (
                 status IN (
                     'pending',
                     'approved',
                     'rejected',
                     'suspended'
                 )
             )"
        );

        DB::statement(
            "ALTER TABLE pharmacies
             ADD CONSTRAINT chk_pharmacy_approval_consistency
             CHECK (
                 (
                     status = 'approved'
                     AND approved_by IS NOT NULL
                     AND approved_at IS NOT NULL
                 )
                 OR
                 (
                     status <> 'approved'
                 )
             )"
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('pharmacies');
    }
};
