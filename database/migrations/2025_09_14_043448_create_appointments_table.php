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
            $table->foreignId('doctor_id');
            $table->dateTime('appointment_at');   // fecha+hora, ej: 2025-09-20 14:00:00
            $table->foreignId('user_id');
            $table->timestamps();
            // No permitir dos citas con el mismo doctor a la misma fecha+hora
            $table->unique(['doctor_id', 'appointment_at']);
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
