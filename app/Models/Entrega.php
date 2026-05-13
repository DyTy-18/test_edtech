<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Entrega extends Model
{
    protected $fillable = [
        'asignacion_id',
        'archivo_path',
        'archivo_nombre',
        'mime_type',
        'tamano',
        'comentario',
    ];

    public function asignacion(): BelongsTo
    {
        return $this->belongsTo(Asignacion::class);
    }

    public function getTamanoFormateadoAttribute(): string
    {
        $bytes = $this->tamano ?? 0;
        if ($bytes < 1024) return $bytes.' B';
        if ($bytes < 1048576) return round($bytes / 1024, 1).' KB';
        return round($bytes / 1048576, 1).' MB';
    }

    public function url(): string
    {
        return Storage::url($this->archivo_path);
    }
}
