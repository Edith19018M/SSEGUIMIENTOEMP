@extends('layouts.emprendedor')

@section('title', 'Mi Incubación')
@section('titulo', 'Mi Incubación')
@section('breadcrumb')
    <li class="breadcrumb-item active">Mi Incubación</li>
@endsection

@section('content')
@php $inc = $usuario->emprendimientoIncubacion; @endphp

<div class="row">
    {{-- Datos personales --}}
    <div class="col-md-5">
        <div class="card card-outline card-purple">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-user-graduate mr-1"></i> Mis Datos</h3>
                <div class="card-tools">
                    <a href="{{ route('incubado.editar') }}" class="btn btn-sm btn-outline-warning">
                        <i class="fas fa-edit"></i> Editar
                    </a>
                </div>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-5">Nombre</dt>
                    <dd class="col-sm-7">{{ $usuario->nombre }}</dd>

                    <dt class="col-sm-5">Correo</dt>
                    <dd class="col-sm-7">{{ $usuario->correo }}</dd>

                    <dt class="col-sm-5">Teléfono</dt>
                    <dd class="col-sm-7">{{ $usuario->telefono ?? '—' }}</dd>

                    <dt class="col-sm-5">Instituto</dt>
                    <dd class="col-sm-7">{{ $usuario->instituto ?? '—' }}</dd>
                </dl>
            </div>
        </div>
    </div>

    {{-- Info de la incubación --}}
    <div class="col-md-7">
        <div class="card card-outline card-warning">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-lightbulb mr-1"></i> Mi Incubación</h3>
            </div>
            <div class="card-body">
                @if($inc)
                    <dl class="row mb-0">
                        <dt class="col-sm-4">Nombre</dt>
                        <dd class="col-sm-8"><strong>{{ $inc->nombre }}</strong></dd>

                        <dt class="col-sm-4">Estado</dt>
                        <dd class="col-sm-8">
                            <span class="badge badge-warning">{{ ucfirst($inc->estado_proceso ?? '—') }}</span>
                        </dd>

                        <dt class="col-sm-4">Región</dt>
                        <dd class="col-sm-8">{{ $inc->region?->nombre_region ?? '—' }}</dd>

                        <dt class="col-sm-4">Proyecto</dt>
                        <dd class="col-sm-8">{{ $inc->region?->proyecto?->nombre_proyecto ?? '—' }}</dd>
                    </dl>

                    @if($usuario->idea_negocio)
                    <hr>
                    <p class="mb-0" style="white-space:pre-wrap;">{{ $usuario->idea_negocio }}</p>
                    @endif
                @else
                    <p class="text-muted mb-0">No tienes una incubación vinculada aún.</p>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Compañeros de incubación --}}
@if($companeros->isNotEmpty())
<div class="card card-outline card-info">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-users mr-1"></i> Compañeros de Incubación</h3>
    </div>
    <div class="card-body p-0">
        <table class="table table-sm mb-0">
            <thead class="thead-light"><tr><th>Nombre</th><th>Correo</th><th>Instituto</th></tr></thead>
            <tbody>
                @foreach($companeros as $c)
                <tr>
                    <td>{{ $c->nombre }}</td>
                    <td>{{ $c->correo }}</td>
                    <td>{{ $c->instituto ?? '—' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

{{-- Asesorías recibidas --}}
@php $asesorias = $inc?->asesorias ?? collect(); @endphp
<div class="card card-outline card-success">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-handshake mr-1"></i> Mis Asesorías</h3>
        <div class="card-tools">
            <a href="{{ route('asesorias.formulario') }}" class="btn btn-sm btn-success">
                <i class="fas fa-plus"></i> Nueva Asesoría
            </a>
        </div>
    </div>
    <div class="card-body p-0">
        @if($asesorias->isEmpty())
            <p class="text-muted p-3 mb-0">Aún no tienes asesorías registradas.</p>
        @else
            <table class="table table-sm table-hover mb-0">
                <thead class="thead-light">
                    <tr><th>Fecha</th><th>Tipo</th><th>Temática</th><th>Compromisos</th><th></th></tr>
                </thead>
                <tbody>
                    @foreach($asesorias->sortByDesc('fecha') as $asesoria)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($asesoria->fecha)->format('d/m/Y') }}</td>
                        <td>{{ $asesoria->tipo }}</td>
                        <td>{{ Str::limit($asesoria->tematica, 50) }}</td>
                        <td><span class="badge badge-secondary">{{ $asesoria->compromisos->count() }}</span></td>
                        <td><a href="/asesorias/{{ $asesoria->id_asesoria }}" class="btn btn-xs btn-outline-info">Ver</a></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>

{{-- Otras incubaciones del proyecto --}}
@if($otrasIncubaciones->isNotEmpty())
<div class="card card-outline card-secondary">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-sitemap mr-1"></i>
            Otras Incubaciones del Proyecto
            <small class="text-muted ml-2">{{ $inc?->region?->proyecto?->nombre_proyecto }}</small>
        </h3>
    </div>
    <div class="card-body p-0">
        <table class="table table-sm mb-0">
            <thead class="thead-light"><tr><th>Nombre</th><th>Región</th><th>Estado</th></tr></thead>
            <tbody>
                @foreach($otrasIncubaciones as $otra)
                <tr>
                    <td>{{ $otra->nombre }}</td>
                    <td>{{ $otra->region?->nombre_region ?? '—' }}</td>
                    <td><span class="badge badge-secondary">{{ ucfirst($otra->estado_proceso ?? '—') }}</span></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

@endsection
