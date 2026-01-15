<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::create('donors', function (Blueprint $table) {
            $table->id('donor_id'); 
            $table->string('donor_fullname');
            $table->integer('donor_age');
            $table->date('donor_dateofbirth');
            $table->string('donor_sex');
            $table->string('donor_address');
            $table->string('donor_contactno');
            $table->string('donor_email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('donors');
    }
};
