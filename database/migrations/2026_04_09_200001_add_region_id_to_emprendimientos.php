<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Añade region_id directamente a emprendimientos.
 * Esto hace que la jerarquía Proyecto → Región → Emprendimiento sea directa
 * y no dependa de que el emprendimiento tenga municipio_id asignado.
 *
 * Los emprendimientos existentes con municipio_id se migran automáticamente:
 * se toma el id_region del municipio correspondiente.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('emprendimientos', function (Blueprint $table) {
            $table->unsignedBigInteger('region_id')->nullable()->after('municipio_id');
            $table->foreign('region_id')
                  ->references('id_region')
                  ->on('regiones')
                  ->nullOnDelete();
        });

        // Poblar region_id desde municipio para los registros existentes
        DB::statement('
            UPDATE emprendimientos e
            JOIN municipios m ON m.id_municipio = e.municipio_id
            SET e.region_id = m.id_region
            WHERE e.municipio_id IS NOT NULL AND e.region_id IS NULL
        ');
    }

    public function down(): void
    {
        Schema::table('emprendimientos', function (Blueprint $table) {
            $table->dropForeign(['region_id']);
            $table->dropColumn('region_id');
        });
    }
};
