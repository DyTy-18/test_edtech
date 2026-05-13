<?php

namespace App\Http\Controllers;

use App\Models\Asignacion;
use App\Models\Entrega;
use App\Models\Prueba;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AsignacionController extends Controller
{
    public function index()
    {
        $asignaciones = Asignacion::with(['prueba', 'asignador'])
            ->withCount('entregas')
            ->latest()
            ->paginate(15);

        return view('asignaciones.index', compact('asignaciones'));
    }

    public function create()
    {
        $pruebas = Prueba::where('estado', 'publicada')->orderBy('titulo')->get();
        $estudiantes = User::role('estudiante')->orderBy('name')->get();
        return view('asignaciones.create', compact('pruebas', 'estudiantes'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'prueba_id'        => 'required|exists:pruebas,id',
            'candidato_nombre' => 'required|string|max:150',
            'candidato_email'  => 'required|email|max:255',
            'fecha_limite'     => 'nullable|date|after:now',
            'notas'            => 'nullable|string|max:1000',
        ]);

        $asignacion = Asignacion::create([
            ...$data,
            'asignado_por' => auth()->id(),
        ]);

        return redirect()->route('asignaciones.show', $asignacion)
            ->with('success', 'Prueba asignada. Comparte el link con el candidato.');
    }

    public function show(Asignacion $asignacion)
    {
        $asignacion->load(['prueba', 'asignador', 'entregas']);
        return view('asignaciones.show', compact('asignacion'));
    }

    public function edit(Asignacion $asignacion)
    {
        return view('asignaciones.edit', compact('asignacion'));
    }

    public function update(Request $request, Asignacion $asignacion)
    {
        $data = $request->validate([
            'estado'       => 'required|in:pendiente,en_progreso,completada,vencida',
            'notas'        => 'nullable|string|max:1000',
            'fecha_limite' => 'nullable|date',
        ]);

        $asignacion->update($data);

        return redirect()->route('asignaciones.show', $asignacion)->with('success', 'Asignación actualizada.');
    }

    public function destroy(Asignacion $asignacion)
    {
        $asignacion->delete();
        return redirect()->route('asignaciones.index')->with('success', 'Asignación eliminada.');
    }

    public function reactivar(Asignacion $asignacion)
    {
        $asignacion->update([
            'estado'        => 'en_progreso',
            'completada_en' => null,
        ]);

        return back()->with('success', 'Asignación reactivada. El candidato puede volver a acceder.');
    }

    public function eliminarEntrega(Asignacion $asignacion, Entrega $entrega)
    {
        abort_unless($entrega->asignacion_id === $asignacion->id, 403);

        Storage::disk('public')->delete($entrega->archivo_path);
        $entrega->delete();

        return back()->with('success', 'Archivo eliminado.');
    }
}
