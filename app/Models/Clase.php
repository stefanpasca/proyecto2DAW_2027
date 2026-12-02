<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class Clase extends Model
{
    protected $table = 'clases';
    public $timestamps = false;

    protected $fillable = ['nombre', 'profesor_id', 'codigo_acceso'];

    protected static function booted(): void
    {
        // Si no se indica codigo, se genera uno unico de 6 caracteres
        static::creating(function (Clase $clase) {
            $clase->codigo_acceso ??= self::generarCodigo();
        });
    }

    public static function generarCodigo(): string
    {
        do {
            $codigo = Str::upper(Str::random(6));
        } while (self::where('codigo_acceso', $codigo)->exists());

        return $codigo;
    }

    public function profesor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'profesor_id');
    }

    public function alumnos(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'matriculas', 'clase_id', 'alumno_id')->withPivot('fecha');
    }

    public function tareas(): HasMany
    {
        return $this->hasMany(Tarea::class, 'clase_id');
    }

    public function actividades(): HasMany
    {
        return $this->hasMany(Actividad::class, 'clase_id');
    }

    public function recompensas(): HasMany
    {
        return $this->hasMany(Recompensa::class, 'clase_id');
    }

    public function puntuaciones(): HasMany
    {
        return $this->hasMany(Puntuacion::class, 'clase_id');
    }

    /** Ranking de la clase: suma de puntos ganados por alumno, mostrando solo el alias. */
    public function ranking(): Collection
    {
        return $this->puntuaciones()
            ->join('users', 'users.id', '=', 'puntuaciones.alumno_id')
            ->selectRaw('users.alias, SUM(puntuaciones.puntos) AS puntos')
            ->groupBy('users.id', 'users.alias')
            ->orderByDesc('puntos')
            ->get()
            ->map(fn ($fila) => ['alias' => $fila->alias, 'puntos' => (int) $fila->puntos]);
    }
}
