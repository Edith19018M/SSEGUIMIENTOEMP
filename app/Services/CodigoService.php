<?php

namespace App\Services;

use App\Models\Emprendedor;

class CodigoService
{
    /**
     * Genera un código puramente numérico y único para un emprendedor/incubado.
     * Formato: {número_secuencial_global}
     * Ejemplo: 1, 2, 3, 42
     *
     * @return array{string, int}  [codigo, secuencial]
     */
    public function generarCodigo(int $emprendimientoId, string $prefijo = 'E'): array
    {
        // lockForUpdate() previene race conditions dentro de DB::transaction()
        $maxSec = Emprendedor::withTrashed()
            ->lockForUpdate()
            ->max('secuencial_dept') ?? 0;

        $secuencial = $maxSec + 1;
        $codigo     = (string) $secuencial;

        // Garantía adicional de unicidad
        while (Emprendedor::withTrashed()->where('codigo', $codigo)->lockForUpdate()->exists()) {
            $secuencial++;
            $codigo = (string) $secuencial;
        }

        return [$codigo, $secuencial];
    }
}
