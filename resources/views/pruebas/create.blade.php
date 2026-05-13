<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('pruebas.index') }}" class="text-gray-400 hover:text-gray-600">← Volver</a>
            <h2 class="font-semibold text-xl text-gray-800">Nueva Prueba Técnica</h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('pruebas.store') }}" id="form-prueba">
                @csrf

                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 space-y-6">

                    {{-- Título --}}
                    <div>
                        <x-input-label for="titulo" value="Título de la prueba *" />
                        <x-text-input id="titulo" name="titulo" type="text" class="mt-1 block w-full"
                            value="{{ old('titulo') }}" placeholder="Ej: CRUD de Clientes con Laravel 12" required />
                        <x-input-error :messages="$errors->get('titulo')" class="mt-1" />
                    </div>

                    {{-- Descripción --}}
                    <div>
                        <x-input-label for="descripcion" value="Descripción" />
                        <textarea id="descripcion" name="descripcion" rows="3"
                            class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm"
                            placeholder="Describe brevemente el objetivo de la prueba...">{{ old('descripcion') }}</textarea>
                        <x-input-error :messages="$errors->get('descripcion')" class="mt-1" />
                    </div>

                    {{-- Nivel / Duración / Estado --}}
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <x-input-label for="nivel" value="Nivel *" />
                            <select id="nivel" name="nivel"
                                class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                                @foreach(['pasante','junior','semi-senior','senior'] as $n)
                                    <option value="{{ $n }}" {{ old('nivel') === $n ? 'selected' : '' }}>
                                        {{ ucfirst($n) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <x-input-label for="duracion_minutos" value="Duración (minutos) *" />
                            <x-text-input id="duracion_minutos" name="duracion_minutos" type="number"
                                class="mt-1 block w-full" value="{{ old('duracion_minutos', 120) }}"
                                min="10" max="480" required />
                        </div>
                        <div>
                            <x-input-label for="estado" value="Estado *" />
                            <select id="estado" name="estado"
                                class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                                <option value="borrador" {{ old('estado','borrador') === 'borrador' ? 'selected' : '' }}>Borrador</option>
                                <option value="publicada" {{ old('estado') === 'publicada' ? 'selected' : '' }}>Publicada</option>
                            </select>
                        </div>
                    </div>

                    {{-- Tags --}}
                    <div>
                        <x-input-label for="tags" value="Tags (separados por coma)" />
                        <x-text-input id="tags" name="tags" type="text" class="mt-1 block w-full"
                            value="{{ old('tags') }}" placeholder="Laravel, Tailwind, MySQL, PHP" />
                        <p class="text-xs text-gray-400 mt-1">Ej: Laravel, MySQL, Tailwind CSS</p>
                    </div>

                </div>

                {{-- Secciones dinámicas --}}
                <div class="mt-6 bg-white rounded-xl shadow-sm border border-gray-100 p-8">
                    <div class="flex items-center justify-between mb-5">
                        <div>
                            <h3 class="font-bold text-gray-800">Secciones de la prueba</h3>
                            <p class="text-sm text-gray-400 mt-0.5">Agrega instrucciones, tareas y consultas SQL que el candidato debe realizar.</p>
                        </div>
                        <button type="button" onclick="agregarSeccion()"
                            class="bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-sm font-semibold px-4 py-2 rounded-lg transition">
                            + Sección
                        </button>
                    </div>

                    <div id="secciones-container" class="space-y-4">
                        {{-- Se agregan dinámicamente --}}
                    </div>

                    <p id="secciones-vacio" class="text-sm text-gray-400 text-center py-6">
                        Sin secciones aún. Pulsa "+ Sección" para agregar instrucciones.
                    </p>
                </div>

                <div class="mt-6 flex justify-end gap-3">
                    <a href="{{ route('pruebas.index') }}"
                       class="px-5 py-2.5 rounded-lg border border-gray-300 text-sm text-gray-600 hover:bg-gray-50 transition">
                        Cancelar
                    </a>
                    <x-primary-button>Guardar Prueba</x-primary-button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let seccionIdx = 0;

        function agregarSeccion(titulo = '', contenido = '') {
            const idx = seccionIdx++;
            document.getElementById('secciones-vacio').style.display = 'none';

            const html = `
                <div class="border border-gray-200 rounded-xl p-5 space-y-3" id="sec-${idx}">
                    <div class="flex items-center justify-between">
                        <input type="text" name="secciones[${idx}][titulo]" value="${escHtml(titulo)}"
                            placeholder="Título de la sección (ej: Base de Datos, CRUD, Entrega...)"
                            class="flex-1 border-gray-300 rounded-lg text-sm shadow-sm focus:ring-indigo-500 focus:border-indigo-500 font-semibold" />
                        <button type="button" onclick="document.getElementById('sec-${idx}').remove(); checkVacio()"
                            class="ml-3 text-red-400 hover:text-red-600 text-sm font-medium">Eliminar</button>
                    </div>
                    <textarea name="secciones[${idx}][contenido]" rows="5"
                        placeholder="Escribe aquí las instrucciones, tareas, consultas SQL, etc..."
                        class="block w-full border-gray-300 rounded-lg text-sm shadow-sm focus:ring-indigo-500 focus:border-indigo-500 font-mono">${escHtml(contenido)}</textarea>
                </div>`;

            document.getElementById('secciones-container').insertAdjacentHTML('beforeend', html);
        }

        function checkVacio() {
            const tiene = document.getElementById('secciones-container').children.length > 0;
            document.getElementById('secciones-vacio').style.display = tiene ? 'none' : 'block';
        }

        function escHtml(str) {
            return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
        }
    </script>
</x-app-layout>
