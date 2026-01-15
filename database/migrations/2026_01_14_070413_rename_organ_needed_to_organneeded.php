<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // rename the table
        Schema::rename('organ_needed', 'organneeded');
    }

    public function down(): void
    {
        Schema::rename('organneeded', 'organ_needed');
    }
};
