<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notas_evaluacion', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('evaluacion_id');
            $table->unsignedBigInteger('estudiante_id');
            $table->integer('criterio_snapshot_id');
            $table->decimal('nota', 5, 2);
            $table->text('observacion')->nullable();
            $table->timestamps();

            $table->unique(['evaluacion_id', 'estudiante_id', 'criterio_snapshot_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notas_evaluacion');
    }
};
