<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::create('traitements', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('patient_id');
        $table->string('nom_medicament');
        $table->string('dosage');
        $table->string('heure_prise');
        $table->boolean('important')->default(false);
        $table->boolean('pris')->default(false);
        $table->timestamps();

        $table->foreign('patient_id')->references('id')->on('users')->onDelete('cascade');
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('traitements');
    }
};
