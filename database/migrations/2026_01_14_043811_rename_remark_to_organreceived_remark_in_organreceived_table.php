<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('organreceived', function (Blueprint $table) {
            // rename remark -> organreceived_remark
            $table->renameColumn('remark', 'organreceived_remark');
        });
    }

    public function down(): void
    {
        Schema::table('organreceived', function (Blueprint $table) {
            // rollback
            $table->renameColumn('organreceived_remark', 'remark');
        });
    }
};
