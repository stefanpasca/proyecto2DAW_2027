<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Puntos GANADOS por cada alumno en cada clase.
     */
    public function up(): void
    {
        Schema::create('puntuaciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alumno_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('clase_id')->comment('Los puntos son por clase')->constrained('clases')->cascadeOnDelete();
            $table->enum('origen', ['actividad', 'ajuste']);
            $table->foreignId('intento_id')->nullable()->unique()->comment('Un intento puntua como mucho una vez')
                ->constrained('intentos')->nullOnDelete();
            $table->string('motivo', 100)->nullable();
            $table->integer('puntos')->comment('Siempre >= 0. Solo suman: de aqui sale el ranking');
            $table->dateTime('fecha')->useCurrent();

            $table->index(['clase_id', 'alumno_id']);
            $table->index(['alumno_id', 'clase_id', 'fecha']);
        });

        // Las restricciones CHECK solo se crean en MySQL (los tests usan SQLite en memoria).
        if (DB::getDriverName() !== 'sqlite') {
            DB::statement("ALTER TABLE puntuaciones ADD CONSTRAINT chk_puntuaciones_puntos CHECK (puntos >= 0)");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('puntuaciones');
    }
};
