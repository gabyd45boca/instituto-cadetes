@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto bg-white p-8 rounded-3xl shadow-sm">

    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-xl font-extrabold text-gray-800">Registrar Nuevo Cadete</h2>
            <p class="text-xs text-gray-400">Ingrese los datos generales y biométricos del cadete.</p>
        </div>
        <a href="{{ route('dashboard') }}" class="text-xs font-bold text-gray-500 hover:underline">← Volver al Dashboard</a>
    </div>

    <form action="{{ route('cadets.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-6">
        @csrf

        <!-- Datos Personales -->
        <div>
            <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">1. Datos Personales</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
                <div>
                    <label class="font-bold text-gray-700">Fotografía del Cadete</label>
                    <input type="file" name="photo" accept="image/*" class="w-full mt-1 p-2 border border-gray-200 rounded-xl outline-none text-xs">
                </div>
                <div>
                    <label class="font-bold text-gray-700">Nombre/s</label>
                    <input type="text" name="first_name" required class="w-full mt-1 p-3 border border-gray-200 rounded-xl outline-none focus:border-blue-600">
                </div>
                <div>
                    <label class="font-bold text-gray-700">Apellido/s</label>
                    <input type="text" name="last_name" required class="w-full mt-1 p-3 border border-gray-200 rounded-xl outline-none focus:border-blue-600">
                </div>
                <div>
                    <label class="font-bold text-gray-700">DNI</label>
                    <input type="text" name="dni" required class="w-full mt-1 p-3 border border-gray-200 rounded-xl outline-none focus:border-blue-600">
                </div>
                <div>
                    <label class="font-bold text-gray-700">Fecha de Nacimiento</label>
                    <input type="date" name="birth_date" required class="w-full mt-1 p-3 border border-gray-200 rounded-xl outline-none focus:border-blue-600">
                </div>
                <div>
                    <label class="font-bold text-gray-700">Lugar de Nacimiento</label>
                    <input type="text" name="birth_place" required class="w-full mt-1 p-3 border border-gray-200 rounded-xl outline-none focus:border-blue-600">
                </div>
                <div>
                    <label class="font-bold text-gray-700">Grupo Sanguíneo</label>
                    <select name="blood_type" required class="w-full mt-1 p-3 border border-gray-200 rounded-xl outline-none focus:border-blue-600">
                        <option value="O+">O+</option>
                        <option value="O-">O-</option>
                        <option value="A+">A+</option>
                        <option value="A-">A-</option>
                        <option value="B+">B+</option>
                        <option value="B-">B-</option>
                        <option value="AB+">AB+</option>
                        <option value="AB-">AB-</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Estado y Cursada -->
        <div>
            <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">2. Estado Académico</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
                <div>
                    <label class="font-bold text-gray-700">Año de Cursada</label>
                    <select name="current_course_year" required class="w-full mt-1 p-3 border border-gray-200 rounded-xl outline-none focus:border-blue-600">
                        <option value="1">1° Año</option>
                        <option value="2">2° Año</option>
                        <option value="3">3° Año</option>
                    </select>
                </div>
                <div>
                    <label class="font-bold text-gray-700">Estado Civil</label>
                    <select name="marital_status" required class="w-full mt-1 p-3 border border-gray-200 rounded-xl outline-none focus:border-blue-600">
                        <option value="Soltero">Soltero</option>
                        <option value="Casado">Casado</option>
                        <option value="Divorciado">Divorciado</option>
                        <option value="Viudo">Viudo</option>
                    </select>
                </div>
                <div>
                    <label class="font-bold text-gray-700">Cantidad de Hermanos</label>
                    <input type="number" name="brothers_count" value="0" min="0" class="w-full mt-1 p-3 border border-gray-200 rounded-xl outline-none focus:border-blue-600">
                </div>
            </div>
        </div>

        <!-- Físico y Médico -->
        <div>
            <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">3. Datos Físicos y Médicos</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
                <div>
                    <label class="font-bold text-gray-700">Peso (kg)</label>
                    <input type="number" step="0.01" name="weight" required class="w-full mt-1 p-3 border border-gray-200 rounded-xl outline-none focus:border-blue-600">
                </div>
                <div>
                    <label class="font-bold text-gray-700">Altura (m)</label>
                    <input type="number" step="0.01" name="height" required class="w-full mt-1 p-3 border border-gray-200 rounded-xl outline-none focus:border-blue-600">
                </div>
                <div>
                    <label class="font-bold text-gray-700">Actividad Física</label>
                    <select name="physical_activity" required class="w-full mt-1 p-3 border border-gray-200 rounded-xl outline-none focus:border-blue-600">
                        <option value="Constante">Constante</option>
                        <option value="Regular">Regular</option>
                        <option value="No realiza">No realiza</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Contacto (Cifrado) -->
        <div>
            <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">4. Contacto (Datos Protegidos)</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
                <div>
                    <label class="font-bold text-gray-700">Celular</label>
                    <input type="text" name="phone_cellular" required class="w-full mt-1 p-3 border border-gray-200 rounded-xl outline-none focus:border-blue-600">
                </div>
                <div>
                    <label class="font-bold text-gray-700">Teléfono Fijo</label>
                    <input type="text" name="phone_landline" class="w-full mt-1 p-3 border border-gray-200 rounded-xl outline-none focus:border-blue-600">
                </div>
                <div>
                    <label class="font-bold text-gray-700">Email</label>
                    <input type="email" name="email" required class="w-full mt-1 p-3 border border-gray-200 rounded-xl outline-none focus:border-blue-600">
                </div>
            </div>
        </div>

        <button type="submit" class="w-full py-3.5 bg-[#0a192f] text-white text-xs font-bold rounded-2xl hover:bg-blue-900 transition mt-4 shadow-md">
            Guardar y Registrar Cadete
        </button>
    </form>

</div>
@endsection