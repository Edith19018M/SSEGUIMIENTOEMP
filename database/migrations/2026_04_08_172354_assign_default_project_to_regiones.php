<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Asignar el proyecto por defecto (ID 1) a todas las regiones existentes
        DB::table('regiones')->update(['id_proyecto' => 1]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revertir asignando NULL
        DB::table('regiones')->update(['id_proyecto' => null]);
    }
};
