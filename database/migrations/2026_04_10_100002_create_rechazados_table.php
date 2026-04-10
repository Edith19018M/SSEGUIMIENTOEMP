<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('rechazados', function (Blueprint $table) {
            $table->id();
            $table->string('correo_acceso', 100)->unique();
            $table->string('nombre', 100);
            $table->enum('tipo', ['emprendedor', 'incubado']);
            $table->unsignedBigInteger('region_id')->nullable();
            $table->unsignedBigInteger('rechazado_por_id')->nullable();
            $table->timestamps();

            $table->foreign('region_id')->references('id_region')->on('regiones')->nullOnDelete();
            $table->foreign('rechazado_por_id')->references('id_usuario')->on('usuarios')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rechazados');
    }
};
