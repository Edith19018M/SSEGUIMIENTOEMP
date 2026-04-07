<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('preinscripciones', function (Blueprint $table) {
            $table->string('edad', 10)->nullable()->after('ci');
            $table->string('sexo', 10)->nullable()->after('edad');
            $table->string('instituto', 255)->nullable()->after('sexo');
            $table->boolean('participaste_feria')->nullable()->after('instituto');
            $table->enum('modalidad', ['individual', 'grupal'])->nullable()->after('participaste_feria');
            $table->text('integrantes_grupo')->nullable()->after('modalidad');
            $table->text('motivacion')->nullable()->after('integrantes_grupo');
        });

        // Ampliar enum rol_solicitado para incluir Incubado
        \DB::statement("ALTER TABLE preinscripciones MODIFY COLUMN rol_solicitado ENUM('Administrador','Coordinador','Técnico','Emprendedor','Incubado') DEFAULT 'Emprendedor'");
    }

    public function down(): void
    {
        Schema::table('preinscripciones', function (Blueprint $table) {
            $table->dropColumn(['edad', 'sexo', 'instituto', 'participaste_feria', 'modalidad', 'integrantes_grupo', 'motivacion']);
        });

        \DB::statement("ALTER TABLE preinscripciones MODIFY COLUMN rol_solicitado ENUM('Administrador','Coordinador','Técnico','Emprendedor') DEFAULT 'Emprendedor'");
    }
};
