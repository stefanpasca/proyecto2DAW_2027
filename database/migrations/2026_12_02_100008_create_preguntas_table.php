<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Preguntas de cada actividad.
     */
    public function up(): void
    {
        Schema::create('preguntas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('actividad_id')->constrained('actividades')->cascadeOnDelete();
            $table->text('enunciado');
            $table->unsignedSmallInteger('orden')->default(1);
            $table->unsignedSmallInteger('tiempo_limite_s')->nullable()->comment('Segundos. NULL = sin limite ni extra por rapidez');
            $table->json('config')->nullable()->comment('Datos de ordenar, emparejar y completar huecos');

            $table->unique(['actividad_id', 'orden']);
        });

        // Las restricciones CHECK solo se crean en MySQL (los tests usan SQLite en memoria).
        if (DB::getDriverName() !== 'sqlite') {
            DB::statement("ALTER TABLE preguntas ADD CONSTRAINT chk_preguntas_tiempo CHECK (tiempo_limite_s IS NULL OR tiempo_limite_s > 0)");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('preguntas');
    }
};
