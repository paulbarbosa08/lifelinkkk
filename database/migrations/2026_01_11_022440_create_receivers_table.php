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
        Schema::create('receivers', function (Blueprint $table) {
            $table->id('receiver_id'); 
            $table->string('receiver_fullname');
            $table->integer('receiver_age');
            $table->date('receiver_dateofbirth');
            $table->string('receiver_sex');
            $table->string('receiver_address');
            $table->string('receiver_contactno');
            $table->string('receiver_email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('receivers');
    }
};
