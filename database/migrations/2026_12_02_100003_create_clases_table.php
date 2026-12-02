<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Clases: cada una tiene un profesor y un codigo de acceso unico.
     */
    public function up(): void
    {
        Schema::create('clases', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100);
            $table->foreignId('profesor_id')->constrained('users')->restrictOnDelete();
            $table->string('codigo_acceso', 10)->unique()->comment('Codigo para que el alumno se una a la clase');
            $table->dateTime('fecha_creacion')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clases');
    }
};
