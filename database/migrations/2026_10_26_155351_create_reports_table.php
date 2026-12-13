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
        Schema::create('reports', function (Blueprint $table) {
            $table->increments('REP_ID');

            $table->unsignedInteger('ANI_ID')->nullable();
            $table->foreignId('USER_ID')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedInteger('TYPE_ID');
            $table->unsignedInteger('LOC_ID')->nullable();

            $table->dateTime('REP_Date');
            $table->longText('REP_Details')->nullable();
            $table->string('REP_Photo', 255)->nullable();
            $table->string('REP_Status', 45)->default('Pending');

            $table->foreign('ANI_ID')->references('ANI_ID')->on('pets')->nullOnDelete();
            $table->foreign('TYPE_ID')->references('TYPE_ID')->on('report_types');
            $table->foreign('LOC_ID')->references('LOC_ID')->on('locations')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
