@extends('layouts.app')

@section('title', 'Revisar Postulación')
@section('titulo', 'Revisar Postulación')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="/postulaciones">Postulaciones</a></li>
    <li class="breadcrumb-item active">Revisar</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-6">
        {{-- Datos personales --}}
        <div class="card card-outline card-info">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-user mr-1"></i> {{ $postulante->nombre }} {{ $postulante->apellidos }}
                    <span class="badge badge-{{ $postulante->tipo === 'emprendedor' ? 'primary' : 'purple' }} ml-2">
                        {{ ucfirst($postulante->tipo) }}
                    </span>
                </h3>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-5">Correo / Acceso</dt>
                    <dd class="col-sm-7">{{ $postulante->correo_acceso }}</dd>

                    <dt class="col-sm-5">C.I.</dt>
                    <dd class="col-sm-7">{{ $postulante->ci ?? '—' }}</dd>

                    <dt class="col-sm-5">Edad / Sexo</dt>
                    <dd class="col-sm-7">{{ $postulante->edad ?? '—' }} / {{ $postulante->sexo ?? '—' }}</dd>

                    <dt class="col-sm-5">Celular</dt>
                    <dd class="col-sm-7">{{ $postulante->celular ?? '—' }}</dd>

                    <dt class="col-sm-5">Instituto</dt>
                    <dd class="col-sm-7">{{ $postulante->instituto ?? '—' }}</dd>

                    <dt class="col-sm-5">Carrera</dt>
                    <dd class="col-sm-7">{{ $postulante->carrera ?? '—' }}</dd>

                    <dt class="col-sm-5">Año Estudio</dt>
                    <dd class="col-sm-7">{{ $postulante->año_estudio ?? '—' }}</dd>

                    <dt class="col-sm-5">Dirección</dt>
                    <dd class="col-sm-7">{{ $postulante->direccion ?? '—' }}</dd>

                    @if($postulante->idea_negocio)
                    <dt class="col-sm-5">Idea de Negocio</dt>
                    <dd class="col-sm-7"><small>{{ $postulante->idea_negocio }}</small></dd>
                    @endif

                    <dt class="col-sm-5">Solicitado el</dt>
                    <dd class="col-sm-7">{{ $postulante->created_at->format('d/m/Y H:i') }}</dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        {{-- Datos del emprendimiento --}}
        <div class="card card-outline card-warning">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-rocket mr-1"></i>
                    @if($postulante->tipo_registro === 'existente') Emprendimiento Existente @else Nuevo Emprendimiento @endif
                </h3>
            </div>
            <div class="card-body">
                @if($postulante->tipo_registro === 'existente')
                    @php $emp = $postulante->emprendimientoExistente; @endphp
                    <dl class="row mb-0">
                        <dt class="col-sm-5">Nombre</dt>
                        <dd class="col-sm-7">{{ $emp?->nombre ?? '—' }}</dd>
                        <dt class="col-sm-5">Región</dt>
                        <dd class="col-sm-7">{{ $emp?->region?->nombre_region ?? '—' }}</dd>
                        <dt class="col-sm-5">Proyecto</dt>
                        <dd class="col-sm-7">{{ $emp?->region?->proyecto?->nombre_proyecto ?? '—' }}</dd>
                    </dl>
                @else
                    <dl class="row mb-0">
                        <dt class="col-sm-5">Nombre</dt>
                        <dd class="col-sm-7"><strong>{{ $postulante->emp_nombre }}</strong></dd>
                        <dt class="col-sm-5">Categoría</dt>
                        <dd class="col-sm-7">{{ $postulante->categoria?->nombre_categoria ?? '—' }}</dd>
                        <dt class="col-sm-5">Región</dt>
                        <dd class="col-sm-7">{{ $postulante->region?->nombre_region ?? '—' }}</dd>
                        <dt class="col-sm-5">Proyecto</dt>
                        <dd class="col-sm-7">{{ $postulante->region?->proyecto?->nombre_proyecto ?? '—' }}</dd>
                        <dt class="col-sm-5">Sector / Rubro</dt>
                        <dd class="col-sm-7">{{ $postulante->emp_sector_rubro ?? '—' }}</dd>
                        <dt class="col-sm-5">Dirección</dt>
                        <dd class="col-sm-7">{{ $postulante->emp_direccion ?? '—' }}</dd>
                    </dl>
                @endif
            </div>
        </div>

        {{-- Acciones --}}
        <div class="card card-outline card-success">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-gavel mr-1"></i> Decisión</h3></div>
            <div class="card-body">
                {{-- APROBAR --}}
                <form action="{{ route('postulaciones.aprobar', $postulante->id) }}" method="POST" class="mb-3">
                    @csrf
                    @if($postulante->tipo_registro === 'nuevo')
                    <div class="form-group">
                        <label>Estado inicial del emprendimiento <span class="text-danger">*</span></label>
                        <select name="estado_proceso" class="form-control" required>
                            <option value="pendiente">Pendiente</option>
                            <option value="activo" selected>Activo</option>
                            <option value="finalizado">Finalizado</option>
                        </select>
                    </div>
                    @else
                        <input type="hidden" name="estado_proceso" value="activo">
                    @endif
                    <button type="submit" class="btn btn-success btn-block"
                            onclick="return confirm('¿Aprobar esta postulación? Se creará el usuario y emprendimiento.')">
                        <i class="fas fa-check mr-1"></i> Aprobar Postulación
                    </button>
                </form>

                {{-- RECHAZAR --}}
                <form action="{{ route('postulaciones.rechazar', $postulante->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-block"
                            onclick="return confirm('¿Rechazar esta postulación?')">
                        <i class="fas fa-times mr-1"></i> Rechazar Postulación
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<a href="/postulaciones" class="btn btn-secondary"><i class="fas fa-arrow-left mr-1"></i> Volver</a>
@endsection
