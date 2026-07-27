<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instituto de Cadetes - Sistema de Gestión</title>
    <!-- Tailwind CSS (Vite) / CDN fallback -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f3f4f6; }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
    </style>
</head>
<body class="bg-[#eef1f6] text-gray-800 antialiased flex h-screen overflow-hidden">

    <!-- 1. SIDEBAR NAVEGACIÓN (Azul Noche) -->
    <aside class="w-20 bg-[#0a192f] flex flex-col items-center py-6 justify-between z-20 shadow-xl">
        <div class="flex flex-col items-center gap-8 w-full">
            <!-- Logo / Escudo -->
            <div class="w-12 h-12 bg-blue-600 text-white rounded-2xl flex items-center justify-center font-bold text-xl shadow-lg shadow-blue-500/30">
                <i class="bi bi-shield-check text-2xl"></i>
            </div>

            <!-- Menú de Iconos -->
            <nav class="flex flex-col gap-5 w-full items-center">
                <a href="{{ route('dashboard') }}" title="Cadetes" class="w-12 h-12 flex items-center justify-center rounded-xl bg-blue-600/20 text-blue-400 hover:bg-blue-600 hover:text-white transition">
                    <i class="bi bi-people-fill text-xl"></i>
                </a>
                @if(Auth::user() && Auth::user()->hasRole('SuperAdmin'))
                <a href="{{ route('roles-permissions') }}" title="Usuarios, Roles y Permisos" class="w-12 h-12 flex items-center justify-center rounded-xl text-gray-400 hover:bg-white/10 hover:text-white transition">
                    <i class="bi bi-shield-lock-fill text-xl"></i>
                </a>
                <a href="{{ route('reports') }}" title="Reportes" class="w-12 h-12 flex items-center justify-center rounded-xl text-gray-400 hover:bg-white/10 hover:text-white transition">
                    <i class="bi bi-bar-chart-fill text-xl"></i>
                </a>
                <a href="{{ route('audits') }}" title="Auditorías" class="w-12 h-12 flex items-center justify-center rounded-xl text-gray-400 hover:bg-white/10 hover:text-white transition">
                    <i class="bi bi-clipboard-data-fill text-xl"></i>
                </a>
                @endif
            </nav>
        </div>

        <a href="{{ route('profile.edit') }}" class="w-12 h-12 flex items-center justify-center rounded-xl text-gray-400 hover:bg-white/10 hover:text-white transition">
            <i class="bi bi-gear-fill text-xl"></i>
        </a>
    </aside>

    <!-- ÁREA PRINCIPAL -->
    <div class="flex-1 flex flex-col overflow-hidden">
        
        <!-- 2. BARRA SUPERIOR / TOPBAR -->
        <header class="h-16 bg-transparent px-8 flex items-center justify-between mt-2">
            @unless(request()->routeIs('dashboard', 'roles-permissions', 'reports', 'audits'))
            <div class="flex items-center bg-white px-4 py-2 rounded-full shadow-sm w-96 border border-gray-100">
                <i class="bi bi-search text-gray-400 mr-3"></i>
                <input type="text" placeholder="Buscar cadete por nombre o DNI..." class="w-full bg-transparent outline-none text-sm text-gray-600 placeholder-gray-400">
                <button class="bg-[#0a192f] text-white text-xs px-4 py-1.5 rounded-full font-medium ml-2 hover:bg-blue-900 transition">
                    Buscar
                </button>
            </div>
            @else
            <div class="w-96"></div>
            @endunless

            <div class="flex items-center gap-4">
                <button class="w-9 h-9 rounded-full bg-white flex items-center justify-center text-gray-500 shadow-sm hover:text-blue-600">
                    <i class="bi bi-bell"></i>
                </button>
                <div class="flex items-center gap-3 pl-4 border-l border-gray-300">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name ?? 'Oficial') }}&background=0a192f&color=fff" class="w-10 h-10 rounded-full border-2 border-white shadow-sm" alt="Avatar">
                    <div class="text-left text-xs">
                        <p class="font-bold text-gray-800">{{ Auth::user()->name ?? 'Usuario' }}</p>
                        <p class="text-gray-400">{{ Auth::user()->email ?? '' }}</p>
                    </div>
                </div>

                <!-- Botón Logout -->
                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="w-9 h-9 rounded-full bg-red-50 text-red-500 flex items-center justify-center shadow-sm hover:bg-red-500 hover:text-white transition" title="Cerrar Sesión">
                        <i class="bi bi-box-arrow-right"></i>
                    </button>
                </form>
            </div>
        </header>

        <!-- 3. CONTENIDO DINÁMICO -->
        <main class="flex-1 overflow-y-auto px-8 py-4">
            @yield('content')
        </main>
    </div>

</body>
</html>