<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Rechazado extends Model
{
    protected $table = 'rechazados';

    protected $fillable = [
        'correo_acceso', 'nombre', 'tipo', 'region_id', 'rechazado_por_id',
    ];

    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class, 'region_id', 'id_region');
    }

    public function rechazadoPor(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'rechazado_por_id', 'id_usuario');
    }
}
