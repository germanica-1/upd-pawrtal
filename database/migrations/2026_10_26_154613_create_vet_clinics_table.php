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
        Schema::create('vet_clinics', function (Blueprint $table) {
            $table->increments('VET_ID');
            $table->string('VET_Name', 100);
            $table->mediumText('VET_Address')->nullable();
            $table->string('VET_ContactNumber', 45)->nullable();
            $table->string('VET_Email', 45)->nullable();
            $table->string('VET_OperatingHours', 100)->nullable();
            $table->boolean('VET_EmergencyService')->default(false);
            $table->string('VET_DoctorName', 100)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vet_clinics');
    }
};
