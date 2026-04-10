@extends('layouts.app')

@section('title', 'Nueva Asesoría')
@section('titulo', 'Nueva Asesoría')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="/asesorias">Asesorías</a></li>
    <li class="breadcrumb-item active">Nueva</li>
@endsection

@section('content')
@php
$tiposAsesoria = [
    'plan_de_negocio' => 'PLAN DE NEGOCIO',
    'at__productivo'  => 'AT. PRODUCTIVO',
    'at__comercial'   => 'AT. COMERCIAL',
    'at__de_gestion'  => 'AT. DE GESTION',
    'mentoring'       => 'MENTORING',
];
$tematicasDisponibles = [
    'identificaci_n_de_producto_servicio' => 'Identificación de producto/servicio',
    'producci_n_de_producto_servicio'     => 'Producción de producto/servicio',
    'producci_n_mas_limpia'               => 'Producción mas limpia',
    'envasado_o_etiiquetado'              => 'Envasado o etiquetado',
    'gestion_de_personal'                 => 'Gestión de personal',
    'estudio_de_mercado'                  => 'Estudio de mercado',
    'articulaci_n_comercial'              => 'Articulación comercial',
    'comercio_electr_nico'                => 'Comercio electrónico',
    'marketing'                           => 'Marketing',
    'impuestos_tributaci_n'               => 'Impuestos - Tributación',
    'capital_semilla'                     => 'Capital Semilla',
    'formalizaci_n_y_normativa'           => 'Formalización y normativa',
    'contabilidad'                        => 'Contabilidad',
    'calculo_de_ingresos_y_costos'        => 'Cálculo de ingresos y costos',
    'calculo_de_inversi_n'                => 'Cálculo de inversión',
    'an_lisis_financiero_eeff'            => 'Análisis financiero (EEFF)',
];
$estadosCompromiso = [
    'suspendido'   => 'Suspendido',
    'espera'       => 'Espera',
    'no_realizado' => 'No realizado',
    'en_proceso'   => 'En proceso',
    'ejecutado'    => 'Ejecutado',
];
$selEmpId = old('id_emprendimiento') ?? request('emprendimiento_id');
$tematicasOld = old('tematica', []);
if (is_string($tematicasOld)) {
    $tematicasOld = array_map('trim', explode('|', $tematicasOld));
}
@endphp

<form action="/asesorias" method="POST" id="form-asesoria">
    @csrf

    {{-- ══════════════════════════════════════════════
         SECCIÓN 1: ID + HORARIO
    ══════════════════════════════════════════════ --}}
    <div class="card card-outline card-secondary mb-3">
        <div class="card-header"><h3 class="card-title"><i class="fas fa-clock mr-1"></i> Identificación y Horario</h3></div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Emprendimiento <span class="text-danger">*</span></label>
                        <select name="id_emprendimiento" id="select-emprendimiento"
                                class="form-control @error('id_emprendimiento') is-invalid @enderror"
                                data-search-url="{{ route('buscar.emprendimientos') }}"
                                data-placeholder="— Buscar emprendimiento —"
                                required>
                            <option value=""></option>
                            @if($selEmpId)
                                @php $selEmp = \App\Models\Emprendimiento::with('emprendedores')->find($selEmpId) @endphp
                                @if($selEmp)
                                    <option value="{{ $selEmp->id_emprendimiento }}" selected>{{ $selEmp->nombre }}</option>
                                @endif
                            @endif
                        </select>
                        @error('id_emprendimiento')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label>Fecha <span class="text-danger">*</span></label>
                        <input type="date" name="fecha" value="{{ old('fecha', today()->toDateString()) }}"
                               class="form-control @error('fecha') is-invalid @enderror" required>
                        @error('fecha')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Hora Inicio <span class="text-danger">*</span></label>
                        <input type="time" name="hora_inicio" value="{{ old('hora_inicio') }}"
                               class="form-control @error('hora_inicio') is-invalid @enderror" required>
                        @error('hora_inicio')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Hora Final <span class="text-danger">*</span></label>
                        <input type="time" name="hora_fin" value="{{ old('hora_fin') }}"
                               class="form-control @error('hora_fin') is-invalid @enderror" required>
                        @error('hora_fin')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════
         SECCIÓN 2: REGISTRO DE ASESORÍA (nombres auto-llenados)
    ══════════════════════════════════════════════ --}}
    <div class="card card-outline card-info mb-3">
        <div class="card-header"><h3 class="card-title"><i class="fas fa-id-card mr-1"></i> Registro de Asesoría</h3></div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Nombre del Emprendimiento</label>
                        <input type="text" id="nombre-emprendimiento" class="form-control"
                               value="{{ isset($selEmp) ? $selEmp->nombre : '' }}" readonly placeholder="— Auto-llenado —">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Emprendedor Principal</label>
                        <input type="text" id="emprendedor-1" name="emp_nombre_1" class="form-control"
                               value="{{ old('emp_nombre_1', isset($selEmp) ? trim(optional($selEmp->emprendedores->first())->nombre . ' ' . optional($selEmp->emprendedores->first())->apellidos) : '') }}"
                               placeholder="— Auto-llenado —" readonly>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Emprendedor 2 <small class="text-muted">(opcional)</small></label>
                        <input type="text" id="emprendedor-2" name="emp_nombre_2" class="form-control"
                               value="{{ old('emp_nombre_2', isset($selEmp) ? trim(optional($selEmp->emprendedores->skip(1)->first())->nombre . ' ' . optional($selEmp->emprendedores->skip(1)->first())->apellidos) : '') }}"
                               placeholder="— Auto-llenado —" readonly>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════
         SECCIÓN 3: SEGUIMIENTO A ASESORÍA ANTERIOR
    ══════════════════════════════════════════════ --}}
    <div class="card card-outline card-warning mb-3">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-history mr-1"></i> Seguimiento a Asesoría Anterior</h3>
            <div class="card-tools">
                <small class="text-muted">Compromisos pendientes del emprendimiento</small>
            </div>
        </div>
        <div class="card-body p-0">
            <div id="seguimiento-cargando" class="text-center py-3 text-muted" style="display:none;">
                <i class="fas fa-spinner fa-spin mr-1"></i> Cargando compromisos anteriores...
            </div>
            <div id="seguimiento-vacio" class="text-center py-3 text-muted">
                <i class="fas fa-info-circle mr-1"></i> Seleccione un emprendimiento para ver compromisos pendientes.
            </div>
            <table class="table table-sm mb-0" id="tabla-seguimiento" style="display:none;">
                <thead class="thead-light">
                    <tr>
                        <th>Actividad</th>
                        <th>Responsable</th>
                        <th>Fecha</th>
                        <th style="width:160px;">Estado</th>
                    </tr>
                </thead>
                <tbody id="body-seguimiento"></tbody>
            </table>
            <div id="seguimiento-sin-pendientes" class="text-center py-3 text-success" style="display:none;">
                <i class="fas fa-check-circle mr-1"></i> No hay compromisos pendientes de asesorías anteriores.
            </div>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════
         SECCIÓN 4: TIPO DE ASESORÍA
    ══════════════════════════════════════════════ --}}
    <div class="card card-outline card-primary mb-3">
        <div class="card-header"><h3 class="card-title"><i class="fas fa-tag mr-1"></i> Tipo de Asesoría</h3></div>
        <div class="card-body">
            <div class="d-flex flex-wrap">
                @foreach($tiposAsesoria as $val => $label)
                <div class="form-check form-check-inline mr-4 mb-2">
                    <input class="form-check-input" type="radio" name="tipo"
                           id="tipo_{{ $val }}" value="{{ $val }}"
                           {{ old('tipo') == $val ? 'checked' : '' }} required>
                    <label class="form-check-label font-weight-bold" for="tipo_{{ $val }}">{{ $label }}</label>
                </div>
                @endforeach
            </div>
            @error('tipo')<span class="text-danger small">{{ $message }}</span>@enderror
        </div>
    </div>

    {{-- ══════════════════════════════════════════════
         SECCIÓN 5: TEMÁTICA
    ══════════════════════════════════════════════ --}}
    <div class="card card-outline card-info mb-3">
        <div class="card-header"><h3 class="card-title"><i class="fas fa-list-ul mr-1"></i> Temática <small class="text-muted">(una o varias)</small></h3></div>
        <div class="card-body">
            <div class="row">
                @foreach($tematicasDisponibles as $val => $label)
                <div class="col-md-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="tematica[]"
                               id="tem_{{ $loop->index }}" value="{{ $val }}"
                               {{ in_array($val, $tematicasOld) ? 'checked' : '' }}>
                        <label class="form-check-label" for="tem_{{ $loop->index }}">{{ $label }}</label>
                    </div>
                </div>
                @endforeach
                <div class="col-md-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="tematica[]"
                               id="tem_otro" value="otro"
                               {{ in_array('otro', $tematicasOld) ? 'checked' : '' }}
                               onchange="document.getElementById('tematica-otro-texto').style.display = this.checked ? '' : 'none'">
                        <label class="form-check-label" for="tem_otro">Otro</label>
                    </div>
                </div>
            </div>
            <div class="mt-2" id="tematica-otro-texto" style="{{ in_array('otro', $tematicasOld) ? '' : 'display:none' }}">
                <input type="text" name="tematica_otro" value="{{ old('tematica_otro') }}"
                       class="form-control" placeholder="Especifique la temática...">
            </div>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════
         SECCIÓN 6: DESCRIPCIÓN
    ══════════════════════════════════════════════ --}}
    <div class="card card-outline card-secondary mb-3">
        <div class="card-header"><h3 class="card-title"><i class="fas fa-align-left mr-1"></i> Breve Descripción de la Asesoría</h3></div>
        <div class="card-body">
            <textarea name="descripcion" class="form-control" rows="4"
                      placeholder="Describir brevemente lo desarrollado en la asesoría...">{{ old('descripcion') }}</textarea>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════
         SECCIÓN 7: COMPROMISOS
    ══════════════════════════════════════════════ --}}
    <div class="card card-outline card-success mb-3">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-tasks mr-1"></i> Compromisos</h3>
            <div class="card-tools">
                <button type="button" class="btn btn-sm btn-success" onclick="agregarCompromiso()">
                    <i class="fas fa-plus mr-1"></i> Agregar fila
                </button>
            </div>
        </div>
        <div class="card-body p-0">
            <table class="table table-sm mb-0">
                <thead class="thead-light">
                    <tr>
                        <th>Actividad <span class="text-danger">*</span></th>
                        <th style="width:180px;">Responsable <span class="text-danger">*</span></th>
                        <th style="width:150px;">Fecha <span class="text-danger">*</span></th>
                        <th style="width:40px;"></th>
                    </tr>
                </thead>
                <tbody id="body-compromisos">
                    @if(old('compromisos'))
                        @foreach(old('compromisos') as $i => $c)
                        <tr>
                            <td><input type="text" name="compromisos[{{ $i }}][actividad]"
                                       value="{{ $c['actividad'] ?? '' }}" class="form-control form-control-sm" required></td>
                            <td><input type="text" name="compromisos[{{ $i }}][responsable]"
                                       value="{{ $c['responsable'] ?? '' }}" class="form-control form-control-sm" required></td>
                            <td><input type="date" name="compromisos[{{ $i }}][fecha]"
                                       value="{{ $c['fecha'] ?? '' }}" class="form-control form-control-sm" required></td>
                            <td><button type="button" class="btn btn-xs btn-outline-danger"
                                        onclick="this.closest('tr').remove()"><i class="fas fa-times"></i></button></td>
                        </tr>
                        @endforeach
                    @else
                        <tr id="fila-plantilla-0">
                            <td><input type="text" name="compromisos[0][actividad]" class="form-control form-control-sm" required></td>
                            <td><input type="text" name="compromisos[0][responsable]" class="form-control form-control-sm" required></td>
                            <td><input type="date" name="compromisos[0][fecha]" class="form-control form-control-sm" required></td>
                            <td><button type="button" class="btn btn-xs btn-outline-danger"
                                        onclick="this.closest('tr').remove()"><i class="fas fa-times"></i></button></td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════
         SECCIÓN 8: OBSERVACIONES
    ══════════════════════════════════════════════ --}}
    <div class="card card-outline card-secondary mb-3">
        <div class="card-header"><h3 class="card-title"><i class="fas fa-comment-alt mr-1"></i> Observaciones</h3></div>
        <div class="card-body">
            <textarea name="observaciones" class="form-control" rows="3"
                      placeholder="Observaciones adicionales...">{{ old('observaciones') }}</textarea>
        </div>
    </div>

    <div class="d-flex justify-content-between mb-4">
        <a href="/asesorias" class="btn btn-secondary"><i class="fas fa-times mr-1"></i> Cancelar</a>
        <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Guardar Asesoría</button>
    </div>
</form>

@push('scripts')
<script>
const urlEmprendedores  = '{{ route("buscar.emprendedores.porEmprendimiento", ["emprendimientoId" => "__ID__"]) }}';
const urlCompromisos    = '{{ route("compromisos.pendientes", ["emprendimientoId" => "__ID__"]) }}';
const estadosOpts = @json([
    'suspendido'   => 'Suspendido',
    'espera'       => 'Espera',
    'no_realizado' => 'No realizado',
    'en_proceso'   => 'En proceso',
    'ejecutado'    => 'Ejecutado',
]);

let compromisoIdx = {{ old('compromisos') ? count(old('compromisos')) : 1 }};

function agregarCompromiso() {
    const tbody = document.getElementById('body-compromisos');
    const i = compromisoIdx++;
    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td><input type="text" name="compromisos[${i}][actividad]" class="form-control form-control-sm" required></td>
        <td><input type="text" name="compromisos[${i}][responsable]" class="form-control form-control-sm" required></td>
        <td><input type="date" name="compromisos[${i}][fecha]" class="form-control form-control-sm" required></td>
        <td><button type="button" class="btn btn-xs btn-outline-danger" onclick="this.closest('tr').remove()"><i class="fas fa-times"></i></button></td>
    `;
    tbody.appendChild(tr);
}

function cargarDatosEmprendimiento(empId) {
    if (!empId) {
        document.getElementById('nombre-emprendimiento').value = '';
        document.getElementById('emprendedor-1').value = '';
        document.getElementById('emprendedor-2').value = '';
        mostrarEstadoSeguimiento('vacio');
        return;
    }

    // Cargar emprendedores
    fetch(urlEmprendedores.replace('__ID__', empId))
        .then(r => r.json())
        .then(data => {
            const emps = data.emprendedores || [];
            document.getElementById('emprendedor-1').value = emps[0]?.nombre ?? '';
            document.getElementById('emprendedor-2').value = emps[1]?.nombre ?? '';
        });

    // Cargar nombre del emprendimiento desde el select
    const sel = document.getElementById('select-emprendimiento');
    const opt = sel.options[sel.selectedIndex];
    document.getElementById('nombre-emprendimiento').value = opt ? opt.text : '';

    // Cargar compromisos pendientes
    mostrarEstadoSeguimiento('cargando');
    fetch(urlCompromisos.replace('__ID__', empId))
        .then(r => r.json())
        .then(data => {
            const comps = data.compromisos || [];
            const tbody = document.getElementById('body-seguimiento');
            tbody.innerHTML = '';
            if (comps.length === 0) {
                mostrarEstadoSeguimiento('sin-pendientes');
                return;
            }
            comps.forEach(c => {
                const optsHtml = Object.entries(estadosOpts).map(([v, l]) =>
                    `<option value="${v}" ${c.estado === v ? 'selected' : ''}>${l}</option>`
                ).join('');
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>${escHtml(c.actividad)}<input type="hidden" name="compromisos_prev[${c.id_compromiso}][id]" value="${c.id_compromiso}"></td>
                    <td>${escHtml(c.responsable)}</td>
                    <td>${escHtml(c.fecha ?? '')}</td>
                    <td>
                        <select name="compromisos_prev[${c.id_compromiso}][estado]" class="form-control form-control-sm">
                            ${optsHtml}
                        </select>
                    </td>
                `;
                tbody.appendChild(tr);
            });
            mostrarEstadoSeguimiento('tabla');
        });
}

function mostrarEstadoSeguimiento(estado) {
    document.getElementById('seguimiento-cargando').style.display      = estado === 'cargando'      ? '' : 'none';
    document.getElementById('seguimiento-vacio').style.display          = estado === 'vacio'          ? '' : 'none';
    document.getElementById('tabla-seguimiento').style.display          = estado === 'tabla'          ? '' : 'none';
    document.getElementById('seguimiento-sin-pendientes').style.display = estado === 'sin-pendientes' ? '' : 'none';
}

function escHtml(str) {
    const d = document.createElement('div');
    d.appendChild(document.createTextNode(str));
    return d.innerHTML;
}

// Escuchar cambios en el select de emprendimiento (Select2)
document.addEventListener('DOMContentLoaded', function () {
    const sel = document.getElementById('select-emprendimiento');
    if (sel) {
        $(sel).on('select2:select select2:unselect', function (e) {
            cargarDatosEmprendimiento(e.params?.data?.id ?? '');
        });
        // Pre-cargar si hay valor
        if (sel.value) {
            cargarDatosEmprendimiento(sel.value);
        }
    }
});
</script>
@endpush
@endsection
