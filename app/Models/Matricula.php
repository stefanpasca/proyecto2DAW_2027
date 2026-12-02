<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

/** Matricula de un alumno en una clase (tabla intermedia N:M). */
class Matricula extends Pivot
{
    protected $table = 'matriculas';
    public $timestamps = false;

    protected $fillable = ['clase_id', 'alumno_id', 'fecha'];

    public function clase(): BelongsTo
    {
        return $this->belongsTo(Clase::class, 'clase_id');
    }

    public function alumno(): BelongsTo
    {
        return $this->belongsTo(User::class, 'alumno_id');
    }
}
