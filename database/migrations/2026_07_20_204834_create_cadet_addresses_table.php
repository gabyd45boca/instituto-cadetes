<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cadet_addresses', function (Blueprint $table) {
            $table->id();
            // Relación con la tabla de cadetes. Si se borra el cadete, se borran sus direcciones (onDelete cascade)
            $table->foreignId('cadet_id')->constrained()->onDelete('cascade');
            
            // Tipo de domicilio
            $table->enum('address_type', ['Legal', 'Real', 'Alquiler']); //
            
            // Datos geográficos estándar
            $table->string('street'); //
            $table->string('number')->nullable();
            $table->string('floor')->nullable(); //
            $table->string('apartment')->nullable(); //[cite: 1]
            $table->string('neighborhood')->nullable(); // Barrio[cite: 1]
            $table->string('locality'); // Localidad[cite: 1]
            $table->string('department')->nullable(); // Departamento[cite: 1]
            $table->string('postal_code')->nullable(); //[cite: 1]
            
            // Coordenadas (Datos estrictos del Excel)
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            
            // Datos específicos si el tipo es 'Alquiler'
            $table->string('landlord_name')->nullable(); // Propietario de la vivienda[cite: 1]
            $table->text('landlord_phone')->nullable(); // Encriptado por seguridad (Teléfono)[cite: 1]

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cadet_addresses');
    }
};