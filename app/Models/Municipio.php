<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Municipio extends Model
{
    protected $table = 'municipios';
    protected $primaryKey = 'id_municipio';
    protected $fillable = ['nombre_municipio', 'id_region'];

    /**
     * Relación: Un municipio pertenece a una región
     */
    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class, 'id_region', 'id_region');
    }

    /**
     * Relación: Un municipio tiene muchas preinscripciones
     */
    public function preinscripciones(): HasMany
    {
        return $this->hasMany(Preinscripcion::class, 'municipio_id', 'id_municipio');
    }
}
