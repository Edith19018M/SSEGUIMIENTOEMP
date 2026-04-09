@extends('layouts.app')

@section('title', 'Proyecto — ' . $proyecto->nombre_proyecto)
@section('titulo', 'Detalle del Proyecto')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="/dashboard">Inicio</a></li>
    <li class="breadcrumb-item"><a href="{{ route('proyectos.index') }}">Proyectos</a></li>
    <li class="breadcrumb-item active">{{ $proyecto->nombre_proyecto }}</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-outline card-primary">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title"><i class="fas fa-project-diagram mr-1"></i> {{ $proyecto->nombre_proyecto }}</h3>
                <a href="{{ route('proyectos.edit', $proyecto) }}" class="btn btn-sm btn-warning">
                    <i class="fas fa-edit"></i> Editar proyecto
                </a>
            </div>
            <div class="card-body">
                <p>{{ $proyecto->descripcion }}</p>
                <p>
                    <strong>Estado:</strong>
                    <span class="badge badge-{{ $proyecto->activo ? 'success' : 'secondary' }}">
                        {{ $proyecto->activo ? 'Activo' : 'Inactivo' }}
                    </span>
                </p>
                <p><strong>Regiones vinculadas:</strong> {{ $proyecto->regionales()->count() }}</p>
                <p><strong>Municipios vinculados:</strong> {{ $proyecto->municipios()->count() }}</p>
                <p><strong>Emprendimientos asociados:</strong> {{ $emprendimientos->count() }}</p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card card-outline card-info">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-store mr-1"></i> Emprendimientos del Proyecto</h3>
            </div>
            <div class="card-body p-0">
                @if($emprendimientos->isEmpty())
                    <div class="p-4 text-center text-muted">No hay emprendimientos asociados a este proyecto.</div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Emprendimiento</th>
                                    <th>Municipio / Región</th>
                                    <th>Emprendedores</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($emprendimientos as $emprendimiento)
                                    <tr>
                                        <td>{{ $emprendimiento->id_emprendimiento }}</td>
                                        <td>{{ $emprendimiento->nombre_emprendimiento }}</td>
                                        <td>
                                            {{ $emprendimiento->municipio?->nombre_municipio ?? 'N/A' }}
                                            / {{ $emprendimiento->municipio?->region?->nombre_region ?? 'N/A' }}
                                        </td>
                                        <td>{{ $emprendimiento->emprendedores->count() }}</td>
                                        <td>
                                            <a href="/emprendimientos/{{ $emprendimiento->id_emprendimiento }}" class="btn btn-sm btn-info">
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

@if($emprendimientos->isNotEmpty())
<div class="row">
    <div class="col-md-12">
        <div class="card card-outline card-success">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-users mr-1"></i> Emprendedores dentro de los emprendimientos</h3>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Emprendedor</th>
                                <th>Emprendimiento</th>
                                <th>Estado</th>
                                <th>Contacto</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($emprendimientos->flatMap->emprendedores as $emprendedor)
                                <tr>
                                    <td>{{ $emprendedor->id_emprendedor }}</td>
                                    <td>{{ $emprendedor->nombre }} {{ $emprendedor->apellidos }}</td>
                                    <td>{{ $emprendedor->emprendimiento?->nombre_emprendimiento ?? 'N/A' }}</td>
                                    <td>
                                        <span class="badge badge-{{ $emprendedor->estado_badge }}">
                                            {{ ucfirst($emprendedor->estado) }}
                                        </span>
                                    </td>
                                    <td>{{ $emprendedor->celular ?? $emprendedor->correo ?? 'Sin datos' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endsection