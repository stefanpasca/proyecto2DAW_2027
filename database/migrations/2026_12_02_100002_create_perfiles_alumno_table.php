<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Perfil del alumno (relacion 1:1 con users).
     */
    public function up(): void
    {
        Schema::create('perfiles_alumno', function (Blueprint $table) {
            $table->foreignId('usuario_id')->primary()->constrained('users')->cascadeOnDelete();
            $table->string('curso', 50)->nullable();
            $table->json('preferencias_apoyo')->nullable()->comment('Solo preferencias de uso. Nunca un diagnostico (fase 2)');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('perfiles_alumno');
    }
};
