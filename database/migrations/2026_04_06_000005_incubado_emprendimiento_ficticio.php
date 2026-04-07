<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Emprendimientos: hacer nullable categoria/municipio, añadir flag es_incubacion
        Schema::table('emprendimientos', function (Blueprint $table) {
            $table->dropForeign(['categoria_id']);
            $table->dropForeign(['municipio_id']);

            $table->unsignedBigInteger('categoria_id')->nullable()->change();
            $table->unsignedBigInteger('municipio_id')->nullable()->change();

            $table->foreign('categoria_id')->references('id_categoria')->on('categorias_emprendimiento')->nullOnDelete();
            $table->foreign('municipio_id')->references('id_municipio')->on('municipios')->nullOnDelete();

            $table->boolean('es_incubacion')->default(false)->after('sector_rubro');
        });

        // 2. Usuarios: FK emprendimiento_id para el emprendimiento ficticio del Incubado
        Schema::table('usuarios', function (Blueprint $table) {
            $table->unsignedBigInteger('emprendimiento_id')->nullable()->after('emprendedor_id');
            $table->foreign('emprendimiento_id')->references('id_emprendimiento')->on('emprendimientos')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('usuarios', function (Blueprint $table) {
            $table->dropForeign(['emprendimiento_id']);
            $table->dropColumn('emprendimiento_id');
        });

        Schema::table('emprendimientos', function (Blueprint $table) {
            $table->dropColumn('es_incubacion');
        });
    }
};
