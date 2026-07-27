<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cadets', function (Blueprint $table) {
            $table->id();
            
            // Datos de Identidad Básicos
            $table->string('first_name');
            $table->string('last_name');
            $table->string('photo_path')->nullable();
            $table->string('dni')->unique(); 
            $table->date('birth_date');
            $table->string('birth_place');
            $table->string('blood_type', 10);
            
            // Estado y Cursada
            $table->enum('marital_status', ['Soltero', 'Casado', 'Divorciado', 'Separado', 'Viudo']); //
            $table->enum('current_course_year', ['1', '2', '3']); //
            $table->enum('status', ['Activo', 'Baja', 'Egresado'])->default('Activo');
            
            // Datos Médicos / Físicos Base
            $table->decimal('weight', 5, 2); //[cite: 1]
            $table->decimal('height', 3, 2); //[cite: 1]
            $table->enum('physical_activity', ['Constante', 'Regular', 'No realiza']); //[cite: 1]
            
            // Datos Encriptados nativamente por seguridad
            $table->text('phone_cellular'); //[cite: 1]
            $table->text('phone_landline')->nullable(); //[cite: 1]
            $table->text('email'); //[cite: 1]
            $table->text('illnesses_spec')->nullable(); //[cite: 1]
            $table->text('allergies_spec')->nullable(); 
            
            // Contador de hermanos
            $table->integer('brothers_count')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cadets');
    }
};