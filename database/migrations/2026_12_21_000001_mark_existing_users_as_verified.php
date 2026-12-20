<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Email verification is new. Accounts that already existed before it
     * (demo and team accounts) are treated as verified, so nobody is locked
     * out. Accounts registered from now on must verify their email.
     */
    public function up(): void
    {
        DB::table('users')
            ->whereNull('email_verified_at')
            ->update(['email_verified_at' => now()]);
    }

    public function down(): void
    {
        // Nothing to undo: we cannot tell which accounts were verified by this step.
    }
};
