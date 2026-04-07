<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('emprendedores', function (Blueprint $table) {
            $table->string('estado', 30)->default('activo')->after('año_estudio');
            $table->unsignedSmallInteger('secuencial_dept')->default(0)->after('estado');
            $table->softDeletes()->after('secuencial_dept');
        });
    }

    public function down(): void
    {
        Schema::table('emprendedores', function (Blueprint $table) {
            $table->dropColumn(['estado', 'secuencial_dept', 'deleted_at']);
        });
    }
};
