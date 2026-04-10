<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Eliminar municipio_id de emprendimientos
        Schema::table('emprendimientos', function (Blueprint $table) {
            if (Schema::hasColumn('emprendimientos', 'municipio_id')) {
                $table->dropForeign(['municipio_id']);
                $table->dropColumn('municipio_id');
            }
        });

        // Eliminar municipio_id de usuarios
        Schema::table('usuarios', function (Blueprint $table) {
            if (Schema::hasColumn('usuarios', 'municipio_id')) {
                $table->dropForeign(['municipio_id']);
                $table->dropColumn('municipio_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('emprendimientos', function (Blueprint $table) {
            $table->unsignedBigInteger('municipio_id')->nullable()->after('region_id');
        });
        Schema::table('usuarios', function (Blueprint $table) {
            $table->unsignedBigInteger('municipio_id')->nullable();
        });
    }
};
