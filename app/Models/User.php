<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Usuario de Educate (clase Usuario del diagrama de clases).
 * Alumno, Profesor y Admin comparten esta clase y se distinguen por el campo rol.
 */
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROL_ALUMNO = 'alumno';
    public const ROL_PROFESOR = 'profesor';
    public const ROL_ADMIN = 'admin';

    protected $fillable = [
        'rol', 'usuario', 'alias', 'nombre', 'email', 'password',
        'anio_nacimiento', 'creado_por', 'activo',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'activo' => 'boolean',
            'anio_nacimiento' => 'integer',
        ];
    }

    // ---------- Rol ----------

    public function esAlumno(): bool
    {
        return $this->rol === self::ROL_ALUMNO;
    }

    public function esProfesor(): bool
    {
        return $this->rol === self::ROL_PROFESOR;
    }

    public function esAdmin(): bool
    {
        return $this->rol === self::ROL_ADMIN;
    }

    /** Menor de 14: necesita consentimiento y lo da de alta un profesor. */
    public function esMenorDe14(): bool
    {
        return $this->anio_nacimiento !== null && now()->year - $this->anio_nacimiento < 14;
    }

    // ---------- Relaciones comunes ----------

    public function creador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creado_por');
    }

    public function notificaciones(): HasMany
    {
        return $this->hasMany(Notificacion::class, 'usuario_id');
    }

    // ---------- Relaciones de alumno ----------

    public function perfil(): HasOne
    {
        return $this->hasOne(PerfilAlumno::class, 'usuario_id');
    }

    public function consentimientos(): HasMany
    {
        return $this->hasMany(Consentimiento::class, 'alumno_id');
    }

    public function clases(): BelongsToMany
    {
        return $this->belongsToMany(Clase::class, 'matriculas', 'alumno_id', 'clase_id')->withPivot('fecha');
    }

    public function entregas(): HasMany
    {
        return $this->hasMany(Entrega::class, 'alumno_id');
    }

    public function intentos(): HasMany
    {
        return $this->hasMany(Intento::class, 'alumno_id');
    }

    public function puntuaciones(): HasMany
    {
        return $this->hasMany(Puntuacion::class, 'alumno_id');
    }

    public function canjes(): HasMany
    {
        return $this->hasMany(Canje::class, 'alumno_id');
    }

    // ---------- Relaciones de profesor ----------

    public function clasesImpartidas(): HasMany
    {
        return $this->hasMany(Clase::class, 'profesor_id');
    }

    // ---------- Metodos del alumno (diagrama de clases) ----------

    /** Se une a una clase con su codigo de acceso. Devuelve la clase. */
    public function unirseAClase(string $codigo): Clase
    {
        $clase = Clase::where('codigo_acceso', strtoupper(trim($codigo)))->firstOrFail();
        $this->clases()->syncWithoutDetaching([$clase->id]);

        return $clase;
    }

    /** Puntos ganados en una clase (lo que cuenta para el ranking; nunca baja). */
    public function getPuntosGanados(int $claseId): int
    {
        return (int) $this->puntuaciones()->where('clase_id', $claseId)->sum('puntos');
    }

    /** Saldo para la tienda: ganados menos canjes pendientes y aprobados. */
    public function getSaldo(int $claseId): int
    {
        $gastado = $this->canjes()
            ->whereIn('estado', [Canje::PENDIENTE, Canje::APROBADO])
            ->whereHas('recompensa', fn ($q) => $q->where('clase_id', $claseId))
            ->sum('coste_pagado');

        return $this->getPuntosGanados($claseId) - (int) $gastado;
    }
}
