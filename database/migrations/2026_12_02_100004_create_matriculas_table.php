<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Matriculas: relacion N:M entre alumnos y clases.
     */
    public function up(): void
    {
        Schema::create('matriculas', function (Blueprint $table) {
            $table->foreignId('clase_id')->constrained('clases')->cascadeOnDelete();
            $table->foreignId('alumno_id')->constrained('users')->cascadeOnDelete();
            $table->dateTime('fecha')->useCurrent();

            $table->primary(['clase_id', 'alumno_id']);
            $table->index('alumno_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('matriculas');
    }
};
