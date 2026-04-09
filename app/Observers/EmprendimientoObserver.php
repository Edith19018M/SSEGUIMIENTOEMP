<?php

namespace App\Observers;

use App\Models\Emprendimiento;

/**
 * Propaga el soft-delete de un Emprendimiento a sus hijos directos,
 * evitando que queden registros huérfanos visibles en las listas.
 */
class EmprendimientoObserver
{
    public function deleted(Emprendimiento $emprendimiento): void
    {
        // Solo actuar en soft-delete (not forceDelete)
        if ($emprendimiento->isForceDeleting()) {
            return;
        }

        $emprendimiento->seguimientos()->each(fn($s) => $s->delete());
        $emprendimiento->asesorias()->each(fn($a) => $a->delete());
        $emprendimiento->productos()->each(fn($p) => $p->delete());
    }

    public function restored(Emprendimiento $emprendimiento): void
    {
        $emprendimiento->seguimientos()->withTrashed()->each(fn($s) => $s->restore());
        $emprendimiento->asesorias()->withTrashed()->each(fn($a) => $a->restore());
        $emprendimiento->productos()->withTrashed()->each(fn($p) => $p->restore());
    }
}
