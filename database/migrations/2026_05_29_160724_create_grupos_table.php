<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grupos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('curso_id')->constrained()->cascadeOnDelete();
            $table->foreignId('docente_id')->constrained()->cascadeOnDelete();
            $table->string('codigo', 50)->unique();
            $table->string('aula', 50);
            $table->integer('cupos');
            $table->string('horario', 100);
            $table->date('fecha_inicio');
            $table->date('fecha_fin');
            $table->integer('sesiones_previstas');
            $table->string('estado', 20)->default('inscripcion');
            $table->text('observaciones')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grupos');
    }
};
