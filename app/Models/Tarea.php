<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tarea extends Model
{
    protected $table = 'tareas';
    public $timestamps = false;

    protected $fillable = ['clase_id', 'titulo', 'descripcion', 'fecha_limite', 'admite_bonus', 'bonus_max'];

    protected function casts(): array
    {
        return [
            'fecha_creacion' => 'datetime',
            'fecha_limite' => 'date',
            'admite_bonus' => 'boolean',
            'bonus_max' => 'decimal:2',
        ];
    }

    public function clase(): BelongsTo
    {
        return $this->belongsTo(Clase::class, 'clase_id');
    }

    public function entregas(): HasMany
    {
        return $this->hasMany(Entrega::class, 'tarea_id');
    }

    public function recompensas(): HasMany
    {
        return $this->hasMany(Recompensa::class, 'tarea_id');
    }
}
