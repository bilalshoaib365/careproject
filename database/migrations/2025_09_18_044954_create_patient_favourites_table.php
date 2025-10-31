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
        Schema::create('patient_favourites', function (Blueprint $table) {
            $table->id();
            $table->string('profile_img')->nullable();
            $table->string('user_name');
            $table->string('specialization')->nullable();
            $table->string('rating')->nullable();
            $table->string('no_of_feedback')->nullable();
            $table->string('city')->nullable();
            $table->string('country')->nullable();
            $table->string('price')->nullable();
            $table->integer('doctor_id');
             $table->integer('patient_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patient_favourites');
    }
};
