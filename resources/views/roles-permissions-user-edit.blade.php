@extends('layouts.app')

@section('content')
<div class="p-6 max-w-3xl mx-auto">
    <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold">Editar usuario</h1>
                <p class="text-sm text-gray-500">Actualiza datos y roles del usuario.</p>
            </div>
            <a href="{{ route('roles-permissions') }}" class="text-sm text-blue-600 hover:underline">Volver a Roles y permisos</a>
        </div>

        @if($errors->any())
        <div class="mb-4 rounded-3xl bg-rose-50 border border-rose-100 text-rose-700 px-5 py-4">
            <ul class="list-disc list-inside text-sm">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('roles-permissions.users.update', $user) }}" method="POST" class="grid grid-cols-1 gap-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-600">Nombre</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full rounded-2xl border border-gray-200 px-4 py-3 focus:border-blue-500 focus:ring-blue-100 focus:outline-none">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-600">Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full rounded-2xl border border-gray-200 px-4 py-3 focus:border-blue-500 focus:ring-blue-100 focus:outline-none">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-600">Nueva contraseña</label>
                    <input type="password" name="password" class="w-full rounded-2xl border border-gray-200 px-4 py-3 focus:border-blue-500 focus:ring-blue-100 focus:outline-none">
                    <p class="text-xs text-gray-500 mt-1">Dejar vacío para conservar la contraseña actual.</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-600">Confirmar contraseña</label>
                    <input type="password" name="password_confirmation" class="w-full rounded-2xl border border-gray-200 px-4 py-3 focus:border-blue-500 focus:ring-blue-100 focus:outline-none">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-600">Roles</label>
                    <select name="roles[]" multiple class="w-full rounded-2xl border border-gray-200 px-4 py-3 focus:border-blue-500 focus:ring-blue-100 focus:outline-none">
                        @php $userRoleIds = old('roles', $user->roles->pluck('id')->toArray()); @endphp
                        @foreach($roles as $role)
                        <option value="{{ $role->id }}" {{ in_array($role->id, $userRoleIds) ? 'selected' : '' }}>{{ $role->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <button type="submit" class="rounded-2xl bg-[#0a192f] text-white px-5 py-3 font-semibold hover:bg-blue-900 transition">Guardar cambios</button>
                <a href="{{ route('roles-permissions') }}" class="text-sm text-gray-500 hover:text-gray-700">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection
