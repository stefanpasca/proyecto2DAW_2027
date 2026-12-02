<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Cuestionario o minijuego de una clase. El tipo decide la pantalla. */
class Actividad extends Model
{
    public const TIPOS = ['opcion_multiple', 'verdadero_falso', 'ordenar', 'emparejar', 'completar_huecos'];

    protected $table = 'actividades';
    public $timestamps = false;

    protected $fillable = ['clase_id', 'tipo', 'titulo', 'descripcion', 'publicada', 'fecha_limite'];

    protected function casts(): array
    {
        return [
            'publicada' => 'boolean',
            'fecha_limite' => 'date',
            'fecha_creacion' => 'datetime',
        ];
    }

    public function clase(): BelongsTo
    {
        return $this->belongsTo(Clase::class, 'clase_id');
    }

    public function preguntas(): HasMany
    {
        return $this->hasMany(Pregunta::class, 'actividad_id')->orderBy('orden');
    }

    public function intentos(): HasMany
    {
        return $this->hasMany(Intento::class, 'actividad_id');
    }

    public function scopePublicadas(Builder $query): Builder
    {
        return $query->where('publicada', true);
    }
}
