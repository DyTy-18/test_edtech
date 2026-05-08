<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prueba Técnica – CRUD Clientes</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap');
        body { font-family: 'Inter', sans-serif; background-color: #0f1117; color: #e2e8f0; }
        code, pre { font-family: 'JetBrains Mono', monospace; }
        .tab-content { display: none; }
        .tab-content.active { display: block; }
        .tab-btn { border: 1px solid #2d3748; color: #94a3b8; background: #1a1f2e; }
        .tab-btn:hover { border-color: #4f46e5; color: #a5b4fc; background: #1e1b4b; }
        .tab-btn.active { background: #4f46e5; color: #fff; border-color: #4f46e5; }
        .card { background: #161b27; border: 1px solid #1e2536; border-radius: 1rem; }
        .badge { display: inline-flex; align-items: center; padding: 2px 10px; border-radius: 9999px; font-size: 0.7rem; font-weight: 600; }
        .code-window { background:#0d1117; border:1px solid #1e2536; border-radius:0.75rem; overflow:hidden; }
        .code-bar { background:#161b27; border-bottom:1px solid #1e2536; padding: 0.625rem 1.25rem; display:flex; align-items:center; gap:0.5rem; }
        .dot { width:10px; height:10px; border-radius:50%; }
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #0f1117; }
        ::-webkit-scrollbar-thumb { background: #2d3748; border-radius: 3px; }
    </style>
</head>
<body class="min-h-screen">

    {{-- HEADER --}}
    <header style="background: linear-gradient(135deg, #1a1040 0%, #0f1117 60%);" class="border-b border-indigo-900/40">
        <div class="max-w-6xl mx-auto px-6 py-10">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                <div>
                    <div class="flex items-center gap-2 mb-3 flex-wrap">
                        <span class="badge" style="background:#1e1b4b; color:#a5b4fc; border:1px solid #312e81;">Pasantes / Junior</span>
                        <span class="badge" style="background:#14532d; color:#86efac; border:1px solid #166534;">Laravel 12</span>
                        <span class="badge" style="background:#0c4a6e; color:#7dd3fc; border:1px solid #075985;">Tailwind CSS</span>
                    </div>
                    <h1 class="text-4xl font-extrabold text-white leading-tight">CRUD de Clientes</h1>
                    <p class="text-slate-400 mt-2 text-sm">Prueba técnica — Evaluación de fundamentos Laravel</p>
                </div>
                <div class="flex gap-3 flex-wrap">
                    <div class="card px-5 py-4 text-center" style="border-color:#312e81;">
                        <p class="text-2xl font-bold text-indigo-300">2 h</p>
                        <p class="text-xs text-slate-500 mt-0.5">Tiempo total</p>
                    </div>
                    <div class="card px-5 py-4 text-center" style="border-color:#166534;">
                        <p class="text-2xl font-bold text-green-400">6</p>
                        <p class="text-xs text-slate-500 mt-0.5">Consultas BD</p>
                    </div>
                    <div class="card px-5 py-4 text-center" style="border-color:#92400e;">
                        <p class="text-2xl font-bold text-yellow-400">3</p>
                        <p class="text-xs text-slate-500 mt-0.5">Fases</p>
                    </div>
                </div>
            </div>

            {{-- FASES RESUMEN --}}
            <div class="grid grid-cols-3 gap-4 mt-8">
                @foreach ([
                    ['1', 'Preparación',       '15 min', '#4f46e5', 'Importar BD · Crear proyecto · Configurar .env · Instalar Tailwind'],
                    ['2', 'Desarrollo CRUD',   '90 min', '#059669', 'Crear · Editar · Eliminar · Ver clientes con validaciones'],
                    ['3', 'Pruebas BD',        '20 min', '#d97706', '10 pruebas manuales + identificar error intencional en la BD'],
                ] as [$n, $fase, $tiempo, $color, $desc])
                    <div class="rounded-xl p-4" style="background:rgba(255,255,255,0.04); border:1px solid rgba(255,255,255,0.08);">
                        <div class="flex items-center gap-2 mb-2">
                            <span class="w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold text-white shrink-0" style="background:{{ $color }};">{{ $n }}</span>
                            <span class="font-semibold text-white text-sm">{{ $fase }}</span>
                            <span class="ml-auto text-xs font-mono shrink-0" style="color:{{ $color }};">{{ $tiempo }}</span>
                        </div>
                        <p class="text-slate-500 text-xs leading-relaxed">{{ $desc }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </header>

    <div class="max-w-6xl mx-auto px-6 mt-8 pb-16">

        {{-- TABS --}}
        <div class="flex gap-2 flex-wrap mb-8">
            @foreach ([
                ['tab-bd',      '🗄️  Base de Datos'],
                ['tab-crud',    '⚙️  CRUD'],
                ['tab-val',     '🛡️  Validaciones'],
                ['tab-pruebas', '🧪  Pruebas BD'],
                ['tab-entrega', '✅  Entrega'],
            ] as [$id, $label])
                <button onclick="showTab('{{ $id }}')" id="btn-{{ $id }}"
                    class="tab-btn px-4 py-2 rounded-lg text-sm font-medium transition-all duration-150 cursor-pointer">
                    {{ $label }}
                </button>
            @endforeach
        </div>

        {{-- ===== TAB: BASE DE DATOS ===== --}}
        <div id="tab-bd" class="tab-content active">
            <div class="card p-8">
                <div class="flex items-start justify-between mb-6 flex-wrap gap-4">
                    <div>
                        <h2 class="text-lg font-bold text-white">Base de Datos</h2>
                        <p class="text-slate-500 text-sm mt-0.5">Archivo: <code class="text-indigo-400">clients.sql</code> &nbsp;·&nbsp; BD: <code class="text-indigo-400">clients_crud</code> &nbsp;·&nbsp; Tabla: <code class="text-indigo-400">clients</code></p>
                    </div>
                    <div class="rounded-xl px-4 py-3 flex items-center gap-2" style="background:#1c1200; border:1px solid #92400e;">
                        <span class="text-yellow-400 text-lg">⚠️</span>
                        <div>
                            <p class="text-yellow-400 font-semibold text-xs">Error intencional</p>
                            <p class="text-yellow-600 text-xs">La BD tiene un error. Debes identificarlo en la Prueba 1.</p>
                        </div>
                    </div>
                </div>

                <a href="/docs/clients.sql" download
                    class="inline-flex items-center gap-2 mb-6 px-4 py-2.5 rounded-xl text-sm font-semibold text-white transition-all hover:brightness-110"
                    style="background:#1e1b4b; border:1px solid #4f46e5;">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5 5-5M12 15V3"/>
                    </svg>
                    Descargar clients.sql
                </a>

                <div class="overflow-x-auto rounded-xl mb-6" style="border:1px solid #1e2536;">
                    <table class="w-full text-sm">
                        <thead>
                            <tr style="background:#1a1f2e; border-bottom:1px solid #1e2536;">
                                <th class="text-left py-3 px-4 text-slate-400 font-semibold text-xs uppercase tracking-wider">#</th>
                                <th class="text-left py-3 px-4 text-slate-400 font-semibold text-xs uppercase tracking-wider">Campo</th>
                                <th class="text-left py-3 px-4 text-slate-400 font-semibold text-xs uppercase tracking-wider">Tipo</th>
                                <th class="text-left py-3 px-4 text-slate-400 font-semibold text-xs uppercase tracking-wider">Restricciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ([
                                [1, 'id',         'BIGINT',       'PK · Auto-increment', true],
                                [2, 'nombre',     'VARCHAR(100)', 'NOT NULL',             false],
                                [3, 'email',      'VARCHAR(255)', 'NOT NULL · UNIQUE',    false],
                                [4, 'telefono',   'VARCHAR(20)',  'Nullable',             false],
                                [5, 'empresa',    'VARCHAR(100)', 'Nullable',             false],
                                [6, 'estado',     'BOOLEAN',      'NOT NULL · Default: true', false],
                                [7, 'created_at', 'TIMESTAMP',    'Auto (Laravel)',       false],
                                [8, 'updated_at', 'TIMESTAMP',    'Auto (Laravel)',       false],
                            ] as [$n, $campo, $tipo, $restricciones, $isPk])
                                <tr style="border-bottom:1px solid #1a1f2e;" class="hover:bg-white/2 transition-colors">
                                    <td class="py-3 px-4 text-slate-600 font-mono text-xs">{{ $n }}</td>
                                    <td class="py-3 px-4">
                                        <code class="text-indigo-400 font-semibold">{{ $campo }}</code>
                                        @if($isPk)<span class="badge ml-1" style="background:#1e1b4b;color:#a5b4fc;">PK</span>@endif
                                    </td>
                                    <td class="py-3 px-4"><code class="text-slate-400 text-xs">{{ $tipo }}</code></td>
                                    <td class="py-3 px-4 text-slate-400 text-xs">{{ $restricciones }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>


            </div>
        </div>

        {{-- ===== TAB: CRUD ===== --}}
        <div id="tab-crud" class="tab-content">
            <div class="grid md:grid-cols-2 gap-5 mb-5">
                @foreach ([
                    ['➕', 'Crear Cliente',   '#4f46e5', ['Vista formulario (create.blade.php)', 'POST /clients → store()', 'Validaciones en servidor', 'Mensaje flash de éxito', 'Redirección al listado']],
                    ['👁️', 'Ver / Listar',   '#0891b2', ['Tabla con todos los clientes (index.blade.php)', 'Detalle individual (show.blade.php)', 'Mensaje si no hay clientes registrados']],
                    ['✏️', 'Editar Cliente', '#d97706', ['Formulario pre-poblado (edit.blade.php)', 'PUT /clients/{id} → update()', 'Email único excepto el propio registro', 'Redirección al listado']],
                    ['🗑️', 'Eliminar Cliente','#dc2626', ['Botón con confirm() JS antes de borrar', 'DELETE /clients/{id} → destroy()', 'Mensaje flash de confirmación', 'Redirección al listado']],
                ] as [$emoji, $titulo, $color, $items])
                    <div class="card p-6" style="border-left: 3px solid {{ $color }};">
                        <div class="flex items-center gap-2 mb-4">
                            <span class="text-xl">{{ $emoji }}</span>
                            <h3 class="font-bold text-white text-sm">{{ $titulo }}</h3>
                        </div>
                        <ul class="space-y-2">
                            @foreach ($items as $item)
                                <li class="flex items-start gap-2 text-sm text-slate-400">
                                    <span class="text-green-500 mt-0.5 shrink-0">✓</span>{{ $item }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>

        </div>

        {{-- ===== TAB: VALIDACIONES ===== --}}
        <div id="tab-val" class="tab-content">
            <div class="card p-8">
                <h2 class="text-lg font-bold text-white mb-2">Validaciones del Servidor</h2>
                <p class="text-slate-500 text-sm mb-6">Obligatorio — no se acepta solo validación frontend.</p>

                <div class="grid md:grid-cols-2 gap-3 mb-6">
                    @foreach ([
                        ['nombre',   'Requerido',  ['required', 'string', 'max:100'],         'Obligatorio · máx 100 caracteres'],
                        ['email',    'Requerido',  ['required', 'email', 'unique'],           'Obligatorio · formato válido · único en BD. En edición: único excepto el cliente actual.'],
                        ['telefono', 'Opcional',   ['nullable', 'string'],                    'No es requerido'],
                        ['empresa',  'Opcional',   ['nullable', 'string'],                    'No es requerido'],
                        ['estado',   'Requerido',  ['required', 'boolean'],                   'Solo valores: 1 (activo) o 0 (inactivo)'],
                    ] as [$campo, $req, $reglas, $nota])
                        @php $esReq = $req === 'Requerido'; @endphp
                        <div class="rounded-xl p-4" style="background:#1a1f2e; border:1px solid #1e2536;">
                            <div class="flex items-center justify-between mb-2">
                                <code class="text-indigo-400 font-semibold text-sm">{{ $campo }}</code>
                                <span class="badge" style="{{ $esReq ? 'background:#1a0808;color:#fca5a5;border:1px solid #7f1d1d;' : 'background:#0a1f13;color:#86efac;border:1px solid #166534;' }}">{{ $req }}</span>
                            </div>
                            <div class="flex flex-wrap gap-1.5 mb-2">
                                @foreach ($reglas as $r)
                                    <span class="badge" style="background:#1e1b4b; color:#a5b4fc; border:1px solid #312e81;">{{ $r }}</span>
                                @endforeach
                            </div>
                            <p class="text-slate-500 text-xs">{{ $nota }}</p>
                        </div>
                    @endforeach
                </div>


            </div>
        </div>

        {{-- ===== TAB: PRUEBAS BD ===== --}}
        <div id="tab-pruebas" class="tab-content">
            <div class="space-y-4">

                {{-- Prueba 1 --}}
                <div class="card p-6" style="border-left:3px solid #4f46e5;">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="w-7 h-7 rounded-full bg-indigo-600 flex items-center justify-center text-white text-xs font-bold shrink-0">2</span>
                        <div>
                            <h3 class="font-bold text-white text-sm">CRUD Completo con Clientes Reales</h3>
                            <p class="text-slate-500 text-xs mt-0.5">Crear, Ver, Editar y Eliminar</p>
                        </div>
                    </div>
                    <div class="grid md:grid-cols-2 gap-3">
                        @foreach ([
                            ['➕ Crear', '#4f46e5', [
                                'Ve a "Nuevo Cliente"',
                                'Llena: Nombre: Juan Pérez',
                                'Email: juan@example.com',
                                'Teléfono: +591 1234 5678',
                                'Empresa: Tech Solutions',
                                'Estado: Activo',
                                'Click en "Crear"',
                            ]],
                            ['👁️ Ver', '#0891b2', [
                                'Verifica que Juan Pérez aparece en el listado',
                                'Haz click en "Ver" para ver el detalle',
                            ]],
                            ['✏️ Editar', '#d97706', [
                                'Haz click en "Editar" en Juan Pérez',
                                'Modifica algún dato',
                                'Guarda los cambios y verifica',
                            ]],
                            ['🗑️ Eliminar', '#dc2626', [
                                'Crea un segundo cliente: María López',
                                'Elimina a María López',
                                'Verifica que se eliminó del listado',
                            ]],
                        ] as [$titulo, $color, $pasos])
                            <div class="rounded-xl p-4" style="background:#1a1f2e; border:1px solid #1e2536;">
                                <p class="font-semibold text-sm mb-3" style="color:{{ $color }};">{{ $titulo }}</p>
                                <ol class="space-y-1 list-decimal list-inside text-xs text-slate-400">
                                    @foreach ($pasos as $paso)
                                        <li>{{ $paso }}</li>
                                    @endforeach
                                </ol>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Consultas BD --}}
                <div class="card p-6" style="border-left:3px solid #7c3aed;">
                    <div class="flex items-center gap-3 mb-5">
                        <span class="w-7 h-7 rounded-full bg-purple-700 flex items-center justify-center text-white text-xs font-bold shrink-0">🔍</span>
                        <div>
                            <h3 class="font-bold text-white text-sm">Consultas a la Base de Datos</h3>
                            <p class="text-slate-500 text-xs mt-0.5">Ejecuta cada consulta en phpMyAdmin y escribe los resultados obtenidos</p>
                        </div>
                    </div>
                    <div class="space-y-4">
                        @foreach ([
                            ['1', 'Listar todos los clientes',
                             'SELECT * FROM clients;',
                             '¿Cuántos registros devuelve? ¿Los datos coinciden con lo que ves en tu app Laravel?'],
                            ['2', 'Contar clientes activos',
                             'SELECT COUNT(*) FROM clients WHERE estado = 1;',
                             'Escribe el número que obtienes y verifica que sea correcto.'],
                            ['3', 'Contar clientes inactivos',
                             'SELECT COUNT(*) FROM clients WHERE estado = 0;',
                             'Escribe el número que obtienes.'],
                            ['4', 'Buscar emails duplicados',
                             "SELECT email, COUNT(*) as total\nFROM clients\nGROUP BY email\nHAVING COUNT(*) > 1;",
                             '¿Hay emails duplicados? ¿Qué devuelve la consulta?'],
                            ['5', 'Ver estructura de la tabla',
                             'DESCRIBE clients;',
                             '¿Qué tipo de dato tiene el campo `estado`? ¿Coincide con lo que esperabas según la migración?'],
                            ['6', 'Clientes ordenados por nombre',
                             'SELECT nombre, email, estado FROM clients ORDER BY nombre ASC;',
                             'Escribe los nombres que aparecen en orden.'],
                        ] as [$n, $titulo, $sql, $pregunta])
                            <div class="rounded-xl overflow-hidden" style="background:#1a1f2e; border:1px solid #1e2536;">
                                <div class="px-4 py-3 flex items-center gap-2" style="background:#161b27; border-bottom:1px solid #1e2536;">
                                    <span class="w-5 h-5 rounded-full bg-purple-700 flex items-center justify-center text-white text-xs font-bold shrink-0">{{ $n }}</span>
                                    <span class="font-semibold text-white text-sm">{{ $titulo }}</span>
                                </div>
                                <div class="p-4 space-y-3">
                                    <p class="text-slate-400 text-xs">{{ $pregunta }}</p>
                                    <div>
                                        <p class="text-slate-500 text-xs mb-1 uppercase tracking-wider font-semibold">Consulta SQL</p>
                                        <textarea
                                            data-key="sql-query-{{ $n }}"
                                            rows="3"
                                            placeholder="Escribe aquí tu consulta SQL..."
                                            class="ls-textarea w-full rounded-lg px-3 py-2 text-xs text-green-300 placeholder-slate-600 resize-y focus:outline-none focus:ring-1 focus:ring-purple-500 font-mono"
                                            style="background:#0d1117; border:1px solid #2d3748;"
                                        ></textarea>
                                    </div>
                                    <div>
                                        <p class="text-slate-500 text-xs mb-1 uppercase tracking-wider font-semibold">Resultado obtenido</p>
                                        <textarea
                                            data-key="sql-result-{{ $n }}"
                                            rows="3"
                                            placeholder="Escribe aquí el resultado que devolvió phpMyAdmin..."
                                            class="ls-textarea w-full rounded-lg px-3 py-2 text-xs text-slate-300 placeholder-slate-600 resize-y focus:outline-none focus:ring-1 focus:ring-purple-500"
                                            style="background:#0d1117; border:1px solid #2d3748;"
                                        ></textarea>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>
        </div>

        {{-- ===== TAB: ENTREGA ===== --}}
        <div id="tab-entrega" class="tab-content">
            <div class="grid md:grid-cols-2 gap-5">

                <div class="card p-6">
                    <h3 class="font-bold text-white mb-5 text-sm">📦 Archivos a Entregar</h3>
                    <div class="space-y-3">
                        @foreach ([
                            ['1', 'Código fuente',       'Proyecto Laravel completo (sin la carpeta vendor)',     '#4f46e5'],
                            ['2', 'Reporte de pruebas',  'Resultados documentados de las 10 pruebas manuales',    '#059669'],
                            ['3', 'Screenshots',         'Evidencia fotográfica del funcionamiento del CRUD',     '#d97706'],
                        ] as [$n, $titulo, $desc, $color])
                            <div class="rounded-xl p-4" style="background:#1a1f2e; border:1px solid #1e2536;">
                                <div class="flex items-center gap-3 mb-1">
                                    <span class="w-6 h-6 rounded-full flex items-center justify-center text-white text-xs font-bold shrink-0" style="background:{{ $color }};">{{ $n }}</span>
                                    <span class="font-semibold text-white text-sm">{{ $titulo }}</span>
                                </div>
                                <p class="text-slate-500 text-xs ml-9">{{ $desc }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="card p-6">
                    <h3 class="font-bold text-white mb-5 text-sm">⏱️ Tiempo por fase</h3>
                    <div class="space-y-3">
                        @foreach ([
                            ['Preparación (importar BD, crear proyecto, .env, Tailwind)', '15 min', '#4f46e5'],
                            ['Desarrollo CRUD (controlador, modelo, vistas, validaciones)', '90 min', '#059669'],
                            ['Pruebas BD (10 pruebas + reporte)',                          '20 min', '#d97706'],
                        ] as [$tarea, $tiempo, $color])
                            <div class="flex items-start justify-between py-2.5" style="border-bottom:1px solid #1e2536;">
                                <div class="flex items-start gap-2">
                                    <span class="w-2 h-2 rounded-full shrink-0 mt-1.5" style="background:{{ $color }};"></span>
                                    <span class="text-sm text-slate-400 leading-snug">{{ $tarea }}</span>
                                </div>
                                <span class="text-xs font-mono shrink-0 ml-4" style="color:{{ $color }};">{{ $tiempo }}</span>
                            </div>
                        @endforeach
                        <div class="flex items-center justify-between pt-2">
                            <span class="font-bold text-white text-sm">TOTAL</span>
                            <span class="text-sm font-bold text-indigo-300 font-mono">2 horas</span>
                        </div>
                    </div>
                </div>


            </div>
        </div>

        <div class="mt-10 text-center text-slate-700 text-xs">
            Prueba Técnica · CRUD Clientes · Laravel 12 + Tailwind CSS · Nivel Pasante
        </div>
    </div>

    <script>
        const LS = {
            get: (k, fallback = '') => { try { return localStorage.getItem(k) ?? fallback; } catch { return fallback; } },
            set: (k, v)            => { try { localStorage.setItem(k, v); } catch {} },
        };

        // ── Tabs ──────────────────────────────────────────────────────────────
        function showTab(id) {
            document.querySelectorAll('.tab-content').forEach(el => el.classList.remove('active'));
            document.querySelectorAll('.tab-btn').forEach(el => el.classList.remove('active'));
            document.getElementById(id).classList.add('active');
            document.getElementById('btn-' + id).classList.add('active');
            LS.set('active-tab', id);
        }

        // ── Textareas ─────────────────────────────────────────────────────────
        function initTextareas() {
            document.querySelectorAll('textarea.ls-textarea').forEach(ta => {
                const key = ta.dataset.key;
                if (!key) return;
                ta.value = LS.get(key);
                ta.addEventListener('input', () => LS.set(key, ta.value));
            });
        }

        // ── Checkboxes ────────────────────────────────────────────────────────
        function initCheckboxes() {
            document.querySelectorAll('input.ls-checkbox').forEach(cb => {
                const key = cb.dataset.key;
                if (!key) return;
                cb.checked = LS.get(key) === '1';
                cb.addEventListener('change', () => LS.set(key, cb.checked ? '1' : '0'));
            });
        }

        // ── Scroll ────────────────────────────────────────────────────────────
        function initScroll() {
            const saved = parseInt(LS.get('scroll-y', '0'), 10);
            if (saved > 0) window.scrollTo({ top: saved, behavior: 'instant' });
            window.addEventListener('scroll', () => LS.set('scroll-y', window.scrollY), { passive: true });
        }

        // ── Init ──────────────────────────────────────────────────────────────
        document.addEventListener('DOMContentLoaded', () => {
            const savedTab = LS.get('active-tab', 'tab-bd');
            const tabEl = document.getElementById(savedTab);
            if (tabEl) showTab(savedTab);

            initTextareas();
            initCheckboxes();
            initScroll();
        });
    </script>
</body>
</html>
