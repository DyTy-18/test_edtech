<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $prueba->titulo }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap');
        body { font-family: 'Inter', sans-serif; background-color: #0f1117; color: #e2e8f0; }
        code, pre, textarea { font-family: 'JetBrains Mono', monospace; }
        .tab-content { display: none; }
        .tab-content.active { display: block; }
        .tab-btn { border: 1px solid #2d3748; color: #94a3b8; background: #1a1f2e; }
        .tab-btn:hover { border-color: #4f46e5; color: #a5b4fc; }
        .tab-btn.active { background: #4f46e5; color: #fff; border-color: #4f46e5; }
        .card { background: #161b27; border: 1px solid #1e2536; border-radius: 1rem; }
        .badge { display:inline-flex; align-items:center; padding:2px 10px; border-radius:9999px; font-size:.7rem; font-weight:600; }
    </style>
</head>
<body class="min-h-screen">

    {{-- Barra admin --}}
    @auth
    <div style="background:#1a1f2e; border-bottom:1px solid #1e2536;" class="px-6 py-3 flex items-center justify-between gap-4 text-sm">
        <div class="flex items-center gap-4">
            <a href="{{ route('pruebas.index') }}" class="text-slate-400 hover:text-white transition">← Banco de Pruebas</a>
            <span class="text-slate-600">|</span>
            <span class="text-slate-300 font-semibold">{{ $prueba->titulo }}</span>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('pruebas.preview', $prueba) }}" target="_blank"
               class="px-3 py-1.5 rounded-lg text-xs font-semibold text-indigo-300 border border-indigo-800 hover:bg-indigo-900/30 transition">
                👁 Preview
            </a>
            <a href="{{ route('pruebas.edit', $prueba) }}"
               class="px-3 py-1.5 rounded-lg text-xs font-semibold text-yellow-400 border border-yellow-800 hover:bg-yellow-900/30 transition">
                Editar
            </a>
            <a href="{{ route('asignaciones.create', ['prueba_id' => $prueba->id]) }}"
               class="px-3 py-1.5 rounded-lg text-xs font-semibold text-green-400 border border-green-800 hover:bg-green-900/30 transition">
                + Asignar candidato
            </a>
            <form method="POST" action="{{ route('pruebas.destroy', $prueba) }}" onsubmit="event.preventDefault(); confirmAction('¿Eliminar esta prueba?', this, 'Esta acción no se puede deshacer.')">
                @csrf @method('DELETE')
                <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-red-400 border border-red-900 hover:bg-red-900/30 transition">
                    Eliminar
                </button>
            </form>
        </div>
    </div>
    @endauth

    {{-- Header --}}
    <header style="background: linear-gradient(135deg, #1a1040 0%, #0f1117 60%);" class="border-b border-indigo-900/40">
        <div class="max-w-6xl mx-auto px-6 py-10">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                <div>
                    <div class="flex items-center gap-2 mb-3 flex-wrap">
                        <span class="badge" style="background:#1e1b4b; color:#a5b4fc; border:1px solid #312e81;">
                            {{ ucfirst($prueba->nivel) }}
                        </span>
                        @if($prueba->tags)
                            @foreach($prueba->tags as $tag)
                                <span class="badge" style="background:#14532d; color:#86efac; border:1px solid #166534;">{{ $tag }}</span>
                            @endforeach
                        @endif
                        <span class="badge" style="background:{{ $prueba->estado === 'publicada' ? '#14532d' : '#1c1a08' }}; color:{{ $prueba->estado === 'publicada' ? '#86efac' : '#fbbf24' }}; border:1px solid {{ $prueba->estado === 'publicada' ? '#166534' : '#92400e' }};">
                            {{ ucfirst($prueba->estado) }}
                        </span>
                    </div>
                    <h1 class="text-4xl font-extrabold text-white leading-tight">{{ $prueba->titulo }}</h1>
                    @if($prueba->descripcion)
                        <p class="text-slate-400 mt-2 text-sm">{{ $prueba->descripcion }}</p>
                    @endif
                </div>
                <div class="flex gap-3 flex-wrap">
                    <div class="card px-5 py-4 text-center" style="border-color:#312e81;">
                        <p class="text-2xl font-bold text-indigo-300">{{ intdiv($prueba->duracion_minutos, 60) }}h {{ $prueba->duracion_minutos % 60 > 0 ? ($prueba->duracion_minutos % 60).'m' : '' }}</p>
                        <p class="text-xs text-slate-500 mt-0.5">Tiempo total</p>
                    </div>
                    <div class="card px-5 py-4 text-center" style="border-color:#166534;">
                        <p class="text-2xl font-bold text-green-400">{{ count($prueba->contenido ?? []) }}</p>
                        <p class="text-xs text-slate-500 mt-0.5">Secciones</p>
                    </div>
                    @auth
                    <div class="card px-5 py-4 text-center" style="border-color:#7c3aed;">
                        <p class="text-2xl font-bold text-purple-400">{{ $prueba->asignaciones->count() }}</p>
                        <p class="text-xs text-slate-500 mt-0.5">Asignaciones</p>
                    </div>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <div class="max-w-6xl mx-auto px-6 mt-8 pb-16">

        @if($prueba->contenido && count($prueba->contenido))
            {{-- Tabs --}}
            <div class="flex gap-2 flex-wrap mb-8">
                @foreach($prueba->contenido as $i => $seccion)
                    <button onclick="showTab('sec-{{ $i }}')" id="btn-sec-{{ $i }}"
                        class="tab-btn {{ $i === 0 ? 'active' : '' }} px-4 py-2 rounded-lg text-sm font-medium transition-all cursor-pointer">
                        {{ $seccion['titulo'] ?? 'Sección '.($i+1) }}
                    </button>
                @endforeach
            </div>

            @foreach($prueba->contenido as $i => $seccion)
                <div id="sec-{{ $i }}" class="tab-content {{ $i === 0 ? 'active' : '' }}">
                    <div class="card p-8">
                        <h2 class="text-lg font-bold text-white mb-4">{{ $seccion['titulo'] ?? '' }}</h2>
                        <div class="text-slate-400 text-sm whitespace-pre-wrap leading-relaxed">{{ $seccion['contenido'] ?? '' }}</div>
                    </div>
                </div>
            @endforeach
        @else
            <div class="card p-12 text-center text-slate-500">
                <p>Esta prueba no tiene secciones de contenido aún.</p>
                @auth
                    <a href="{{ route('pruebas.edit', $prueba) }}" class="mt-3 inline-block text-indigo-400 hover:text-indigo-300 text-sm">Agregar contenido →</a>
                @endauth
            </div>
        @endif

        {{-- Asignaciones recientes (solo admin) --}}
        @auth
        @if($prueba->asignaciones->isNotEmpty())
            <div class="mt-8 card p-6">
                <h3 class="font-bold text-white mb-4">Asignaciones recientes</h3>
                <div class="space-y-2">
                    @foreach($prueba->asignaciones as $a)
                        <div class="flex items-center justify-between py-2 border-b border-slate-800">
                            <div>
                                <p class="text-sm text-white font-medium">{{ $a->candidato_nombre }}</p>
                                <p class="text-xs text-slate-500">{{ $a->candidato_email }}</p>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="badge {{ $a->estado_color }}">{{ ucfirst(str_replace('_',' ',$a->estado)) }}</span>
                                <a href="{{ route('asignaciones.show', $a) }}" class="text-xs text-indigo-400 hover:text-indigo-300">Ver →</a>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="mt-3 text-right">
                    <a href="{{ route('asignaciones.index') }}" class="text-xs text-slate-500 hover:text-slate-300">Ver todas →</a>
                </div>
            </div>
        @endif
        @endauth

    </div>

    <script>
        function showTab(id) {
            document.querySelectorAll('.tab-content').forEach(el => el.classList.remove('active'));
            document.querySelectorAll('.tab-btn').forEach(el => el.classList.remove('active'));
            document.getElementById(id)?.classList.add('active');
            document.getElementById('btn-' + id)?.classList.add('active');
        }
    </script>

    {{-- Modal de confirmación --}}
    <div id="confirm-overlay" style="display:none;position:fixed;inset:0;z-index:50;display:none;align-items:center;justify-content:center;padding:1rem;background:rgba(0,0,0,.7);backdrop-filter:blur(4px);">
        <div style="background:#111827;border:1px solid #374151;border-radius:1rem;padding:1.5rem;width:100%;max-width:24rem;box-shadow:0 25px 50px rgba(0,0,0,.5);">
            <div style="display:flex;gap:1rem;align-items:flex-start;margin-bottom:1.25rem;">
                <div style="width:2.75rem;height:2.75rem;border-radius:9999px;background:rgba(239,68,68,.15);border:1px solid rgba(239,68,68,.3);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <svg style="width:1.25rem;height:1.25rem;color:#f87171;" fill="none" stroke="#f87171" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
                </div>
                <div>
                    <p id="confirm-message" style="color:#fff;font-weight:700;font-size:.9375rem;line-height:1.4;"></p>
                    <p id="confirm-subtext" style="color:#6b7280;font-size:.8125rem;margin-top:.25rem;"></p>
                </div>
            </div>
            <div style="display:flex;gap:.75rem;justify-content:flex-end;">
                <button onclick="document.getElementById('confirm-overlay').style.display='none'; window._confirmForm=null;"
                        style="padding:.5rem 1rem;font-size:.875rem;color:#9ca3af;background:#1f2937;border:1px solid #374151;border-radius:.5rem;cursor:pointer;">
                    Cancelar
                </button>
                <button onclick="if(window._confirmForm){window._confirmForm.submit();}"
                        style="padding:.5rem 1rem;font-size:.875rem;font-weight:600;color:#fff;background:#dc2626;border-radius:.5rem;cursor:pointer;border:none;">
                    Confirmar
                </button>
            </div>
        </div>
    </div>
    <script>
        function confirmAction(message, form, subtext) {
            window._confirmForm = form;
            document.getElementById('confirm-message').textContent = message;
            document.getElementById('confirm-subtext').textContent = subtext || '';
            var overlay = document.getElementById('confirm-overlay');
            overlay.style.display = 'flex';
        }
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                document.getElementById('confirm-overlay').style.display = 'none';
                window._confirmForm = null;
            }
        });
    </script>
</body>
</html>
