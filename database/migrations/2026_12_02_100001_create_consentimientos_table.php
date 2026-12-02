<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Consentimientos: autorizacion para alumnos menores de 14.
     */
    public function up(): void
    {
        Schema::create('consentimientos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alumno_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('registrado_por')->nullable()->comment('Profesor que confirmo la autorizacion')
                ->constrained('users')->nullOnDelete();
            $table->enum('tipo', ['registro', 'apoyo']);
            $table->string('version_texto', 20)->comment('Version del texto legal aceptado');
            $table->dateTime('fecha')->useCurrent();
            $table->dateTime('revocado_en')->nullable()->comment('NULL si sigue vigente');

            $table->index(['alumno_id', 'tipo']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consentimientos');
    }
};
