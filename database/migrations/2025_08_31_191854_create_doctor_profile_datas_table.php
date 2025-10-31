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
        Schema::create('doctor_profile_datas', function (Blueprint $table) {
            $table->id();
            $table->string('user_name');
$table->string('email');
$table->string('number')->nullable();
$table->string('gender')->nullable();
$table->string('date_of_birth')->nullable();
$table->string('profile_img')->nullable();
$table->string('about_doctor')->nullable();
$table->string('clinic_name')->nullable();
$table->string('clinic_address')->nullable();
$table->string('clinic_img')->nullable();
$table->string('address_line1')->nullable();
$table->string('address_line2')->nullable();
$table->string('city')->nullable();
$table->string('state')->nullable();
$table->string('postal_code')->nullable();
$table->string('country')->nullable();
$table->string('price')->nullable();
$table->string('services')->nullable();
$table->string('specialization')->nullable();

            $table->integer('doctor_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('doctor_profile_datas');
    }
};
