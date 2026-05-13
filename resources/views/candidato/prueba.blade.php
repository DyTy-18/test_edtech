<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $asignacion->prueba->titulo }} — Prueba Técnica</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap');
        body { font-family:'Inter',sans-serif; background-color:#0f1117; color:#e2e8f0; }
        code,pre,textarea,input { font-family:'JetBrains Mono',monospace; }
        .tab-content { display:none; }
        .tab-content.active { display:block; }
        .tab-btn { border:1px solid #2d3748; color:#94a3b8; background:#1a1f2e; }
        .tab-btn:hover { border-color:#4f46e5; color:#a5b4fc; background:#1e1b4b; }
        .tab-btn.active { background:#4f46e5; color:#fff; border-color:#4f46e5; }
        .card { background:#161b27; border:1px solid #1e2536; border-radius:1rem; }
        .badge { display:inline-flex; align-items:center; padding:2px 10px; border-radius:9999px; font-size:.7rem; font-weight:600; }
        .drop-zone { border:2px dashed #2d3748; border-radius:.75rem; transition:border-color .2s,background .2s; }
        .drop-zone.dragover { border-color:#4f46e5; background:rgba(79,70,229,.08); }
        textarea { background:#0d1117; border:1px solid #2d3748; border-radius:.5rem; color:#e2e8f0; padding:.5rem .75rem; width:100%; resize:vertical; font-size:.75rem; line-height:1.6; }
        textarea:focus { outline:none; border-color:#4f46e5; box-shadow:0 0 0 1px #4f46e5; }
        textarea::placeholder { color:#4a5568; }
        .guardado-ok { color:#34d399; font-size:.7rem; opacity:0; transition:opacity .4s; }
        .guardado-ok.show { opacity:1; }
    </style>
</head>
<body class="min-h-screen">

@php $preview = $preview ?? false; @endphp

{{-- Banner de vista previa --}}
@if($preview)
<div style="background:#1c1200;border-bottom:2px solid #d97706;position:sticky;top:0;z-index:40;" class="px-6 py-2.5 flex items-center justify-between gap-4">
    <div class="flex items-center gap-3">
        <span class="text-amber-400 text-base">👁</span>
        <span class="text-amber-300 font-semibold text-sm">Modo Vista Previa</span>
        <span class="text-amber-700 text-xs">— Los formularios de entrega están desactivados</span>
    </div>
    <a href="{{ route('pruebas.show', $asignacion->prueba) }}"
       class="text-xs font-semibold text-amber-400 border border-amber-800 px-3 py-1.5 rounded-lg hover:bg-amber-900/30 transition">
        ← Volver
    </a>
</div>
@endif

{{-- ── HEADER ─────────────────────────────────────────────────────────────── --}}
<header style="background:linear-gradient(135deg,#1a1040 0%,#0f1117 60%);" class="border-b border-indigo-900/40">
    <div class="max-w-6xl mx-auto px-6 py-10">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
            <div>
                <div class="flex items-center gap-2 mb-3 flex-wrap">
                    <span class="badge" style="background:#1e1b4b;color:#a5b4fc;border:1px solid #312e81;">{{ ucfirst($asignacion->prueba->nivel) }}</span>
                    @foreach($asignacion->prueba->tags ?? [] as $tag)
                        <span class="badge" style="background:#14532d;color:#86efac;border:1px solid #166534;">{{ $tag }}</span>
                    @endforeach
                    @if($asignacion->estado === 'completada')
                        <span class="badge" style="background:#14532d;color:#86efac;border:1px solid #166534;">✅ Completada</span>
                    @endif
                </div>
                <h1 class="text-4xl font-extrabold text-white leading-tight">{{ $asignacion->prueba->titulo }}</h1>
                @if($asignacion->prueba->descripcion)
                    <p class="text-slate-400 mt-2 text-sm">{{ $asignacion->prueba->descripcion }}</p>
                @endif
                <p class="text-slate-500 mt-3 text-sm">Hola, <strong class="text-white">{{ $asignacion->candidato_nombre }}</strong></p>
            </div>

            <div class="flex gap-3 flex-wrap shrink-0">
                @php $dur = $asignacion->prueba->duracion_minutos; @endphp
                <div class="card px-5 py-4 text-center" style="border-color:#312e81;">
                    <p class="text-2xl font-bold text-indigo-300">{{ intdiv($dur,60) }}h{{ $dur%60 ? ' '.($dur%60).'m' : '' }}</p>
                    <p class="text-xs text-slate-500 mt-0.5">Tiempo total</p>
                </div>
                @php $secciones = $asignacion->prueba->contenido ?? []; @endphp
                <div class="card px-5 py-4 text-center" style="border-color:#166534;">
                    <p class="text-2xl font-bold text-green-400">{{ count($secciones) }}</p>
                    <p class="text-xs text-slate-500 mt-0.5">Secciones</p>
                </div>
                @if($asignacion->fecha_limite)
                    <div class="card px-5 py-4 text-center" id="timer-card" style="border-color:#92400e;">
                        <p class="text-2xl font-bold font-mono" id="timer-display" style="color:#fbbf24;">--:--:--</p>
                        <p class="text-xs text-slate-500 mt-0.5">Tiempo restante</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Fases resumen (solo si tiene sección tipo bd) --}}
        @php $hasFases = collect($secciones)->contains('tipo','bd'); @endphp
        @if($hasFases)
        <div class="grid grid-cols-3 gap-4 mt-8">
            @foreach([
                ['1','Preparación','15 min','#4f46e5','Importar BD · Crear proyecto · Configurar .env · Instalar Tailwind'],
                ['2','Desarrollo CRUD','90 min','#059669','Crear · Editar · Eliminar · Ver clientes con validaciones'],
                ['3','Pruebas BD','15 min','#d97706','6 consultas SQL + identificar error intencional en la BD'],
            ] as [$n,$fase,$tiempo,$color,$desc])
            <div class="rounded-xl p-4" style="background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.08);">
                <div class="flex items-center gap-2 mb-2">
                    <span class="w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold text-white shrink-0" style="background:{{ $color }}">{{ $n }}</span>
                    <span class="font-semibold text-white text-sm">{{ $fase }}</span>
                    <span class="ml-auto text-xs font-mono shrink-0" style="color:{{ $color }}">{{ $tiempo }}</span>
                </div>
                <p class="text-slate-500 text-xs leading-relaxed">{{ $desc }}</p>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</header>

<div class="max-w-6xl mx-auto px-6 mt-8 pb-16">

    {{-- Flash --}}
    @if(session('entrega_ok'))
        <div class="card p-4 mb-6 flex items-center gap-3" style="border-color:#166534;background:#0a1f13;">
            <span class="text-green-400 font-bold">✓</span>
            <p class="text-green-300 text-sm font-medium">{{ session('entrega_ok') }}</p>
        </div>
    @endif

    {{-- ── TABS ──────────────────────────────────────────────────────────── --}}
    <div class="flex gap-2 flex-wrap mb-8">
        @foreach($secciones as $i => $sec)
            <button onclick="showTab('sec-{{ $i }}')" id="btn-sec-{{ $i }}"
                class="tab-btn {{ $i===0?'active':'' }} px-4 py-2 rounded-lg text-sm font-medium transition-all duration-150 cursor-pointer">
                {{ $sec['titulo'] ?? 'Sección '.($i+1) }}
            </button>
        @endforeach

        @if(count($asignacion->prueba->recursos ?? []))
            <button onclick="showTab('sec-recursos')" id="btn-sec-recursos"
                class="tab-btn px-4 py-2 rounded-lg text-sm font-medium transition-all cursor-pointer"
                style="border-color:#1e3a5f;color:#7dd3fc;">
                ⬇ Recursos ({{ count($asignacion->prueba->recursos) }})
            </button>
        @endif

        @if(!$preview)
        <button onclick="showTab('sec-entrega')" id="btn-sec-entrega"
            class="tab-btn px-4 py-2 rounded-lg text-sm font-medium transition-all cursor-pointer"
            style="border-color:#3b1f6b;color:#c4b5fd;">
            ⬆ Entrega{{ $asignacion->entregas->count() ? ' ('.$asignacion->entregas->count().')' : '' }}
        </button>

        @if($asignacion->estado !== 'completada')
            <button onclick="showTab('sec-completar')" id="btn-sec-completar"
                class="tab-btn px-4 py-2 rounded-lg text-sm font-medium transition-all cursor-pointer"
                style="border-color:#166534;color:#86efac;">
                ✅ Marcar completada
            </button>
        @endif
        @endif
    </div>

    {{-- ── SECCIONES ─────────────────────────────────────────────────────── --}}
    @foreach($secciones as $i => $sec)
    @php $tipo = $sec['tipo'] ?? 'texto'; @endphp

    <div id="sec-{{ $i }}" class="tab-content {{ $i===0?'active':'' }}">

        {{-- ===== BASE DE DATOS ===== --}}
        @if($tipo === 'bd')
        <div class="card p-8">
            <div class="flex items-start justify-between mb-6 flex-wrap gap-4">
                <div>
                    <h2 class="text-lg font-bold text-white">Base de Datos</h2>
                    <p class="text-slate-500 text-sm mt-0.5">
                        Archivo: <code class="text-indigo-400">{{ $sec['archivo'] }}</code>
                        &nbsp;·&nbsp; BD: <code class="text-indigo-400">{{ $sec['bd'] }}</code>
                        &nbsp;·&nbsp; Tabla: <code class="text-indigo-400">{{ $sec['tabla'] }}</code>
                    </p>
                </div>
                @if(!empty($sec['advertencia']))
                <div class="rounded-xl px-4 py-3 flex items-center gap-2" style="background:#1c1200;border:1px solid #92400e;">
                    <span class="text-yellow-400 text-lg shrink-0">⚠️</span>
                    <div>
                        <p class="text-yellow-400 font-semibold text-xs">Error intencional</p>
                        <p class="text-yellow-600 text-xs">{{ $sec['advertencia'] }}</p>
                    </div>
                </div>
                @endif
            </div>

            {{-- Tabla de columnas --}}
            <div class="overflow-x-auto rounded-xl mb-6" style="border:1px solid #1e2536;">
                <table class="w-full text-sm">
                    <thead>
                        <tr style="background:#1a1f2e;border-bottom:1px solid #1e2536;">
                            <th class="text-left py-3 px-4 text-slate-400 font-semibold text-xs uppercase tracking-wider">#</th>
                            <th class="text-left py-3 px-4 text-slate-400 font-semibold text-xs uppercase tracking-wider">Campo</th>
                            <th class="text-left py-3 px-4 text-slate-400 font-semibold text-xs uppercase tracking-wider">Tipo</th>
                            <th class="text-left py-3 px-4 text-slate-400 font-semibold text-xs uppercase tracking-wider">Restricciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sec['columnas'] as $idx => $col)
                        <tr style="border-bottom:1px solid #1a1f2e;" class="hover:bg-white/[.02] transition-colors">
                            <td class="py-3 px-4 text-slate-600 font-mono text-xs">{{ $idx+1 }}</td>
                            <td class="py-3 px-4">
                                <code class="text-indigo-400 font-semibold">{{ $col['campo'] }}</code>
                                @if($col['pk'])<span class="badge ml-1" style="background:#1e1b4b;color:#a5b4fc;">PK</span>@endif
                            </td>
                            <td class="py-3 px-4"><code class="text-slate-400 text-xs">{{ $col['tipo'] }}</code></td>
                            <td class="py-3 px-4 text-slate-400 text-xs">{{ $col['restricciones'] }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Nota: corregir error vía migración --}}
            @if(!empty($sec['advertencia']))
            <div class="mb-4 rounded-lg px-4 py-2.5 flex items-start gap-2" style="background:#0a1117;border:1px solid #1e3a5f;">
                <span class="text-blue-400 shrink-0 mt-0.5">💡</span>
                <p class="text-slate-500 text-xs leading-relaxed">El error debe ser corregido mediante una migración.</p>
            </div>
            @endif

            {{-- Descargar archivo SQL --}}
            @if(!empty($sec['archivo']))
            <div class="mt-2">
                <a href="/docs/{{ $sec['archivo'] }}" download="{{ $sec['archivo'] }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl font-semibold text-white text-sm transition hover:brightness-110"
                   style="background:#1a3a1a;border:1px solid #166534;">
                    🗄️ Descargar {{ $sec['archivo'] }}
                </a>
            </div>
            @endif
        </div>

        {{-- ===== CRUD ===== --}}
        @elseif($tipo === 'crud')
        <div class="grid md:grid-cols-2 gap-5">
            @foreach($sec['operaciones'] as $op)
            <div class="card p-6" style="border-left:3px solid {{ $op['color'] }};">
                <div class="flex items-center gap-2 mb-4">
                    <span class="text-xl">{{ $op['emoji'] }}</span>
                    <h3 class="font-bold text-white text-sm">{{ $op['titulo'] }}</h3>
                </div>
                <ul class="space-y-2">
                    @foreach($op['items'] as $item)
                    <li class="flex items-start gap-2 text-sm text-slate-400">
                        <span class="text-green-500 mt-0.5 shrink-0">✓</span>{{ $item }}
                    </li>
                    @endforeach
                </ul>
            </div>
            @endforeach
        </div>

        {{-- ===== VALIDACIONES ===== --}}
        @elseif($tipo === 'validaciones')
        <div class="card p-8">
            <h2 class="text-lg font-bold text-white mb-2">Validaciones del Servidor</h2>
            @if(!empty($sec['nota']))
                <p class="text-slate-500 text-sm mb-6">{{ $sec['nota'] }}</p>
            @endif
            <div class="grid md:grid-cols-2 gap-3">
                @foreach($sec['campos'] as $campo)
                @php $req = $campo['requerido']; @endphp
                <div class="rounded-xl p-4" style="background:#1a1f2e;border:1px solid #1e2536;">
                    <div class="flex items-center justify-between mb-2">
                        <code class="text-indigo-400 font-semibold text-sm">{{ $campo['campo'] }}</code>
                        <span class="badge" style="{{ $req ? 'background:#1a0808;color:#fca5a5;border:1px solid #7f1d1d;' : 'background:#0a1f13;color:#86efac;border:1px solid #166534;' }}">
                            {{ $req ? 'Requerido' : 'Opcional' }}
                        </span>
                    </div>
                    <div class="flex flex-wrap gap-1.5 mb-2">
                        @foreach($campo['reglas'] as $regla)
                            <span class="badge" style="background:#1e1b4b;color:#a5b4fc;border:1px solid #312e81;">{{ $regla }}</span>
                        @endforeach
                    </div>
                    <p class="text-slate-500 text-xs">{{ $campo['nota'] }}</p>
                </div>
                @endforeach
            </div>
        </div>

        {{-- ===== PRUEBAS BD ===== --}}
        @elseif($tipo === 'pruebas_bd')
        <div class="space-y-4">
            @if(!empty($sec['advertencia']))
            <div class="rounded-xl px-5 py-4 flex items-center gap-3" style="background:#1c1200;border:1px solid #92400e;">
                <span class="text-yellow-400 text-xl shrink-0">⚠️</span>
                <p class="text-yellow-500 text-sm">{{ $sec['advertencia'] }}</p>
            </div>
            @endif

            @if(!empty($sec['intro']))
            <p class="text-slate-400 text-sm">{{ $sec['intro'] }}</p>
            @endif

            @foreach($sec['consultas'] as $consulta)
            @php
                $keyBase     = 'consulta-'.$i.'-'.$consulta['id'];
                $keySql      = $keyBase.'-sql';
                $keyResultado = $keyBase.'-resultado';
            @endphp
            <div class="card overflow-hidden" style="border-left:3px solid #7c3aed;">
                <div class="px-5 py-4 flex items-center gap-3" style="background:#161b27;border-bottom:1px solid #1e2536;">
                    <span class="w-6 h-6 rounded-full bg-purple-700 flex items-center justify-center text-white text-xs font-bold shrink-0">{{ $consulta['id'] }}</span>
                    <span class="font-semibold text-white text-sm">{{ $consulta['titulo'] }}</span>
                </div>
                <div class="p-5 space-y-3">
                    <p class="text-slate-400 text-xs leading-relaxed">{{ $consulta['pregunta'] }}</p>

                    {{-- Textarea 1: Tu consulta SQL --}}
                    <div class="rounded-lg overflow-hidden" style="border:1px solid #3b2f6e;">
                        <div class="px-3 py-2 flex items-center justify-between" style="background:#1e1b4b;border-bottom:1px solid #3b2f6e;">
                            <span class="text-purple-300 text-xs font-semibold uppercase tracking-wide">Tu consulta SQL</span>
                            <span class="guardado-ok text-xs" id="ok-{{ $keySql }}">✓ guardado</span>
                        </div>
                        <textarea
                            rows="5"
                            placeholder="SELECT * FROM clients WHERE..."
                            data-key="{{ $keySql }}"
                            oninput="guardarRespuesta(this)"
                            style="display:block;width:100%;background:#0d0f1a;border:none;outline:none;color:#c4b5fd;padding:.75rem 1rem;font-family:'JetBrains Mono',monospace;font-size:.75rem;line-height:1.7;resize:vertical;">{{ $asignacion->respuestas[$keySql] ?? '' }}</textarea>
                    </div>

                    {{-- Textarea 2: Resultado obtenido --}}
                    <div class="rounded-lg overflow-hidden" style="border:1px solid #1a3a2e;">
                        <div class="px-3 py-2 flex items-center justify-between" style="background:#0a1f13;border-bottom:1px solid #1a3a2e;">
                            <span class="text-green-400 text-xs font-semibold uppercase tracking-wide">Resultado obtenido</span>
                            <span class="guardado-ok text-xs" id="ok-{{ $keyResultado }}">✓ guardado</span>
                        </div>
                        <textarea
                            rows="5"
                            placeholder="Pega aquí el resultado que devolvió phpMyAdmin..."
                            data-key="{{ $keyResultado }}"
                            oninput="guardarRespuesta(this)"
                            style="display:block;width:100%;background:#060f09;border:none;outline:none;color:#86efac;padding:.75rem 1rem;font-family:'JetBrains Mono',monospace;font-size:.75rem;line-height:1.7;resize:vertical;">{{ $asignacion->respuestas[$keyResultado] ?? '' }}</textarea>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- ===== ENTREGA (tab info) ===== --}}
        @elseif($tipo === 'entrega')
        <div class="grid md:grid-cols-2 gap-5">
            <div class="card p-6">
                <h3 class="font-bold text-white mb-5 text-sm">📦 Archivos a Entregar</h3>
                <div class="space-y-3">
                    @foreach($sec['archivos'] as $arch)
                    <div class="rounded-xl p-4" style="background:#1a1f2e;border:1px solid #1e2536;">
                        <div class="flex items-center gap-3 mb-1">
                            <span class="w-6 h-6 rounded-full flex items-center justify-center text-white text-xs font-bold shrink-0" style="background:{{ $arch['color'] }}">{{ $arch['n'] }}</span>
                            <span class="font-semibold text-white text-sm">{{ $arch['titulo'] }}</span>
                            <span class="ml-auto text-xs font-mono text-slate-500">{{ $arch['formato'] }}</span>
                        </div>
                        <p class="text-slate-500 text-xs ml-9">{{ $arch['desc'] }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
            <div class="card p-6">
                <h3 class="font-bold text-white mb-5 text-sm">⏱️ Tiempo por fase</h3>
                <div class="space-y-3">
                    @foreach($sec['fases'] as $fase)
                    <div class="flex items-start justify-between py-2.5" style="border-bottom:1px solid #1e2536;">
                        <div class="flex items-start gap-2">
                            <span class="w-2 h-2 rounded-full shrink-0 mt-1.5" style="background:{{ $fase['color'] }}"></span>
                            <span class="text-sm text-slate-400 leading-snug">{{ $fase['tarea'] }}</span>
                        </div>
                        <span class="text-xs font-mono shrink-0 ml-4" style="color:{{ $fase['color'] }}">{{ $fase['tiempo'] }}</span>
                    </div>
                    @endforeach
                    <div class="flex items-center justify-between pt-2">
                        <span class="font-bold text-white text-sm">TOTAL</span>
                        <span class="text-sm font-bold text-indigo-300 font-mono">{{ $sec['total'] }}</span>
                    </div>
                </div>
                <div class="mt-4 pt-4 border-t border-slate-800 text-center">
                    <p class="text-slate-500 text-xs">Sube tus archivos en la pestaña <span class="text-purple-400">⬆ Entrega</span></p>
                </div>
            </div>
        </div>

        {{-- ===== TEXTO GENÉRICO ===== --}}
        @else
        <div class="card p-8">
            <h2 class="text-xl font-bold text-white mb-6">{{ $sec['titulo'] ?? '' }}</h2>
            <div class="text-slate-300 text-sm whitespace-pre-wrap leading-relaxed font-mono">{{ $sec['contenido'] ?? '' }}</div>
        </div>
        @endif

    </div>{{-- /tab-content --}}
    @endforeach

    {{-- ── RECURSOS DESCARGABLES ──────────────────────────────────────────── --}}
    @if(count($asignacion->prueba->recursos ?? []))
    <div id="sec-recursos" class="tab-content">
        <div class="card p-8">
            <h2 class="text-xl font-bold text-white mb-2">Recursos para descargar</h2>
            <p class="text-slate-500 text-sm mb-6">Estos archivos son necesarios para completar la prueba.</p>
            <div class="space-y-3">
                @foreach($asignacion->prueba->recursos as $ri => $recurso)
                <div class="rounded-xl p-4 flex items-center justify-between gap-4" style="background:#1a1f2e;border:1px solid #1e2536;">
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="text-2xl shrink-0">{{ str_ends_with($recurso['nombre'],'.sql') ? '🗄️' : (str_contains($recurso['mime']??'','pdf') ? '📄' : '📦') }}</span>
                        <div class="min-w-0">
                            <p class="text-white font-medium text-sm truncate">{{ $recurso['nombre'] }}</p>
                            @if(!empty($recurso['descripcion']))<p class="text-slate-500 text-xs mt-0.5">{{ $recurso['descripcion'] }}</p>@endif
                            @if(!empty($recurso['tamano']))<p class="text-slate-600 text-xs mt-0.5">{{ round($recurso['tamano']/1024,1) }} KB</p>@endif
                        </div>
                    </div>
                    <a href="{{ route('candidato.recurso',[$asignacion->token,$ri]) }}"
                       class="shrink-0 inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold text-white transition hover:brightness-110"
                       style="background:#1e3a5f;border:1px solid #1e4d7b;">
                        ⬇ Descargar
                    </a>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    {{-- ── SUBIR ENTREGA ──────────────────────────────────────────────────── --}}
    @if($preview)
    <div id="sec-entrega" class="tab-content">
        <div class="card p-10 text-center" style="border-color:#92400e;">
            <p class="text-amber-400 text-xl mb-2">👁</p>
            <p class="text-white font-semibold">Vista previa — entrega desactivada</p>
            <p class="text-slate-500 text-sm mt-1">Los candidatos podrán subir sus archivos desde su enlace real.</p>
        </div>
    </div>
    @else
    <div id="sec-entrega" class="tab-content">
        <div class="space-y-5">

            {{-- Resumen de lo que hay que entregar --}}
            <div class="card p-6">
                <h2 class="text-white font-bold mb-4 text-sm">📦 Qué debes entregar</h2>
                <div class="space-y-3">
                    <div class="flex items-start gap-3 p-4 rounded-xl" style="background:#1a1f2e;border:1px solid #1e2536;">
                        <span class="w-6 h-6 rounded-full bg-indigo-700 text-white flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">1</span>
                        <div>
                            <p class="text-white font-semibold text-sm">Código fuente</p>
                            <p class="text-slate-500 text-xs mt-1 leading-relaxed">Proyecto Laravel completo sin la carpeta <code class="text-indigo-400">vendor/</code>.</p>
                            <span class="text-xs font-mono text-indigo-400 mt-1.5 inline-block">ZIP o RAR</span>
                        </div>
                    </div>
                    <div class="flex items-start gap-3 p-4 rounded-xl" style="background:#1a1f2e;border:1px solid #1e2536;">
                        <span class="w-6 h-6 rounded-full bg-green-700 text-white flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">2</span>
                        <div>
                            <p class="text-white font-semibold text-sm">Documentación</p>
                            <p class="text-slate-500 text-xs mt-1 leading-relaxed">Reporte con los resultados de las 6 consultas BD. Puede ser un PDF adjunto o un enlace a Google Docs.</p>
                            <span class="text-xs font-mono text-green-400 mt-1.5 inline-block">PDF · Google Docs</span>
                        </div>
                    </div>
                </div>
            </div>

            @if($asignacion->estado !== 'completada')

            {{-- Slot 1: Código fuente --}}
            <div class="card p-6">
                <h3 class="text-white font-bold text-sm mb-4">
                    1️⃣ Código fuente
                    <span class="text-slate-500 font-normal text-xs ml-1">ZIP o RAR · máx. 20 MB</span>
                </h3>
                <form id="form-upload-codigo" method="POST" action="{{ route('candidato.entrega',$asignacion->token) }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="comentario" value="codigo-fuente">
                    <div class="drop-zone p-6 text-center mb-3 cursor-pointer" id="drop-zone-codigo"
                         onclick="document.getElementById('archivo-codigo').click()">
                        <p class="text-slate-400 text-sm mb-1">Arrastra tu ZIP / RAR aquí o</p>
                        <p class="text-purple-400 font-semibold text-sm">haz click para seleccionar</p>
                        <p id="file-name-codigo" class="text-slate-300 text-sm mt-3 font-medium hidden"></p>
                    </div>
                    <input type="file" id="archivo-codigo" name="archivo" class="hidden" accept=".zip,.rar,.7z,.tar,.gz">
                    @error('archivo')<p class="text-red-400 text-sm mb-3">{{ $message }}</p>@enderror
                    <button type="submit" id="btn-upload-codigo"
                        class="w-full py-2.5 rounded-xl font-bold text-white text-sm transition hover:brightness-110"
                        style="background:#3b1f6b;border:1px solid #7c3aed;">
                        ⬆ Subir código
                    </button>
                </form>
            </div>

            {{-- Slot 2: Documentación --}}
            <div class="card p-6">
                <h3 class="text-white font-bold text-sm mb-5">
                    2️⃣ Documentación
                    <span class="text-slate-500 font-normal text-xs ml-1">PDF adjunto o enlace Google Docs</span>
                </h3>

                {{-- Opción A: PDF --}}
                <p class="text-slate-500 text-xs uppercase tracking-wider font-semibold mb-3">Opción A — Subir PDF</p>
                <form id="form-upload-doc" method="POST" action="{{ route('candidato.entrega',$asignacion->token) }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="comentario" value="documentacion">
                    <div class="drop-zone p-6 text-center mb-3 cursor-pointer" id="drop-zone-doc"
                         onclick="document.getElementById('archivo-doc').click()">
                        <p class="text-slate-400 text-sm mb-1">Arrastra tu PDF aquí o</p>
                        <p class="text-green-400 font-semibold text-sm">haz click para seleccionar</p>
                        <p id="file-name-doc" class="text-slate-300 text-sm mt-3 font-medium hidden"></p>
                    </div>
                    <input type="file" id="archivo-doc" name="archivo" class="hidden" accept=".pdf">
                    <button type="submit" id="btn-upload-doc"
                        class="w-full py-2.5 rounded-xl font-bold text-white text-sm transition hover:brightness-110"
                        style="background:#064e3b;border:1px solid #065f46;">
                        ⬆ Subir PDF
                    </button>
                </form>

                {{-- Divisor --}}
                <div class="flex items-center gap-3 my-5">
                    <div class="flex-1" style="border-top:1px solid #1e2536;"></div>
                    <span class="text-slate-600 text-xs font-bold">O</span>
                    <div class="flex-1" style="border-top:1px solid #1e2536;"></div>
                </div>

                {{-- Opción B: Google Docs --}}
                <p class="text-slate-500 text-xs uppercase tracking-wider font-semibold mb-3">Opción B — Enlace Google Docs</p>
                <input type="url" id="docs-link-input"
                    placeholder="https://docs.google.com/..."
                    oninput="guardarDocsLink(this)"
                    value="{{ $asignacion->respuestas['docs_link'] ?? '' }}"
                    class="w-full rounded-lg px-3 py-2.5 text-sm text-slate-200 font-mono"
                    style="background:#0d1117;border:1px solid #2d3748;outline:none;" />
                <p class="text-slate-600 text-xs mt-1.5">
                    El enlace se guarda automáticamente.
                    <span class="text-green-400 ml-1" id="ok-docs-link" style="opacity:0;transition:opacity .4s;">✓ guardado</span>
                </p>
            </div>

            @else
            <div class="card p-6 text-center">
                <p class="text-slate-500 text-sm py-3">La prueba fue marcada como completada. No se aceptan más entregas.</p>
            </div>
            @endif

            {{-- Resumen de entregado --}}
            <div class="card p-6" id="entregas-card" @if(!$asignacion->entregas->count() && empty($asignacion->respuestas['docs_link'] ?? null)) style="display:none;" @endif>
                <h3 class="text-white font-semibold mb-3 text-sm">✅ Ya entregado</h3>
                <div class="space-y-2" id="entregas-list">
                    @foreach($asignacion->entregas as $entrega)
                    @php
                        $tipo = match($entrega->comentario) {
                            'codigo-fuente' => ['icono'=>'📦','label'=>'Código fuente'],
                            'documentacion' => ['icono'=>'📄','label'=>'Documentación'],
                            default         => ['icono'=>'📎','label'=>'Archivo'],
                        };
                    @endphp
                    <div class="rounded-xl p-4 flex items-center gap-3" style="background:#1a1f2e;border:1px solid #1e2536;">
                        <span class="text-xl shrink-0">{{ $tipo['icono'] }}</span>
                        <div class="flex-1 min-w-0">
                            <p class="text-slate-400 text-xs uppercase font-semibold mb-0.5">{{ $tipo['label'] }}</p>
                            <p class="text-white text-sm font-medium truncate">{{ $entrega->archivo_nombre }}</p>
                            <div class="flex gap-3 mt-0.5">
                                <span class="text-slate-500 text-xs">{{ $entrega->tamano_formateado }}</span>
                                <span class="text-slate-600 text-xs">{{ $entrega->created_at->format('d/m/Y H:i') }}</span>
                            </div>
                        </div>
                        @if($asignacion->estado !== 'completada')
                        <form method="POST" action="{{ route('candidato.entrega.destroy', [$asignacion->token, $entrega]) }}"
                              onsubmit="event.preventDefault(); confirmAction('¿Eliminar este archivo?', this, 'El archivo se eliminará permanentemente.')">
                            @csrf @method('DELETE')
                            <button type="submit"
                                class="shrink-0 text-xs font-semibold text-red-400 hover:text-red-300 border border-red-900/50 px-3 py-1.5 rounded-lg hover:bg-red-900/20 transition">
                                Eliminar
                            </button>
                        </form>
                        @else
                        <span class="text-green-500 text-xs font-semibold shrink-0">✓</span>
                        @endif
                    </div>
                    @endforeach

                    @if(!empty($asignacion->respuestas['docs_link'] ?? null))
                    <div class="rounded-xl p-4 flex items-center gap-3" style="background:#1a1f2e;border:1px solid #1e2536;">
                        <span class="text-xl shrink-0">🔗</span>
                        <div class="flex-1 min-w-0">
                            <p class="text-slate-400 text-xs uppercase font-semibold mb-0.5">Documentación (Google Docs)</p>
                            <a href="{{ $asignacion->respuestas['docs_link'] }}" target="_blank"
                               class="text-indigo-400 text-sm hover:underline truncate block">
                                {{ $asignacion->respuestas['docs_link'] }}
                            </a>
                        </div>
                        <span class="text-green-500 text-xs font-semibold shrink-0">✓</span>
                    </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
    @endif {{-- /preview else --}}

    {{-- ── COMPLETAR ──────────────────────────────────────────────────────── --}}
    @if(!$preview && $asignacion->estado !== 'completada')
    <div id="sec-completar" class="tab-content">
        <div class="card p-8 text-center" style="border-color:#166534;">
            <p class="text-xl font-bold text-white mb-2">¿Terminaste la prueba?</p>
            <p class="text-slate-400 text-sm mb-2">Asegúrate de haber subido todos tus archivos antes de confirmar.</p>
            @if($asignacion->entregas->count())
                <p class="text-green-400 text-sm mb-6">✓ {{ $asignacion->entregas->count() }} {{ $asignacion->entregas->count() === 1 ? 'archivo entregado' : 'archivos entregados' }}</p>
            @else
                <p class="text-yellow-500 text-sm mb-6">⚠️ Aún no has subido ningún archivo.</p>
            @endif
            <form method="POST" action="{{ route('candidato.completar',$asignacion->token) }}">
                @csrf
                <button type="submit"
                    onclick="event.preventDefault(); confirmAction('¿Confirmar entrega final?', this.closest('form'), 'Esta acción no se puede deshacer. No podrás modificar tus respuestas.', false)"
                    class="bg-green-700 hover:bg-green-600 text-white font-bold px-8 py-3 rounded-xl transition text-sm">
                    Confirmar entrega final
                </button>
            </form>
        </div>
    </div>
    @endif

    <div class="mt-10 text-center text-slate-700 text-xs">
        Prueba Técnica · {{ $asignacion->prueba->titulo }} · Nivel {{ ucfirst($asignacion->prueba->nivel) }}
    </div>

</div>{{-- /max-w-6xl --}}

<script>
const TOKEN = '{{ $asignacion->token }}';
const CSRF  = '{{ csrf_token() }}';

// ── Tabs ──────────────────────────────────────────────────────────────────
function showTab(id) {
    document.querySelectorAll('.tab-content').forEach(el => el.classList.remove('active'));
    document.querySelectorAll('.tab-btn').forEach(el => el.classList.remove('active'));
    document.getElementById(id)?.classList.add('active');
    document.getElementById('btn-' + id)?.classList.add('active');
    try { localStorage.setItem('tab-prueba', id); } catch {}
}
const savedTab = (() => { try { return localStorage.getItem('tab-prueba'); } catch { return null; } })();
if (savedTab && document.getElementById(savedTab)) showTab(savedTab);

// ── Guardar respuestas (localStorage + servidor con debounce 1.2 s) ──────────
const timers = {};
const LS_PREFIX = 'prueba-' + TOKEN + '-';

function lsGet(key)       { try { return localStorage.getItem(LS_PREFIX + key); } catch { return null; } }
function lsSet(key, val)  { try { localStorage.setItem(LS_PREFIX + key, val);   } catch {} }

function guardarRespuesta(textarea) {
    const key = textarea.dataset.key;
    lsSet(key, textarea.value);
    clearTimeout(timers[key]);
    timers[key] = setTimeout(() => {
        const body = new FormData();
        body.append('_token', CSRF);
        body.append('respuestas[' + key + ']', textarea.value);
        fetch('/candidato/' + TOKEN + '/respuestas', { method:'POST', body })
            .then(r => r.ok && mostrarOk(key));
    }, 1200);
}
function mostrarOk(key) {
    const el = document.getElementById('ok-' + key);
    if (!el) return;
    el.classList.add('show');
    setTimeout(() => el.classList.remove('show'), 2500);
}

// Restaurar desde localStorage al cargar (cubre recargas antes de que el servidor confirme)
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-key]').forEach(el => {
        const key    = el.dataset.key;
        const stored = lsGet(key);
        if (stored !== null && stored !== el.value) {
            el.value = stored;
            guardarRespuesta(el);
        }
    });
});

// ── Drag & drop (genérico) ────────────────────────────────────────────────
function setupDropZone(zoneId, inputId, nameId) {
    const zone  = document.getElementById(zoneId);
    const input = document.getElementById(inputId);
    const label = document.getElementById(nameId);
    if (!zone || !input) return;
    input.addEventListener('change', () => {
        if (input.files[0]) { label.textContent = '📎 ' + input.files[0].name; label.classList.remove('hidden'); }
    });
    zone.addEventListener('dragover',  e => { e.preventDefault(); zone.classList.add('dragover'); });
    zone.addEventListener('dragleave', ()  => zone.classList.remove('dragover'));
    zone.addEventListener('drop', e => {
        e.preventDefault(); zone.classList.remove('dragover');
        if (e.dataTransfer.files.length) {
            input.files = e.dataTransfer.files;
            label.textContent = '📎 ' + e.dataTransfer.files[0].name;
            label.classList.remove('hidden');
        }
    });
}
// ── Countdown timer ───────────────────────────────────────────────────────
@if($asignacion->fecha_limite)
(function() {
    const deadline  = new Date('{{ $asignacion->fecha_limite->toIso8601String() }}').getTime();
    const display   = document.getElementById('timer-display');
    const card      = document.getElementById('timer-card');

    function tick() {
        const diff = deadline - Date.now();
        if (!display) return;

        if (diff <= 0) {
            display.textContent = '00:00:00';
            display.style.color = '#ef4444';
            card.style.borderColor = '#7f1d1d';
            return;
        }

        const h = Math.floor(diff / 3600000);
        const m = Math.floor((diff % 3600000) / 60000);
        const s = Math.floor((diff % 60000) / 1000);
        display.textContent = String(h).padStart(2,'0') + ':' + String(m).padStart(2,'0') + ':' + String(s).padStart(2,'0');

        if (diff < 10 * 60 * 1000) {
            display.style.color = '#ef4444';
            card.style.borderColor = '#7f1d1d';
        } else if (diff < 30 * 60 * 1000) {
            display.style.color = '#f97316';
            card.style.borderColor = '#9a3412';
        }

        setTimeout(tick, 1000);
    }
    tick();
})();
@endif

setupDropZone('drop-zone-codigo', 'archivo-codigo', 'file-name-codigo');
setupDropZone('drop-zone-doc',    'archivo-doc',    'file-name-doc');

// ── Upload AJAX (evita reload que borra el otro archivo) ──────────────────
function uploadFormAjax(formId, btnId, inputId, nameId) {
    const form  = document.getElementById(formId);
    const btn   = document.getElementById(btnId);
    const input = document.getElementById(inputId);
    const label = document.getElementById(nameId);
    if (!form) return;

    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        if (!input.files.length) {
            alert('Selecciona un archivo primero.');
            return;
        }
        const originalText = btn.textContent;
        btn.disabled    = true;
        btn.textContent = 'Subiendo…';

        try {
            const body = new FormData(form);
            const res  = await fetch(form.action, {
                method:  'POST',
                headers: { 'Accept': 'application/json' },
                body,
            });
            const data = await res.json();
            if (!res.ok || !data.ok) throw new Error(data.message || 'Error al subir');

            // Limpiar formulario
            input.value = '';
            label.textContent = '';
            label.classList.add('hidden');

            // Mostrar entrada en "Ya entregado"
            const card = document.getElementById('entregas-card');
            const list = document.getElementById('entregas-list');
            const e2   = data.entrega;
            const iconMap = { 'codigo-fuente': '📦', 'documentacion': '📄' };
            const lblMap  = { 'codigo-fuente': 'Código fuente',  'documentacion': 'Documentación' };
            const icono   = iconMap[e2.comentario] ?? '📎';
            const lbl     = lblMap[e2.comentario]  ?? 'Archivo';

            const row = document.createElement('div');
            row.className = 'rounded-xl p-4 flex items-center gap-3';
            row.style = 'background:#1a1f2e;border:1px solid #1e2536;';
            row.innerHTML = `
                <span class="text-xl shrink-0">${icono}</span>
                <div class="flex-1 min-w-0">
                    <p class="text-slate-400 text-xs uppercase font-semibold mb-0.5">${lbl}</p>
                    <p class="text-white text-sm font-medium truncate">${e2.archivo_nombre}</p>
                    <div class="flex gap-3 mt-0.5">
                        <span class="text-slate-500 text-xs">${e2.tamano_formateado}</span>
                        <span class="text-slate-600 text-xs">${e2.created_at}</span>
                    </div>
                </div>
                <form method="POST" action="${e2.delete_url}"
                      onsubmit="event.preventDefault(); confirmAction('¿Eliminar este archivo?', this, 'El archivo se eliminará permanentemente.')">
                    <input type="hidden" name="_token" value="${CSRF}">
                    <input type="hidden" name="_method" value="DELETE">
                    <button type="submit"
                        class="shrink-0 text-xs font-semibold text-red-400 hover:text-red-300 border border-red-900/50 px-3 py-1.5 rounded-lg hover:bg-red-900/20 transition">
                        Eliminar
                    </button>
                </form>`;
            list.appendChild(row);
            card.style.display = '';

        } catch (err) {
            alert('Error: ' + err.message);
        } finally {
            btn.disabled    = false;
            btn.textContent = originalText;
        }
    });
}

uploadFormAjax('form-upload-codigo', 'btn-upload-codigo', 'archivo-codigo', 'file-name-codigo');
uploadFormAjax('form-upload-doc',    'btn-upload-doc',    'archivo-doc',    'file-name-doc');

// ── Guardar enlace Google Docs ────────────────────────────────────────────
function guardarDocsLink(input) {
    clearTimeout(timers['docs_link']);
    timers['docs_link'] = setTimeout(() => {
        const body = new FormData();
        body.append('_token', CSRF);
        body.append('respuestas[docs_link]', input.value);
        fetch('/candidato/' + TOKEN + '/respuestas', { method:'POST', body })
            .then(r => {
                if (!r.ok) return;
                const el = document.getElementById('ok-docs-link');
                if (!el) return;
                el.style.opacity = '1';
                setTimeout(() => el.style.opacity = '0', 2500);
            });
    }, 1200);
}
</script>

{{-- Modal de confirmación --}}
<div id="confirm-overlay" style="display:none;position:fixed;inset:0;z-index:50;align-items:center;justify-content:center;padding:1rem;background:rgba(0,0,0,.75);backdrop-filter:blur(4px);">
    <div style="background:#111827;border:1px solid #374151;border-radius:1rem;padding:1.5rem;width:100%;max-width:24rem;box-shadow:0 25px 50px rgba(0,0,0,.6);">
        <div style="display:flex;gap:1rem;align-items:flex-start;margin-bottom:1.25rem;">
            <div id="confirm-icon-danger" style="width:2.75rem;height:2.75rem;border-radius:9999px;background:rgba(239,68,68,.15);border:1px solid rgba(239,68,68,.3);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <svg style="width:1.25rem;height:1.25rem;" fill="none" stroke="#f87171" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
            </div>
            <div id="confirm-icon-success" style="display:none;width:2.75rem;height:2.75rem;border-radius:9999px;background:rgba(16,185,129,.15);border:1px solid rgba(16,185,129,.3);align-items:center;justify-content:center;flex-shrink:0;">
                <svg style="width:1.25rem;height:1.25rem;" fill="none" stroke="#34d399" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            </div>
            <div>
                <p id="confirm-message" style="color:#fff;font-weight:700;font-size:.9375rem;line-height:1.4;"></p>
                <p id="confirm-subtext" style="color:#6b7280;font-size:.8125rem;margin-top:.25rem;"></p>
            </div>
        </div>
        <div style="display:flex;gap:.75rem;justify-content:flex-end;">
            <button onclick="closeConfirm()"
                    style="padding:.5rem 1rem;font-size:.875rem;color:#9ca3af;background:#1f2937;border:1px solid #374151;border-radius:.5rem;cursor:pointer;">
                Cancelar
            </button>
            <button id="confirm-btn" onclick="if(window._confirmForm){window._confirmForm.submit();}"
                    style="padding:.5rem 1rem;font-size:.875rem;font-weight:600;color:#fff;background:#dc2626;border-radius:.5rem;cursor:pointer;border:none;">
                Confirmar
            </button>
        </div>
    </div>
</div>
<script>
function confirmAction(message, form, subtext, danger) {
    if (danger === undefined) danger = true;
    window._confirmForm = form;
    document.getElementById('confirm-message').textContent = message;
    document.getElementById('confirm-subtext').textContent = subtext || '';
    document.getElementById('confirm-icon-danger').style.display  = danger ? 'flex' : 'none';
    document.getElementById('confirm-icon-success').style.display = danger ? 'none' : 'flex';
    document.getElementById('confirm-btn').style.background = danger ? '#dc2626' : '#059669';
    document.getElementById('confirm-overlay').style.display = 'flex';
}
function closeConfirm() {
    document.getElementById('confirm-overlay').style.display = 'none';
    window._confirmForm = null;
}
document.addEventListener('keydown', function(e) { if (e.key === 'Escape') closeConfirm(); });
document.getElementById('confirm-overlay').addEventListener('click', function(e) {
    if (e.target === this) closeConfirm();
});
</script>
</body>
</html>
