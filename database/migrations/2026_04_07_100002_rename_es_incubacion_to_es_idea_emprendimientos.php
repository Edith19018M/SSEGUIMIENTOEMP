<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('emprendimientos', function (Blueprint $table) {
            $table->renameColumn('es_incubacion', 'es_idea');
        });
    }

    public function down(): void
    {
        Schema::table('emprendimientos', function (Blueprint $table) {
            $table->renameColumn('es_idea', 'es_incubacion');
        });
    }
};
