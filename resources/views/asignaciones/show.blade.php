@use('Illuminate\Support\Facades\Storage')
<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('asignaciones.index') }}" class="text-gray-400 hover:text-gray-600">← Asignaciones</a>
            <h2 class="font-semibold text-xl text-gray-800">{{ $asignacion->candidato_nombre }}</h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">{{ session('success') }}</div>
            @endif

            {{-- Link candidato --}}
            <div class="bg-indigo-50 border border-indigo-200 rounded-xl p-6">
                <h3 class="font-bold text-indigo-800 mb-2">Link para el candidato</h3>
                <p class="text-sm text-indigo-600 mb-3">Comparte con <strong>{{ $asignacion->candidato_nombre }}</strong>. No requiere login.</p>
                <div class="flex gap-2 items-center">
                    <input type="text" readonly id="link-candidato"
                        value="{{ $asignacion->token ? route('candidato.prueba', $asignacion->token) : '— sin token —' }}"
                        class="flex-1 bg-white border border-indigo-300 rounded-lg px-3 py-2 text-sm text-indigo-700 font-mono" />
                    <button onclick="copiarLink()"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-4 py-2 rounded-lg transition whitespace-nowrap">
                        Copiar
                    </button>
                </div>
            </div>

            {{-- Info general --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="font-bold text-gray-800 mb-4">Detalle</h3>
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-gray-400 text-xs uppercase font-semibold mb-1">Prueba</p>
                        <a href="{{ route('pruebas.show', $asignacion->prueba) }}" class="text-indigo-600 font-medium hover:underline">
                            {{ $asignacion->prueba->titulo }}
                        </a>
                    </div>
                    <div>
                        <p class="text-gray-400 text-xs uppercase font-semibold mb-1">Estado</p>
                        <span class="text-xs font-semibold px-2 py-1 rounded-full {{ $asignacion->estado_color }}">
                            {{ ucfirst(str_replace('_',' ',$asignacion->estado)) }}
                        </span>
                    </div>
                    <div>
                        <p class="text-gray-400 text-xs uppercase font-semibold mb-1">Email candidato</p>
                        <p class="text-gray-700">{{ $asignacion->candidato_email }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-xs uppercase font-semibold mb-1">Asignado por</p>
                        <p class="text-gray-700">{{ $asignacion->asignador->name ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-xs uppercase font-semibold mb-1">Fecha límite</p>
                        <p class="text-gray-700">{{ $asignacion->fecha_limite?->format('d/m/Y H:i') ?? 'Sin límite' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-xs uppercase font-semibold mb-1">Iniciada</p>
                        <p class="text-gray-700">{{ $asignacion->iniciada_en?->format('d/m/Y H:i') ?? 'Aún no' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-xs uppercase font-semibold mb-1">Completada</p>
                        <p class="text-gray-700">{{ $asignacion->completada_en?->format('d/m/Y H:i') ?? '—' }}</p>
                    </div>
                </div>
                @if($asignacion->notas)
                    <div class="mt-4 pt-4 border-t border-gray-100">
                        <p class="text-gray-400 text-xs uppercase font-semibold mb-1">Notas internas</p>
                        <p class="text-gray-600 text-sm">{{ $asignacion->notas }}</p>
                    </div>
                @endif
            </div>

            {{-- ── RESPUESTAS PRUEBAS BD ─────────────────────────────────────── --}}
            @php
                $respuestas = $asignacion->respuestas ?? [];
                // Buscar el índice real de la sección pruebas_bd
                $bdIdx = null;
                $secBd = null;
                foreach ($asignacion->prueba->contenido ?? [] as $idx => $s) {
                    if (($s['tipo'] ?? '') === 'pruebas_bd') {
                        $bdIdx = $idx;
                        $secBd = $s;
                        break;
                    }
                }
            @endphp

            @if($secBd)
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                        <h3 class="font-bold text-gray-800">🧪 Respuestas — Pruebas BD</h3>
                        @php
                            $totalRespuestas = collect($secBd['consultas'])->filter(function($c) use ($respuestas, $bdIdx) {
                                $keySql      = 'consulta-'.$bdIdx.'-'.$c['id'].'-sql';
                                $keyResultado = 'consulta-'.$bdIdx.'-'.$c['id'].'-resultado';
                                return !empty($respuestas[$keySql]) || !empty($respuestas[$keyResultado]);
                            })->count();
                        @endphp
                        <span class="text-xs font-semibold px-2 py-1 rounded-full {{ $totalRespuestas > 0 ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                            {{ $totalRespuestas }}/{{ count($secBd['consultas']) }} respondidas
                        </span>
                    </div>
                    <div class="divide-y divide-gray-50">
                        @foreach($secBd['consultas'] as $consulta)
                            @php
                                $keySql      = 'consulta-'.$bdIdx.'-'.$consulta['id'].'-sql';
                                $keyResultado = 'consulta-'.$bdIdx.'-'.$consulta['id'].'-resultado';
                                $tieneSql      = !empty($respuestas[$keySql]);
                                $tieneResultado = !empty($respuestas[$keyResultado]);
                                $tieneAlgo     = $tieneSql || $tieneResultado;
                            @endphp
                            <div class="px-6 py-4">
                                <div class="flex items-start gap-3">
                                    <span class="w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold shrink-0 mt-0.5
                                        {{ $tieneAlgo ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-400' }}">
                                        {{ $consulta['id'] }}
                                    </span>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-semibold text-gray-700 mb-1">{{ $consulta['titulo'] }}</p>
                                        <p class="text-xs text-gray-400 mb-3 leading-relaxed">{{ $consulta['pregunta'] }}</p>

                                        @if($tieneSql)
                                            <p class="text-xs text-gray-400 font-semibold uppercase mb-1">Tu consulta SQL</p>
                                            <div class="bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 mb-3">
                                                <p class="text-sm text-gray-700 whitespace-pre-wrap font-mono">{{ $respuestas[$keySql] }}</p>
                                            </div>
                                        @endif

                                        @if($tieneResultado)
                                            <p class="text-xs text-gray-400 font-semibold uppercase mb-1">Resultado obtenido</p>
                                            <div class="bg-gray-50 border border-gray-200 rounded-lg px-4 py-3">
                                                <p class="text-sm text-gray-700 whitespace-pre-wrap font-mono">{{ $respuestas[$keyResultado] }}</p>
                                            </div>
                                        @endif

                                        @if(!$tieneAlgo)
                                            <p class="text-xs text-gray-300 italic">Sin respuesta aún</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- ── ARCHIVOS ENTREGADOS ───────────────────────────────────────── --}}
            @php $docsLink = $asignacion->respuestas['docs_link'] ?? null; @endphp
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100">
                    <h3 class="font-bold text-gray-800">
                        📎 Archivos entregados
                        @if($asignacion->entregas->count())
                            <span class="ml-2 text-xs font-normal text-gray-400">({{ $asignacion->entregas->count() }})</span>
                        @endif
                    </h3>
                </div>

                @if($asignacion->entregas->isEmpty() && !$docsLink)
                    <div class="px-6 py-8 text-center text-gray-400 text-sm italic">
                        El candidato aún no ha subido ningún archivo.
                    </div>
                @else
                    <div class="divide-y divide-gray-50">
                        @foreach($asignacion->entregas as $entrega)
                            @php
                                $url       = Storage::url($entrega->archivo_path);
                                $mime      = $entrega->mime_type ?? '';
                                $esImagen  = str_starts_with($mime, 'image/');
                                $esPdf     = $mime === 'application/pdf';
                                $ext       = strtolower(pathinfo($entrega->archivo_nombre, PATHINFO_EXTENSION));
                            @endphp
                            <div class="p-4">
                                {{-- Cabecera del archivo --}}
                                <div class="flex items-center gap-3 mb-3">
                                    <span class="text-xl shrink-0">
                                        {{ $esImagen ? '🖼️' : ($esPdf ? '📄' : (in_array($ext,['zip','rar','7z','tar','gz']) ? '📦' : '📎')) }}
                                    </span>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-semibold text-gray-800 truncate">{{ $entrega->archivo_nombre }}</p>
                                        <div class="flex gap-3 mt-0.5">
                                            <span class="text-gray-400 text-xs">{{ $entrega->tamano_formateado }}</span>
                                            <span class="text-gray-300 text-xs">{{ $entrega->created_at->format('d/m/Y H:i') }}</span>
                                        </div>
                                        @if($entrega->comentario)
                                            <p class="text-gray-500 text-xs mt-0.5 italic">{{ $entrega->comentario }}</p>
                                        @endif
                                    </div>
                                    <a href="{{ $url }}" download="{{ $entrega->archivo_nombre }}"
                                       class="shrink-0 text-xs font-semibold text-gray-500 hover:text-gray-700 border border-gray-200 px-3 py-1.5 rounded-lg hover:bg-gray-50 transition">
                                        ⬇ Descargar
                                    </a>
                                    <form method="POST"
                                          action="{{ route('asignaciones.entrega.destroy', [$asignacion, $entrega]) }}"
                                          onsubmit="event.preventDefault(); confirmAction('¿Eliminar este archivo?', this, 'El archivo se eliminará permanentemente.')">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                            class="shrink-0 text-xs font-semibold text-red-400 hover:text-red-600 border border-red-200 px-3 py-1.5 rounded-lg hover:bg-red-50 transition">
                                            Eliminar
                                        </button>
                                    </form>
                                </div>

                                {{-- Preview --}}
                                @if($esImagen)
                                    <div class="rounded-lg overflow-hidden border border-gray-100 bg-gray-50 cursor-zoom-in"
                                         onclick="abrirModal('{{ $url }}','{{ $entrega->archivo_nombre }}')">
                                        <img src="{{ $url }}" alt="{{ $entrega->archivo_nombre }}"
                                             class="w-full max-h-72 object-contain" loading="lazy" />
                                    </div>

                                @elseif($esPdf)
                                    <div class="rounded-lg border border-gray-100 bg-gray-50 px-4 py-5 text-center">
                                        <button onclick="abrirModalPdf('{{ $url }}','{{ $entrega->archivo_nombre }}')"
                                            class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-indigo-50 border border-indigo-200 text-sm font-semibold text-indigo-600 hover:bg-indigo-100 transition">
                                            🔍 Ver PDF en pantalla completa
                                        </button>
                                    </div>

                                @else
                                    <div class="rounded-lg border border-dashed border-gray-200 bg-gray-50 px-4 py-5 text-center text-gray-400 text-sm">
                                        Vista previa no disponible para este formato.
                                        <a href="{{ $url }}" target="_blank" class="text-indigo-500 hover:underline ml-1">Abrir en nueva pestaña →</a>
                                    </div>
                                @endif
                            </div>
                        @endforeach

                        @if($docsLink)
                            <div class="p-4 flex items-center gap-3">
                                <span class="text-xl shrink-0">🔗</span>
                                <div class="flex-1 min-w-0">
                                    <p class="text-xs text-gray-400 font-semibold uppercase mb-0.5">Documentación — Google Docs</p>
                                    <a href="{{ $docsLink }}" target="_blank"
                                       class="text-indigo-600 text-sm hover:underline truncate block font-medium">
                                        {{ $docsLink }}
                                    </a>
                                </div>
                                <a href="{{ $docsLink }}" target="_blank"
                                   class="shrink-0 text-xs font-semibold text-gray-500 hover:text-gray-700 border border-gray-200 px-3 py-1.5 rounded-lg hover:bg-gray-50 transition">
                                    Abrir →
                                </a>
                            </div>
                        @endif
                    </div>
                @endif
            </div>

            {{-- Acciones --}}
            <div class="flex gap-3 justify-end flex-wrap">
                @if($asignacion->estado === 'completada')
                    <form method="POST" action="{{ route('asignaciones.reactivar', $asignacion) }}"
                          onsubmit="event.preventDefault(); confirmAction('¿Reactivar esta asignación?', this, 'El candidato podrá volver a acceder y editar.')">
                        @csrf @method('PATCH')
                        <button type="submit"
                            class="px-4 py-2 rounded-lg bg-yellow-50 border border-yellow-300 text-sm text-yellow-700 hover:bg-yellow-100 transition font-semibold">
                            ↺ Reactivar asignación
                        </button>
                    </form>
                @endif
                <a href="{{ route('asignaciones.edit', $asignacion) }}"
                   class="px-4 py-2 rounded-lg border border-gray-300 text-sm text-gray-600 hover:bg-gray-50 transition">
                    Editar estado / notas
                </a>
                <form method="POST" action="{{ route('asignaciones.destroy', $asignacion) }}"
                      onsubmit="event.preventDefault(); confirmAction('¿Eliminar esta asignación?', this, 'Esta acción no se puede deshacer.')">
                    @csrf @method('DELETE')
                    <button type="submit"
                        class="px-4 py-2 rounded-lg bg-red-50 border border-red-200 text-sm text-red-600 hover:bg-red-100 transition">
                        Eliminar
                    </button>
                </form>
            </div>

        </div>
    </div>

    {{-- Modal para imágenes --}}
    <div id="img-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/80 p-4"
         onclick="cerrarModal()">
        <div class="relative max-w-5xl w-full" onclick="event.stopPropagation()">
            <button onclick="cerrarModal()"
                class="absolute -top-10 right-0 text-white text-2xl font-bold leading-none">✕</button>
            <img id="img-modal-src" src="" alt="" class="w-full max-h-[85vh] object-contain rounded-xl shadow-2xl" />
            <p id="img-modal-nombre" class="text-white text-sm text-center mt-3 opacity-60"></p>
        </div>
    </div>

    {{-- Modal para PDFs --}}
    <div id="pdf-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/80 p-4"
         onclick="cerrarModalPdf()">
        <div class="relative w-full max-w-5xl h-[90vh] flex flex-col" onclick="event.stopPropagation()">
            <div class="flex items-center justify-between mb-2">
                <p id="pdf-modal-nombre" class="text-white text-sm opacity-60 truncate"></p>
                <button onclick="cerrarModalPdf()"
                    class="text-white text-2xl font-bold leading-none ml-4 shrink-0">✕</button>
            </div>
            <iframe id="pdf-modal-src" src="" class="w-full flex-1 rounded-xl shadow-2xl bg-white" title="PDF"></iframe>
        </div>
    </div>

    <script>
        function copiarLink() {
            const input = document.getElementById('link-candidato');
            navigator.clipboard.writeText(input.value).then(() => alert('Link copiado al portapapeles'));
        }

        function abrirModal(url, nombre) {
            document.getElementById('img-modal-src').src    = url;
            document.getElementById('img-modal-nombre').textContent = nombre;
            const modal = document.getElementById('img-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function cerrarModal() {
            const modal = document.getElementById('img-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.getElementById('img-modal-src').src = '';
        }

        function abrirModalPdf(url, nombre) {
            document.getElementById('pdf-modal-src').src    = url;
            document.getElementById('pdf-modal-nombre').textContent = nombre;
            const modal = document.getElementById('pdf-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function cerrarModalPdf() {
            const modal = document.getElementById('pdf-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.getElementById('pdf-modal-src').src = '';
        }

        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') { cerrarModal(); cerrarModalPdf(); }
        });
    </script>
</x-app-layout>
