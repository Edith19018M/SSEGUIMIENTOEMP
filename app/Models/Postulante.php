<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Postulante extends Model
{
    protected $table = 'postulantes';

    protected $fillable = [
        'tipo', 'tipo_registro',
        'nombre', 'apellidos', 'edad', 'sexo', 'ci', 'celular',
        'correo', 'correo_acceso', 'contrasena',
        'carrera', 'año_estudio', 'direccion', 'instituto', 'idea_negocio',
        'emprendimiento_id', 'emp_nombre', 'emp_categoria_id',
        'emp_region_id', 'emp_sector_rubro', 'emp_direccion',
    ];

    protected $hidden = ['contrasena'];

    public function emprendimientoExistente(): BelongsTo
    {
        return $this->belongsTo(Emprendimiento::class, 'emprendimiento_id', 'id_emprendimiento');
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(CategoriaEmprendimiento::class, 'emp_categoria_id', 'id_categoria');
    }

    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class, 'emp_region_id', 'id_region');
    }

    /** Región efectiva: la del emprendimiento existente o la nueva seleccionada */
    public function getRegionEfectivaAttribute(): ?Region
    {
        if ($this->tipo_registro === 'existente' && $this->emprendimientoExistente) {
            return $this->emprendimientoExistente->region;
        }
        return $this->region;
    }

    /** Técnico asignado a la región efectiva */
    public function getTecnicoAttribute(): ?Usuario
    {
        $region = $this->region_efectiva;
        if (!$region) return null;
        return Usuario::whereHas('rol', fn($q) => $q->where('nombre_rol', Usuario::ROLE_TECNICO))
            ->where(function ($q) use ($region) {
                $q->where('region_id', $region->id_region)
                  ->orWhereHas('regiones', fn($r) => $r->where('regiones.id_region', $region->id_region));
            })->first();
    }
}
