<?php

namespace App\Http\Controllers;

use App\Models\Asignacion;
use App\Models\Prueba;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PruebaController extends Controller
{
    public function index()
    {
        $pruebas = Prueba::with('creador')
            ->withCount('asignaciones')
            ->latest()
            ->paginate(12);

        return view('pruebas.index', compact('pruebas'));
    }

    public function create()
    {
        return view('pruebas.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'titulo'            => 'required|string|max:200',
            'descripcion'       => 'nullable|string',
            'nivel'             => 'required|in:pasante,junior,semi-senior,senior',
            'duracion_minutos'  => 'required|integer|min:10|max:480',
            'tags'              => 'nullable|string',
            'estado'            => 'required|in:borrador,publicada,archivada',
            'secciones'         => 'nullable|array',
            'archivos_nuevos.*' => 'nullable|file|max:20480',
        ]);

        $tags = array_filter(array_map('trim', explode(',', $data['tags'] ?? '')));

        $prueba = Prueba::create([
            'titulo'           => $data['titulo'],
            'descripcion'      => $data['descripcion'],
            'nivel'            => $data['nivel'],
            'duracion_minutos' => $data['duracion_minutos'],
            'tags'             => $tags ?: null,
            'contenido'        => $data['secciones'] ?? null,
            'estado'           => $data['estado'],
            'creado_por'       => auth()->id(),
        ]);

        $this->procesarArchivos($request, $prueba);

        return redirect()->route('pruebas.index')->with('success', 'Prueba creada correctamente.');
    }

    public function show(Prueba $prueba)
    {
        $prueba->load(['asignaciones' => fn($q) => $q->latest()->limit(10)]);
        return view('pruebas.show', compact('prueba'));
    }

    public function edit(Prueba $prueba)
    {
        return view('pruebas.edit', compact('prueba'));
    }

    public function update(Request $request, Prueba $prueba)
    {
        $data = $request->validate([
            'titulo'            => 'required|string|max:200',
            'descripcion'       => 'nullable|string',
            'nivel'             => 'required|in:pasante,junior,semi-senior,senior',
            'duracion_minutos'  => 'required|integer|min:10|max:480',
            'tags'              => 'nullable|string',
            'estado'            => 'required|in:borrador,publicada,archivada',
            'secciones'         => 'nullable|array',
            'archivos_nuevos.*' => 'nullable|file|max:20480',
            'eliminar_recurso'  => 'nullable|array',
        ]);

        $tags = array_filter(array_map('trim', explode(',', $data['tags'] ?? '')));

        // Eliminar recursos marcados
        $recursos = $prueba->recursos ?? [];
        foreach ($data['eliminar_recurso'] ?? [] as $idx) {
            if (isset($recursos[$idx])) {
                Storage::disk('public')->delete($recursos[$idx]['path']);
                unset($recursos[$idx]);
            }
        }
        $recursos = array_values($recursos);

        $prueba->update([
            'titulo'           => $data['titulo'],
            'descripcion'      => $data['descripcion'],
            'nivel'            => $data['nivel'],
            'duracion_minutos' => $data['duracion_minutos'],
            'tags'             => $tags ?: null,
            'contenido'        => $data['secciones'] ?? $prueba->contenido,
            'recursos'         => $recursos ?: null,
            'estado'           => $data['estado'],
        ]);

        $this->procesarArchivos($request, $prueba);

        return redirect()->route('pruebas.show', $prueba)->with('success', 'Prueba actualizada.');
    }

    public function preview(Prueba $prueba)
    {
        $asignacion = new Asignacion([
            'candidato_nombre' => 'Vista Previa',
            'candidato_email'  => 'preview@admin.com',
            'token'            => 'preview',
            'estado'           => 'en_progreso',
            'fecha_limite'     => null,
            'respuestas'       => [],
        ]);
        $asignacion->setRelation('prueba', $prueba);
        $asignacion->setRelation('entregas', collect());

        return view('candidato.prueba', [
            'asignacion' => $asignacion,
            'preview'    => true,
        ]);
    }

    public function destroy(Prueba $prueba)
    {
        // Limpiar archivos del storage al eliminar
        foreach ($prueba->recursos ?? [] as $recurso) {
            Storage::disk('public')->delete($recurso['path']);
        }
        $prueba->delete();
        return redirect()->route('pruebas.index')->with('success', 'Prueba eliminada.');
    }

    private function procesarArchivos(Request $request, Prueba $prueba): void
    {
        if (!$request->hasFile('archivos_nuevos')) return;

        $recursos = $prueba->recursos ?? [];
        foreach ($request->file('archivos_nuevos') as $file) {
            $path = $file->store("pruebas/{$prueba->id}/recursos", 'public');
            $recursos[] = [
                'nombre'      => $file->getClientOriginalName(),
                'path'        => $path,
                'mime'        => $file->getMimeType(),
                'tamano'      => $file->getSize(),
                'descripcion' => '',
            ];
        }
        $prueba->update(['recursos' => $recursos]);
    }
}
