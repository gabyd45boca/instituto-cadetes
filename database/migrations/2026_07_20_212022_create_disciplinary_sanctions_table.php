<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('disciplinary_sanctions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cadet_id')->constrained()->onDelete('cascade');
            
            $table->string('course_year'); // Año de cursada al momento de la falta
            $table->date('date'); // Fecha del suceso/sanción
            $table->string('article'); // Artículo infringido (Ej: "Art. 45 Inc. B")
            $table->text('infraction'); // La falta cometida[cite: 1]
            $table->string('sanction'); // Tipo de sanción (Ej: Arresto, Amonestación)[cite: 1]
            $table->text('description'); // Detalles de la resolución[cite: 1]
            $table->string('tribunal')->nullable(); // Tribunal de disciplina (si aplica)[cite: 1]
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('disciplinary_sanctions');
    }
};