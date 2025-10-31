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
        Schema::create('patient_profile_datas', function (Blueprint $table) {
            $table->id();
             $table->string('user_name');
             $table->string('first_name')->nullable();
             $table->string('last_name')->nullable();
             $table->string('date_of_birth')->nullable();
             $table->string('blood_group')->nullable();
$table->string('email');
$table->string('number')->nullable();
$table->string('gender')->nullable();
$table->string('profile_img')->nullable();




$table->string('address')->nullable();

$table->string('city')->nullable();
$table->string('state')->nullable();
$table->string('zip_code')->nullable();
$table->string('country')->nullable();


            $table->integer('patient_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patient_profile_datas');
    }
};
