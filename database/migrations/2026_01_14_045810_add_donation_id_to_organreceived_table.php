<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('organreceived', function (Blueprint $table) {
            // Add donation_id (nullable for safety)
            $table->unsignedBigInteger('donation_id')->nullable()->after('organreceived_id');

            // FK to organdonated.donation_id
            $table->foreign('donation_id')
                ->references('donation_id')
                ->on('organdonated')
                ->onDelete('set null'); // if donation gets deleted later, keep record but nullify link
        });
    }

    public function down(): void
    {
        Schema::table('organreceived', function (Blueprint $table) {
            $table->dropForeign(['donation_id']);
            $table->dropColumn('donation_id');
        });
    }
};
