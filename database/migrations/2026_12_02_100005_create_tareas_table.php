<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tareas de cada clase.
     */
    public function up(): void
    {
        Schema::create('tareas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('clase_id')->constrained('clases')->cascadeOnDelete();
            $table->string('titulo', 150);
            $table->text('descripcion')->nullable();
            $table->dateTime('fecha_creacion')->useCurrent();
            $table->date('fecha_limite')->nullable();
            $table->boolean('admite_bonus')->default(false)->comment('El profesor decide si se puede subir nota con puntos');
            $table->decimal('bonus_max', 4, 2)->default(0)->comment('Tope de bonus (0 a 10)');
        });

        // Las restricciones CHECK solo se crean en MySQL (los tests usan SQLite en memoria).
        if (DB::getDriverName() !== 'sqlite') {
            DB::statement("ALTER TABLE tareas ADD CONSTRAINT chk_tareas_bonus_max CHECK (bonus_max >= 0 AND bonus_max <= 10)");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('tareas');
    }
};
