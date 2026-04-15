<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Region extends Model
{
    protected $table = 'regiones';
    protected $primaryKey = 'id_region';
    protected $fillable = ['nombre_region', 'id_proyecto'];

    public function proyecto()
    {
        return $this->belongsTo(Proyecto::class, 'id_proyecto', 'id_proyecto');
    }

    public function municipios(): HasMany
    {
        return $this->hasMany(Municipio::class, 'id_region', 'id_region');
    }

    public function usuarios(): HasMany
    {
        return $this->hasMany(Usuario::class, 'region_id', 'id_region');
    }

    public function usuariosAsignados()
    {
        return $this->belongsToMany(Usuario::class, 'usuario_region', 'id_region', 'id_usuario');
    }

    public function tecnicos()
    {
        return $this->belongsToMany(Usuario::class, 'usuario_region', 'id_region', 'id_usuario')
            ->whereHas('rol', fn($q) => $q->where('nombre_rol', Usuario::ROLE_TECNICO));
    }

    public function emprendimientos()
    {
        return $this->hasMany(\App\Models\Emprendimiento::class, 'region_id', 'id_region');
    }
}
