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
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email');
            $table->string('number');
            $table->string('address');
            $table->integer('patient_id');
       $table->string('patient_name');
            $table->integer('doctor_id');
            $table->string('doctor_name');
            $table->string('date');
            $table->string('time');
            $table->string('purpose');
            $table->string('Consulting_fee')->nullable();
            $table->string('booking_fee');
            $table->string('total');
       $table->string('status');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
