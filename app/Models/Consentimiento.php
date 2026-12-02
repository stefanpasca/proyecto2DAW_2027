<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Autorizacion para alumnos menores de 14. */
class Consentimiento extends Model
{
    protected $table = 'consentimientos';
    public $timestamps = false;

    protected $fillable = ['alumno_id', 'registrado_por', 'tipo', 'version_texto', 'fecha', 'revocado_en'];

    protected function casts(): array
    {
        return ['fecha' => 'datetime', 'revocado_en' => 'datetime'];
    }

    public function alumno(): BelongsTo
    {
        return $this->belongsTo(User::class, 'alumno_id');
    }

    public function registradoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'registrado_por');
    }

    public function scopeVigentes(Builder $query): Builder
    {
        return $query->whereNull('revocado_en');
    }
}
