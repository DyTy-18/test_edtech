<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <span class="text-2xl">📋</span>
                <div>
                    <h2 class="font-bold text-xl text-white leading-tight">Banco de Pruebas</h2>
                    <p class="text-gray-400 text-sm mt-0.5">Diseños de pruebas técnicas disponibles</p>
                </div>
            </div>
            @can('crear-cursos')
                <a href="{{ route('pruebas.create') }}"
                   class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold px-4 py-2 rounded-lg transition-colors duration-150">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Nueva Prueba
                </a>
            @endcan
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="bg-emerald-500/15 border border-emerald-500/40 text-emerald-400 px-4 py-3 rounded-xl flex items-center gap-3 text-sm">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            @if($pruebas->isEmpty())
                <div class="bg-gray-900 border border-gray-800 rounded-xl py-20 text-center">
                    <div class="text-5xl mb-4">🧪</div>
                    <p class="text-white font-semibold text-lg">No hay pruebas creadas aún</p>
                    <p class="text-gray-500 text-sm mt-1 mb-6">Crea la primera prueba técnica para comenzar.</p>
                    @can('crear-cursos')
                        <a href="{{ route('pruebas.create') }}"
                           class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold px-4 py-2 rounded-lg transition-colors">
                            + Nueva Prueba
                        </a>
                    @endcan
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach($pruebas as $prueba)
                        @php
                            $nivelClasses = match($prueba->nivel) {
                                'pasante'     => ['strip' => 'from-violet-500 to-violet-800', 'badge' => 'bg-violet-500/15 border-violet-500/40 text-violet-300'],
                                'junior'      => ['strip' => 'from-blue-500 to-blue-800',   'badge' => 'bg-blue-500/15 border-blue-500/40 text-blue-300'],
                                'semi-senior' => ['strip' => 'from-emerald-500 to-emerald-800', 'badge' => 'bg-emerald-500/15 border-emerald-500/40 text-emerald-300'],
                                'senior'      => ['strip' => 'from-amber-500 to-amber-800', 'badge' => 'bg-amber-500/15 border-amber-500/40 text-amber-300'],
                                default       => ['strip' => 'from-gray-500 to-gray-700',   'badge' => 'bg-gray-500/15 border-gray-500/40 text-gray-400'],
                            };
                            $estadoClasses = match($prueba->estado) {
                                'publicada' => 'bg-emerald-500/15 border-emerald-500/40 text-emerald-400',
                                'borrador'  => 'bg-gray-600/30 border-gray-600/40 text-gray-400',
                                'archivada' => 'bg-amber-500/15 border-amber-500/40 text-amber-400',
                                default     => 'bg-gray-600/30 border-gray-600/40 text-gray-400',
                            };
                        @endphp
                        <div class="bg-gray-900 border border-gray-800 rounded-xl flex flex-col overflow-hidden hover:border-gray-700 hover:-translate-y-0.5 transition-all duration-150">

                            {{-- Franja de color top --}}
                            <div class="h-1 w-full bg-gradient-to-r {{ $nivelClasses['strip'] }}"></div>

                            <div class="p-6 flex flex-col flex-1 gap-3">
                                {{-- Header --}}
                                <div class="flex items-start justify-between gap-2">
                                    <h3 class="font-bold text-white text-base leading-snug">{{ $prueba->titulo }}</h3>
                                    <span class="shrink-0 text-xs font-semibold px-2.5 py-0.5 rounded-full border {{ $estadoClasses }}">
                                        {{ ucfirst($prueba->estado) }}
                                    </span>
                                </div>

                                {{-- Badges --}}
                                <div class="flex flex-wrap gap-2">
                                    <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full border {{ $nivelClasses['badge'] }}">
                                        {{ ucfirst($prueba->nivel) }}
                                    </span>
                                    <span class="text-xs font-medium text-gray-400 bg-gray-800 border border-gray-700 px-2.5 py-0.5 rounded-full">
                                        ⏱ {{ $prueba->duracion_minutos }} min
                                    </span>
                                    @if(($prueba->asignaciones_count ?? 0) > 0)
                                        <span class="text-xs font-semibold text-indigo-300 bg-indigo-500/15 border border-indigo-500/30 px-2.5 py-0.5 rounded-full">
                                            📋 {{ $prueba->asignaciones_count }} asignaciones
                                        </span>
                                    @endif
                                </div>

                                {{-- Descripción --}}
                                @if($prueba->descripcion)
                                    <p class="text-gray-500 text-sm leading-relaxed line-clamp-2">{{ $prueba->descripcion }}</p>
                                @endif

                                {{-- Tags --}}
                                @if($prueba->tags)
                                    <div class="flex flex-wrap gap-1.5">
                                        @foreach($prueba->tags as $tag)
                                            <span class="text-xs bg-indigo-500/10 text-indigo-400 border border-indigo-500/20 px-2 py-0.5 rounded-md font-medium">{{ $tag }}</span>
                                        @endforeach
                                    </div>
                                @endif

                                {{-- Actions --}}
                                <div class="mt-auto pt-4 border-t border-gray-800 flex gap-2">
                                    <a href="{{ route('pruebas.preview', $prueba) }}" target="_blank"
                                       class="flex-1 text-center text-xs font-semibold text-indigo-400 hover:text-white hover:bg-indigo-600 border border-indigo-500/40 hover:border-indigo-600 py-2 rounded-lg transition-colors">
                                        Ver
                                    </a>
                                    @can('editar-cursos')
                                        <a href="{{ route('pruebas.edit', $prueba) }}"
                                           class="flex-1 text-center text-xs font-semibold text-gray-400 hover:text-white hover:bg-gray-700 border border-gray-700 py-2 rounded-lg transition-colors">
                                            Editar
                                        </a>
                                    @endcan
                                    @can('crear-cursos')
                                        <a href="{{ route('asignaciones.create', ['prueba_id' => $prueba->id]) }}"
                                           class="flex-1 text-center text-xs font-semibold text-emerald-400 hover:text-white hover:bg-emerald-600 border border-emerald-500/40 hover:border-emerald-600 py-2 rounded-lg transition-colors">
                                            Asignar
                                        </a>
                                    @endcan
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="bg-gray-900 border border-gray-800 rounded-xl px-5 py-3">
                    {{ $pruebas->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
