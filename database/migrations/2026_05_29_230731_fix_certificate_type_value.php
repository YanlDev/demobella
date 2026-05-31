<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('certificados')
            ->where('tipo', 'aprovacion')
            ->update(['tipo' => 'aprobacion']);
    }

    public function down(): void
    {
        DB::table('certificados')
            ->where('tipo', 'aprobacion')
            ->update(['tipo' => 'aprovacion']);
    }
};
