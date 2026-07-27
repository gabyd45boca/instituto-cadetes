<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('obstacle_evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cadet_id')->constrained()->onDelete('cascade');
            
            $table->date('date'); //[cite: 1]
            $table->enum('course_year', ['1', '2', '3']); // Año en el que rinde[cite: 1]
            $table->string('commission'); //[cite: 1]
            
            // En vez de ID foráneo a un catálogo (para simplificar al principio),
            // guardaremos el nombre del obstáculo directo (Ej: "1 ESCALERA VERTICAL")
            $table->string('obstacle_name'); //[cite: 1]
            $table->string('technique')->nullable(); // Técnica usada[cite: 1]
            $table->string('time_record')->nullable(); // Tiempo (Ej: "00:45" o en segundos)[cite: 1]
            $table->text('diagnosis')->nullable(); // Diagnóstico de rendimiento[cite: 1]
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('obstacle_evaluations');
    }
};