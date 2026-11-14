
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('availability_requests', function (Blueprint $table) {
            $table->id();

            $table->foreignId('customer_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('medicine_name', 200);

            $table->string('strength', 100);

            $table->string('dosage_form', 100);

            $table->string('pack_unit', 100);

            $table->unsignedInteger('required_quantity');

            $table->string('preferred_contact_method', 30);

            $table->string('contact_email')
                ->nullable();

            $table->string('contact_phone', 30)
                ->nullable();

            $table->boolean('notification_consent')
                ->default(false);

            $table->string('status', 30)
                ->default('open');

            $table->foreignId('matched_medicine_pack_id')
                ->nullable()
                ->constrained('medicine_packs')
                ->restrictOnDelete();

            $table->foreignId('matched_branch_id')
                ->nullable()
                ->constrained('pharmacy_branches')
                ->restrictOnDelete();


            $table->foreign(
                ['matched_branch_id', 'matched_medicine_pack_id'],
                'availability_inventory_match_fk'
            )
                ->references(['branch_id', 'medicine_pack_id'])
                ->on('inventories')
                ->restrictOnDelete();


            $table->timestamp('matched_at')
                ->nullable();

            $table->timestamp('closed_at')
                ->nullable();

            $table->timestamps();

            $table->index(
                ['status', 'created_at'],
                'availability_status_index'
            );

            $table->index(
                ['customer_id', 'created_at'],
                'availability_customer_index'
            );

            $table->index(
                ['medicine_name', 'strength'],
                'availability_medicine_index'
            );
        });

        DB::statement(
            'ALTER TABLE availability_requests
             ADD CONSTRAINT chk_availability_quantity
             CHECK (required_quantity > 0)'
        );

        DB::statement(
            "ALTER TABLE availability_requests
             ADD CONSTRAINT chk_availability_match_consistency
             CHECK (
                (matched_medicine_pack_id IS NULL AND matched_branch_id IS NULL AND matched_at IS NULL)
                OR
                (matched_medicine_pack_id IS NOT NULL AND matched_branch_id IS NOT NULL AND matched_at IS NOT NULL)
             )"
        );

        DB::statement(
            "ALTER TABLE availability_requests
             ADD CONSTRAINT chk_availability_status
             CHECK (status IN ('open', 'matched', 'closed', 'cancelled'))"
        );

        DB::statement(
            "ALTER TABLE availability_requests
             ADD CONSTRAINT chk_availability_status_timestamps
             CHECK (
                (status = 'open' AND matched_at IS NULL AND closed_at IS NULL)
                OR
                (status = 'matched' AND matched_at IS NOT NULL AND closed_at IS NULL)
                OR
                (status IN ('closed', 'cancelled') AND closed_at IS NOT NULL)
             )"
        );

        DB::statement(
            "ALTER TABLE availability_requests
             ADD CONSTRAINT chk_availability_contact_method
             CHECK (
                (preferred_contact_method IN ('email', 'phone'))
            )"
        );

        DB::statement(
            "ALTER TABLE availability_requests
             ADD CONSTRAINT chk_availability_contact_details
             CHECK (
                (preferred_contact_method = 'email' AND contact_email IS NOT NULL AND CHAR_LENGTH(TRIM(contact_email)) > 0)
                OR
                (preferred_contact_method = 'phone' AND contact_phone IS NOT NULL AND CHAR_LENGTH(TRIM(contact_phone)) > 0)
             )"
        );

    }

    public function down(): void
    {
        Schema::dropIfExists('availability_requests');
    }
};
