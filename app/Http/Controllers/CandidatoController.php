<?php

namespace App\Http\Controllers;

use App\Models\Asignacion;
use App\Models\Entrega;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CandidatoController extends Controller
{
    public function show(string $token)
    {
        $asignacion = Asignacion::with(['prueba', 'entregas'])
            ->where('token', $token)
            ->firstOrFail();

        if ($asignacion->estado === 'completada') {
            return view('candidato.completada', compact('asignacion'));
        }

        if ($asignacion->estado === 'pendiente') {
            $asignacion->update([
                'estado'      => 'en_progreso',
                'iniciada_en' => now(),
            ]);
        }

        return view('candidato.prueba', compact('asignacion'));
    }

    public function subirEntrega(Request $request, string $token)
    {
        $asignacion = Asignacion::with('entregas')
            ->where('token', $token)
            ->whereIn('estado', ['pendiente', 'en_progreso'])
            ->firstOrFail();

        $request->validate([
            'archivo'    => 'required|file|max:20480|mimes:zip,pdf,doc,docx,rar,7z,tar,gz,png,jpg,jpeg',
            'comentario' => 'nullable|string|max:500',
        ], [
            'archivo.max'   => 'El archivo no puede superar 20 MB.',
            'archivo.mimes' => 'Formatos permitidos: ZIP, PDF, DOC, DOCX, RAR, imágenes.',
        ]);

        $file = $request->file('archivo');
        $path = $file->store("entregas/{$asignacion->id}", 'public');

        $entrega = Entrega::create([
            'asignacion_id'  => $asignacion->id,
            'archivo_path'   => $path,
            'archivo_nombre' => $file->getClientOriginalName(),
            'mime_type'      => $file->getMimeType(),
            'tamano'         => $file->getSize(),
            'comentario'     => $request->comentario,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'ok'      => true,
                'entrega' => [
                    'id'                => $entrega->id,
                    'archivo_nombre'    => $entrega->archivo_nombre,
                    'tamano_formateado' => $entrega->tamano_formateado,
                    'comentario'        => $entrega->comentario,
                    'created_at'        => $entrega->created_at->format('d/m/Y H:i'),
                    'delete_url'        => route('candidato.entrega.destroy', [$token, $entrega]),
                ],
            ]);
        }

        return back()->with('entrega_ok', 'Archivo subido correctamente.');
    }

    public function guardarRespuestas(Request $request, string $token)
    {
        $asignacion = Asignacion::where('token', $token)->firstOrFail();

        $request->validate(['respuestas' => 'nullable|array']);

        $actuales   = $asignacion->respuestas ?? [];
        $nuevas     = $request->input('respuestas', []);
        $fusionadas = array_replace($actuales, array_filter($nuevas, fn($v) => $v !== null));

        $asignacion->update(['respuestas' => $fusionadas]);

        return response()->json(['ok' => true]);
    }

    public function completar(string $token)
    {
        $asignacion = Asignacion::where('token', $token)
            ->whereIn('estado', ['pendiente', 'en_progreso'])
            ->firstOrFail();

        $asignacion->update([
            'estado'        => 'completada',
            'completada_en' => now(),
        ]);

        return view('candidato.completada', compact('asignacion'));
    }

    public function eliminarEntrega(string $token, Entrega $entrega)
    {
        $asignacion = Asignacion::where('token', $token)
            ->whereIn('estado', ['pendiente', 'en_progreso'])
            ->firstOrFail();

        abort_unless($entrega->asignacion_id === $asignacion->id, 403);

        Storage::disk('public')->delete($entrega->archivo_path);
        $entrega->delete();

        return back()->with('entrega_ok', 'Archivo eliminado correctamente.');
    }

    // Descarga segura de un recurso adjunto a la prueba (por índice)
    public function descargarRecurso(string $token, int $index)
    {
        $asignacion = Asignacion::with('prueba')
            ->where('token', $token)
            ->firstOrFail();

        $recursos = $asignacion->prueba->recursos ?? [];

        abort_unless(isset($recursos[$index]), 404);

        $recurso = $recursos[$index];
        $path    = $recurso['path'];

        abort_unless(Storage::disk('public')->exists($path), 404);

        return response()->download(Storage::disk('public')->path($path), $recurso['nombre']);
    }
}
