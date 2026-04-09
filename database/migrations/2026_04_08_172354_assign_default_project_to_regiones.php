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
        // Solo asignar si existe al menos un proyecto; evita violar FK en instalaciones vacías.
        $proyecto = DB::table('proyectos')->first();
        if ($proyecto) {
            DB::table('regiones')->update(['id_proyecto' => $proyecto->id_proyecto]);
        }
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
