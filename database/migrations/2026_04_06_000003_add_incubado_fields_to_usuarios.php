<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('usuarios', function (Blueprint $table) {
            $table->text('idea_negocio')->nullable()->after('biografia');
            $table->boolean('en_incubacion')->default(false)->after('idea_negocio');
            $table->string('instituto', 255)->nullable()->after('en_incubacion');
        });
    }

    public function down(): void
    {
        Schema::table('usuarios', function (Blueprint $table) {
            $table->dropColumn(['idea_negocio', 'en_incubacion', 'instituto']);
        });
    }
};
