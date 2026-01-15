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
        Schema::create('organreceived', function (Blueprint $table) {
            $table->id('organreceived_id'); 
            $table->foreignId('receiver_id')
                ->constrained('receivers', 'receiver_id')
                ->onDelete('restrict'); 
            $table->string('organ_received');
            $table->date('date_received');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('organreceived');
    }
};
