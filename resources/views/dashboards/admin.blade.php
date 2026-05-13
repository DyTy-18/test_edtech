<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <span class="text-2xl">🛡️</span>
            <div>
                <h2 class="font-bold text-xl text-white leading-tight">Panel de Administrador</h2>
                <p class="text-xs text-gray-400 mt-0.5">Acceso total al sistema</p>
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Bienvenida --}}
            <div class="bg-gradient-to-r from-indigo-900/60 to-purple-900/40 border border-indigo-700/50 rounded-xl px-6 py-4 flex items-center justify-between">
                <div>
                    <p class="text-gray-300 text-sm">Bienvenido de nuevo,</p>
                    <p class="text-white font-bold text-lg">{{ auth()->user()->name }}</p>
                </div>
                <span class="bg-indigo-600/30 border border-indigo-500/50 text-indigo-300 text-xs font-semibold px-3 py-1 rounded-full">
                    {{ auth()->user()->getRoleNames()->join(', ') }}
                </span>
            </div>

            {{-- Tarjetas de permisos --}}
            {{-- <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

                <div class="bg-gray-900 border border-gray-800 rounded-xl p-6 hover:border-indigo-700/60 transition-colors duration-200">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 bg-indigo-600/20 rounded-lg flex items-center justify-center text-xl">👥</div>
                        <div>
                            <h3 class="font-bold text-white">Usuarios</h3>
                            <p class="text-gray-500 text-xs">Gestión de cuentas</p>
                        </div>
                    </div>
                    <div class="flex gap-2 flex-wrap">
                        @can('ver-usuarios')
                            <span class="bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 text-xs px-2.5 py-1 rounded-md">ver</span>
                        @endcan
                        @can('crear-usuarios')
                            <span class="bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 text-xs px-2.5 py-1 rounded-md">crear</span>
                        @endcan
                        @can('editar-usuarios')
                            <span class="bg-blue-500/15 border border-blue-500/30 text-blue-400 text-xs px-2.5 py-1 rounded-md">editar</span>
                        @endcan
                        @can('eliminar-usuarios')
                            <span class="bg-red-500/15 border border-red-500/30 text-red-400 text-xs px-2.5 py-1 rounded-md">eliminar</span>
                        @endcan
                    </div>
                </div>

                <div class="bg-gray-900 border border-gray-800 rounded-xl p-6 hover:border-indigo-700/60 transition-colors duration-200">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 bg-purple-600/20 rounded-lg flex items-center justify-center text-xl">📚</div>
                        <div>
                            <h3 class="font-bold text-white">Cursos</h3>
                            <p class="text-gray-500 text-xs">Catálogo educativo</p>
                        </div>
                    </div>
                    <div class="flex gap-2 flex-wrap">
                        @can('ver-cursos')
                            <span class="bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 text-xs px-2.5 py-1 rounded-md">ver</span>
                        @endcan
                        @can('crear-cursos')
                            <span class="bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 text-xs px-2.5 py-1 rounded-md">crear</span>
                        @endcan
                        @can('editar-cursos')
                            <span class="bg-blue-500/15 border border-blue-500/30 text-blue-400 text-xs px-2.5 py-1 rounded-md">editar</span>
                        @endcan
                        @can('eliminar-cursos')
                            <span class="bg-red-500/15 border border-red-500/30 text-red-400 text-xs px-2.5 py-1 rounded-md">eliminar</span>
                        @endcan
                    </div>
                </div>

                <div class="bg-gray-900 border border-gray-800 rounded-xl p-6 hover:border-indigo-700/60 transition-colors duration-200">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 bg-cyan-600/20 rounded-lg flex items-center justify-center text-xl">📊</div>
                        <div>
                            <h3 class="font-bold text-white">Reportes</h3>
                            <p class="text-gray-500 text-xs">Estadísticas del sistema</p>
                        </div>
                    </div>
                    @can('ver-reportes')
                        <span class="bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 text-xs px-2.5 py-1 rounded-md">ver reportes</span>
                    @endcan
                </div>

            </div> --}}

            {{-- Accesos rápidos --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

                <a href="{{ route('pruebas.index') }}"
                   class="group bg-gray-900 border border-gray-800 rounded-xl p-6 flex items-center gap-4 hover:border-indigo-600/60 hover:bg-gray-800/60 transition-all duration-200">
                    <div class="w-12 h-12 bg-indigo-600/20 group-hover:bg-indigo-600/30 rounded-xl flex items-center justify-center text-2xl transition-colors">📋</div>
                    <div>
                        <p class="font-bold text-white group-hover:text-indigo-300 transition-colors">Banco de Pruebas</p>
                        <p class="text-sm text-gray-500">Crear y gestionar pruebas técnicas</p>
                    </div>
                    <svg class="ml-auto h-5 w-5 text-gray-600 group-hover:text-indigo-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>

                <a href="{{ route('asignaciones.index') }}"
                   class="group bg-gray-900 border border-gray-800 rounded-xl p-6 flex items-center gap-4 hover:border-purple-600/60 hover:bg-gray-800/60 transition-all duration-200">
                    <div class="w-12 h-12 bg-purple-600/20 group-hover:bg-purple-600/30 rounded-xl flex items-center justify-center text-2xl transition-colors">👤</div>
                    <div>
                        <p class="font-bold text-white group-hover:text-purple-300 transition-colors">Asignaciones</p>
                        <p class="text-sm text-gray-500">Ver candidatos y sus pruebas asignadas</p>
                    </div>
                    <svg class="ml-auto h-5 w-5 text-gray-600 group-hover:text-purple-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>

                <a href="{{ route('admin.usuarios.index') }}"
                   class="group bg-gray-900 border border-gray-800 rounded-xl p-6 flex items-center gap-4 hover:border-cyan-600/60 hover:bg-gray-800/60 transition-all duration-200">
                    <div class="w-12 h-12 bg-cyan-600/20 group-hover:bg-cyan-600/30 rounded-xl flex items-center justify-center text-2xl transition-colors">👥</div>
                    <div>
                        <p class="font-bold text-white group-hover:text-cyan-300 transition-colors">Usuarios</p>
                        <p class="text-sm text-gray-500">Gestionar cuentas y roles</p>
                    </div>
                    <svg class="ml-auto h-5 w-5 text-gray-600 group-hover:text-cyan-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>

            </div>

        </div>
    </div>
</x-app-layout>
