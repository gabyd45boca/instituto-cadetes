<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medical_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cadet_id')->constrained()->onDelete('cascade');
            
            $table->enum('record_type', ['Novedad', 'Derivacion']); //
            $table->date('date'); //
            $table->string('course_year'); // Año que cursaba el cadete al enfermarse[cite: 1]
            $table->text('diagnosis'); // Diagnóstico[cite: 1]
            
            // Campos específicos de Novedades
            $table->text('treatment')->nullable(); //[cite: 1]
            $table->integer('days_off')->nullable(); // Días de reposo otorgados[cite: 1]
            
            // Campos específicos de Derivaciones
            $table->string('referred_to')->nullable(); // Destino (Ej: Hospital Central)[cite: 1]
            $table->dateTime('appointment_datetime')->nullable(); // Día y hora de cita[cite: 1]
            $table->boolean('has_certificate')->default(false); // ¿Presentó certificado?[cite: 1]
            
            $table->string('medic_name'); // Médico que atiende[cite: 1]
            $table->text('observations')->nullable(); //[cite: 1]
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medical_records');
    }
};