<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProyectoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Proyecto::create([
            'nombre_proyecto' => 'Sistema de Seguimiento de Emprendedores',
            'descripcion' => 'Proyecto principal para el seguimiento y gestión de emprendimientos.',
            'activo' => true,
            'informacion_general' => [
                'convocatorias' => 'Abiertas para nuevos emprendedores',
                'emprendimientos' => 'Más de 50 emprendimientos activos'
            ]
        ]);
    }
}
