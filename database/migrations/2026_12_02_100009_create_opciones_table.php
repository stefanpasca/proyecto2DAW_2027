<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Opciones de las preguntas de opcion multiple y verdadero/falso.
     */
    public function up(): void
    {
        Schema::create('opciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pregunta_id')->constrained('preguntas')->cascadeOnDelete();
            $table->string('texto', 255);
            $table->boolean('es_correcta')->default(false)->comment('Nunca se envia al navegador mientras se juega');
            $table->unsignedSmallInteger('orden')->default(1);

            $table->unique(['pregunta_id', 'orden']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('opciones');
    }
};
