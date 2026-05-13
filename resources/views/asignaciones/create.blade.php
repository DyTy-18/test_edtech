<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('asignaciones.index') }}" class="text-gray-500 hover:text-gray-300 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <span class="text-2xl">➕</span>
            <div>
                <h2 class="font-bold text-xl text-white leading-tight">Nueva Asignación</h2>
                <p class="text-xs text-gray-400 mt-0.5">Asigna una prueba técnica a un candidato</p>
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('asignaciones.store') }}" class="space-y-5">
                @csrf

                <div class="bg-gray-900 border border-gray-800 rounded-xl p-8 space-y-6">

                    {{-- Prueba --}}
                    <div>
                        <label for="prueba_id" class="block text-sm font-medium text-gray-300 mb-1.5">
                            Prueba técnica <span class="text-red-400">*</span>
                        </label>
                        <select id="prueba_id" name="prueba_id" required
                                class="w-full bg-gray-800 border border-gray-700 text-white rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition {{ $errors->has('prueba_id') ? 'border-red-500' : 'border-gray-700' }}">
                            <option value="" class="text-gray-500">— Selecciona una prueba —</option>
                            @foreach($pruebas as $prueba)
                                <option value="{{ $prueba->id }}"
                                    {{ (old('prueba_id', request('prueba_id')) == $prueba->id) ? 'selected' : '' }}>
                                    {{ $prueba->titulo }} · {{ ucfirst($prueba->nivel) }} · {{ $prueba->duracion_minutos }} min
                                </option>
                            @endforeach
                        </select>
                        @error('prueba_id')
                            <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>
                        @enderror
                        @if($pruebas->isEmpty())
                            <p class="text-xs text-amber-400 mt-1.5">
                                No hay pruebas publicadas.
                                <a href="{{ route('pruebas.create') }}" class="underline hover:text-amber-300">Crear una</a>.
                            </p>
                        @endif
                    </div>

                    {{-- Selector de estudiante --}}
                    <div>
                        <label for="estudiante_id" class="block text-sm font-medium text-gray-300 mb-1.5">
                            Seleccionar estudiante del sistema
                            <span class="text-gray-600 font-normal">(opcional — rellena los campos automáticamente)</span>
                        </label>
                        <select id="estudiante_id"
                                class="w-full bg-gray-800 border border-gray-700 text-white rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition">
                            <option value="">— Elige un estudiante registrado —</option>
                            @foreach($estudiantes as $estudiante)
                                <option value="{{ $estudiante->id }}"
                                        data-nombre="{{ $estudiante->name }}"
                                        data-email="{{ $estudiante->email }}">
                                    {{ $estudiante->name }} · {{ $estudiante->email }}
                                </option>
                            @endforeach
                        </select>
                        @if($estudiantes->isEmpty())
                            <p class="text-xs text-gray-500 mt-1.5">No hay usuarios con rol "estudiante" registrados aún.</p>
                        @endif
                    </div>

                    {{-- Separador --}}
                    <div class="relative">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t border-gray-800"></div>
                        </div>
                        <div class="relative flex justify-center text-xs">
                            <span class="bg-gray-900 px-3 text-gray-600">o ingresa manualmente</span>
                        </div>
                    </div>

                    {{-- Nombre --}}
                    <div>
                        <label for="candidato_nombre" class="block text-sm font-medium text-gray-300 mb-1.5">
                            Nombre del candidato <span class="text-red-400">*</span>
                        </label>
                        <input id="candidato_nombre" name="candidato_nombre" type="text"
                               value="{{ old('candidato_nombre') }}" required
                               class="w-full bg-gray-800 border text-white rounded-lg px-4 py-2.5 text-sm placeholder-gray-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition {{ $errors->has('candidato_nombre') ? 'border-red-500' : 'border-gray-700' }}"
                               placeholder="Ej: Juan Pérez">
                        @error('candidato_nombre')
                            <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div>
                        <label for="candidato_email" class="block text-sm font-medium text-gray-300 mb-1.5">
                            Email del candidato <span class="text-red-400">*</span>
                        </label>
                        <input id="candidato_email" name="candidato_email" type="email"
                               value="{{ old('candidato_email') }}" required
                               class="w-full bg-gray-800 border text-white rounded-lg px-4 py-2.5 text-sm placeholder-gray-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition {{ $errors->has('candidato_email') ? 'border-red-500' : 'border-gray-700' }}"
                               placeholder="candidato@email.com">
                        @error('candidato_email')
                            <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Fecha límite --}}
                    <div>
                        <label for="fecha_limite" class="block text-sm font-medium text-gray-300 mb-1.5">
                            Fecha límite
                            <span class="text-gray-600 font-normal">(opcional)</span>
                        </label>
                        <input id="fecha_limite" name="fecha_limite" type="datetime-local"
                               value="{{ old('fecha_limite') }}"
                               class="w-full bg-gray-800 border border-gray-700 text-white rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition [color-scheme:dark]">
                        @error('fecha_limite')
                            <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Notas --}}
                    <div>
                        <label for="notas" class="block text-sm font-medium text-gray-300 mb-1.5">
                            Notas internas
                            <span class="text-gray-600 font-normal">(opcional)</span>
                        </label>
                        <textarea id="notas" name="notas" rows="3"
                                  class="w-full bg-gray-800 border border-gray-700 text-white rounded-lg px-4 py-2.5 text-sm placeholder-gray-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition resize-none"
                                  placeholder="Notas sobre el candidato o el proceso...">{{ old('notas') }}</textarea>
                    </div>

                </div>

                {{-- Botones --}}
                <div class="flex items-center justify-end gap-3">
                    <a href="{{ route('asignaciones.index') }}"
                       class="px-4 py-2.5 text-sm text-gray-400 hover:text-white bg-gray-800 hover:bg-gray-700 border border-gray-700 rounded-lg transition-colors">
                        Cancelar
                    </a>
                    <button type="submit"
                            class="px-5 py-2.5 text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-500 rounded-lg transition-colors">
                        Asignar y generar link
                    </button>
                </div>

            </form>
        </div>
    </div>

    <script>
        document.getElementById('estudiante_id').addEventListener('change', function () {
            const selected = this.options[this.selectedIndex];
            const nombre = selected.dataset.nombre;
            const email  = selected.dataset.email;
            if (nombre && email) {
                document.getElementById('candidato_nombre').value = nombre;
                document.getElementById('candidato_email').value  = email;
            }
        });
    </script>
</x-app-layout>
