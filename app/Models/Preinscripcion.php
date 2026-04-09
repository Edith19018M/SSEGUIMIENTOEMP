<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Preinscripcion extends Model
{
    use SoftDeletes;
    protected $table = 'preinscripciones';
    protected $primaryKey = 'id_preinscripcion';
    protected $fillable = [
        'nombre',
        'apellido',
        'correo',
        'telefono',
        'ci',
        'carrera',
        'año_estudio',
        'nombre_emprendimiento',
        'descripcion_emprendimiento',
        'sector_rubro',
        'categoria_id',
        'region_id',
        'municipio_id',
        'direccion',
        'edad',
        'sexo',
        'instituto',
        'participaste_feria',
        'modalidad',
        'integrantes_grupo',
        'motivacion',
        'rol_solicitado',
        'estado',
        'comentarios_validacion',
        'validado_por',
        'fecha_validacion'
    ];

    protected $casts = [
        'fecha_validacion' => 'datetime',
    ];

    /**
     * Obtiene el nombre completo
     */
    public function getNombreCompletoAttribute(): string
    {
        return trim("{$this->nombre} {$this->apellido}");
    }

    /**
     * Obtiene las iniciales para el avatar
     */
    public function getInicialesAttribute(): string
    {
        $inicial_nombre = substr($this->nombre, 0, 1);
        $inicial_apellido = $this->apellido ? substr($this->apellido, 0, 1) : '';
        return strtoupper($inicial_nombre . $inicial_apellido);
    }

    /**
     * Relación: La preinscripción fue validada por un usuario
     */
    public function validador(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'validado_por', 'id_usuario');
    }

    /**
     * Relación: Categoría de emprendimiento
     */
    public function categoria(): BelongsTo
    {
        return $this->belongsTo(CategoriaEmprendimiento::class, 'categoria_id', 'id_categoria');
    }

    /**
     * Relación: Región
     */
    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class, 'region_id', 'id_region');
    }

    /**
     * Relación: Municipio
     */
    public function municipio(): BelongsTo
    {
        return $this->belongsTo(Municipio::class, 'municipio_id', 'id_municipio');
    }

    /**
     * Scopes
     */
    public function scopePendientes($query)
    {
        return $query->where('estado', 'pendiente');
    }

    public function scopeValidadas($query)
    {
        return $query->where('estado', 'validado');
    }

    public function scopeRechazadas($query)
    {
        return $query->where('estado', 'rechazado');
    }

    public function scopeConvertidas($query)
    {
        return $query->where('estado', 'convertido');
    }
}
