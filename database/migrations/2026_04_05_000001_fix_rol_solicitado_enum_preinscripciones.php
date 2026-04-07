<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('preinscripciones', function (Blueprint $table) {
            $table->enum('rol_solicitado', ['Administrador', 'Coordinador', 'Técnico', 'Emprendedor'])
                  ->default('Emprendedor')
                  ->change();
        });
    }

    public function down(): void
    {
        Schema::table('preinscripciones', function (Blueprint $table) {
            $table->enum('rol_solicitado', ['Super Admin', 'Coordinador Técnico', 'Emprendedor'])
                  ->default('Emprendedor')
                  ->change();
        });
    }
};
