<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Asignacion extends Model
{
    protected $table = 'asignaciones';

    protected $fillable = [
        'prueba_id', 'asignado_por', 'candidato_nombre', 'candidato_email',
        'token', 'estado', 'fecha_limite', 'iniciada_en', 'completada_en', 'notas', 'respuestas',
    ];

    protected $casts = [
        'fecha_limite'  => 'datetime',
        'iniciada_en'   => 'datetime',
        'completada_en' => 'datetime',
        'respuestas'    => 'array',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $model) {
            $model->token = Str::random(48);
        });
    }

    public function prueba(): BelongsTo
    {
        return $this->belongsTo(Prueba::class);
    }

    public function asignador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'asignado_por');
    }

    public function entregas(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Entrega::class);
    }

    public function getEstadoColorAttribute(): string
    {
        return match($this->estado) {
            'pendiente'   => 'bg-yellow-100 text-yellow-700',
            'en_progreso' => 'bg-blue-100 text-blue-700',
            'completada'  => 'bg-green-100 text-green-700',
            'vencida'     => 'bg-red-100 text-red-600',
            default       => 'bg-gray-100 text-gray-600',
        };
    }
}
