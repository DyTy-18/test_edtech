<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Prueba extends Model
{
    protected $fillable = [
        'titulo', 'descripcion', 'nivel', 'duracion_minutos',
        'tags', 'contenido', 'recursos', 'estado', 'creado_por',
    ];

    protected $casts = [
        'tags'      => 'array',
        'contenido' => 'array',
        'recursos'  => 'array',
    ];

    public function creador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creado_por');
    }

    public function asignaciones(): HasMany
    {
        return $this->hasMany(Asignacion::class);
    }

    public function getNivelColorAttribute(): string
    {
        return match($this->nivel) {
            'pasante'     => 'bg-indigo-100 text-indigo-700',
            'junior'      => 'bg-green-100 text-green-700',
            'semi-senior' => 'bg-yellow-100 text-yellow-700',
            'senior'      => 'bg-red-100 text-red-700',
            default       => 'bg-gray-100 text-gray-700',
        };
    }

    public function getEstadoColorAttribute(): string
    {
        return match($this->estado) {
            'borrador'  => 'bg-gray-100 text-gray-600',
            'publicada' => 'bg-green-100 text-green-700',
            'archivada' => 'bg-red-100 text-red-500',
            default     => 'bg-gray-100 text-gray-600',
        };
    }
}
