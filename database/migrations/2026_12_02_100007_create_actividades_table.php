<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Actividades tipo Kahoot y minijuegos de cada clase.
     */
    public function up(): void
    {
        Schema::create('actividades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('clase_id')->constrained('clases')->cascadeOnDelete();
            $table->enum('tipo', ['opcion_multiple', 'verdadero_falso', 'ordenar', 'emparejar', 'completar_huecos']);
            $table->string('titulo', 150);
            $table->text('descripcion')->nullable();
            $table->boolean('publicada')->default(false)->comment('Solo las publicadas las ve el alumno');
            $table->date('fecha_limite')->nullable();
            $table->dateTime('fecha_creacion')->useCurrent();

            $table->index(['clase_id', 'publicada']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('actividades');
    }
};
