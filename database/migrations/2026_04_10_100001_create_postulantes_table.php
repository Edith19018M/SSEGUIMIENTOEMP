<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('postulantes', function (Blueprint $table) {
            $table->id();
            $table->enum('tipo', ['emprendedor', 'incubado']);
            $table->enum('tipo_registro', ['existente', 'nuevo']);

            // Datos personales
            $table->string('nombre', 100);
            $table->string('apellidos', 100)->nullable();
            $table->unsignedSmallInteger('edad')->nullable();
            $table->string('sexo', 10)->nullable();
            $table->string('ci', 50)->nullable();
            $table->string('celular', 20)->nullable();
            $table->string('correo', 100)->nullable();
            $table->string('correo_acceso', 100)->unique();
            $table->string('contrasena');
            $table->string('carrera', 100)->nullable();
            $table->string('año_estudio', 50)->nullable();
            $table->string('direccion', 255)->nullable();
            $table->string('instituto', 255)->nullable();
            $table->text('idea_negocio')->nullable();

            // Emprendimiento / Incubación
            $table->unsignedBigInteger('emprendimiento_id')->nullable();
            $table->string('emp_nombre', 255)->nullable();
            $table->unsignedBigInteger('emp_categoria_id')->nullable();
            $table->unsignedBigInteger('emp_region_id')->nullable();
            $table->string('emp_sector_rubro', 100)->nullable();
            $table->string('emp_direccion', 255)->nullable();

            $table->timestamps();

            $table->foreign('emprendimiento_id')->references('id_emprendimiento')->on('emprendimientos')->nullOnDelete();
            $table->foreign('emp_categoria_id')->references('id_categoria')->on('categorias_emprendimiento')->nullOnDelete();
            $table->foreign('emp_region_id')->references('id_region')->on('regiones')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('postulantes');
    }
};
