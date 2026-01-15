<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('organdonated', function (Blueprint $table) {
            // remark belongs to the donation row
            $table->string('remark')->default('accepted')->after('organ_donated');
        });
    }

    public function down(): void
    {
        Schema::table('organdonated', function (Blueprint $table) {
            $table->dropColumn('remark');
        });
    }
};
