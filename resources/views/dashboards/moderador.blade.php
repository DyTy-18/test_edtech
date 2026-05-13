<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <span class="text-2xl">🎓</span>
            <div>
                <h2 class="font-bold text-xl text-white leading-tight">Panel de Moderador</h2>
                <p class="text-xs text-gray-400 mt-0.5">Gestión de cursos y reportes</p>
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Bienvenida --}}
            <div class="bg-gradient-to-r from-amber-900/50 to-orange-900/30 border border-amber-700/50 rounded-xl px-6 py-4 flex items-center justify-between">
                <div>
                    <p class="text-gray-300 text-sm">Bienvenido de nuevo,</p>
                    <p class="text-white font-bold text-lg">{{ auth()->user()->name }}</p>
                </div>
                <span class="bg-amber-600/30 border border-amber-500/50 text-amber-300 text-xs font-semibold px-3 py-1 rounded-full">
                    {{ auth()->user()->getRoleNames()->join(', ') }}
                </span>
            </div>

            {{-- Tarjetas --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <div class="bg-gray-900 border border-gray-800 rounded-xl p-6 hover:border-amber-700/60 transition-colors duration-200">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 bg-amber-600/20 rounded-lg flex items-center justify-center text-xl">📚</div>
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
                        @cannot('eliminar-cursos')
                            <span class="bg-gray-800 border border-gray-700 text-gray-600 text-xs px-2.5 py-1 rounded-md line-through">eliminar</span>
                        @endcannot
                    </div>
                </div>

                <div class="bg-gray-900 border border-gray-800 rounded-xl p-6 hover:border-amber-700/60 transition-colors duration-200">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 bg-orange-600/20 rounded-lg flex items-center justify-center text-xl">📊</div>
                        <div>
                            <h3 class="font-bold text-white">Reportes</h3>
                            <p class="text-gray-500 text-xs">Estadísticas del sistema</p>
                        </div>
                    </div>
                    @can('ver-reportes')
                        <span class="bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 text-xs px-2.5 py-1 rounded-md">ver reportes</span>
                    @endcan
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
