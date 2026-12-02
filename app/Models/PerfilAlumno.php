<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Datos extra del alumno (relacion 1:1 con User). */
class PerfilAlumno extends Model
{
    protected $table = 'perfiles_alumno';
    protected $primaryKey = 'usuario_id';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = ['usuario_id', 'curso', 'preferencias_apoyo'];

    protected function casts(): array
    {
        return ['preferencias_apoyo' => 'array'];
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
}
