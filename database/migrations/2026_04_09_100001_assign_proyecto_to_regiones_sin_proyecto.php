<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Asigna el primer proyecto activo a las regiones que aún tienen id_proyecto = NULL.
 * Esto ocurre cuando el seeder cargó el proyecto DESPUÉS de que corrió la migración
 * 2026_04_08_172354_assign_default_project_to_regiones, que por tanto no encontró filas.
 */
return new class extends Migration
{
    public function up(): void
    {
        $proyecto = DB::table('proyectos')->orderBy('id_proyecto')->first();

        if (!$proyecto) {
            return; // Sin proyectos no hay nada que asignar
        }

        DB::table('regiones')
            ->whereNull('id_proyecto')
            ->update(['id_proyecto' => $proyecto->id_proyecto]);
    }

    public function down(): void
    {
        // No revertir: asignación de datos no es destruible de forma segura
    }
};
