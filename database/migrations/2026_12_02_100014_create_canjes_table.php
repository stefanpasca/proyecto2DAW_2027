<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Canjes de recompensas. Si se rechaza, los puntos vuelven al saldo.
     */
    public function up(): void
    {
        Schema::create('canjes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('recompensa_id')->constrained('recompensas')->cascadeOnDelete();
            $table->foreignId('alumno_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedInteger('coste_pagado')->comment('Precio en el momento de comprar');
            $table->enum('estado', ['pendiente', 'aprobado', 'rechazado'])->default('pendiente');
            $table->dateTime('fecha')->useCurrent();
            $table->dateTime('resuelto_en')->nullable();
            $table->string('nota_profesor', 255)->nullable();

            $table->index(['alumno_id', 'estado']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('canjes');
    }
};
