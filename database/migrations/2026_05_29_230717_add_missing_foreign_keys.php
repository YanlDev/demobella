<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('asistencias', function (Blueprint $table) {
            $table->foreign('sesion_id')->references('id')->on('sesiones')->cascadeOnDelete();
        });

        Schema::table('criterios_rubrica', function (Blueprint $table) {
            $table->foreign('rubrica_id')->references('id')->on('rubricas')->cascadeOnDelete();
        });

        Schema::table('evaluaciones', function (Blueprint $table) {
            $table->foreign('grupo_id')->references('id')->on('grupos')->cascadeOnDelete();
            $table->foreign('rubrica_id')->references('id')->on('rubricas')->cascadeOnDelete();
        });

        Schema::table('notas_evaluacion', function (Blueprint $table) {
            $table->foreign('evaluacion_id')->references('id')->on('evaluaciones')->cascadeOnDelete();
            $table->foreign('estudiante_id')->references('id')->on('estudiantes')->cascadeOnDelete();
        });

        Schema::table('rubricas', function (Blueprint $table) {
            $table->foreign('creado_por')->references('id')->on('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('asistencias', function (Blueprint $table) {
            $table->dropForeign(['sesion_id']);
        });

        Schema::table('criterios_rubrica', function (Blueprint $table) {
            $table->dropForeign(['rubrica_id']);
        });

        Schema::table('evaluaciones', function (Blueprint $table) {
            $table->dropForeign(['grupo_id']);
            $table->dropForeign(['rubrica_id']);
        });

        Schema::table('notas_evaluacion', function (Blueprint $table) {
            $table->dropForeign(['evaluacion_id']);
            $table->dropForeign(['estudiante_id']);
        });

        Schema::table('rubricas', function (Blueprint $table) {
            $table->dropForeign(['creado_por']);
        });
    }
};
