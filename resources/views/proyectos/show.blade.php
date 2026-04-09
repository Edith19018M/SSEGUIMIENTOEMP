@extends('layouts.app')

@section('title', 'Proyecto — ' . $proyecto->nombre_proyecto)
@section('titulo', 'Detalle del Proyecto')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="/dashboard">Inicio</a></li>
    <li class="breadcrumb-item"><a href="{{ route('proyectos.index') }}">Proyectos</a></li>
    <li class="breadcrumb-item active">{{ $proyecto->nombre_proyecto }}</li>
@endsection

@section('content')

{{-- Cabecera del proyecto --}}
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card card-outline card-primary">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title"><i class="fas fa-project-diagram mr-1"></i> {{ $proyecto->nombre_proyecto }}</h3>
                @if(auth()->user()->esAdmin())
                <a href="{{ route('proyectos.edit', $proyecto) }}" class="btn btn-sm btn-warning">
                    <i class="fas fa-edit"></i> Editar proyecto
                </a>
                @endif
            </div>
            <div class="card-body">
                @if($proyecto->descripcion)
                    <p>{{ $proyecto->descripcion }}</p>
                @endif
                <div class="row">
                    <div class="col-md-3">
                        <strong>Estado:</strong>
                        <span class="badge badge-{{ $proyecto->activo ? 'success' : 'secondary' }}">
                            {{ $proyecto->activo ? 'Activo' : 'Inactivo' }}
                        </span>
                    </div>
                    <div class="col-md-3">
                        <strong>Regiones:</strong> {{ $regiones->count() }}
                    </div>
                    <div class="col-md-3">
                        <strong>Emprendimientos:</strong>
                        {{ $regiones->sum('emprendimientos_reales') }}
                    </div>
                    <div class="col-md-3">
                        <strong>Incubamientos:</strong>
                        {{ $regiones->sum('incubamientos') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- CEMSE → Proyecto → Regiones --}}
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card card-outline card-success">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title"><i class="fas fa-map-marked-alt mr-1"></i> Regiones del Proyecto</h3>
                @if(auth()->user()->esAdmin() || auth()->user()->esCoordinador())
                <a href="{{ route('regiones.create') }}?proyecto={{ $proyecto->id_proyecto }}" class="btn btn-sm btn-success">
                    <i class="fas fa-plus"></i> Nueva Región
                </a>
                @endif
            </div>
            <div class="card-body p-0">
                @if($regiones->isEmpty())
                    <div class="p-4 text-center text-muted">Este proyecto no tiene regiones asignadas.</div>
                @else
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>Región</th>
                                <th>Municipios</th>
                                <th>Técnicos</th>
                                <th>Emprendimientos</th>
                                <th>Incubamientos</th>
                                <th class="text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($regiones as $region)
                            <tr>
                                <td>{{ $region->nombre_region }}</td>
                                <td>{{ $region->municipios_count }}</td>
                                <td>{{ $region->tecnicos_count }}</td>
                                <td>
                                    <span class="badge badge-info">{{ $region->emprendimientos_reales }}</span>
                                </td>
                                <td>
                                    <span class="badge badge-warning">{{ $region->incubamientos }}</span>
                                </td>
                                <td class="text-right">
                                    <a href="{{ route('regiones.show', $region->id_region) }}" class="btn btn-xs btn-info">
                                        <i class="fas fa-eye"></i> Ver
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Emprendimientos del proyecto --}}
<div class="row">
    <div class="col-md-12">
        <div class="card card-outline card-info">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-rocket mr-1"></i> Emprendimientos del Proyecto</h3>
            </div>
            <div class="card-body p-0">
                @if($emprendimientos->isEmpty())
                    <div class="p-4 text-center text-muted">No hay emprendimientos asociados a este proyecto.</div>
                @else
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>Nombre</th>
                                <th>Tipo</th>
                                <th>Municipio / Región</th>
                                <th>Integrantes</th>
                                <th class="text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($emprendimientos as $emp)
                            <tr>
                                <td>{{ $emp->nombre }}</td>
                                <td>
                                    @if($emp->es_idea)
                                        <span class="badge badge-warning">Incubamiento</span>
                                    @else
                                        <span class="badge badge-success">Emprendimiento</span>
                                    @endif
                                </td>
                                <td>
                                    {{ $emp->municipio?->nombre_municipio ?? '—' }}
                                    @if($emp->municipio?->region)
                                        / {{ $emp->municipio->region->nombre_region }}
                                    @endif
                                </td>
                                <td>{{ $emp->emprendedores->count() }}</td>
                                <td class="text-right">
                                    <a href="/emprendimientos/{{ $emp->id_emprendimiento }}" class="btn btn-xs btn-info">
                                        <i class="fas fa-eye"></i> Ver
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection
