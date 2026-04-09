<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabla pivot para relación M:N entre emprendimientos y emprendedores.
     *
     * DECISIÓN DE DISEÑO: actualmente el modelo Emprendedor usa FK directa
     * (id_emprendimiento) implementando relación 1:N. Esta tabla pivot existe
     * para una eventual migración a M:N (un emprendedor en varios emprendimientos).
     * No se usa en el código actual; no eliminar sin migrar el FK directo antes.
     */
    public function up(): void
    {
        Schema::create('emprendimiento_emprendedor', function (Blueprint $table) {
            $table->unsignedBigInteger('id_emprendimiento');
            $table->unsignedBigInteger('id_emprendedor');
            $table->boolean('es_responsable_principal')->default(false);
            $table->timestamps();
            
            $table->primary(['id_emprendimiento', 'id_emprendedor']);
            $table->foreign('id_emprendimiento')->references('id_emprendimiento')->on('emprendimientos')->onDelete('cascade');
            $table->foreign('id_emprendedor')->references('id_emprendedor')->on('emprendedores')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('emprendimiento_emprendedor');
    }
};
