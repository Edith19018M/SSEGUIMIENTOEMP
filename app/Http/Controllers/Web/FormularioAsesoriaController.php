<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Asesoria;
use App\Models\CompromisoAsesoria;
use App\Models\Emprendimiento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FormularioAsesoriaController extends Controller
{
    /**
     * Muestra el formulario de asesoría (reemplazo del formulario KoboToolbox).
     */
    public function create()
    {
        $usuario = auth()->user();
        $emprendimientoPreseleccionado = null;

        if ($usuario->esEmprendedor()) {
            $emprendimientoPreseleccionado = $usuario->emprendedor?->id_emprendimiento;
        } elseif ($usuario->esIncubado()) {
            $emprendimientoPreseleccionado = $usuario->emprendimiento_id;
        }

        $compromisosPendientes = $emprendimientoPreseleccionado
            ? CompromisoAsesoria::whereHas('asesoria', fn($q) =>
                    $q->where('id_emprendimiento', $emprendimientoPreseleccionado)
                )
                ->where('estado', '!=', 'ejecutado')
                ->with('asesoria:id_asesoria,fecha')
                ->orderBy('fecha')
                ->get()
            : collect();

        return view('asesorias.formulario', compact('emprendimientoPreseleccionado', 'compromisosPendientes'));
    }

    /**
     * Procesa y guarda el formulario de asesoría directamente en el sistema.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_emprendimiento'   => 'required|exists:emprendimientos,id_emprendimiento',
            'fecha'               => 'required|date',
            'hora_inicio'         => 'required',
            'hora_fin'            => 'required',
            'nombre_participante_2' => 'required|string|max:255',
            'nombre_participante_3' => 'nullable|string|max:255',
            'tipo'                => 'required|string|max:100',
            'tematica'            => 'required|array|min:1',
            'tematica.*'          => 'string',
            'tematica_otro'       => 'nullable|string|max:255',
            'descripcion'         => 'nullable|string',
            'observaciones'       => 'nullable|string',
            // Seguimiento a asesoría anterior
            'seguimiento_id_compromiso'   => 'nullable|array',
            'seguimiento_id_compromiso.*' => 'nullable|integer',
            'seguimiento_actividad'       => 'nullable|array',
            'seguimiento_actividad.*'     => 'nullable|string|max:500',
            'seguimiento_estado'          => 'nullable|array',
            'seguimiento_estado.*'        => 'nullable|string|max:100',
            // Compromisos nuevos
            'compromiso_actividad'    => 'nullable|array',
            'compromiso_actividad.*'  => 'nullable|string|max:500',
            'compromiso_responsable'  => 'nullable|array',
            'compromiso_responsable.*'=> 'nullable|string|max:255',
            'compromiso_fecha'        => 'nullable|array',
            'compromiso_fecha.*'      => 'nullable|date',
        ]);

        DB::transaction(function () use ($request) {

            // === Construir campo TEMATICA ===
            $tematicas = $request->tematica ?? [];
            if ($request->filled('tematica_otro')) {
                $tematicas[] = 'Otro: ' . $request->tematica_otro;
            }
            $tematicaStr = implode(' | ', array_map('strtoupper', $tematicas));

            // === Construir campo OBSERVACIONES (incluye participantes) ===
            $obs = "PARTICIPANTES:\n";
            $obs .= "- " . $request->nombre_participante_2 . "\n";
            if ($request->filled('nombre_participante_3')) {
                $obs .= "- " . $request->nombre_participante_3 . "\n";
            }
            if ($request->filled('observaciones')) {
                $obs .= "\nOBSERVACIONES:\n" . $request->observaciones;
            }

            // === Crear Asesoría ===
            $asesoria = Asesoria::create([
                'id_emprendimiento' => $request->id_emprendimiento,
                'fecha'             => $request->fecha,
                'hora_inicio'       => $request->hora_inicio,
                'hora_fin'          => $request->hora_fin,
                'tipo'              => $request->tipo,
                'tematica'          => $tematicaStr,
                'descripcion'       => $request->descripcion,
                'observaciones'     => $obs,
            ]);

            // === Seguimiento a Asesoría Anterior ===
            // Si el compromiso tiene id_compromiso → actualizar estado en el original.
            // Si no tiene id (fila manual) → crear nuevo registro de seguimiento.
            $segIds         = $request->seguimiento_id_compromiso ?? [];
            $segActividades = $request->seguimiento_actividad ?? [];
            $segEstados     = $request->seguimiento_estado ?? [];

            foreach ($segActividades as $i => $actividad) {
                $estado = $segEstados[$i] ?? 'pendiente';
                $idComp = $segIds[$i] ?? null;

                if ($idComp) {
                    // Actualizar estado del compromiso original
                    CompromisoAsesoria::where('id_compromiso', $idComp)->update(['estado' => $estado]);
                } elseif (!empty(trim($actividad ?? ''))) {
                    // Fila manual sin id
                    CompromisoAsesoria::create([
                        'id_asesoria' => $asesoria->id_asesoria,
                        'actividad'   => '[Seguimiento anterior] ' . $actividad,
                        'responsable' => 'Sin especificar',
                        'fecha'       => $request->fecha,
                        'estado'      => $estado,
                    ]);
                }
            }

            // === Crear compromisos: Nuevos compromisos ===
            $cmpActividades  = $request->compromiso_actividad ?? [];
            $cmpResponsables = $request->compromiso_responsable ?? [];
            $cmpFechas       = $request->compromiso_fecha ?? [];

            foreach ($cmpActividades as $i => $actividad) {
                if (empty(trim($actividad ?? ''))) continue;

                CompromisoAsesoria::create([
                    'id_asesoria' => $asesoria->id_asesoria,
                    'actividad'   => $actividad,
                    'responsable' => !empty($cmpResponsables[$i]) ? $cmpResponsables[$i] : 'Sin especificar',
                    'fecha'       => !empty($cmpFechas[$i]) ? $cmpFechas[$i] : $request->fecha,
                    'estado'      => 'pendiente',
                ]);
            }

            session(['ultima_asesoria_id' => $asesoria->id_asesoria]);
        });

        $id = session('ultima_asesoria_id');

        $usuario = auth()->user();
        if ($usuario->esEmprendedor()) {
            return redirect('/mi-perfil')->with('success', 'Asesoría registrada exitosamente.');
        }
        if ($usuario->esIncubado()) {
            return redirect('/mi-incubacion')->with('success', 'Asesoría registrada exitosamente.');
        }

        return redirect('/asesorias/' . $id)
            ->with('success', 'Asesoría registrada exitosamente.');
    }
}
