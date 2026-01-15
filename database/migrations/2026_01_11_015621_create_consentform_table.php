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
        Schema::create('consentform', function (Blueprint $table) {
           $table->id('consent_id'); 
            $table->foreignId('donor_id')
                ->constrained('donors', 'donor_id')
                ->onDelete('cascade');
            $table->string('consentsigned');
            $table->string('witnessname');
            $table->string('relationship');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('consentform');
    }
};
