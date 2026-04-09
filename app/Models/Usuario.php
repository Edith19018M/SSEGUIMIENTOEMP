<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class Usuario extends Authenticatable
{
    use HasApiTokens, SoftDeletes;

    protected $table      = 'usuarios';
    protected $primaryKey = 'id_usuario';

    protected $fillable = [
        'nombre',
        'apellido',
        'correo',
        'contraseña',
        'activo',
        'foto_perfil',
        'telefono',
        'biografia',
        'rol_id',
        'region_id',
        'municipio_id',
        'emprendedor_id',
        'emprendimiento_id',
        'idea_negocio',
        'en_incubacion',
        'instituto',
        'ultimo_login',
        'token_recuperacion',
        'token_expires_at',
        'debe_cambiar_contrasena',
    ];

    protected $hidden = ['contraseña', 'remember_token'];

    protected $casts = [
        'activo'                   => 'boolean',
        'debe_cambiar_contrasena'  => 'boolean',
        'ultimo_login'             => 'datetime',
        'token_expires_at'   => 'datetime',
    ];

    // ── Constantes de rol ────────────────────────────────────────────────
    const ROLE_ADMIN        = 'Administrador';
    const ROLE_COORDINADOR  = 'Coordinador';
    const ROLE_TECNICO      = 'Técnico';
    const ROLE_EMPRENDEDOR  = 'Emprendedor';
    const ROLE_INCUBADO     = 'Incubado';

    // ── Helpers de rol ──────────────────────────────────────────────────
    public function esAdmin(): bool        { return $this->rol?->nombre_rol === self::ROLE_ADMIN; }
    public function esCoordinador(): bool  { return $this->rol?->nombre_rol === self::ROLE_COORDINADOR; }
    public function esTecnico(): bool      { return $this->rol?->nombre_rol === self::ROLE_TECNICO; }
    public function esEmprendedor(): bool  { return $this->rol?->nombre_rol === self::ROLE_EMPRENDEDOR; }
    public function esIncubado(): bool     { return $this->rol?->nombre_rol === self::ROLE_INCUBADO; }

    public function estaActivo(): bool
    {
        return $this->activo && !$this->trashed();
    }

    // ── Auth ────────────────────────────────────────────────────────────
    public function getAuthPassword()
    {
        return $this->contraseña;
    }

    // ── Accessors ───────────────────────────────────────────────────────
    public function getNombreCompletoAttribute(): string
    {
        return trim("{$this->nombre} {$this->apellido}");
    }

    public function getInicialesAttribute(): string
    {
        $n = substr($this->nombre ?? '', 0, 1);
        $a = $this->apellido ? substr($this->apellido, 0, 1) : '';
        return strtoupper($n . $a);
    }

    public function getFotoUrlAttribute(): ?string
    {
        if ($this->foto_perfil && file_exists(storage_path("app/public/{$this->foto_perfil}"))) {
            return asset("storage/{$this->foto_perfil}");
        }
        return null;
    }

    // ── Relaciones ──────────────────────────────────────────────────────
    public function rol(): BelongsTo
    {
        return $this->belongsTo(Rol::class, 'rol_id', 'id_rol');
    }

    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class, 'region_id', 'id_region');
    }

    public function municipio(): BelongsTo
    {
        return $this->belongsTo(Municipio::class, 'municipio_id', 'id_municipio');
    }

    public function emprendedor(): BelongsTo
    {
        return $this->belongsTo(Emprendedor::class, 'emprendedor_id', 'id_emprendedor');
    }

    public function emprendimientoIncubacion(): BelongsTo
    {
        return $this->belongsTo(Emprendimiento::class, 'emprendimiento_id', 'id_emprendimiento');
    }

    public function regiones()
    {
        return $this->belongsToMany(Region::class, 'usuario_region', 'id_usuario', 'id_region');
    }

    /**
     * Devuelve el id_proyecto "madre" del usuario según su rol:
     * - Técnico:      primer proyecto de sus regiones asignadas
     * - Emprendedor:  proyecto de la región del emprendimiento al que pertenece
     * - Incubado:     proyecto de la región del incubamiento al que pertenece
     * - Admin/Coord:  null (ven todo)
     */
    public function proyectoMadreId(): ?int
    {
        if ($this->esTecnico()) {
            return $this->regiones()->with('proyecto')->first()?->id_proyecto;
        }

        if ($this->esEmprendedor()) {
            return $this->emprendedor?->emprendimiento?->region?->id_proyecto;
        }

        if ($this->esIncubado()) {
            return $this->emprendimientoIncubacion?->region?->id_proyecto;
        }

        return null;
    }
}
