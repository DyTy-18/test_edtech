<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('asignaciones.show', $asignacion) }}" class="text-gray-400 hover:text-gray-600">← Volver</a>
            <h2 class="font-semibold text-xl text-gray-800">Editar asignación</h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('asignaciones.update', $asignacion) }}">
                @csrf @method('PUT')

                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 space-y-5">

                    <div>
                        <x-input-label for="estado" value="Estado *" />
                        <select id="estado" name="estado"
                            class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                            @foreach(['pendiente','en_progreso','completada','vencida'] as $e)
                                <option value="{{ $e }}" {{ old('estado', $asignacion->estado) === $e ? 'selected' : '' }}>
                                    {{ ucfirst(str_replace('_',' ',$e)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <x-input-label for="fecha_limite" value="Fecha límite" />
                        <x-text-input id="fecha_limite" name="fecha_limite" type="datetime-local"
                            class="mt-1 block w-full"
                            value="{{ old('fecha_limite', $asignacion->fecha_limite?->format('Y-m-d\TH:i')) }}" />
                    </div>

                    <div>
                        <x-input-label for="notas" value="Notas internas" />
                        <textarea id="notas" name="notas" rows="4"
                            class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm">{{ old('notas', $asignacion->notas) }}</textarea>
                    </div>

                </div>

                <div class="mt-6 flex justify-end gap-3">
                    <a href="{{ route('asignaciones.show', $asignacion) }}"
                       class="px-5 py-2.5 rounded-lg border border-gray-300 text-sm text-gray-600 hover:bg-gray-50 transition">
                        Cancelar
                    </a>
                    <x-primary-button>Guardar cambios</x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
