<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('preinscripciones', function (Blueprint $table) {
            $table->id('id_preinscripcion');
            $table->string('nombre');
            $table->string('apellido');
            $table->string('correo')->unique();
            $table->string('telefono')->nullable();
            $table->string('ci')->nullable()->unique();
            $table->string('carrera')->nullable();
            $table->string('año_estudio')->nullable();
            $table->string('nombre_emprendimiento')->nullable();
            $table->text('descripcion_emprendimiento')->nullable();
            $table->string('sector_rubro')->nullable();
            $table->unsignedBigInteger('categoria_id')->nullable();
            $table->unsignedBigInteger('region_id')->nullable();
            $table->unsignedBigInteger('municipio_id')->nullable();
            $table->string('direccion')->nullable();
            $table->enum('rol_solicitado', ['Super Admin', 'Coordinador Técnico', 'Emprendedor'])->default('Emprendedor');
            $table->enum('estado', ['pendiente', 'validado', 'rechazado', 'convertido'])->default('pendiente');
            $table->text('comentarios_validacion')->nullable();
            $table->unsignedBigInteger('validado_por')->nullable();
            $table->timestamp('fecha_validacion')->nullable();
            $table->timestamps();

            $table->foreign('categoria_id')->references('id_categoria')->on('categorias_emprendimiento')->nullOnDelete();
            $table->foreign('region_id')->references('id_region')->on('regiones')->nullOnDelete();
            $table->foreign('municipio_id')->references('id_municipio')->on('municipios')->nullOnDelete();
            $table->foreign('validado_por')->references('id_usuario')->on('usuarios')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('preinscripciones');
    }
};
