<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Emprendedor extends Model
{
    use SoftDeletes;

    protected $table = 'emprendedores';
    protected $primaryKey = 'id_emprendedor';
    protected $fillable = [
        'codigo',
        'secuencial_dept',
        'id_emprendimiento',
        'nombre',
        'apellidos',
        'edad',
        'sexo',
        'ci',
        'celular',
        'correo',
        'direccion',
        'carrera',
        'año_estudio',
        'estado',
    ];

    // Estados válidos
    const ESTADOS = ['activo', 'inactivo', 'abandono', 'egresado'];

    public function getEstadoBadgeAttribute(): string
    {
        return match($this->estado) {
            'activo'   => 'success',
            'inactivo' => 'secondary',
            'abandono' => 'danger',
            'egresado' => 'info',
            default    => 'secondary',
        };
    }

    /**
     * Relación: Un emprendedor pertenece a un emprendimiento (1:N)
     */
    public function emprendimiento(): BelongsTo
    {
        return $this->belongsTo(Emprendimiento::class, 'id_emprendimiento', 'id_emprendimiento');
    }

    /**
     * Relación: Un emprendedor puede tener un usuario de acceso
     */
    public function usuario(): HasOne
    {
        return $this->hasOne(Usuario::class, 'emprendedor_id', 'id_emprendedor');
    }
}
