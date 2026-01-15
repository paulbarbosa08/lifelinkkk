<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('organdonated', function (Blueprint $table) {
            $table->id('donation_id'); 
            $table->foreignId('donor_id')
                ->constrained('donors', 'donor_id')
                ->onDelete('restrict'); 
            $table->foreignId('doctor_id')
                ->constrained('doctors', 'doctor_id')
                ->onDelete('restrict'); 
            $table->string('organ_donated');
            $table->date('date_donation');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('organdonated');
    }
};
