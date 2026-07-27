@extends('layouts.app')

@section('content')
<div class="p-6">
    <div class="flex flex-col gap-4 md:flex-row md:items-start md:justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold">Usuarios, Roles y Permisos</h1>
            <p class="text-sm text-gray-500 mt-2">Crea usuarios, roles y permisos, y asigna roles y permisos desde esta pantalla.</p>
        </div>
    </div>

    @if(session('success'))
    <div class="rounded-3xl bg-emerald-50 border border-emerald-100 text-emerald-700 px-5 py-4 mb-6">
        {{ session('success') }}
    </div>
    @endif

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-4">
            <h2 class="text-base font-semibold mb-3">Crear usuario</h2>
            <form action="{{ route('roles-permissions.users.store') }}" method="POST" class="flex flex-col gap-3">
                @csrf
                <label class="text-sm font-medium text-gray-600">Nombre</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="w-full rounded-2xl border border-gray-200 px-4 py-2 focus:border-blue-500 focus:ring-blue-100 focus:outline-none" placeholder="Ej: Juan Pérez">
                @error('name')<p class="text-sm text-rose-600">{{ $message }}</p>@enderror

                <label class="text-sm font-medium text-gray-600">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="w-full rounded-2xl border border-gray-200 px-4 py-2 focus:border-blue-500 focus:ring-blue-100 focus:outline-none" placeholder="usuario@dominio.com">
                @error('email')<p class="text-sm text-rose-600">{{ $message }}</p>@enderror

                <label class="text-sm font-medium text-gray-600">Contraseña</label>
                <input type="password" name="password" required class="w-full rounded-2xl border border-gray-200 px-4 py-2 focus:border-blue-500 focus:ring-blue-100 focus:outline-none">
                @error('password')<p class="text-sm text-rose-600">{{ $message }}</p>@enderror

                <label class="text-sm font-medium text-gray-600">Confirmar contraseña</label>
                <input type="password" name="password_confirmation" required class="w-full rounded-2xl border border-gray-200 px-4 py-2 focus:border-blue-500 focus:ring-blue-100 focus:outline-none">

                <label class="text-sm font-medium text-gray-600">Roles</label>
                <select name="roles[]" multiple class="w-full rounded-2xl border border-gray-200 px-4 py-2 focus:border-blue-500 focus:ring-blue-100 focus:outline-none">
                    @foreach($roles as $role)
                    <option value="{{ $role->id }}" {{ in_array($role->id, old('roles', [])) ? 'selected' : '' }}>{{ $role->name }}</option>
                    @endforeach
                </select>

                <button type="submit" class="mt-2 rounded-2xl bg-[#0a192f] text-white px-4 py-2 font-semibold hover:bg-blue-900 transition">Crear usuario</button>
            </form>
        </div>

        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-4">
            <h2 class="text-base font-semibold mb-3">Crear rol</h2>
            <form action="{{ route('roles-permissions.roles.store') }}" method="POST" class="flex flex-col gap-3">
                @csrf
                <label class="text-sm font-medium text-gray-600">Nombre del rol</label>
                <input type="text" name="name" required class="w-full rounded-2xl border border-gray-200 px-4 py-2 focus:border-blue-500 focus:ring-blue-100 focus:outline-none" placeholder="Ej: Oficial Instructor">
                @error('name')<p class="text-sm text-rose-600">{{ $message }}</p>@enderror
                <button type="submit" class="mt-2 rounded-2xl bg-[#0a192f] text-white px-4 py-2 font-semibold hover:bg-blue-900 transition">Crear rol</button>
            </form>
        </div>

        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-4">
            <h2 class="text-base font-semibold mb-3">Crear permiso</h2>
            <form action="{{ route('roles-permissions.permissions.store') }}" method="POST" class="flex flex-col gap-3">
                @csrf
                <label class="text-sm font-medium text-gray-600">Nombre del permiso</label>
                <input type="text" name="name" required class="w-full rounded-2xl border border-gray-200 px-4 py-2 focus:border-blue-500 focus:ring-blue-100 focus:outline-none" placeholder="Ej: ver cadetes">
                @error('name')<p class="text-sm text-rose-600">{{ $message }}</p>@enderror
                <button type="submit" class="mt-2 rounded-2xl bg-[#0a192f] text-white px-4 py-2 font-semibold hover:bg-blue-900 transition">Crear permiso</button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6 mt-6">
        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-4">
            <h2 class="text-base font-semibold mb-3">Roles</h2>
            <div class="space-y-3">
                @foreach($roles as $role)
                <div class="rounded-3xl border border-gray-200 p-3">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <h3 class="font-bold text-gray-800">{{ $role->name }}</h3>
                            <p class="text-xs text-gray-500">Permisos: {{ $role->permissions->pluck('name')->join(', ') ?: 'Sin permisos' }}</p>
                        </div>
                        <form action="{{ route('roles-permissions.roles.destroy', $role) }}" method="POST" onsubmit="return confirm('¿Eliminar este rol?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs text-rose-600 hover:text-rose-800">Eliminar</button>
                        </form>
                    </div>

                    <form action="{{ route('roles-permissions.roles.permissions.sync', $role) }}" method="POST" class="mt-3 space-y-3">
                        @csrf
                        <label class="block text-sm font-medium text-gray-600">Asignar permisos</label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                            @foreach($permissions as $permission)
                            <label class="flex items-center gap-2 rounded-2xl border border-gray-200 px-3 py-2 text-sm cursor-pointer hover:bg-gray-50">
                                <input type="checkbox" name="permissions[]" value="{{ $permission->id }}" class="rounded text-blue-600" {{ $role->hasPermissionTo($permission) ? 'checked' : '' }}>
                                <span>{{ $permission->name }}</span>
                            </label>
                            @endforeach
                        </div>
                        <button type="submit" class="mt-2 rounded-2xl bg-blue-600 text-white px-3 py-2 font-semibold hover:bg-blue-700 transition">Guardar permisos</button>
                    </form>
                </div>
                @endforeach
            </div>
        </div>

        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-4">
            <h2 class="text-base font-semibold mb-3">Permisos</h2>
            <div class="space-y-3">
                @foreach($permissions as $permission)
                <div class="flex items-center justify-between rounded-3xl border border-gray-200 p-3">
                    <div>
                        <p class="font-semibold text-gray-800">{{ $permission->name }}</p>
                    </div>
                    <form action="{{ route('roles-permissions.permissions.destroy', $permission) }}" method="POST" onsubmit="return confirm('¿Eliminar este permiso?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs text-rose-600 hover:text-rose-800">Eliminar</button>
                    </form>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-3 mt-6">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="text-base font-semibold">Usuarios</h2>
                <p class="text-sm text-gray-500">Lista de usuarios con roles asignados y opción de actualizar.</p>
            </div>
        </div>

        <div class="space-y-3">
            @foreach($users as $user)
            <div class="rounded-3xl border border-gray-200 p-3">
                <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <h3 class="font-bold text-gray-800">{{ $user->name }}</h3>
                        <p class="text-sm text-gray-500">{{ $user->email }}</p>
                        <div class="mt-2 flex flex-wrap gap-2">
                            @forelse($user->roles as $role)
                            <span class="rounded-full bg-blue-100 text-blue-800 px-3 py-1 text-xs font-medium">{{ $role->name }}</span>
                            @empty
                            <span class="rounded-full bg-gray-100 text-gray-600 px-3 py-1 text-xs font-medium">Sin roles</span>
                            @endforelse
                        </div>
                    </div>

                    <div class="flex flex-col gap-2 w-full lg:w-auto">
                        <a href="{{ route('roles-permissions.users.edit', $user) }}" class="inline-flex items-center justify-center rounded-2xl border border-gray-200 bg-white px-3 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition">Editar usuario</a>

                        <form action="{{ route('roles-permissions.users.destroy', $user) }}" method="POST" onsubmit="return confirm('¿Eliminar este usuario?');" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full rounded-2xl bg-rose-50 text-rose-600 px-3 py-2 text-sm font-semibold hover:bg-rose-100 transition">Eliminar usuario</button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
