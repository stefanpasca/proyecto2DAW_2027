<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Puntos ganados por un alumno en una clase. Solo suman: de aqui sale el ranking. */
class Puntuacion extends Model
{
    protected $table = 'puntuaciones';
    public $timestamps = false;

    protected $fillable = ['alumno_id', 'clase_id', 'origen', 'intento_id', 'motivo', 'puntos', 'fecha'];

    protected function casts(): array
    {
        return ['fecha' => 'datetime', 'puntos' => 'integer'];
    }

    public function alumno(): BelongsTo
    {
        return $this->belongsTo(User::class, 'alumno_id');
    }

    public function clase(): BelongsTo
    {
        return $this->belongsTo(Clase::class, 'clase_id');
    }

    public function intento(): BelongsTo
    {
        return $this->belongsTo(Intento::class, 'intento_id');
    }
}
