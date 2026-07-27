<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cadet_educations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cadet_id')->constrained()->onDelete('cascade');
            
            // Nivel educativo o Habilidad
            $table->enum('level', ['Primario', 'Secundario', 'Terciario', 'Universitario', 'Oficio']); //[cite: 1]
            $table->enum('status', ['Completo', 'Incompleto', 'Cursando']); //[cite: 1]
            
            // Detalle específico (Ej: "Lic. en Criminalística" o "Electricista")
            $table->string('title_specification')->nullable(); //[cite: 1]

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cadet_educations');
    }
};