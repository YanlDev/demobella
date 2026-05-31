<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('criterios_rubrica', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('rubrica_id');
            $table->string('nombre', 100);
            $table->decimal('puntaje_max', 5, 2);
            $table->decimal('peso', 3, 2)->default(1.00);
            $table->integer('orden');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('criterios_rubrica');
    }
};
