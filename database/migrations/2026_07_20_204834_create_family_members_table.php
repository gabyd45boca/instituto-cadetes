<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('family_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cadet_id')->constrained()->onDelete('cascade');
            
            // Parentesco: Padre, Madre, Hermano, Emergencia, etc.[cite: 1]
            $table->string('relationship'); 
            
            // Información General
            $table->string('first_name_last_name'); //[cite: 1]
            $table->string('dni')->nullable(); //[cite: 1]
            $table->string('address')->nullable(); // Domicilio[cite: 1]
            $table->string('occupation')->nullable(); // Profesión / Ocupación (Requerido en Excel)
            
            // Banderas lógicas de control
            $table->boolean('is_alive')->default(true); // Indica si está Vivo o Fallecido (Excel)
            $table->boolean('is_emergency_contact')->default(false); // Si se puede llamar en caso de urgencia[cite: 1]
            
            // Datos cifrados por seguridad
            $table->text('phone')->nullable(); //[cite: 1]

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('family_members');
    }
};