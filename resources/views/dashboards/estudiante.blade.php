<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <span class="text-2xl">🎒</span>
            <div>
                <h2 class="font-bold text-xl text-white leading-tight">Panel de Estudiante</h2>
                <p class="text-xs text-gray-400 mt-0.5">Tu espacio de aprendizaje</p>
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Bienvenida --}}
            <div class="bg-gradient-to-r from-emerald-900/50 to-teal-900/30 border border-emerald-700/50 rounded-xl px-6 py-4 flex items-center justify-between">
                <div>
                    <p class="text-gray-300 text-sm">Bienvenido de nuevo,</p>
                    <p class="text-white font-bold text-lg">{{ auth()->user()->name }}</p>
                </div>
                <span class="bg-emerald-600/30 border border-emerald-500/50 text-emerald-300 text-xs font-semibold px-3 py-1 rounded-full">
                    {{ auth()->user()->getRoleNames()->join(', ') }}
                </span>
            </div>

            {{-- Mis pruebas --}}
            <div>
                <h3 class="text-sm font-semibold text-gray-400 uppercase tracking-wide mb-3">Mis Pruebas Asignadas</h3>

                @if($asignaciones->isEmpty())
                    <div class="bg-gray-900 border border-gray-800 rounded-xl py-16 text-center">
                        <div class="text-4xl mb-3">📭</div>
                        <p class="text-white font-semibold">No tienes pruebas asignadas</p>
                        <p class="text-gray-500 text-sm mt-1">Cuando te asignen una prueba aparecerá aquí.</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($asignaciones as $asignacion)
                            @php
                                $estadoClasses = match($asignacion->estado) {
                                    'completada'  => 'bg-emerald-500/15 border-emerald-500/40 text-emerald-400',
                                    'en_progreso' => 'bg-indigo-500/15 border-indigo-500/40 text-indigo-400',
                                    'vencida'     => 'bg-red-500/15 border-red-500/40 text-red-400',
                                    default       => 'bg-amber-500/15 border-amber-500/40 text-amber-400',
                                };
                                $nivelClasses = match($asignacion->prueba->nivel ?? '') {
                                    'pasante'     => 'bg-violet-500/15 border-violet-500/30 text-violet-300',
                                    'junior'      => 'bg-blue-500/15 border-blue-500/30 text-blue-300',
                                    'semi-senior' => 'bg-emerald-500/15 border-emerald-500/30 text-emerald-300',
                                    'senior'      => 'bg-amber-500/15 border-amber-500/30 text-amber-300',
                                    default       => 'bg-gray-600/30 border-gray-600/30 text-gray-400',
                                };
                                $puedeAcceder = in_array($asignacion->estado, ['pendiente', 'en_progreso']);
                            @endphp

                            <div class="bg-gray-900 border border-gray-800 rounded-xl overflow-hidden hover:border-gray-700 transition-colors">
                                {{-- Franja de estado --}}
                                <div class="h-1 w-full {{ $asignacion->estado === 'completada' ? 'bg-emerald-500' : ($asignacion->estado === 'vencida' ? 'bg-red-500' : ($asignacion->estado === 'en_progreso' ? 'bg-indigo-500' : 'bg-amber-500')) }}"></div>

                                <div class="p-5 space-y-3">
                                    {{-- Título y estado --}}
                                    <div class="flex items-start justify-between gap-3">
                                        <h4 class="font-bold text-white leading-snug">
                                            {{ $asignacion->prueba->titulo ?? 'Prueba eliminada' }}
                                        </h4>
                                        <span class="shrink-0 text-xs font-semibold px-2.5 py-1 rounded-full border {{ $estadoClasses }}">
                                            {{ ucfirst(str_replace('_', ' ', $asignacion->estado)) }}
                                        </span>
                                    </div>

                                    {{-- Meta --}}
                                    <div class="flex flex-wrap gap-2">
                                        @if($asignacion->prueba)
                                            <span class="text-xs font-medium px-2.5 py-0.5 rounded-full border {{ $nivelClasses }}">
                                                {{ ucfirst($asignacion->prueba->nivel) }}
                                            </span>
                                            <span class="text-xs text-gray-500 bg-gray-800 border border-gray-700 px-2.5 py-0.5 rounded-full">
                                                ⏱ {{ $asignacion->prueba->duracion_minutos }} min
                                            </span>
                                        @endif
                                        @if($asignacion->fecha_limite)
                                            <span class="text-xs text-gray-500 bg-gray-800 border border-gray-700 px-2.5 py-0.5 rounded-full">
                                                📅 Límite: {{ $asignacion->fecha_limite->format('d/m/Y H:i') }}
                                            </span>
                                        @endif
                                    </div>

                                    {{-- Progreso / fecha completada --}}
                                    @if($asignacion->estado === 'completada' && $asignacion->completada_en)
                                        <p class="text-xs text-emerald-500">
                                            ✓ Completada el {{ $asignacion->completada_en->format('d/m/Y \a \l\a\s H:i') }}
                                        </p>
                                    @elseif($asignacion->iniciada_en)
                                        <p class="text-xs text-indigo-400">
                                            En progreso desde {{ $asignacion->iniciada_en->format('d/m/Y H:i') }}
                                        </p>
                                    @endif

                                    {{-- Acción --}}
                                    <div class="pt-1">
                                        @if($puedeAcceder)
                                            <a href="{{ route('candidato.prueba', $asignacion->token) }}"
                                               class="inline-flex items-center gap-2 w-full justify-center bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold py-2.5 rounded-lg transition-colors">
                                                {{ $asignacion->estado === 'en_progreso' ? 'Continuar prueba' : 'Iniciar prueba' }}
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                                </svg>
                                            </a>
                                        @elseif($asignacion->estado === 'completada')
                                            <span class="inline-flex items-center gap-2 w-full justify-center bg-emerald-600/20 border border-emerald-600/30 text-emerald-400 text-sm font-semibold py-2.5 rounded-lg">
                                                ✓ Prueba completada
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-2 w-full justify-center bg-red-600/10 border border-red-600/20 text-red-400 text-sm py-2.5 rounded-lg">
                                                Prueba vencida
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
