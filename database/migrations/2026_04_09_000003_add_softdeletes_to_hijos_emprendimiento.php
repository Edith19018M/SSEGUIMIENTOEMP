<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Añade SoftDeletes a los modelos hijos de Emprendimiento para que
 * el soft-delete en cascada (via Observer) no deje registros huérfanos.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('seguimientos_emprendimiento', function (Blueprint $table) {
            $table->softDeletes()->after('fecha');
        });

        Schema::table('asesorias', function (Blueprint $table) {
            $table->softDeletes()->after('observaciones');
        });

        Schema::table('productos', function (Blueprint $table) {
            $table->softDeletes()->after('atributos');
        });
    }

    public function down(): void
    {
        Schema::table('seguimientos_emprendimiento', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        Schema::table('asesorias', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        Schema::table('productos', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
};
