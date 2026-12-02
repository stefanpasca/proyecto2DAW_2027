<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Respuesta extends Model
{
    public const PUNTOS_BASE = 10;
    public const EXTRA_MAX = 5;

    protected $table = 'respuestas';
    public $timestamps = false;

    protected $fillable = ['intento_id', 'pregunta_id', 'respuesta', 'es_correcta', 'puntos', 'servida_en', 'respondida_en'];

    protected function casts(): array
    {
        return [
            'respuesta' => 'array',
            'es_correcta' => 'boolean',
            'servida_en' => 'datetime',
            'respondida_en' => 'datetime',
        ];
    }

    public function intento(): BelongsTo
    {
        return $this->belongsTo(Intento::class, 'intento_id');
    }

    public function pregunta(): BelongsTo
    {
        return $this->belongsTo(Pregunta::class, 'pregunta_id');
    }

    /**
     * 10 puntos si acierta, mas un extra de 0 a 5 cuanto mas rapido conteste.
     * Los tiempos son los que guarda el servidor, no el navegador.
     */
    public function calcularPuntos(): int
    {
        if (! $this->es_correcta) {
            return 0;
        }

        $limite = $this->pregunta?->tiempo_limite_s;
        if (! $limite || ! $this->respondida_en) {
            return self::PUNTOS_BASE;
        }

        $segundos = $this->servida_en->diffInMilliseconds($this->respondida_en) / 1000;
        $proporcion = max(0, 1 - $segundos / $limite);

        return self::PUNTOS_BASE + (int) round(self::EXTRA_MAX * $proporcion);
    }
}
