<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class Usuario extends Authenticatable
{
    use HasApiTokens;

    protected $table = 'usuarios';
    protected $primaryKey = 'id_usuario';
    protected $fillable = [
        'nombre',
        'apellido',
        'correo',
        'contraseña',
        'foto_perfil',
        'telefono',
        'biografia',
        'rol_id',
        'region_id',
        'municipio_id',
        'emprendedor_id',
        'ultimo_login',
        'token_recuperacion',
        'fecha_expiration_token'
    ];
    protected $hidden = ['contraseña'];
    protected $dates = ['ultimo_login', 'fecha_expiration_token'];

    /**
     * Get the password for authentication
     */
    public function getAuthPassword()
    {
        return $this->contraseña;
    }

    /**
     * Get the column name for the "remember me" token
     */
    public function getRememberTokenName()
    {
        return null; // No usamos remember tokens
    }

    /**
     * Obtiene el nombre completo del usuario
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
     * Obtiene la URL de la foto o retorna null
     */
    public function getFotoUrlAttribute(): ?string
    {
        if ($this->foto_perfil && file_exists(storage_path("app/public/{$this->foto_perfil}"))) {
            return asset("storage/{$this->foto_perfil}");
        }
        return null;
    }

    /**
     * Relación: Un usuario pertenece a un rol
     */
    public function rol(): BelongsTo
    {
        return $this->belongsTo(Rol::class, 'rol_id', 'id_rol');
    }

    /**
     * Relación: Un usuario pertenece a una región
     */
    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class, 'region_id', 'id_region');
    }

    /**
     * Relación: Un usuario pertenece a un municipio
     */
    public function municipio(): BelongsTo
    {
        return $this->belongsTo(Municipio::class, 'municipio_id', 'id_municipio');
    }

    /**
     * Relación: Un usuario con rol Emprendedor está vinculado a un emprendedor
     */
    public function emprendedor(): BelongsTo
    {
        return $this->belongsTo(Emprendedor::class, 'emprendedor_id', 'id_emprendedor');
    }
}
