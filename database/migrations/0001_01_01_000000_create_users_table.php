<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Usuarios de Educate (entidad USUARIO del diagrama, tabla usuarios del modelo v3).
     * Se usa la tabla users de Laravel para aprovechar su autenticacion:
     * password_hash -> password y fecha_alta -> created_at.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->enum('rol', ['alumno', 'profesor', 'admin']);
            $table->string('usuario', 50)->unique()->comment('Nombre de acceso. Menores: sin datos reales (ej. LeonAzul42)');
            $table->string('alias', 50)->comment('Nombre publico en el ranking. Nunca el nombre real');
            $table->string('nombre', 100)->nullable()->comment('Adultos: nombre real. Menores: opcional, de pila o ficticio');
            $table->string('email', 150)->nullable()->unique()->comment('Obligatorio salvo para alumnos');
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password')->comment('Hash bcrypt. Menores: PIN creado por el profesor');
            $table->unsignedSmallInteger('anio_nacimiento')->nullable()->comment('Solo el anio. Decide si es menor de 14');
            $table->foreignId('creado_por')->nullable()->comment('Profesor que dio de alta al alumno menor')
                ->constrained('users')->nullOnDelete();
            $table->boolean('activo')->default(false)->comment('Menores: se activa al registrar el consentimiento');
            $table->rememberToken();
            $table->timestamps();
        });

        // Las restricciones CHECK solo se crean en MySQL (los tests usan SQLite en memoria).
        if (DB::getDriverName() !== 'sqlite') {
            DB::statement("ALTER TABLE users ADD CONSTRAINT chk_users_email_no_alumnos CHECK (rol = 'alumno' OR email IS NOT NULL)");
        }

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
    }
};
