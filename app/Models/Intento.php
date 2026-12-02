<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Intento extends Model
{
    protected $table = 'intentos';
    public $timestamps = false;

    protected $fillable = [
        'actividad_id', 'alumno_id', 'numero_intento', 'inicio', 'fin',
        'aciertos', 'puntos_obtenidos', 'cuenta_para_puntos',
    ];

    protected function casts(): array
    {
        return [
            'inicio' => 'datetime',
            'fin' => 'datetime',
            'cuenta_para_puntos' => 'boolean',
        ];
    }

    public function actividad(): BelongsTo
    {
        return $this->belongsTo(Actividad::class, 'actividad_id');
    }

    public function alumno(): BelongsTo
    {
        return $this->belongsTo(User::class, 'alumno_id');
    }

    public function respuestas(): HasMany
    {
        return $this->hasMany(Respuesta::class, 'intento_id');
    }

    public function puntuacion(): HasOne
    {
        return $this->hasOne(Puntuacion::class, 'intento_id');
    }

    public function estaTerminado(): bool
    {
        return $this->fin !== null;
    }
}
