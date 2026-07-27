<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tactical_instructions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cadet_id')->constrained()->onDelete('cascade');
            
            $table->enum('instruction_type', ['Teoria', 'Practica']); //[cite: 1]
            $table->date('date'); //[cite: 1]
            $table->string('commission'); // Comisión[cite: 1]
            $table->enum('course_year', ['1', '2', '3'])->default('1');
            $table->string('weapon_type'); // Tipo de arma / Arma de fuego[cite: 1]
            
            // Métricas de desempeño en campo
            $table->integer('cartridges_count')->nullable(); // Cant. de cartuchos[cite: 1]
            $table->string('shooting_position')->nullable(); // Posición de tiro[cite: 1]
            $table->boolean('safety_measures_ok')->default(false); // Cumplió medidas de seguridad[cite: 1]
            $table->string('draw_technique')->nullable(); // Técnica de desenfunde[cite: 1]
            $table->string('clearing_technique')->nullable(); // Despeje o Destrabe[cite: 1]
            
            // Tácticas avanzadas
            $table->boolean('magazine_change')->nullable(); // Cambio de cargador[cite: 1]
            $table->boolean('double_tap')->nullable(); // Doble Tap[cite: 1]
            $table->boolean('night_shoot')->nullable(); // Tiro nocturno[cite: 1]
            $table->boolean('displacement')->nullable(); // Desplazamiento[cite: 1]
            
            // Evaluaciones teóricas / infraestructura
            $table->text('shots_fired_detail')->nullable(); // Disparos / Diagnóstico[cite: 1]
            $table->string('polygon_location')->nullable(); // Polígono[cite: 1]
            $table->string('equipment_detail')->nullable(); // Equipamiento[cite: 1]
            $table->boolean('legal_framework_ok')->nullable(); // Marco Legal o Normativo[cite: 1]
            
            $table->string('instructor_name'); // Of. Instructor[cite: 1]
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tactical_instructions');
    }
};