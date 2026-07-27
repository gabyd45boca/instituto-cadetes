@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto bg-white p-8 rounded-3xl shadow-sm">

    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-xl font-extrabold text-gray-800">Editar Cadete: {{ $cadet->first_name }} {{ $cadet->last_name }}</h2>
            <p class="text-xs text-gray-400">Modifique los campos necesarios y guarde los cambios.</p>
        </div>
        <a href="{{ route('dashboard', ['selected' => $cadet->id]) }}" class="text-xs font-bold text-gray-500 hover:underline">← Volver al Dashboard</a>
    </div>

    @if ($errors->any())
    <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-2xl text-xs text-red-600 font-bold">
        Por favor, corrige los errores ingresados en el formulario.
    </div>
    @endif

    <form action="{{ route('cadets.update', $cadet->id) }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-6">
        @csrf
        @method('PUT')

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
                    <input type="text" name="first_name" value="{{ old('first_name', $cadet->first_name) }}" required class="w-full mt-1 p-3 border border-gray-200 rounded-xl outline-none focus:border-blue-600">
                </div>
                <div>
                    <label class="font-bold text-gray-700">Apellido/s</label>
                    <input type="text" name="last_name" value="{{ old('last_name', $cadet->last_name) }}" required class="w-full mt-1 p-3 border border-gray-200 rounded-xl outline-none focus:border-blue-600">
                </div>
                <div>
                    <label class="font-bold text-gray-700">DNI</label>
                    <input type="text" name="dni" value="{{ old('dni', $cadet->dni) }}" required class="w-full mt-1 p-3 border border-gray-200 rounded-xl outline-none focus:border-blue-600">
                </div>
                <div>
                    <label class="font-bold text-gray-700">Fecha de Nacimiento</label>
                    <input type="date" name="birth_date" value="{{ old('birth_date', optional($cadet->birth_date)->format('Y-m-d')) }}" required class="w-full mt-1 p-3 border border-gray-200 rounded-xl outline-none focus:border-blue-600">
                </div>
                <div>
                    <label class="font-bold text-gray-700">Lugar de Nacimiento</label>
                    <input type="text" name="birth_place" value="{{ old('birth_place', $cadet->birth_place) }}" required class="w-full mt-1 p-3 border border-gray-200 rounded-xl outline-none focus:border-blue-600">
                </div>
                <div>
                    <label class="font-bold text-gray-700">Grupo Sanguíneo</label>
                    <select name="blood_type" required class="w-full mt-1 p-3 border border-gray-200 rounded-xl outline-none focus:border-blue-600">
                        @foreach(['O+', 'O-', 'A+', 'A-', 'B+', 'B-', 'AB+', 'AB-'] as $blood)
                        <option value="{{ $blood }}" {{ old('blood_type', $cadet->blood_type) == $blood ? 'selected' : '' }}>{{ $blood }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <!-- Estado y Cursada -->
        <div>
            <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">2. Estado Académico e Institucional</h3>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 text-xs">
                <div>
                    <label class="font-bold text-gray-700">Año de Cursada</label>
                    <select name="current_course_year" required class="w-full mt-1 p-3 border border-gray-200 rounded-xl outline-none focus:border-blue-600">
                        <option value="1" {{ old('current_course_year', $cadet->current_course_year) == 1 ? 'selected' : '' }}>1° Año</option>
                        <option value="2" {{ old('current_course_year', $cadet->current_course_year) == 2 ? 'selected' : '' }}>2° Año</option>
                        <option value="3" {{ old('current_course_year', $cadet->current_course_year) == 3 ? 'selected' : '' }}>3° Año</option>
                    </select>
                </div>
                <div>
                    <label class="font-bold text-gray-700">Estado Institucional</label>
                    <select name="status" required class="w-full mt-1 p-3 border border-gray-200 rounded-xl outline-none focus:border-blue-600">
                        <option value="Activo" {{ old('status', $cadet->status) == 'Activo' ? 'selected' : '' }}>Activo</option>
                        <option value="Baja" {{ old('status', $cadet->status) == 'Baja' ? 'selected' : '' }}>Baja</option>
                        <option value="Egresado" {{ old('status', $cadet->status) == 'Egresado' ? 'selected' : '' }}>Egresado</option>
                    </select>
                </div>
                <div>
                    <label class="font-bold text-gray-700">Estado Civil</label>
                    <select name="marital_status" required class="w-full mt-1 p-3 border border-gray-200 rounded-xl outline-none focus:border-blue-600">
                        @foreach(['Soltero', 'Casado', 'Divorciado', 'Separado', 'Viudo'] as $status)
                        <option value="{{ $status }}" {{ old('marital_status', $cadet->marital_status) == $status ? 'selected' : '' }}>{{ $status }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="font-bold text-gray-700">Hermanos</label>
                    <input type="number" name="brothers_count" value="{{ old('brothers_count', $cadet->brothers_count) }}" min="0" class="w-full mt-1 p-3 border border-gray-200 rounded-xl outline-none focus:border-blue-600">
                </div>
            </div>
        </div>

        <!-- Físico y Médico -->
        <div>
            <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">3. Datos Físicos y Médicos</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
                <div>
                    <label class="font-bold text-gray-700">Peso (kg)</label>
                    <input type="number" step="0.01" name="weight" value="{{ old('weight', $cadet->weight) }}" required class="w-full mt-1 p-3 border border-gray-200 rounded-xl outline-none focus:border-blue-600">
                </div>
                <div>
                    <label class="font-bold text-gray-700">Altura (m)</label>
                    <input type="number" step="0.01" name="height" value="{{ old('height', $cadet->height) }}" required class="w-full mt-1 p-3 border border-gray-200 rounded-xl outline-none focus:border-blue-600">
                </div>
                <div>
                    <label class="font-bold text-gray-700">Actividad Física</label>
                    <select name="physical_activity" required class="w-full mt-1 p-3 border border-gray-200 rounded-xl outline-none focus:border-blue-600">
                        @foreach(['Constante', 'Regular', 'No realiza'] as $act)
                        <option value="{{ $act }}" {{ old('physical_activity', $cadet->physical_activity) == $act ? 'selected' : '' }}>{{ $act }}</option>
                        @endforeach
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
                    <input type="text" name="phone_cellular" value="{{ old('phone_cellular', $cadet->phone_cellular) }}" required class="w-full mt-1 p-3 border border-gray-200 rounded-xl outline-none focus:border-blue-600">
                </div>
                <div>
                    <label class="font-bold text-gray-700">Teléfono Fijo</label>
                    <input type="text" name="phone_landline" value="{{ old('phone_landline', $cadet->phone_landline) }}" class="w-full mt-1 p-3 border border-gray-200 rounded-xl outline-none focus:border-blue-600">
                </div>
                <div>
                    <label class="font-bold text-gray-700">Email</label>
                    <input type="email" name="email" value="{{ old('email', $cadet->email) }}" required class="w-full mt-1 p-3 border border-gray-200 rounded-xl outline-none focus:border-blue-600">
                </div>
            </div>
        </div>

        <div class="flex gap-4 mt-4">
            <button type="submit" class="flex-1 py-3.5 bg-[#0a192f] text-white text-xs font-bold rounded-2xl hover:bg-blue-900 transition shadow-md">
                Actualizar Datos del Cadete
            </button>
        </div>
    </form>

</div>
@endsection