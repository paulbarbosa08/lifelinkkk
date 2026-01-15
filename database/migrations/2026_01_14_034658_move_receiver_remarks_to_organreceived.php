<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1) Add remark column to organreceived
        Schema::table('organreceived', function (Blueprint $table) {
            $table->string('remark')->default('completed')->after('date_received');
        });

        // 2) Remove receiver_remarks from receivermedicalinfo (if exists)
        Schema::table('receivermedicalinfo', function (Blueprint $table) {
            if (Schema::hasColumn('receivermedicalinfo', 'receiver_remarks')) {
                $table->dropColumn('receiver_remarks');
            }
        });
    }

    public function down(): void
    {
        // rollback: add receiver_remarks back
        Schema::table('receivermedicalinfo', function (Blueprint $table) {
            $table->text('receiver_remarks')->nullable();
        });

        // rollback: remove remark from organreceived
        Schema::table('organreceived', function (Blueprint $table) {
            $table->dropColumn('remark');
        });
    }
};
