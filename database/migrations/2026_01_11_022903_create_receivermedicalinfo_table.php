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
        Schema::create('receivermedicalinfo', function (Blueprint $table) {
            $table->id('receiver_medical_id'); 
            $table->foreignId('receiver_id')
                ->constrained('receivers', 'receiver_id')
                ->onDelete('cascade'); 
            $table->string('receiver_bloodtype');
            $table->string('receiver_height');
            $table->string('receiver_weight');
            $table->string('receiver_healthstatus');
            $table->date('receiver_lastcheckupdate');
            $table->string('receiver_bloodpressure');
            $table->text('receiver_remarks')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('receivermedicalinfo');
    }
};
