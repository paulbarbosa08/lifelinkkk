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
        Schema::create('donormedicalinfo', function (Blueprint $table) {
            $table->id('donor_medical_id'); 
            $table->foreignId('donor_id')
                ->constrained('donors', 'donor_id')
                ->onDelete('cascade'); 
            $table->string('donor_bloodtype');
            $table->string('donor_height');
            $table->string('donor_weight');
            $table->string('donor_healthstatus');
            $table->date('donor_lastcheckupdate');
            $table->string('donor_bloodpressure');
            $table->text('donor_remarks')->nullable();
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('donormedicalinfo');
    }
};
