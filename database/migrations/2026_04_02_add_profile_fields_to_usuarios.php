<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('usuarios', function (Blueprint $table) {
            $table->string('apellido')->nullable()->after('nombre');
            $table->string('foto_perfil')->nullable()->after('correo');
            $table->string('telefono')->nullable()->after('foto_perfil');
            $table->text('biografia')->nullable()->after('telefono');
            $table->timestamp('ultimo_login')->nullable()->after('biografia');
            $table->string('token_recuperacion')->nullable()->after('ultimo_login');
            $table->timestamp('fecha_expiration_token')->nullable()->after('token_recuperacion');
        });
    }

    public function down(): void
    {
        Schema::table('usuarios', function (Blueprint $table) {
            $table->dropColumn([
                'apellido',
                'foto_perfil',
                'telefono',
                'biografia',
                'ultimo_login',
                'token_recuperacion',
                'fecha_expiration_token'
            ]);
        });
    }
};
