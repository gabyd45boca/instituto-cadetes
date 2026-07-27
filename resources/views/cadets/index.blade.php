@extends('layouts.app')

@section('content')
<div class="flex flex-col gap-6">

    <!-- Título y Filtros -->
    <div>
        <h1 class="text-2xl font-extrabold text-gray-900 mb-4">Gestión de Cadetes</h1>

        <form action="{{ route('dashboard') }}" method="GET" class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between mb-4">
            <input type="hidden" name="selected" value="{{ request('selected') }}">
            <input type="hidden" name="tab" value="{{ request('tab', 'general') }}">

            <div class="flex items-center gap-2 w-full md:w-auto">
                <input
                    type="search"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Buscar cadete por nombre o DNI..."
                    class="w-full md:w-80 px-4 py-2 border border-gray-200 rounded-full outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                >
                <button type="submit" class="px-4 py-2 rounded-full bg-[#0a192f] text-white text-xs font-bold hover:bg-blue-900 transition">
                    Buscar
                </button>
            </div>

            <div class="flex items-center gap-3 overflow-x-auto pb-2">
                <button type="submit" name="course" value="" class="px-6 py-2.5 rounded-full text-xs font-bold transition {{ request('course') === null || request('course') === '' ? 'bg-[#0a192f] text-white shadow-md' : 'bg-white text-gray-600 hover:bg-gray-100 shadow-sm' }}">Todos</button>
                <button type="submit" name="course" value="1" class="px-6 py-2.5 rounded-full text-xs font-semibold transition {{ request('course') === '1' ? 'bg-[#0a192f] text-white shadow-md' : 'bg-white text-gray-600 hover:bg-gray-100 shadow-sm' }}">1° Año</button>
                <button type="submit" name="course" value="2" class="px-6 py-2.5 rounded-full text-xs font-semibold transition {{ request('course') === '2' ? 'bg-[#0a192f] text-white shadow-md' : 'bg-white text-gray-600 hover:bg-gray-100 shadow-sm' }}">2° Año</button>
                <button type="submit" name="course" value="3" class="px-6 py-2.5 rounded-full text-xs font-semibold transition {{ request('course') === '3' ? 'bg-[#0a192f] text-white shadow-md' : 'bg-white text-gray-600 hover:bg-gray-100 shadow-sm' }}">3° Año</button>
            </div>
        </form>
    </div>

    <!-- GRID PRINCIPAL -->
    <div class="grid grid-cols-12 gap-6 items-start">

        <!-- COLUMNA 1: LISTADO DE CADETES -->
        <div class="col-span-12 lg:col-span-3 flex flex-col gap-4">
            <div class="flex flex-col overflow-hidden rounded-3xl border border-gray-100">
                <div class="border-b border-gray-200 px-1 py-3 bg-white">
                    <div class="flex justify-between items-center">
                        <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Cadetes Registrados ({{ $cadets->total() }})</span>
                        @can('crear cadetes')
                        <a href="{{ route('cadets.create') }}" class="text-xs font-bold text-blue-600 hover:underline">+ Nuevo Cadete</a>
                        @endcan
                    </div>
                </div>
                <div class="overflow-y-auto pr-1 pb-2 px-1" style="max-height: calc(100vh - 240px);">
                    @forelse($cadets as $cadet)
                    @php
                    $isSelected = $selectedCadet && $selectedCadet->id === $cadet->id;
                    @endphp
                    <a href="{{ route('dashboard', ['selected' => $cadet->id, 'tab' => request('tab', 'general')]) }}"
                        class="bg-white p-4 rounded-2xl shadow-sm hover:shadow-md transition flex flex-col gap-3 relative cursor-pointer border-2 {{ $isSelected ? 'border-blue-600' : 'border-transparent' }}">
                        <div class="flex items-center gap-3">
                            @if($cadet->photo_path)
                            <img src="{{ asset('storage/' . $cadet->photo_path) }}" class="w-12 h-12 rounded-full object-cover">
                            @else
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($cadet->first_name . ' ' . $cadet->last_name) }}&background=e2e8f0&color=1e293b" class="w-12 h-12 rounded-full object-cover">
                            @endif
                            <div>
                                <h4 class="font-bold text-gray-800 text-sm">{{ $cadet->first_name }} {{ $cadet->last_name }}</h4>
                                <p class="text-xs text-gray-400">{{ $cadet->current_course_year }}° Año | {{ $cadet->status }}</p>

                                <span class="inline-block mt-1 px-2 py-0.5 text-[10px] bg-emerald-100 text-emerald-700 font-bold rounded-full">
                                    Actividad: {{ $cadet->physical_activity }}
                                </span>
                            </div>
                        </div>
                    </a>
                    @empty
                    <div class="bg-white p-6 rounded-2xl text-center text-xs text-gray-400">
                        No hay cadetes registrados.
                    </div>
                    @endforelse

                    @if($cadets->hasPages())
                    <div class="mt-4 px-1 pb-2">
                        {{ $cadets->links('pagination::tailwind') }}
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- COLUMNA 2: FICHA DETALLADA (CENTRAL) -->
        @if($selectedCadet)
        @php
        $activeTab = request('tab', 'general');
        @endphp

        <div class="col-span-12 lg:col-span-6 bg-white p-6 rounded-3xl shadow-sm flex flex-col gap-6">

            <!-- ENCABEZADO -->
            <div class="flex justify-between items-start">
                <div class="flex gap-4 items-center">
                    @if($selectedCadet->photo_path)
                    <img src="{{ asset('storage/' . $selectedCadet->photo_path) }}" class="w-16 h-16 rounded-2xl object-cover shadow-md">
                    @else
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($selectedCadet->first_name . ' ' . $selectedCadet->last_name) }}&background=0a192f&color=fff" class="w-16 h-16 rounded-2xl object-cover shadow-md">
                    @endif

                    <div>
                        <h2 class="text-xl font-extrabold text-gray-800">Cadete {{ $selectedCadet->first_name }} {{ $selectedCadet->last_name }}</h2>
                        <p class="text-xs text-gray-400 font-medium">DNI: {{ $selectedCadet->dni }} | Grupo Sanguíneo: {{ $selectedCadet->blood_type }}</p>
                        <span class="inline-block mt-1 px-3 py-1 bg-blue-50 text-blue-600 text-xs font-bold rounded-lg">Cursando {{ $selectedCadet->current_course_year }}° Año</span>
                    </div>
                </div>

                <!-- BOTONES DE ACCIÓN -->
                @canany(['editar cadetes', 'eliminar cadetes'])
                <div class="flex items-center gap-2">
                    @can('editar cadetes')
                    <a href="{{ route('cadets.edit', $selectedCadet->id) }}" class="bg-[#0a192f] text-white text-xs px-3.5 py-2 rounded-xl font-bold hover:bg-blue-900 transition">
                        Editar
                    </a>
                    @endcan

                    @can('eliminar cadetes')
                    <form action="{{ route('cadets.destroy', $selectedCadet->id) }}" method="POST" onsubmit="return confirm('¿Está seguro de eliminar a este cadete?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white px-3 py-2 rounded-xl transition text-xs font-bold">
                            Eliminar
                        </button>
                    </form>
                    @endcan
                </div>
                @endcanany
            </div>

            <!-- NAVEGACIÓN DE PESTAÑAS (TABS) -->
            <div class="border-b border-gray-200 mb-6 flex space-x-6 text-xs font-semibold text-gray-500">
                <a href="{{ request()->fullUrlWithQuery(['selected' => $selectedCadet->id, 'tab' => 'general']) }}"
                    class="pb-3 border-b-2 transition-colors {{ $activeTab === 'general' ? 'border-blue-600 text-blue-600 font-bold' : 'border-transparent hover:text-gray-700' }}">
                    General ({{ $selectedCadet->addresses->count() + $selectedCadet->familyMembers->count() }})
                </a>
                <a href="{{ request()->fullUrlWithQuery(['selected' => $selectedCadet->id, 'tab' => 'domicilio']) }}"
                    class="pb-3 border-b-2 transition-colors {{ $activeTab === 'domicilio' ? 'border-blue-600 text-blue-600 font-bold' : 'border-transparent hover:text-gray-700' }}">
                    Domicilio / Familia ({{ $selectedCadet->addresses->count() }})
                </a>
                <a href="{{ request()->fullUrlWithQuery(['selected' => $selectedCadet->id, 'tab' => 'sanidad']) }}"
                    class="pb-3 border-b-2 transition-colors {{ $activeTab === 'sanidad' ? 'border-blue-600 text-blue-600 font-bold' : 'border-transparent hover:text-gray-700' }}">
                    Sanidad ({{ $selectedCadet->medicalRecords->count() }})
                </a>
                <a href="{{ request()->fullUrlWithQuery(['selected' => $selectedCadet->id, 'tab' => 'sanciones']) }}"
                    class="pb-3 border-b-2 transition-colors {{ $activeTab === 'sanciones' ? 'border-blue-600 text-blue-600 font-bold' : 'border-transparent hover:text-gray-700' }}">
                    Sanciones ({{ $selectedCadet->sanctions->count() }})
                </a>
                <a href="{{ request()->fullUrlWithQuery(['selected' => $selectedCadet->id, 'tab' => 'obstaculos']) }}"
                    class="pb-3 border-b-2 transition-colors {{ $activeTab === 'obstaculos' ? 'border-blue-600 text-blue-600 font-bold' : 'border-transparent hover:text-gray-700' }}">
                    Pista de Obstáculos ({{ $selectedCadet->obstacleEvaluations->count() }})
                </a>
                <a href="{{ request()->fullUrlWithQuery(['selected' => $selectedCadet->id, 'tab' => 'instruccion']) }}"
                    class="pb-3 border-b-2 transition-colors {{ $activeTab === 'instruccion' ? 'border-blue-600 text-blue-600 font-bold' : 'border-transparent hover:text-gray-700' }}">
                    Instrucción Policial ({{ $selectedCadet->tacticalInstructions->count() }})
                </a>
            </div>

            <!-- CONTENIDO TAB: GENERAL -->
            @if($activeTab === 'general')
            <div class="flex flex-col gap-6">
                <div class="grid grid-cols-2 gap-4 text-xs">
                    <div class="p-4 bg-gray-50 rounded-2xl">
                        <p class="text-gray-400 font-medium">Biometría</p>
                        <p class="font-bold text-gray-800 text-sm mt-1">Peso: {{ $selectedCadet->weight }} kg | Altura: {{ $selectedCadet->height }} m</p>
                        <p class="text-[11px] text-gray-500 mt-0.5">Actividad física: {{ $selectedCadet->physical_activity }}</p>
                    </div>
                    <div class="p-4 bg-gray-50 rounded-2xl">
                        <p class="text-gray-400 font-medium">Información Personal</p>
                        <p class="font-bold text-gray-800 text-sm mt-1">Estado Civil: {{ $selectedCadet->marital_status }}</p>
                        <p class="text-[11px] text-gray-500 mt-0.5">Hermanos: {{ $selectedCadet->brothers_count }} | Origen: {{ $selectedCadet->birth_place }}</p>
                    </div>
                </div>

                <div>
                    <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Contacto</h4>
                    <div class="p-3 bg-gray-50 rounded-xl text-xs">
                        <p class="font-bold text-gray-800">Celular: {{ $selectedCadet->phone_cellular }}</p>
                        <p class="text-gray-400">{{ $selectedCadet->email }}</p>
                    </div>
                </div>
            </div>
            @endif

            <!-- CONTENIDO DE LAS PESTAÑAS -->
            @if($activeTab === 'domicilio')

            <div class="mb-4">
                <h2 class="text-sm font-bold text-gray-800">Domicilio del Cadete</h2>
            </div>

            <!-- ESTRUCTURA DE 2 COLUMNAS -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">

                <!-- COLUMNA IZQUIERDA: FORMULARIO ÚNICO -->
                <div class="bg-gray-50 p-4 rounded-2xl border border-gray-100 shadow-sm flex flex-col gap-3 text-xs">
                    <form action="{{ route('cadet-address.store') }}" method="POST" class="flex flex-col gap-3">
                        @csrf
                        <input type="hidden" name="cadet_id" value="{{ $selectedCadet->id }}">

                        <span class="font-bold text-gray-700 text-xs">Registrar / Actualizar Domicilio</span>

                        <!-- Fila 1: Tipo, Calle, Número -->
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                            <div>
                                <label class="block text-gray-500 font-bold mb-1 text-[11px]">Tipo de Domicilio</label>
                                <select name="address_type" required class="w-full p-2.5 border border-gray-200 rounded-xl outline-none focus:border-blue-600 bg-white font-medium">
                                    <option value="Real">Real</option>
                                    <option value="Legal">Legal</option>
                                    <option value="Alquiler">Alquiler</option>
                                </select>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-gray-500 font-bold mb-1 text-[11px]">Calle / Dirección</label>
                                <input type="text" name="street" required placeholder="Ej: Av. Belgrano" class="w-full p-2.5 border border-gray-200 rounded-xl outline-none focus:border-blue-600 bg-white">
                            </div>
                            <div>
                                <label class="block text-gray-500 font-bold mb-1 text-[11px]">Número</label>
                                <input type="text" name="number" placeholder="Ej: 1234" class="w-full p-2.5 border border-gray-200 rounded-xl outline-none focus:border-blue-600 bg-white">
                            </div>
                        </div>

                        <!-- Fila 2: Piso, Depto, CP -->
                        <div class="grid grid-cols-3 gap-3">
                            <div>
                                <label class="block text-gray-500 font-bold mb-1 text-[11px]">Piso</label>
                                <input type="text" name="floor" placeholder="Ej: 2" class="w-full p-2.5 border border-gray-200 rounded-xl outline-none focus:border-blue-600 bg-white">
                            </div>
                            <div>
                                <label class="block text-gray-500 font-bold mb-1 text-[11px]">Depto</label>
                                <input type="text" name="apartment" placeholder="Ej: B" class="w-full p-2.5 border border-gray-200 rounded-xl outline-none focus:border-blue-600 bg-white">
                            </div>
                            <div>
                                <label class="block text-gray-500 font-bold mb-1 text-[11px]">Cód. Postal</label>
                                <input type="text" name="postal_code" placeholder="Ej: 4200" class="w-full p-2.5 border border-gray-200 rounded-xl outline-none focus:border-blue-600 bg-white">
                            </div>
                        </div>

                        <!-- Fila 3: Barrio, Localidad, Dpto -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                            <div>
                                <label class="block text-gray-500 font-bold mb-1 text-[11px]">Barrio</label>
                                <input type="text" name="neighborhood" placeholder="Ej: Centro" class="w-full p-2.5 border border-gray-200 rounded-xl outline-none focus:border-blue-600 bg-white">
                            </div>
                            <div>
                                <label class="block text-gray-500 font-bold mb-1 text-[11px]">Localidad</label>
                                <input type="text" name="locality" placeholder="Ej: Capital" class="w-full p-2.5 border border-gray-200 rounded-xl outline-none focus:border-blue-600 bg-white">
                            </div>
                            <div>
                                <label class="block text-gray-500 font-bold mb-1 text-[11px]">Departamento</label>
                                <input type="text" name="department" placeholder="Ej: Juan F. Ibarra" class="w-full p-2.5 border border-gray-200 rounded-xl outline-none focus:border-blue-600 bg-white">
                            </div>
                        </div>

                        <!-- Fila 4: Coordenadas -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-gray-500 font-bold mb-1 text-[11px]">Latitud</label>
                                <input type="text" name="latitude" placeholder="Ej: -27.7833" class="w-full p-2.5 border border-gray-200 rounded-xl outline-none focus:border-blue-600 bg-white">
                            </div>
                            <div>
                                <label class="block text-gray-500 font-bold mb-1 text-[11px]">Longitud</label>
                                <input type="text" name="longitude" placeholder="Ej: -64.2667" class="w-full p-2.5 border border-gray-200 rounded-xl outline-none focus:border-blue-600 bg-white">
                            </div>
                        </div>

                        <!-- Fila 5: Propietario -->
                        <hr class="my-1 border-gray-200">
                        <span class="font-bold text-gray-600 text-[11px]">Datos Propietario / Locador (Si el domicilio es Alquiler)</span>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-gray-500 font-bold mb-1 text-[11px]">Propietario de la vivienda</label>
                                <input type="text" name="landlord_name" placeholder="Ej: Juan Pérez" class="w-full p-2.5 border border-gray-200 rounded-xl outline-none focus:border-blue-600 bg-white">
                            </div>
                            <div>
                                <label class="block text-gray-500 font-bold mb-1 text-[11px]">Teléfono Propietario</label>
                                <input type="text" name="landlord_phone" placeholder="Ej: 3854123456" class="w-full p-2.5 border border-gray-200 rounded-xl outline-none focus:border-blue-600 bg-white">
                            </div>
                        </div>

                        <button type="submit" class="self-end mt-2 px-4 py-2 bg-[#0a192f] text-white font-bold rounded-xl hover:bg-blue-900 transition">
                            Guardar Domicilio
                        </button>
                    </form>
                </div>

                <!-- COLUMNA DERECHA: LISTADO DE DOMICILIOS REGISTRADOS -->
                <div class="flex flex-col gap-3">
                    <span class="font-bold text-gray-700 text-xs">Domicilios Registrados ({{ $selectedCadet->addresses->count() }})</span>

                    @forelse($selectedCadet->addresses as $addr)
                    <div class="bg-white p-4 rounded-2xl border border-gray-200 shadow-sm flex flex-col gap-2 relative">

                        <div class="flex justify-between items-center">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wide 
                            {{ $addr->address_type === 'Real' ? 'bg-blue-100 text-blue-700' : '' }}
                            {{ $addr->address_type === 'Legal' ? 'bg-purple-100 text-purple-700' : '' }}
                            {{ $addr->address_type === 'Alquiler' ? 'bg-amber-100 text-amber-700' : '' }}">
                                Domicilio {{ $addr->address_type }}
                            </span>

                            @can('editar cadetes')
                        <form action="{{ route('cadet-address.destroy', $addr->id) }}" method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar este domicilio?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs text-red-500 hover:text-red-700 font-semibold transition">
                                    Eliminar
                                </button>
                            </form>
                        @endcan
                        </div>

                        <div class="mt-1">
                            <p class="font-bold text-gray-800 text-sm">
                                {{ $addr->street }} {{ $addr->number }}
                                @if($addr->floor || $addr->apartment)
                                <span class="text-xs font-normal text-gray-500">
                                    (Piso: {{ $addr->floor ?? '-' }}, Depto: {{ $addr->apartment ?? '-' }})
                                </span>
                                @endif
                            </p>
                            <p class="text-xs text-gray-500">
                                {{ implode(', ', array_filter([$addr->neighborhood, $addr->locality, $addr->department])) }}
                                @if($addr->postal_code) (CP: {{ $addr->postal_code }}) @endif
                            </p>
                        </div>

                        @if($addr->address_type === 'Alquiler' && ($addr->landlord_name || $addr->landlord_phone))
                        <div class="mt-2 pt-2 border-t border-gray-100 text-xs text-gray-600 bg-gray-50 p-2 rounded-xl">
                            <span class="font-bold block text-[10px] text-gray-400 uppercase">Datos del Locador</span>
                            <p><strong>Propietario:</strong> {{ $addr->landlord_name ?? 'N/A' }}</p>
                            <p><strong>Teléfono:</strong> {{ $addr->landlord_phone ?? 'N/A' }}</p>
                        </div>
                        @endif

                        @if($addr->latitude && $addr->longitude)
                        <div class="text-[11px] text-gray-400 mt-1 flex items-center gap-1">
                            <span>📍 Coordenadas: {{ $addr->latitude }}, {{ $addr->longitude }}</span>
                        </div>
                        @endif
                    </div>
                    @empty
                    <div class="bg-gray-50 p-8 rounded-2xl border border-dashed border-gray-300 text-center text-gray-400 text-xs">
                        No hay domicilios registrados para este cadete.
                    </div>
                    @endforelse
                </div>

            </div>
            @endif

            <!-- CONTENIDO TAB: SANIDAD -->
            @if($activeTab === 'sanidad')
            <div class="flex flex-col gap-4">

                <!-- Formulario Rápido adaptado a la tabla -->
                <form action="{{ route('medical-records.store') }}" method="POST" class="bg-gray-50 p-4 rounded-2xl flex flex-col gap-3 text-xs border border-gray-100">
                    @csrf
                    <input type="hidden" name="cadet_id" value="{{ $selectedCadet->id }}">
                    <span class="font-bold text-gray-700">Registrar Novedad / Derivación Médica</span>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                        <input type="date" name="date" value="{{ date('Y-m-d') }}" required class="p-2.5 border border-gray-200 rounded-xl outline-none focus:border-blue-600 bg-white">
                        <select name="record_type" required class="p-2.5 border border-gray-200 rounded-xl outline-none focus:border-blue-600 bg-white">
                            <option value="Novedad">Novedad</option>
                            <option value="Derivacion">Derivación</option>
                        </select>
                        <input type="text" name="medic_name" placeholder="Médico que atiende" required class="p-2.5 border border-gray-200 rounded-xl outline-none focus:border-blue-600 bg-white">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                        <input type="text" name="diagnosis" placeholder="Diagnóstico" required class="p-2.5 border border-gray-200 rounded-xl outline-none focus:border-blue-600 bg-white">
                        <input type="text" name="treatment" placeholder="Tratamiento" class="p-2.5 border border-gray-200 rounded-xl outline-none focus:border-blue-600 bg-white">
                        <input type="number" name="days_off" placeholder="Días de reposo" min="0" class="p-2.5 border border-gray-200 rounded-xl outline-none focus:border-blue-600 bg-white">
                    </div>

                    <button type="submit" class="self-end px-4 py-2 bg-[#0a192f] text-white font-bold rounded-xl hover:bg-blue-900 transition">
                        + Cargar Ficha Médica
                    </button>
                </form>

                <!-- Listado -->
                <div class="flex flex-col gap-2">
                    <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider">Historial Clínico Registrado</h4>

                    @forelse($selectedCadet->medicalRecords as $record)
                    <div class="p-4 bg-white border border-gray-100 rounded-2xl shadow-sm flex justify-between items-start text-xs">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="font-bold text-gray-800">{{ optional($record->date)->format('d/m/Y') }}</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold 
                                {{ $record->record_type === 'Novedad' ? 'bg-blue-100 text-blue-700' : 'bg-purple-100 text-purple-700' }}">
                                    {{ $record->record_type }}
                                </span>
                                <span class="text-gray-400 text-[11px]">({{ $record->course_year }}° Año)</span>
                            </div>

                            <p class="font-bold text-gray-800 text-sm mt-1">{{ $record->diagnosis }}</p>

                            @if($record->treatment)
                            <p class="text-gray-500">Tratamiento: {{ $record->treatment }}</p>
                            @endif
                            @if($record->days_off)
                            <p class="text-amber-600 font-medium text-[11px] mt-0.5">Reposo: {{ $record->days_off }} días</p>
                            @endif
                            <p class="text-gray-400 text-[11px] mt-0.5">Médico: {{ $record->medic_name }}</p>
                        </div>

                        @can('eliminar registro medico')
                        <form action="{{ route('medical-records.destroy', $record->id) }}" method="POST" onsubmit="return confirm('¿Eliminar registro médico?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-rose-500 hover:text-rose-700 font-bold p-1">✕</button>
                        </form>
                        @endcan
                    </div>
                    @empty
                    <div class="p-4 text-center text-xs text-gray-400 bg-gray-50 rounded-2xl">
                        No hay intervenciones ni partes médicos registrados para este cadete.
                    </div>
                    @endforelse
                </div>

            </div>
            @endif

            <!-- CONTENIDO TAB: SANCIONES -->
            @if($activeTab === 'sanciones')
            <div class="flex flex-col gap-4">

                <!-- Formulario Rápido -->
                <form action="{{ route('disciplinary-sanctions.store') }}" method="POST" class="bg-gray-50 p-4 rounded-2xl flex flex-col gap-3 text-xs border border-gray-100">
                    @csrf
                    <input type="hidden" name="cadet_id" value="{{ $selectedCadet->id }}">
                    <span class="font-bold text-gray-700">Registrar Sanción Disciplinaria</span>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-gray-500 font-bold mb-1 text-[11px]">Fecha</label>
                            <input type="date" name="date" value="{{ date('Y-m-d') }}" required class="w-full p-2.5 border border-gray-200 rounded-xl outline-none focus:border-blue-600 bg-white">
                        </div>
                        <div>
                            <label class="block text-gray-500 font-bold mb-1 text-[11px]">Artículo / Reglamentación</label>
                            <input type="text" name="article" placeholder="Ej: Art. 45 Inc. B" required class="w-full p-2.5 border border-gray-200 rounded-xl outline-none focus:border-blue-600 bg-white">
                        </div>
                        <div>
                            <label class="block text-gray-500 font-bold mb-1 text-[11px]">Tipo de Sanción</label>
                            <input type="text" name="sanction" placeholder="Ej: Arresto (5 días) / Apercibimiento" required class="w-full p-2.5 border border-gray-200 rounded-xl outline-none focus:border-blue-600 bg-white">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-gray-500 font-bold mb-1 text-[11px]">Infracción Cometida</label>
                            <input type="text" name="infraction" placeholder="Falta o incumplimiento cometido" required class="w-full p-2.5 border border-gray-200 rounded-xl outline-none focus:border-blue-600 bg-white">
                        </div>
                        <div>
                            <label class="block text-gray-500 font-bold mb-1 text-[11px]">Detalles de la Resolución</label>
                            <input type="text" name="description" placeholder="Descripción extendida" required class="w-full p-2.5 border border-gray-200 rounded-xl outline-none focus:border-blue-600 bg-white">
                        </div>
                        <div>
                            <label class="block text-gray-500 font-bold mb-1 text-[11px]">Tribunal / Interviniente (Opcional)</label>
                            <input type="text" name="tribunal" placeholder="Ej: Consejo de Disciplina" class="w-full p-2.5 border border-gray-200 rounded-xl outline-none focus:border-blue-600 bg-white">
                        </div>
                    </div>

                    <button type="submit" class="self-end px-4 py-2 bg-[#0a192f] text-white font-bold rounded-xl hover:bg-blue-900 transition mt-1">
                        + Cargar Sanción
                    </button>
                </form>

                <!-- Historial -->
                <div class="flex flex-col gap-2">
                    <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider">Historial Disciplinario Registrado</h4>

                    @forelse($selectedCadet->sanctions as $sanction)
                    <div class="p-4 bg-white border border-gray-100 rounded-2xl shadow-sm flex justify-between items-start text-xs">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="font-bold text-gray-800">{{ optional($sanction->date)->format('d/m/Y') }}</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-700">
                                    {{ $sanction->sanction }}
                                </span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-gray-100 text-gray-600">
                                    {{ $sanction->article }}
                                </span>
                                <span class="text-gray-400 text-[11px]">({{ $sanction->course_year }}° Año)</span>
                            </div>

                            <p class="font-bold text-gray-800 text-sm mt-1.5">{{ $sanction->infraction }}</p>
                            <p class="text-gray-500 text-[11px] mt-0.5">{{ $sanction->description }}</p>

                            @if($sanction->tribunal)
                            <p class="text-gray-400 text-[11px] mt-1">Interviene: <strong>{{ $sanction->tribunal }}</strong></p>
                            @endif
                        </div>

                        @can('eliminar sancion')
                        <form action="{{ route('disciplinary-sanctions.destroy', $sanction->id) }}" method="POST" onsubmit="return confirm('¿Eliminar esta sanción?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-rose-500 hover:text-rose-700 font-bold p-1">✕</button>
                        </form>
                        @endcan
                    </div>
                    @empty
                    <div class="p-4 text-center text-xs text-gray-400 bg-gray-50 rounded-2xl">
                        Sin registros disciplinarios para este cadete.
                    </div>
                    @endforelse
                </div>

            </div>
            @endif

            <!-- CONTENIDO TAB: PISTA DE OBSTÁCULOS -->
            @if($activeTab === 'obstaculos')
            <div class="flex flex-col gap-4">

                <!-- Formulario de Evaluación de Pista -->
                <form action="{{ route('obstacle-evaluations.store') }}" method="POST" class="bg-gray-50 p-4 rounded-2xl flex flex-col gap-3 text-xs border border-gray-100">
                    @csrf
                    <input type="hidden" name="cadet_id" value="{{ $selectedCadet->id }}">
                    <span class="font-bold text-gray-700">Registrar Evaluación en Pista de Obstáculos</span>

                    <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                        <div>
                            <label class="block text-gray-500 font-bold mb-1 text-[11px]">Fecha</label>
                            <input type="date" name="date" value="{{ date('Y-m-d') }}" required class="w-full p-2.5 border border-gray-200 rounded-xl outline-none focus:border-blue-600 bg-white">
                        </div>
                        <div>
                            <label class="block text-gray-500 font-bold mb-1 text-[11px]">Año de Cursada</label>
                            <select name="course_year" required class="w-full p-2.5 border border-gray-200 rounded-xl outline-none focus:border-blue-600 bg-white">
                                <option value="1">1° Año</option>
                                <option value="2">2° Año</option>
                                <option value="3">3° Año</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-gray-500 font-bold mb-1 text-[11px]">Comisión</label>
                            <input type="text" name="commission" placeholder="Ej: Comisión 1" required class="w-full p-2.5 border border-gray-200 rounded-xl outline-none focus:border-blue-600 bg-white">
                        </div>
                        <div>
                            <label class="block text-gray-500 font-bold mb-1 text-[11px]">Obstáculo / Pista</label>
                            <select name="obstacle_name" required class="w-full p-2.5 border border-gray-200 rounded-xl outline-none focus:border-blue-600 bg-white font-medium text-xs">
                                <option value="" disabled selected>Seleccionar obstáculo...</option>
                                <option value="PISTA COMPLETA">-- PISTA COMPLETA --</option>
                                <option value="1 ESCALERA VERTICAL">1 ESCALERA VERTICAL</option>
                                <option value="2 VIGAS HORIZONTALES">2 VIGAS HORIZONTALES</option>
                                <option value="3 CABLES PARALELOS">3 CABLES PARALELOS</option>
                                <option value="4 ALAMBRADA O RED PARA REPTAR">4 ALAMBRADA O RED PARA REPTAR</option>
                                <option value="5 TRONCOS CILINDRICOS">5 TRONCOS CILINDRICOS</option>
                                <option value="6 TRIPLE BARRA O ESPALDERA">6 TRIPLE BARRA O ESPALDERA</option>
                                <option value="7 VIGAS DE EQUILIBRIO">7 VIGAS DE EQUILIBRIO</option>
                                <option value="8 MURO INCLINADO CON CUERDA">8 MURO INCLINADO CON CUERDA</option>
                                <option value="9 VIGAS ASIMETRICAS">9 VIGAS ASIMETRICAS</option>
                                <option value="10 TABLA IRLANDESA">10 TABLA IRLANDESA</option>
                                <option value="11 ALCANTARILLA / PAREJA DE BARRAS">11 ALCANTARILLA / PAREJA DE BARRAS</option>
                                <option value="12 CUATRO BARRAS EN ESCALERAS">12 CUATRO BARRAS EN ESCALERAS</option>
                                <option value="13 TERRAPLEN Y FOSO">13 TERRAPLEN Y FOSO</option>
                                <option value="14 MURO DE ASALTO">14 MURO DE ASALTO</option>
                                <option value="15 FOSO">15 FOSO</option>
                                <option value="16 ESCALERA VERTICAL">16 ESCALERA VERTICAL</option>
                                <option value="17 MURO DE ASALTO">17 MURO DE ASALTO</option>
                                <option value="18 VIGAS DE EQUILIBRIO">18 VIGAS DE EQUILIBRIO</option>
                                <option value="19 LABERINTO">19 LABERINTO</option>
                                <option value="20 TRIPLE MURO DE ASALTO">20 TRIPLE MURO DE ASALTO</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-gray-500 font-bold mb-1 text-[11px]">Técnica Utilizada (Opcional)</label>
                            <input type="text" name="technique" placeholder="Ej: Salto con tres puntos de apoyo" class="w-full p-2.5 border border-gray-200 rounded-xl outline-none focus:border-blue-600 bg-white">
                        </div>
                        <div>
                            <label class="block text-gray-500 font-bold mb-1 text-[11px]">Marca / Tiempo Registrado (Opcional)</label>
                            <input type="text" name="time_record" placeholder="Ej: 00:45 o 45 seg" class="w-full p-2.5 border border-gray-200 rounded-xl outline-none focus:border-blue-600 bg-white">
                        </div>
                    </div>

                    <div>
                        <label class="block text-gray-500 font-bold mb-1 text-[11px]">Diagnóstico de Rendimiento / Observaciones</label>
                        <input type="text" name="diagnosis" placeholder="Ej: Excelente agilidad, requiere mejorar la caída" class="w-full p-2.5 border border-gray-200 rounded-xl outline-none focus:border-blue-600 bg-white">
                    </div>

                    <button type="submit" class="self-end px-4 py-2 bg-[#0a192f] text-white font-bold rounded-xl hover:bg-blue-900 transition">
                        + Cargar Marca de Pista
                    </button>
                </form>

                <!-- Historial de Pista -->
                <div class="flex flex-col gap-2">
                    <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider">Evaluaciones de Pista Registradas</h4>

                    @forelse($selectedCadet->obstacleEvaluations as $eval)
                    <div class="p-4 bg-white border border-gray-100 rounded-2xl shadow-sm flex justify-between items-start text-xs">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="font-bold text-gray-800">{{ optional($eval->date)->format('d/m/Y') }}</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">
                                    {{ $eval->course_year }}° Año
                                </span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-gray-100 text-gray-600">
                                    {{ $eval->commission }}
                                </span>
                            </div>

                            <p class="font-bold text-gray-800 text-sm mt-1.5">
                                {{ $eval->obstacle_name }}
                                @if($eval->time_record)
                                <span class="text-blue-600 font-extrabold ml-2">⏱ {{ $eval->time_record }}</span>
                                @endif
                            </p>

                            @if($eval->technique)
                            <p class="text-gray-600 text-[11px] mt-0.5"><strong>Técnica:</strong> {{ $eval->technique }}</p>
                            @endif

                            @if($eval->diagnosis)
                            <p class="text-gray-500 text-[11px] mt-0.5"><strong>Diagnóstico:</strong> {{ $eval->diagnosis }}</p>
                            @endif
                        </div>

                        @can('eliminar evaluacion pista')
                        <form action="{{ route('obstacle-evaluations.destroy', $eval->id) }}" method="POST" onsubmit="return confirm('¿Eliminar esta evaluación?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-rose-500 hover:text-rose-700 font-bold p-1">✕</button>
                        </form>
                        @endcan
                    </div>
                    @empty
                    <div class="p-4 text-center text-xs text-gray-400 bg-gray-50 rounded-2xl">
                        Sin registros en la pista de obstáculos para este cadete.
                    </div>
                    @endforelse
                </div>

            </div>
            @endif

            <!-- CONTENIDO TAB: INSTRUCCIÓN POLICIAL -->
            @if($activeTab === 'instruccion')
            <div class="flex flex-col gap-4">

                <!-- Contenedor Principal del Formulario con Borde Dinámico -->
                <form action="{{ route('tactical-instructions.store') }}" method="POST"
                    id="form-instruccion"
                    class="bg-amber-50/30 p-5 rounded-2xl flex flex-col gap-4 text-xs border-2 border-amber-300 transition-all duration-300 shadow-sm">
                    @csrf
                    <input type="hidden" name="cadet_id" value="{{ $selectedCadet->id }}">
                    <input type="hidden" name="instruction_type" id="instruction_type_input" value="Practica">

                    <!-- Selector de Sub-Pestaña (Práctica / Teoría) -->
                    <div class="flex items-center justify-between border-b border-gray-200 pb-3">
                        <div class="flex items-center gap-2">
                            <span id="badge-modalidad" class="px-2.5 py-1 rounded-lg text-white font-extrabold text-[11px] bg-amber-500 shadow-sm uppercase tracking-wider">
                                MODO PRÁCTICA
                            </span>
                            <span class="font-bold text-gray-700 text-sm hidden sm:inline">| Cargar Registro de Instrucción</span>
                        </div>

                        <div class="flex bg-gray-200/80 p-1 rounded-xl gap-1 border border-gray-300">
                            <button type="button"
                                id="btn-practica"
                                onclick="switchModalidad('Practica')"
                                class="px-4 py-1.5 rounded-lg transition-all duration-200 text-xs bg-amber-500 text-white font-bold shadow">
                                🎯 Planilla PRÁCTICA
                            </button>
                            <button type="button"
                                id="btn-teoria"
                                onclick="switchModalidad('Teoria')"
                                class="px-4 py-1.5 rounded-lg transition-all duration-200 text-xs text-gray-600 hover:text-gray-900 font-medium">
                                📚 Planilla TEORÍA
                            </button>
                        </div>
                    </div>

                    <!-- FILA GENERAL (Aplica para ambas planillas) -->
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-3 bg-white p-3 rounded-xl border border-gray-200 shadow-sm">
                        <div>
                            <label class="block text-gray-500 font-bold mb-1 text-[11px]">Año / Curso</label>
                            <select name="course_year" required class="w-full p-2 border border-gray-200 rounded-lg outline-none focus:border-amber-500 bg-white font-medium">
                                <option value="1">1er Año</option>
                                <option value="2">2do Año</option>
                                <option value="3">3er Año</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-gray-500 font-bold mb-1 text-[11px]">Fecha</label>
                            <input type="date" name="date" value="{{ date('Y-m-d') }}" required class="w-full p-2 border border-gray-200 rounded-lg outline-none focus:border-amber-500 bg-white">
                        </div>
                        <div>
                            <label class="block text-gray-500 font-bold mb-1 text-[11px]">Comisión</label>
                            <input type="text" name="commission" placeholder="Ej: Comisión A" required class="w-full p-2 border border-gray-200 rounded-lg outline-none focus:border-amber-500 bg-white">
                        </div>
                        <div>
                            <label class="block text-gray-500 font-bold mb-1 text-[11px]">Of. Instructor</label>
                            <input type="text" name="instructor_name" placeholder="Ej: Of. Pr. Gómez" required class="w-full p-2 border border-gray-200 rounded-lg outline-none focus:border-amber-500 bg-white">
                        </div>
                    </div>

                    <!-- ========================================== -->
                    <!-- FORMULARIO 1: EXCLUSIVO PRÁCTICA           -->
                    <!-- ========================================== -->
                    <div id="section-practica" class="flex flex-col gap-3">
                        <div class="text-[11px] font-bold text-amber-800 uppercase tracking-wider flex items-center gap-1">
                            🎯 Métricas de Campo y Práctica de Tiro
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-gray-600 font-bold mb-1 text-[11px]">Arma de Fuego</label>
                                <input type="text" id="weapon_practica" name="weapon_type" placeholder="Ej: Pistola 9mm Bersa" class="w-full p-2.5 border border-gray-200 rounded-xl outline-none focus:border-amber-500 bg-white shadow-sm">
                            </div>
                            <div>
                                <label class="block text-gray-600 font-bold mb-1 text-[11px]">Cant. de Cartuchos</label>
                                <input type="number" name="cartridges_count" placeholder="Ej: 15" min="0" class="w-full p-2.5 border border-gray-200 rounded-xl outline-none focus:border-amber-500 bg-white shadow-sm">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                            <div>
                                <label class="block text-gray-600 font-bold mb-1 text-[11px]">Posición de Tiro</label>
                                <input type="text" name="shooting_position" placeholder="Ej: Isósceles / Weaver / Rodilla" class="w-full p-2.5 border border-gray-200 rounded-xl outline-none focus:border-amber-500 bg-white shadow-sm">
                            </div>
                            <div>
                                <label class="block text-gray-600 font-bold mb-1 text-[11px]">Técnica de Desenfunde</label>
                                <input type="text" name="draw_technique" placeholder="Ej: Correcta / En tiempo" class="w-full p-2.5 border border-gray-200 rounded-xl outline-none focus:border-amber-500 bg-white shadow-sm">
                            </div>
                            <div>
                                <label class="block text-gray-600 font-bold mb-1 text-[11px]">Destrabe / Despeje</label>
                                <input type="text" name="clearing_technique" placeholder="Ej: Golpe y Arrastre" class="w-full p-2.5 border border-gray-200 rounded-xl outline-none focus:border-amber-500 bg-white shadow-sm">
                            </div>
                        </div>

                        <div>
                            <label class="block text-gray-600 font-bold mb-1 text-[11px]">Disparos / Diagnóstico de Tiro</label>
                            <input type="text" name="shots_fired_detail" placeholder="Ej: 10 Impactos en Zona Alfa / Corrección en desenfunde" class="w-full p-2.5 border border-gray-200 rounded-xl outline-none focus:border-amber-500 bg-white shadow-sm">
                        </div>

                        <div class="p-3 bg-white rounded-xl border border-gray-200 grid grid-cols-2 md:grid-cols-5 gap-3 shadow-sm">
                            <label class="flex items-center gap-2 cursor-pointer text-[11px] font-bold text-gray-700">
                                <input type="checkbox" name="safety_measures_ok" value="1" class="rounded text-amber-600 focus:ring-amber-500"> Medidas Seguridad
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer text-[11px] font-bold text-gray-700">
                                <input type="checkbox" name="magazine_change" value="1" class="rounded text-amber-600 focus:ring-amber-500"> Cambio Cargador
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer text-[11px] font-bold text-gray-700">
                                <input type="checkbox" name="double_tap" value="1" class="rounded text-amber-600 focus:ring-amber-500"> Doble Tap
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer text-[11px] font-bold text-gray-700">
                                <input type="checkbox" name="night_shoot" value="1" class="rounded text-amber-600 focus:ring-amber-500"> Tiro Nocturno
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer text-[11px] font-bold text-gray-700">
                                <input type="checkbox" name="displacement" value="1" class="rounded text-amber-600 focus:ring-amber-500"> Desplazamiento
                            </label>
                        </div>
                    </div>

                    <!-- ========================================== -->
                    <!-- FORMULARIO 2: EXCLUSIVO TEORÍA             -->
                    <!-- ========================================== -->
                    <div id="section-teoria" class="flex flex-col gap-3 hidden">
                        <div class="text-[11px] font-bold text-blue-800 uppercase tracking-wider flex items-center gap-1">
                            📚 Evaluación Teórica e Infraestructura
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-gray-600 font-bold mb-1 text-[11px]">Clasificación de Arma de Fuego</label>
                                <input type="text" id="weapon_teoria" name="weapon_type_teoria" placeholder="Ej: Pistola Semiautomática Cal. 9mm" class="w-full p-2.5 border border-gray-200 rounded-xl outline-none focus:border-blue-600 bg-white shadow-sm">
                            </div>
                            <div>
                                <label class="block text-gray-600 font-bold mb-1 text-[11px]">Polígono / Ubicación</label>
                                <input type="text" name="polygon_location" placeholder="Ej: Polígono Central / Aula 2" class="w-full p-2.5 border border-gray-200 rounded-xl outline-none focus:border-blue-600 bg-white shadow-sm">
                            </div>
                        </div>

                        <div>
                            <label class="block text-gray-600 font-bold mb-1 text-[11px]">Equipamiento</label>
                            <input type="text" name="equipment_detail" placeholder="Ej: Funda reglamentaria, chaleco balístico nivel RB2" class="w-full p-2.5 border border-gray-200 rounded-xl outline-none focus:border-blue-600 bg-white shadow-sm">
                        </div>

                        <div class="p-3 bg-white rounded-xl border border-gray-200 flex flex-wrap gap-6 shadow-sm">
                            <label class="flex items-center gap-2 cursor-pointer text-[11px] font-bold text-gray-700">
                                <input type="checkbox" id="safety_teoria" name="safety_measures_ok_teoria" value="1" class="rounded text-blue-600 focus:ring-blue-500"> Medidas de Seguridad Aprobadas
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer text-[11px] font-bold text-gray-700">
                                <input type="checkbox" name="legal_framework_ok" value="1" class="rounded text-blue-600 focus:ring-blue-500"> Marco Legal / Normativo Cumplido
                            </label>
                        </div>
                    </div>

                    <!-- Botón de Envío -->
                    <button type="submit"
                        id="btn-submit"
                        class="self-end px-6 py-2.5 text-white font-bold rounded-xl transition-all duration-200 flex items-center gap-2 shadow-md bg-amber-600 hover:bg-amber-700">
                        <span>+ Guardar Planilla</span>
                        <span id="btn-submit-text" class="text-[10px] bg-black/20 px-2 py-0.5 rounded uppercase font-extrabold">PRÁCTICA</span>
                    </button>
                </form>

                <!-- Script de Dinamismo Visual y Limpieza -->
                <script>
                    function switchModalidad(type) {
                        const form = document.getElementById('form-instruccion');
                        const badge = document.getElementById('badge-modalidad');
                        const secPractica = document.getElementById('section-practica');
                        const secTeoria = document.getElementById('section-teoria');
                        const btnPractica = document.getElementById('btn-practica');
                        const btnTeoria = document.getElementById('btn-teoria');
                        const inputType = document.getElementById('instruction_type_input');
                        const btnSubmit = document.getElementById('btn-submit');
                        const btnSubmitText = document.getElementById('btn-submit-text');

                        const inputWeaponPractica = document.getElementById('weapon_practica');
                        const inputWeaponTeoria = document.getElementById('weapon_teoria');
                        const safetyTeoria = document.getElementById('safety_teoria');

                        const toggleSectionInputs = (section, enabled) => {
                            section.querySelectorAll('input, select, textarea').forEach((el) => {
                                if (el.name) {
                                    el.disabled = !enabled;
                                }
                            });
                        };

                        inputType.value = type;
                        btnSubmitText.textContent = type;

                        if (type === 'Practica') {
                            // Visibilidad de Secciones
                            secPractica.classList.remove('hidden');
                            secTeoria.classList.add('hidden');

                            // Estilos de Formulario (Tono Ámbar/Naranja)
                            form.className = "bg-amber-50/30 p-5 rounded-2xl flex flex-col gap-4 text-xs border-2 border-amber-300 transition-all duration-300 shadow-sm";
                            badge.className = "px-2.5 py-1 rounded-lg text-white font-extrabold text-[11px] bg-amber-500 shadow-sm uppercase tracking-wider";
                            badge.textContent = "MODO PRÁCTICA";

                            // Estilos Botones
                            btnPractica.className = 'px-4 py-1.5 rounded-lg transition-all duration-200 text-xs bg-amber-500 text-white font-bold shadow';
                            btnTeoria.className = 'px-4 py-1.5 rounded-lg transition-all duration-200 text-xs text-gray-600 hover:text-gray-900 font-medium';
                            btnSubmit.className = 'self-end px-6 py-2.5 text-white font-bold rounded-xl transition-all duration-200 flex items-center gap-2 shadow-md bg-amber-600 hover:bg-amber-700';

                            // Reasignación de names y atributos para evitar duplicados en request
                            inputWeaponPractica.name = 'weapon_type';
                            inputWeaponPractica.required = true;

                            inputWeaponTeoria.name = 'weapon_type_teoria';
                            inputWeaponTeoria.required = false;
                            safetyTeoria.name = 'safety_measures_ok_teoria';

                            toggleSectionInputs(secPractica, true);
                            toggleSectionInputs(secTeoria, false);
                        } else {
                            // Visibilidad de Secciones
                            secPractica.classList.add('hidden');
                            secTeoria.classList.remove('hidden');

                            // Estilos de Formulario (Tono Azul)
                            form.className = "bg-blue-50/30 p-5 rounded-2xl flex flex-col gap-4 text-xs border-2 border-blue-300 transition-all duration-300 shadow-sm";
                            badge.className = "px-2.5 py-1 rounded-lg text-white font-extrabold text-[11px] bg-blue-600 shadow-sm uppercase tracking-wider";
                            badge.textContent = "MODO TEORÍA";

                            // Estilos Botones
                            btnPractica.className = 'px-4 py-1.5 rounded-lg transition-all duration-200 text-xs text-gray-600 hover:text-gray-900 font-medium';
                            btnTeoria.className = 'px-4 py-1.5 rounded-lg transition-all duration-200 text-xs bg-blue-600 text-white font-bold shadow';
                            btnSubmit.className = 'self-end px-6 py-2.5 text-white font-bold rounded-xl transition-all duration-200 flex items-center gap-2 shadow-md bg-blue-700 hover:bg-blue-800';

                            // Reasignación de names
                            inputWeaponTeoria.name = 'weapon_type';
                            inputWeaponTeoria.required = true;
                            safetyTeoria.name = 'safety_measures_ok';

                            inputWeaponPractica.name = 'weapon_type_practica';
                            inputWeaponPractica.required = false;

                            toggleSectionInputs(secPractica, false);
                            toggleSectionInputs(secTeoria, true);
                        }
                    }
                </script>

                <!-- HISTORIAL DE REGISTROS -->
                <div class="flex flex-col gap-2 mt-2">
                    <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider">Historial de Instrucción Policial</h4>

                    @forelse($selectedCadet->tacticalInstructions as $item)
                    <div class="p-4 bg-white border border-gray-100 rounded-2xl shadow-sm flex justify-between items-start text-xs border-l-4 {{ $item->instruction_type === 'Practica' ? 'border-l-amber-500' : 'border-l-blue-600' }}">
                        <div class="flex flex-col gap-1.5">
                            <div class="flex items-center gap-2">
                                <span class="font-bold text-gray-800">{{ optional($item->date)->format('d/m/Y') }}</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-800 border border-slate-200">
                                    {{ $item->course_year }}
                                </span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $item->instruction_type === 'Practica' ? 'bg-amber-100 text-amber-800' : 'bg-blue-100 text-blue-800' }}">
                                    {{ strtoupper($item->instruction_type) }}
                                </span>
                                <span class="px-2 py-0.5 bg-gray-100 text-gray-700 rounded-md text-[10px] font-bold">
                                    {{ $item->commission }}
                                </span>
                            </div>

                            @if($item->instruction_type === 'Practica')
                            <p class="font-bold text-gray-900 text-sm">
                                Arma: {{ $item->weapon_type }}
                                @if($item->cartridges_count) <span class="text-xs font-normal text-gray-500">({{ $item->cartridges_count }} cartuchos)</span> @endif
                            </p>

                            <div class="grid grid-cols-2 md:grid-cols-3 gap-x-4 gap-y-1 text-gray-600 text-[11px]">
                                @if($item->shooting_position) <div><strong>Posición:</strong> {{ $item->shooting_position }}</div> @endif
                                @if($item->draw_technique) <div><strong>Desenfunde:</strong> {{ $item->draw_technique }}</div> @endif
                                @if($item->clearing_technique) <div><strong>Destrabe/Despeje:</strong> {{ $item->clearing_technique }}</div> @endif
                                @if($item->shots_fired_detail) <div class="col-span-2"><strong>Disparos:</strong> {{ $item->shots_fired_detail }}</div> @endif
                            </div>

                            <div class="flex flex-wrap gap-1.5 mt-1">
                                @if($item->safety_measures_ok) <span class="px-2 py-0.5 bg-emerald-50 text-emerald-700 border border-emerald-200 rounded text-[10px] font-bold">✓ Medidas Seguridad</span> @endif
                                @if($item->magazine_change) <span class="px-2 py-0.5 bg-amber-50 text-amber-700 border border-amber-200 rounded text-[10px] font-bold">✓ Cambio Cargador</span> @endif
                                @if($item->double_tap) <span class="px-2 py-0.5 bg-indigo-50 text-indigo-700 border border-indigo-200 rounded text-[10px] font-bold">✓ Doble Tap</span> @endif
                                @if($item->night_shoot) <span class="px-2 py-0.5 bg-purple-50 text-purple-700 border border-purple-200 rounded text-[10px] font-bold">✓ Tiro Nocturno</span> @endif
                                @if($item->displacement) <span class="px-2 py-0.5 bg-cyan-50 text-cyan-700 border border-cyan-200 rounded text-[10px] font-bold">✓ Desplazamiento</span> @endif
                            </div>
                            @else
                            <p class="font-bold text-gray-900 text-sm">
                                Clasificación Arma: {{ $item->weapon_type }}
                            </p>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-4 gap-y-1 text-gray-600 text-[11px]">
                                @if($item->polygon_location) <div><strong>Polígono / Ubicación:</strong> {{ $item->polygon_location }}</div> @endif
                                @if($item->equipment_detail) <div><strong>Equipamiento:</strong> {{ $item->equipment_detail }}</div> @endif
                            </div>

                            <div class="flex flex-wrap gap-1.5 mt-1">
                                @if($item->safety_measures_ok) <span class="px-2 py-0.5 bg-emerald-50 text-emerald-700 border border-emerald-200 rounded text-[10px] font-bold">✓ Medidas Seguridad</span> @endif
                                @if($item->legal_framework_ok) <span class="px-2 py-0.5 bg-blue-50 text-blue-700 border border-blue-200 rounded text-[10px] font-bold">✓ Marco Legal</span> @endif
                            </div>
                            @endif

                            <p class="text-gray-400 text-[10px] mt-1">Of. Instructor: {{ $item->instructor_name }}</p>
                        </div>

                        @can('eliminar instruccion policial')
                        <form action="{{ route('tactical-instructions.destroy', $item->id) }}" method="POST" onsubmit="return confirm('¿Eliminar este registro?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-rose-500 hover:text-rose-700 font-bold p-1">✕</button>
                        </form>
                        @endcan
                    </div>
                    @empty
                    <div class="p-4 text-center text-xs text-gray-400 bg-gray-50 rounded-2xl">
                        Sin registros de instrucción policial cargados para este cadete.
                    </div>
                    @endforelse
                </div>

            </div>
            @endif

        </div>
        @else
        <div class="col-span-12 lg:col-span-6 bg-white p-6 rounded-3xl shadow-sm flex items-center justify-center text-gray-400 text-xs">
            Selecciona un cadete para ver su información.
        </div>
        @endif

        <!-- COLUMNA 3: CRONOGRAMA -->
        <div class="col-span-12 lg:col-span-3 flex flex-col gap-6">
            <div class="bg-white p-5 rounded-3xl shadow-sm">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="font-bold text-gray-800 text-sm">Cronograma</h3>
                </div>
                <div class="text-center font-bold text-sm text-gray-800 mb-2">Julio 2026</div>
                <div class="grid grid-cols-7 gap-1 text-center text-xs font-medium text-gray-400 my-2">
                    <span>L</span><span>M</span><span>M</span><span>J</span><span>V</span><span>S</span><span>D</span>
                </div>
                <div class="grid grid-cols-7 gap-1 text-center text-xs font-bold text-gray-700">
                    <span class="p-2 text-gray-300">1</span>
                    <span class="p-2 text-gray-300">2</span>
                    <span class="p-2 bg-blue-50 text-blue-600 rounded-full">3</span>
                    <span class="p-2">4</span>
                    <span class="p-2">5</span>
                    <span class="p-2">6</span>
                    <span class="p-2">7</span>
                    <span class="p-2 bg-[#0a192f] text-white rounded-full">8</span>
                    <span class="p-2">9</span>
                    <span class="p-2">10</span>
                </div>
            </div>
        </div>
       

    </div>
</div>
@endsection