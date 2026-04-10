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

    public function regionales()
    {
        return $this->hasMany(Region::class, 'id_proyecto');
    }

    public function usuarios()
    {
        return $this->hasManyThrough(Usuario::class, Region::class, 'id_proyecto', 'id_region');
    }

    public function emprendimientos()
    {
        return $this->hasManyThrough(
            Emprendimiento::class,
            Region::class,
            'id_proyecto',
            'region_id',
            'id_proyecto',
            'id_region'
        );
    }
}
