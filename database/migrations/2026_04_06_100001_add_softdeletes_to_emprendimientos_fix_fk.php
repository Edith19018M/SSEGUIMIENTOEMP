<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * BLOQUE 1a — BD
 * - Añade SoftDeletes a emprendimientos para evitar pérdida de datos
 * - Cambia onDelete('cascade') → nullOnDelete en la FK emprendedores.id_emprendimiento
 *   (antes: borrar un emprendimiento borraba en cascada todos sus emprendedores)
 */
return new class extends Migration
{
    public function up(): void
    {
        // 1. Añadir deleted_at a emprendimientos
        Schema::table('emprendimientos', function (Blueprint $table) {
            $table->softDeletes()->after('es_incubacion');
        });

        // 2. Cambiar la FK de emprendedores → emprendimientos de CASCADE a SET NULL
        //    Así, si un emprendimiento se elimina (soft o hard), el emprendedor
        //    queda con id_emprendimiento = null en lugar de borrarse.
        Schema::table('emprendedores', function (Blueprint $table) {
            $table->dropForeign(['id_emprendimiento']);
            $table->foreign('id_emprendimiento')
                  ->references('id_emprendimiento')
                  ->on('emprendimientos')
                  ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('emprendedores', function (Blueprint $table) {
            $table->dropForeign(['id_emprendimiento']);
            $table->foreign('id_emprendimiento')
                  ->references('id_emprendimiento')
                  ->on('emprendimientos')
                  ->onDelete('cascade');
        });

        Schema::table('emprendimientos', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
};
