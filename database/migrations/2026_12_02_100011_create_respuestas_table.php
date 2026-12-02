<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Respuestas de cada intento. El tiempo lo mide siempre el servidor.
     */
    public function up(): void
    {
        Schema::create('respuestas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('intento_id')->constrained('intentos')->cascadeOnDelete();
            $table->foreignId('pregunta_id')->constrained('preguntas')->cascadeOnDelete();
            $table->json('respuesta')->nullable()->comment('Lo que contesto el alumno (segun el tipo)');
            $table->boolean('es_correcta')->default(false);
            $table->unsignedSmallInteger('puntos')->default(0)->comment('10 + extra por rapidez (0 a 5) si acierta');
            $table->dateTime('servida_en', 3)->comment('Hora en que el SERVIDOR envio la pregunta');
            $table->dateTime('respondida_en', 3)->nullable()->comment('Hora en que el SERVIDOR recibio la respuesta');

            $table->unique(['intento_id', 'pregunta_id']);
            $table->index('pregunta_id');
        });

        // Las restricciones CHECK solo se crean en MySQL (los tests usan SQLite en memoria).
        if (DB::getDriverName() !== 'sqlite') {
            DB::statement("ALTER TABLE respuestas ADD CONSTRAINT chk_respuestas_tiempos CHECK (respondida_en IS NULL OR respondida_en >= servida_en)");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('respuestas');
    }
};
