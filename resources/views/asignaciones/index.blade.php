<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <span class="text-2xl">👤</span>
                <div>
                    <h2 class="font-bold text-xl text-white leading-tight">Asignaciones</h2>
                    <p class="text-gray-400 text-sm mt-0.5">Pruebas técnicas asignadas a candidatos</p>
                </div>
            </div>
            <a href="{{ route('asignaciones.create') }}"
               class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold px-4 py-2 rounded-lg transition-colors duration-150">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Nueva Asignación
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-5">

            @if(session('success'))
                <div class="bg-emerald-500/15 border border-emerald-500/40 text-emerald-400 px-4 py-3 rounded-xl flex items-center gap-3 text-sm">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-gray-900 border border-gray-800 rounded-xl overflow-hidden">
                @if($asignaciones->isEmpty())
                    <div class="py-20 text-center">
                        <div class="text-5xl mb-4">📋</div>
                        <p class="text-white font-semibold text-lg">Sin asignaciones aún</p>
                        <p class="text-gray-500 text-sm mt-1 mb-6">Asigna una prueba técnica a un candidato para comenzar.</p>
                        <a href="{{ route('asignaciones.create') }}"
                           class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold px-4 py-2 rounded-lg transition-colors">
                            + Nueva Asignación
                        </a>
                    </div>
                @else
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-gray-800 bg-gray-800/50">
                                <th class="text-left py-4 px-5 text-gray-400 font-medium text-xs uppercase tracking-wide">Candidato</th>
                                <th class="text-left py-4 px-5 text-gray-400 font-medium text-xs uppercase tracking-wide">Prueba</th>
                                <th class="text-left py-4 px-5 text-gray-400 font-medium text-xs uppercase tracking-wide">Estado</th>
                                <th class="text-left py-4 px-5 text-gray-400 font-medium text-xs uppercase tracking-wide">Fecha límite</th>
                                <th class="text-left py-4 px-5 text-gray-400 font-medium text-xs uppercase tracking-wide">Entregas</th>
                                <th class="py-4 px-5"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-800">
                            @foreach($asignaciones as $a)
                                @php
                                    $borderColor = match($a->estado) {
                                        'completada'  => '#059669',
                                        'en_progreso' => '#4f46e5',
                                        'vencida'     => '#dc2626',
                                        default       => '#4b5563',
                                    };
                                    $estadoClasses = match($a->estado) {
                                        'completada'  => 'bg-emerald-500/15 border-emerald-500/40 text-emerald-400',
                                        'en_progreso' => 'bg-indigo-500/15 border-indigo-500/40 text-indigo-400',
                                        'vencida'     => 'bg-red-500/15 border-red-500/40 text-red-400',
                                        default       => 'bg-gray-600/30 border-gray-600/40 text-gray-400',
                                    };
                                @endphp
                                <tr class="hover:bg-gray-800/40 transition-colors"
                                    style="border-left: 3px solid {{ $borderColor }};">
                                    <td class="py-4 px-5">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded-full bg-gray-800 border border-gray-700 flex items-center justify-center text-gray-400 text-xs font-bold shrink-0">
                                                {{ strtoupper(substr($a->candidato_nombre, 0, 1)) }}
                                            </div>
                                            <div>
                                                <p class="font-medium text-white">{{ $a->candidato_nombre }}</p>
                                                <p class="text-gray-500 text-xs mt-0.5">{{ $a->candidato_email }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4 px-5">
                                        <p class="text-gray-200 font-medium">{{ $a->prueba->titulo ?? '—' }}</p>
                                        @if($a->prueba)
                                            <p class="text-gray-500 text-xs mt-0.5">{{ $a->prueba->duracion_minutos }} min</p>
                                        @endif
                                    </td>
                                    <td class="py-4 px-5">
                                        <span class="inline-flex items-center text-xs font-semibold px-2.5 py-1 rounded-full border {{ $estadoClasses }}">
                                            {{ ucfirst(str_replace('_', ' ', $a->estado)) }}
                                        </span>
                                        @if($a->completada_en)
                                            <p class="text-gray-600 text-xs mt-1">{{ $a->completada_en->format('d/m/Y H:i') }}</p>
                                        @elseif($a->iniciada_en)
                                            <p class="text-gray-600 text-xs mt-1">Inició {{ $a->iniciada_en->format('d/m H:i') }}</p>
                                        @endif
                                    </td>
                                    <td class="py-4 px-5">
                                        @if($a->fecha_limite)
                                            <p class="text-gray-300 text-xs font-medium">{{ $a->fecha_limite->format('d/m/Y') }}</p>
                                            <p class="text-gray-500 text-xs">{{ $a->fecha_limite->format('H:i') }}</p>
                                        @else
                                            <span class="text-gray-600 text-xs">Sin límite</span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-5">
                                        @if($a->entregas_count > 0)
                                            <span class="inline-flex items-center gap-1 text-xs font-semibold text-indigo-300 bg-indigo-500/15 border border-indigo-500/30 px-2.5 py-1 rounded-full">
                                                📎 {{ $a->entregas_count }}
                                            </span>
                                        @else
                                            <span class="text-gray-700 text-xs">—</span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-5 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="{{ route('asignaciones.show', $a) }}"
                                               class="inline-flex items-center gap-1 text-xs font-semibold text-indigo-400 hover:text-white hover:bg-indigo-600 border border-indigo-500/40 hover:border-indigo-600 px-3.5 py-1.5 rounded-lg transition-colors">
                                                Ver
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                                </svg>
                                            </a>
                                            <form method="POST" action="{{ route('asignaciones.destroy', $a) }}"
                                                  onsubmit="event.preventDefault(); confirmAction('¿Eliminar asignación de {{ addslashes($a->candidato_nombre) }}?', this, 'Se eliminarán también todas sus entregas.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="inline-flex items-center gap-1 text-xs text-red-400 hover:text-red-300 bg-red-500/10 hover:bg-red-500/20 border border-red-500/30 px-3 py-1.5 rounded-lg transition-colors">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="px-5 py-4 border-t border-gray-800">
                        {{ $asignaciones->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
