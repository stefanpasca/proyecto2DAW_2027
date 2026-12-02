<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Compra de una recompensa. El profesor la aprueba o la rechaza. */
class Canje extends Model
{
    public const PENDIENTE = 'pendiente';
    public const APROBADO = 'aprobado';
    public const RECHAZADO = 'rechazado';

    protected $table = 'canjes';
    public $timestamps = false;

    protected $fillable = ['recompensa_id', 'alumno_id', 'coste_pagado', 'estado', 'fecha', 'resuelto_en', 'nota_profesor'];

    protected function casts(): array
    {
        return ['fecha' => 'datetime', 'resuelto_en' => 'datetime'];
    }

    public function recompensa(): BelongsTo
    {
        return $this->belongsTo(Recompensa::class, 'recompensa_id');
    }

    public function alumno(): BelongsTo
    {
        return $this->belongsTo(User::class, 'alumno_id');
    }
}
