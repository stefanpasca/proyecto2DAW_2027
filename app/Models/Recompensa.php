<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Articulo de la tienda de una clase: privilegio o bonus de nota. */
class Recompensa extends Model
{
    public const PRIVILEGIO = 'privilegio';
    public const BONUS_NOTA = 'bonus_nota';

    protected $table = 'recompensas';
    public $timestamps = false;

    protected $fillable = ['clase_id', 'nombre', 'descripcion', 'coste', 'tipo', 'tarea_id', 'bonus_nota', 'stock', 'activa'];

    protected function casts(): array
    {
        return [
            'coste' => 'integer',
            'bonus_nota' => 'decimal:2',
            'stock' => 'integer',
            'activa' => 'boolean',
        ];
    }

    public function clase(): BelongsTo
    {
        return $this->belongsTo(Clase::class, 'clase_id');
    }

    public function tarea(): BelongsTo
    {
        return $this->belongsTo(Tarea::class, 'tarea_id');
    }

    public function canjes(): HasMany
    {
        return $this->hasMany(Canje::class, 'recompensa_id');
    }

    public function scopeActivas(Builder $query): Builder
    {
        return $query->where('activa', true);
    }
}
