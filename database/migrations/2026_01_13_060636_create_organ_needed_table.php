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
        Schema::create('organneeded', function (Blueprint $table) {
            $table->id('organ_needed_id'); // Primary Key: organ_needed_id

            // Foreign key to receivers table
            $table->unsignedBigInteger('receiver_id');

            // Organ request details
            $table->string('organ_needed');
            $table->date('date_requested');

            // Priority and status
            $table->enum('urgency_level', ['Low', 'Medium', 'High'])->default('Medium');
            $table->enum('status', ['Waiting', 'Matched', 'Completed'])->default('Waiting');


            // FK constraint
            $table->foreign('receiver_id')
                  ->references('receiver_id')
                  ->on('receivers')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('organneeded');
    }
};
