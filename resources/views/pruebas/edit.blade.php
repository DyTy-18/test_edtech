<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('pruebas.show', $prueba) }}" class="text-gray-400 hover:text-gray-600">← Volver</a>
            <h2 class="font-semibold text-xl text-gray-800">Editar: {{ $prueba->titulo }}</h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('pruebas.update', $prueba) }}" id="form-prueba">
                @csrf @method('PUT')

                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 space-y-6">

                    <div>
                        <x-input-label for="titulo" value="Título *" />
                        <x-text-input id="titulo" name="titulo" type="text" class="mt-1 block w-full"
                            value="{{ old('titulo', $prueba->titulo) }}" required />
                        <x-input-error :messages="$errors->get('titulo')" class="mt-1" />
                    </div>

                    <div>
                        <x-input-label for="descripcion" value="Descripción" />
                        <textarea id="descripcion" name="descripcion" rows="3"
                            class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm">{{ old('descripcion', $prueba->descripcion) }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <x-input-label for="nivel" value="Nivel *" />
                            <select id="nivel" name="nivel"
                                class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                                @foreach(['pasante','junior','semi-senior','senior'] as $n)
                                    <option value="{{ $n }}" {{ old('nivel', $prueba->nivel) === $n ? 'selected' : '' }}>
                                        {{ ucfirst($n) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <x-input-label for="duracion_minutos" value="Duración (min) *" />
                            <x-text-input id="duracion_minutos" name="duracion_minutos" type="number"
                                class="mt-1 block w-full" value="{{ old('duracion_minutos', $prueba->duracion_minutos) }}"
                                min="10" max="480" required />
                        </div>
                        <div>
                            <x-input-label for="estado" value="Estado *" />
                            <select id="estado" name="estado"
                                class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                                @foreach(['borrador','publicada','archivada'] as $e)
                                    <option value="{{ $e }}" {{ old('estado', $prueba->estado) === $e ? 'selected' : '' }}>
                                        {{ ucfirst($e) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <x-input-label for="tags" value="Tags (separados por coma)" />
                        <x-text-input id="tags" name="tags" type="text" class="mt-1 block w-full"
                            value="{{ old('tags', implode(', ', $prueba->tags ?? [])) }}" />
                    </div>

                </div>

                {{-- Secciones --}}
                <div class="mt-6 bg-white rounded-xl shadow-sm border border-gray-100 p-8">
                    <div class="flex items-center justify-between mb-5">
                        <div>
                            <h3 class="font-bold text-gray-800">Secciones</h3>
                            <p class="text-sm text-gray-400 mt-0.5">Instrucciones, tareas y consultas para el candidato.</p>
                        </div>
                        <button type="button" onclick="agregarSeccion()"
                            class="bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-sm font-semibold px-4 py-2 rounded-lg transition">
                            + Sección
                        </button>
                    </div>

                    <div id="secciones-container" class="space-y-4">
                        {{-- Secciones existentes --}}
                    </div>

                    <p id="secciones-vacio" class="text-sm text-gray-400 text-center py-6" style="{{ count($prueba->contenido ?? []) ? 'display:none' : '' }}">
                        Sin secciones. Pulsa "+ Sección" para agregar.
                    </p>
                </div>

                <div class="mt-6 flex justify-end gap-3">
                    <a href="{{ route('pruebas.show', $prueba) }}"
                       class="px-5 py-2.5 rounded-lg border border-gray-300 text-sm text-gray-600 hover:bg-gray-50 transition">
                        Cancelar
                    </a>
                    <x-primary-button>Guardar cambios</x-primary-button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let seccionIdx = 0;

        const existentes = @json($prueba->contenido ?? []);
        existentes.forEach(sec => agregarSeccion(sec.titulo ?? '', sec.contenido ?? ''));

        function agregarSeccion(titulo = '', contenido = '') {
            const idx = seccionIdx++;
            document.getElementById('secciones-vacio').style.display = 'none';

            const html = `
                <div class="border border-gray-200 rounded-xl p-5 space-y-3" id="sec-${idx}">
                    <div class="flex items-center justify-between">
                        <input type="text" name="secciones[${idx}][titulo]" value="${escHtml(titulo)}"
                            placeholder="Título de la sección"
                            class="flex-1 border-gray-300 rounded-lg text-sm shadow-sm focus:ring-indigo-500 focus:border-indigo-500 font-semibold" />
                        <button type="button" onclick="document.getElementById('sec-${idx}').remove(); checkVacio()"
                            class="ml-3 text-red-400 hover:text-red-600 text-sm font-medium">Eliminar</button>
                    </div>
                    <textarea name="secciones[${idx}][contenido]" rows="6"
                        placeholder="Instrucciones, tareas, SQL..."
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
