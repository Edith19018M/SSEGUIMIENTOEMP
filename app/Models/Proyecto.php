<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proyecto extends Model
{
    protected $table = 'proyectos';
    protected $primaryKey = 'id_proyecto';
    protected $fillable = [
        'nombre_proyecto',
        'descripcion',
        'activo',
        'informacion_general'
    ];
    protected $casts = [
        'activo' => 'boolean',
        'informacion_general' => 'array'
    ];

    // Relaciones
    public function regionales()
    {
        return $this->hasMany(Region::class, 'id_proyecto');
    }

    public function municipios()
    {
        return $this->hasManyThrough(
            Municipio::class,
            Region::class,
            'id_proyecto',
            'id_region',
            'id_proyecto',
            'id_region'
        );
    }

    public function usuarios()
    {
        return $this->hasManyThrough(Usuario::class, Region::class, 'id_proyecto', 'id_region');
    }

    public function emprendimientos()
    {
        $municipioIds = $this->municipios()->pluck('id_municipio');

        return Emprendimiento::whereIn('municipio_id', $municipioIds);
    }
}
