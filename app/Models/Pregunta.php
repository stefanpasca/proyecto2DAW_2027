<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pregunta extends Model
{
    protected $table = 'preguntas';
    public $timestamps = false;

    protected $fillable = ['actividad_id', 'enunciado', 'orden', 'tiempo_limite_s', 'config'];

    protected function casts(): array
    {
        return ['config' => 'array'];
    }

    public function actividad(): BelongsTo
    {
        return $this->belongsTo(Actividad::class, 'actividad_id');
    }

    public function opciones(): HasMany
    {
        return $this->hasMany(Opcion::class, 'pregunta_id')->orderBy('orden');
    }

    public function respuestas(): HasMany
    {
        return $this->hasMany(Respuesta::class, 'pregunta_id');
    }
}
