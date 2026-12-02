<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Recompensas de la tienda de cada clase.
     */
    public function up(): void
    {
        Schema::create('recompensas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('clase_id')->constrained('clases')->cascadeOnDelete();
            $table->string('nombre', 100);
            $table->string('descripcion', 255)->nullable();
            $table->unsignedInteger('coste');
            $table->enum('tipo', ['privilegio', 'bonus_nota']);
            $table->foreignId('tarea_id')->nullable()->comment('Solo bonus_nota: tarea a la que afecta')
                ->constrained('tareas')->cascadeOnDelete();
            $table->decimal('bonus_nota', 4, 2)->nullable()->comment('Solo bonus_nota (limitado por tareas.bonus_max)');
            $table->unsignedInteger('stock')->nullable()->comment('NULL = ilimitado');
            $table->boolean('activa')->default(true)->comment('Mejor desactivar que borrar');

            $table->index(['clase_id', 'activa']);
        });

        // Las restricciones CHECK solo se crean en MySQL (los tests usan SQLite en memoria).
        if (DB::getDriverName() !== 'sqlite') {
            DB::statement("ALTER TABLE recompensas ADD CONSTRAINT chk_recompensas_coste CHECK (coste > 0)");
            DB::statement("ALTER TABLE recompensas ADD CONSTRAINT chk_recompensas_tipo CHECK ((tipo = 'privilegio' AND bonus_nota IS NULL) OR (tipo = 'bonus_nota' AND bonus_nota IS NOT NULL AND bonus_nota > 0))");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('recompensas');
    }
};
