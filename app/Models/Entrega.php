<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Entrega extends Model
{
    public const PENDIENTE = 'pendiente';
    public const ENTREGADA = 'entregada';
    public const REVISADA = 'revisada';

    protected $table = 'entregas';
    public $timestamps = false;

    protected $fillable = ['tarea_id', 'alumno_id', 'estado', 'fecha_entrega', 'contenido', 'nota', 'bonus_aplicado'];

    protected function casts(): array
    {
        return [
            'fecha_entrega' => 'datetime',
            'nota' => 'decimal:2',
            'bonus_aplicado' => 'decimal:2',
        ];
    }

    public function tarea(): BelongsTo
    {
        return $this->belongsTo(Tarea::class, 'tarea_id');
    }

    public function alumno(): BelongsTo
    {
        return $this->belongsTo(User::class, 'alumno_id');
    }

    /** Nota final = nota + bonus, con tope de 10. NULL si aun no esta corregida. */
    public function getNotaFinal(): ?float
    {
        if ($this->nota === null) {
            return null;
        }

        return min(10.0, (float) $this->nota + (float) $this->bonus_aplicado);
    }
}
