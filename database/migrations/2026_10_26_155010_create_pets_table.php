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
        Schema::create('pets', function (Blueprint $table) {
            $table->increments('ANI_ID');

            $table->foreignId('USER_ID')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedInteger('LOC_ID')->nullable();

            $table->string('ANI_Name', 45);
            $table->string('ANI_Species', 45);
            $table->string('ANI_Breed', 45)->nullable();
            $table->string('ANI_Sex', 45)->nullable();
            $table->unsignedSmallInteger('ANI_BirthYear')->nullable();
            $table->string('ANI_Color', 45)->nullable();
            $table->string('ANI_Markings', 100)->nullable();
            $table->string('ANI_Size', 45)->nullable();
            $table->string('ANI_Personality', 100)->nullable();
            $table->text('ANI_Description')->nullable();
            $table->string('ANI_Status', 45)->default('Healthy');
            $table->date('ANI_RegistrationDate')->nullable();
            $table->string('ANI_Photo', 255)->nullable();

            $table->foreign('LOC_ID')->references('LOC_ID')->on('locations')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pets');
    }
};
