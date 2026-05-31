<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asistencias_docente', function (Blueprint $table) {
            $table->id();
            $table->foreignId('docente_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('sesion_id')->nullable();
            $table->date('fecha');
            $table->string('estado', 20);
            $table->time('hora_entrada')->nullable();
            $table->time('hora_salida')->nullable();
            $table->foreignId('registrado_por')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['docente_id', 'sesion_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asistencias_docente');
    }
};
