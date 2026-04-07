<?php

namespace App\Services;

use App\Models\Emprendedor;
use App\Models\Emprendimiento;

class CodigoService
{
    private const DEPARTAMENTOS = [
        'la paz'     => 'LP',
        'cochabamba' => 'CBBA',
        'santa cruz' => 'SCZ',
        'oruro'      => 'OR',
        'potosí'     => 'PT',
        'potosi'     => 'PT',
        'chuquisaca' => 'SCR',
        'tarija'     => 'TJ',
        'beni'       => 'BN',
        'pando'      => 'PD',
    ];

    /**
     * Genera un código único departamental para un emprendedor.
     *
     * @param  int  $emprendimientoId
     * @return array{string, int}  [codigo, secuencial]
     */
    public function generarCodigo(int $emprendimientoId, string $prefijo = 'E'): array
    {
        $emprendimiento = Emprendimiento::with('municipio.region')->find($emprendimientoId);
        $regionNombre   = mb_strtolower(trim($emprendimiento?->municipio?->region?->nombre_region ?? ''));
        $abrev          = self::DEPARTAMENTOS[$regionNombre] ?? 'XX';

        $año = date('Y');

        // MAX por patrón de código: evita fallos si la cadena de relaciones tiene nulos
        $maxSec = Emprendedor::withTrashed()
            ->where('codigo', 'like', "%-{$año}{$abrev}%")
            ->max('secuencial_dept') ?? 0;

        $secuencial = $maxSec + 1;
        $codigo     = "{$prefijo}-{$año}{$abrev}{$secuencial}";

        // Garantía de unicidad ante colisiones residuales
        while (Emprendedor::withTrashed()->where('codigo', $codigo)->exists()) {
            $secuencial++;
            $codigo = "{$prefijo}-{$año}{$abrev}{$secuencial}";
        }

        return [$codigo, $secuencial];
    }
}
