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
        Schema::create('health_records', function (Blueprint $table) {
            $table->increments('HLT_ID');

            $table->unsignedInteger('ANI_ID');
            $table->unsignedInteger('VET_ID')->nullable();
            $table->foreignId('USER_ID')->nullable()->constrained('users')->nullOnDelete();

            $table->string('HLT_VaccinationStatus', 45)->nullable();
            $table->string('HLT_VaccineType', 100)->nullable();
            $table->date('HLT_VaccinationDate')->nullable();
            $table->boolean('HLT_SterilizationStatus')->default(false);
            $table->mediumText('HLT_TreatmentDetails')->nullable();
            $table->string('HLT_HealthStatus', 45)->nullable();
            $table->date('HLT_DateRecorded');

            $table->foreign('ANI_ID')->references('ANI_ID')->on('pets')->cascadeOnDelete();
            $table->foreign('VET_ID')->references('VET_ID')->on('vet_clinics')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('health_records');
    }
};
