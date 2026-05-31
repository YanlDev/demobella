<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::rename('sesiones_clase', 'sesiones');
    }

    public function down(): void
    {
        Schema::rename('sesiones', 'sesiones_clase');
    }
};
