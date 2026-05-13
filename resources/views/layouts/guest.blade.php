<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-gray-950">
        <div class="min-h-screen flex">

            {{-- Panel izquierdo decorativo --}}
            <div class="hidden lg:flex lg:w-1/2 relative overflow-hidden bg-gradient-to-br from-gray-900 via-indigo-950 to-gray-950 items-center justify-center p-12">
                {{-- Círculos decorativos --}}
                <div class="absolute top-0 left-0 w-96 h-96 bg-indigo-600/10 rounded-full blur-3xl -translate-x-1/2 -translate-y-1/2"></div>
                <div class="absolute bottom-0 right-0 w-80 h-80 bg-purple-600/10 rounded-full blur-3xl translate-x-1/3 translate-y-1/3"></div>
                <div class="absolute top-1/2 left-1/2 w-64 h-64 bg-indigo-500/5 rounded-full blur-2xl -translate-x-1/2 -translate-y-1/2"></div>

                <div class="relative z-10 max-w-md text-center">
                    <div class="inline-flex items-center justify-center w-20 h-20 bg-indigo-600/20 border border-indigo-500/30 rounded-2xl mb-8">
                        <svg class="w-10 h-10 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                        </svg>
                    </div>
                    <h1 class="text-4xl font-bold text-white mb-4 tracking-tight">EdTech</h1>
                    <p class="text-gray-400 text-lg leading-relaxed mb-10">
                        Plataforma de evaluación técnica para candidatos y equipos de desarrollo.
                    </p>

                    {{-- <div class="grid grid-cols-3 gap-4 text-center">
                        <div class="bg-gray-800/50 border border-gray-700/50 rounded-xl p-4">
                            <p class="text-2xl font-bold text-indigo-400">📋</p>
                            <p class="text-xs text-gray-400 mt-1">Pruebas técnicas</p>
                        </div>
                        <div class="bg-gray-800/50 border border-gray-700/50 rounded-xl p-4">
                            <p class="text-2xl font-bold text-purple-400">👥</p>
                            <p class="text-xs text-gray-400 mt-1">Gestión de roles</p>
                        </div>
                        <div class="bg-gray-800/50 border border-gray-700/50 rounded-xl p-4">
                            <p class="text-2xl font-bold text-cyan-400">📊</p>
                            <p class="text-xs text-gray-400 mt-1">Reportes</p>
                        </div>
                    </div> --}}
                </div>
            </div>

            {{-- Panel derecho: formulario --}}
            <div class="w-full lg:w-1/2 flex items-center justify-center p-8">
                <div class="w-full max-w-md">
                    {{-- Logo mobile --}}
                    <div class="lg:hidden text-center mb-10">
                        <span class="text-3xl font-bold text-white">EdTech</span>
                        <p class="text-gray-500 text-sm mt-1">Plataforma de evaluación técnica</p>
                    </div>

                    {{ $slot }}
                </div>
            </div>

        </div>
    </body>
</html>
