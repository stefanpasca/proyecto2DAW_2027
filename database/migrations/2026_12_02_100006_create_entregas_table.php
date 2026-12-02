<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Entregas: una por alumno y tarea.
     */
    public function up(): void
    {
        Schema::create('entregas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tarea_id')->constrained('tareas')->cascadeOnDelete();
            $table->foreignId('alumno_id')->constrained('users')->cascadeOnDelete();
            $table->enum('estado', ['pendiente', 'entregada', 'revisada'])->default('pendiente');
            $table->dateTime('fecha_entrega')->nullable();
            $table->text('contenido')->nullable();
            $table->decimal('nota', 4, 2)->nullable()->comment('Nota original 0 a 10. Nunca se mezcla con el bonus');
            $table->decimal('bonus_aplicado', 4, 2)->default(0)->comment('Nota final = LEAST(10, nota + bonus_aplicado)');

            $table->unique(['tarea_id', 'alumno_id']);
            $table->index('alumno_id');
        });

        // Las restricciones CHECK solo se crean en MySQL (los tests usan SQLite en memoria).
        if (DB::getDriverName() !== 'sqlite') {
            DB::statement("ALTER TABLE entregas ADD CONSTRAINT chk_entregas_nota CHECK (nota IS NULL OR (nota >= 0 AND nota <= 10))");
            DB::statement("ALTER TABLE entregas ADD CONSTRAINT chk_entregas_bonus CHECK (bonus_aplicado >= 0 AND bonus_aplicado <= 10)");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('entregas');
    }
};
