<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1) Clean existing data first (avoid truncation)
        DB::table('donormedicalinfo')
            ->whereNull('donor_remarks')
            ->update(['donor_remarks' => 'accepted']);

        // If donor_remarks previously stored free-text, normalize it:
        DB::table('donormedicalinfo')
            ->whereNotIn('donor_remarks', ['accepted', 'rejected'])
            ->update(['donor_remarks' => 'accepted']);

        // 2) Now safely modify column type + default
        DB::statement("
            ALTER TABLE `donormedicalinfo`
            MODIFY `donor_remarks` VARCHAR(20) NOT NULL DEFAULT 'accepted'
        ");
    }

    public function down(): void
    {
        // Optional rollback: revert back to TEXT nullable
        DB::statement("
            ALTER TABLE `donormedicalinfo`
            MODIFY `donor_remarks` TEXT NULL
        ");
    }
};
