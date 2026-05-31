<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cursos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 150);
            $table->string('slug', 150)->unique();
            $table->integer('duracion_horas');
            $table->decimal('precio_base', 10, 2);
            $table->text('descripcion')->nullable();
            $table->decimal('nota_minima_aprobatoria', 4, 2)->default(11.00);
            $table->boolean('visible_en_web')->default(false);
            $table->string('estado', 20)->default('activo');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cursos');
    }
};
