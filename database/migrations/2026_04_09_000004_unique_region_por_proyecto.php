<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Reemplaza el UNIQUE global en regiones.nombre_region por un UNIQUE
 * compuesto (nombre_region, id_proyecto), de modo que dos proyectos
 * distintos puedan tener regiones con el mismo nombre.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('regiones', function (Blueprint $table) {
            $table->dropUnique(['nombre_region']);
            $table->unique(['nombre_region', 'id_proyecto'], 'regiones_nombre_proyecto_unique');
        });
    }

    public function down(): void
    {
        Schema::table('regiones', function (Blueprint $table) {
            $table->dropUnique('regiones_nombre_proyecto_unique');
            $table->unique('nombre_region');
        });
    }
};
