<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    /** Por defecto crea un alumno mayor de 14, activo y con email. */
    public function definition(): array
    {
        $nombre = fake()->firstName();

        return [
            'rol' => User::ROL_ALUMNO,
            'usuario' => fake()->unique()->userName(),
            'alias' => $nombre,
            'nombre' => $nombre.' '.fake()->lastName(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'anio_nacimiento' => now()->year - fake()->numberBetween(14, 18),
            'activo' => true,
            'remember_token' => Str::random(10),
        ];
    }

    public function profesor(): static
    {
        return $this->state(fn () => ['rol' => User::ROL_PROFESOR, 'anio_nacimiento' => null]);
    }

    public function admin(): static
    {
        return $this->state(fn () => ['rol' => User::ROL_ADMIN, 'anio_nacimiento' => null]);
    }

    public function unverified(): static
    {
        return $this->state(fn () => ['email_verified_at' => null]);
    }
}
