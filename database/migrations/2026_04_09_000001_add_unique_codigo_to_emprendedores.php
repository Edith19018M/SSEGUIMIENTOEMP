<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // El índice puede ya existir en BD existentes; solo lo añadimos si no está.
        $indexes = collect(\DB::select("SHOW INDEX FROM emprendedores WHERE Key_name = 'emprendedores_codigo_unique'"));
        if ($indexes->isEmpty()) {
            Schema::table('emprendedores', function (Blueprint $table) {
                $table->unique('codigo', 'emprendedores_codigo_unique');
            });
        }
    }

    public function down(): void
    {
        Schema::table('emprendedores', function (Blueprint $table) {
            $table->dropUnique('emprendedores_codigo_unique');
        });
    }
};
