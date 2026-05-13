<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prueba entregada — {{ $asignacion->prueba->titulo }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
        body { font-family:'Inter',sans-serif; background-color:#0f1117; color:#e2e8f0; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center px-6 py-12">

    <div class="w-full max-w-lg">

        {{-- Ícono + título --}}
        <div class="text-center mb-8">
            <div class="text-7xl mb-5">✅</div>
            <h1 class="text-3xl font-extrabold text-white mb-3">¡Prueba entregada!</h1>
            <p class="text-slate-400">
                Gracias <strong class="text-white">{{ $asignacion->candidato_nombre }}</strong>,
                tu entrega fue registrada exitosamente.
            </p>
            <p class="text-slate-600 text-sm mt-2">
                {{ $asignacion->completada_en?->format('d/m/Y \a \l\a\s H:i') }}
            </p>
        </div>

        {{-- Archivos entregados --}}
        @if($asignacion->entregas->count() || !empty($asignacion->respuestas['docs_link'] ?? null))
        <div class="rounded-2xl mb-5" style="background:#161b27;border:1px solid #1e2536;">
            <div class="px-5 py-3 border-b" style="border-color:#1e2536;">
                <p class="text-slate-400 text-xs font-semibold uppercase tracking-wider">Lo que entregaste</p>
            </div>
            <div class="divide-y" style="border-color:#1e2536;">
                @foreach($asignacion->entregas as $entrega)
                @php
                    $label = match($entrega->comentario) {
                        'codigo-fuente' => ['icono'=>'📦','label'=>'Código fuente'],
                        'documentacion' => ['icono'=>'📄','label'=>'Documentación'],
                        default         => ['icono'=>'📎','label'=>'Archivo'],
                    };
                @endphp
                <div class="px-5 py-3 flex items-center gap-3">
                    <span class="text-lg shrink-0">{{ $label['icono'] }}</span>
                    <div class="flex-1 min-w-0">
                        <p class="text-slate-400 text-xs uppercase font-semibold mb-0.5">{{ $label['label'] }}</p>
                        <p class="text-white text-sm truncate">{{ $entrega->archivo_nombre }}</p>
                    </div>
                    <span class="text-green-500 text-xs font-semibold shrink-0">✓</span>
                </div>
                @endforeach

                @if(!empty($asignacion->respuestas['docs_link'] ?? null))
                <div class="px-5 py-3 flex items-center gap-3">
                    <span class="text-lg shrink-0">🔗</span>
                    <div class="flex-1 min-w-0">
                        <p class="text-slate-400 text-xs uppercase font-semibold mb-0.5">Documentación (Google Docs)</p>
                        <p class="text-white text-sm truncate">{{ $asignacion->respuestas['docs_link'] }}</p>
                    </div>
                    <span class="text-green-500 text-xs font-semibold shrink-0">✓</span>
                </div>
                @endif
            </div>
        </div>
        @endif

        {{-- Mensaje siguiente paso --}}
        <div class="rounded-2xl px-5 py-4 text-sm text-slate-400 text-center" style="background:#0a1f13;border:1px solid #166534;">
            El equipo revisará tu trabajo y se comunicará contigo por email a
            <strong class="text-white">{{ $asignacion->candidato_email }}</strong>.
        </div>

        <p class="text-center text-slate-700 text-xs mt-8">
            Ya puedes cerrar esta ventana.
        </p>
    </div>

    {{-- Bloquear botón atrás --}}
    <script>
        history.pushState(null, '', location.href);
        window.addEventListener('popstate', () => history.pushState(null, '', location.href));
    </script>
</body>
</html>
