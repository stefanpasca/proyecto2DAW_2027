<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Intentos de un alumno sobre una actividad.
     */
    public function up(): void
    {
        Schema::create('intentos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('actividad_id')->constrained('actividades')->cascadeOnDelete();
            $table->foreignId('alumno_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedSmallInteger('numero_intento')->default(1);
            $table->dateTime('inicio')->useCurrent();
            $table->dateTime('fin')->nullable()->comment('NULL = intento sin terminar');
            $table->unsignedSmallInteger('aciertos')->default(0);
            $table->unsignedInteger('puntos_obtenidos')->default(0);
            $table->boolean('cuenta_para_puntos')->default(false)->comment('Solo el primer intento completo da puntos');

            $table->unique(['actividad_id', 'alumno_id', 'numero_intento']);
            $table->index('alumno_id');
        });

        // Las restricciones CHECK solo se crean en MySQL (los tests usan SQLite en memoria).
        if (DB::getDriverName() !== 'sqlite') {
            DB::statement("ALTER TABLE intentos ADD CONSTRAINT chk_intentos_numero CHECK (numero_intento >= 1)");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('intentos');
    }
};
