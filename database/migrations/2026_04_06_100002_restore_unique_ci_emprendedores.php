<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * BLOQUE 1b — BD
 * Restaura el índice UNIQUE en emprendedores.ci.
 *
 * El índice fue eliminado en 2026_03_27_000001_refactor_emprendedores_relacion_1n.php
 * con el argumento de permitir a la misma persona pertenecer a varios emprendimientos.
 * Sin embargo, CI es un documento de identidad: dos registros con el mismo CI significan
 * datos duplicados / corruptos, no la misma persona en dos emprendimientos.
 *
 * IMPORTANTE: esta migración detecta y reporta duplicados antes de crear el índice.
 * Si existen duplicados, la migración falla con un mensaje explicativo para que el
 * administrador los resuelva manualmente antes de volver a ejecutar.
 */
return new class extends Migration
{
    public function up(): void
    {
        // Detectar CIs duplicados (excluyendo NULL)
        $duplicados = DB::table('emprendedores')
            ->select('ci', DB::raw('COUNT(*) as total'))
            ->whereNotNull('ci')
            ->groupBy('ci')
            ->having('total', '>', 1)
            ->get();

        if ($duplicados->isNotEmpty()) {
            $lista = $duplicados->map(fn($r) => "CI={$r->ci} ({$r->total} registros)")->implode(', ');
            throw new \RuntimeException(
                "No se puede añadir UNIQUE en emprendedores.ci: existen CIs duplicados: {$lista}. " .
                "Resuelva los duplicados en la BD y vuelva a ejecutar la migración."
            );
        }

        Schema::table('emprendedores', function (Blueprint $table) {
            $table->unique('ci', 'emprendedores_ci_unique');
        });
    }

    public function down(): void
    {
        Schema::table('emprendedores', function (Blueprint $table) {
            $table->dropUnique('emprendedores_ci_unique');
        });
    }
};
