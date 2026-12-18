<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $this->addChecks(true);

        $this->dropCheck('chk_pickup_request_status');
        $this->dropCheck('chk_pickup_status_timestamps');
    }

    public function down(): void
    {
        if (DB::table('pickup_requests')
            ->where('status', 'ready_for_confirmation')
            ->exists()) {
            throw new RuntimeException(
                'Resolve ready-for-confirmation requests before rollback.'
            );
        }

        $this->addChecks(false);

        $this->dropCheck('chk_pickup_request_status_extended');
        $this->dropCheck('chk_pickup_status_timestamps_extended');
    }

    private function addChecks(bool $extended): void
    {
        $suffix = $extended ? '_extended' : '';

        $readinessStatus = $extended
            ? ", 'ready_for_confirmation'"
            : '';

        $readinessRule = $extended
            ? "OR (
                status = 'ready_for_confirmation'
                AND reviewed_by IS NOT NULL
                AND reviewed_at IS NOT NULL
                AND confirmed_at IS NULL
            )"
            : '';

        DB::statement("
            ALTER TABLE pickup_requests
            ADD CONSTRAINT chk_pickup_request_status{$suffix}
            CHECK (
                status IN (
                    'pending',
                    'confirmed',
                    'ready',
                    'collected',
                    'expired',
                    'cancelled',
                    'declined'
                    {$readinessStatus}
                )
            )
        ");

        DB::statement("
            ALTER TABLE pickup_requests
            ADD CONSTRAINT chk_pickup_status_timestamps{$suffix}
            CHECK (
                (
                    status = 'pending'
                    AND reviewed_by IS NULL
                    AND reviewed_at IS NULL
                    AND confirmed_at IS NULL
                )
                OR (
                    status IN ('confirmed', 'ready', 'collected')
                    AND reviewed_by IS NOT NULL
                    AND reviewed_at IS NOT NULL
                    AND confirmed_at IS NOT NULL
                )
                OR (
                    status = 'declined'
                    AND reviewed_by IS NOT NULL
                    AND reviewed_at IS NOT NULL
                    AND confirmed_at IS NULL
                )
                OR status IN ('expired', 'cancelled')
                {$readinessRule}
            )
        ");
    }

    private function dropCheck(string $name): void
    {
        $version = DB::selectOne(
            'SELECT VERSION() AS version'
        )->version;

        $syntax = stripos($version, 'MariaDB') !== false
            ? 'DROP CONSTRAINT'
            : 'DROP CHECK';

        DB::statement(
            "ALTER TABLE pickup_requests {$syntax} {$name}"
        );
    }
};
