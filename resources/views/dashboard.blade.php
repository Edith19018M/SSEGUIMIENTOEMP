@extends('layouts.app')

@section('title', 'Dashboard')
@section('titulo', 'Dashboard')
@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')
@php $dashboardUsuario = $usuario ?? auth()->user(); @endphp

{{-- ═══════════════════════════════════════════════════════════
     DASHBOARD TÉCNICO: regiones asignadas + estadísticas propias
     ══════════════════════════════════════════════════════════ --}}
@if($dashboardUsuario->esTecnico())

<div class="row mb-4">
    <div class="col-md-12">
        <div class="card card-outline card-primary">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-user-tie mr-1"></i> Mi Panel — Técnico</h3>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    @if($dashboardUsuario->foto_url)
                        <img src="{{ $dashboardUsuario->foto_url }}" class="img-circle mr-3" width="60" height="60" style="object-fit:cover;">
                    @else
                        <div class="img-circle bg-primary d-flex align-items-center justify-content-center mr-3" style="width:60px;height:60px;color:white;font-weight:bold;font-size:22px;">
                            {{ $dashboardUsuario->iniciales }}
                        </div>
                    @endif
                    <div>
                        <h4 class="mb-0">¡Bienvenido, {{ $dashboardUsuario->nombre }}!</h4>
                        <small class="text-muted">Técnico · {{ now()->format('d/m/Y') }}</small>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="info-box bg-info">
                            <span class="info-box-icon"><i class="fas fa-rocket"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text text-white">Emprendimientos</span>
                                <span class="info-box-number text-white">{{ $stats['emprendimientos'] ?? 0 }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-box bg-success">
                            <span class="info-box-icon"><i class="fas fa-clipboard-check"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text text-white">Seguimientos</span>
                                <span class="info-box-number text-white">{{ $stats['seguimientos_emp'] ?? 0 }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-box bg-warning">
                            <span class="info-box-icon"><i class="fas fa-comments"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Asesorías</span>
                                <span class="info-box-number">{{ $stats['asesorias'] ?? 0 }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Regiones asignadas --}}
@if(isset($regiones) && $regiones->count() > 0)
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card card-outline card-success">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-map-marked-alt mr-1"></i> Mis Regiones Asignadas</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach($regiones as $region)
                    <div class="col-md-4 mb-3">
                        <div class="card border-success h-100">
                            <div class="card-body">
                                <h5 class="card-title">
                                    <i class="fas fa-map-marker-alt text-success mr-1"></i>
                                    {{ $region->nombre_region }}
                                </h5>
                                @if($region->proyecto)
                                    <p class="card-text text-muted small mb-2">
                                        Proyecto: {{ $region->proyecto->nombre_proyecto }}
                                    </p>
                                @endif
                                <div class="d-flex justify-content-between">
                                    <span class="badge badge-info">{{ $region->emprendimientos_reales }} emprendimientos</span>
                                    <span class="badge badge-warning">{{ $region->incubamientos }} incubamientos</span>
                                </div>
                            </div>
                            <div class="card-footer text-right p-2">
                                <a href="/emprendimientos?region={{ $region->id_region }}" class="btn btn-sm btn-outline-success">Ver emprendimientos</a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@else
<div class="alert alert-warning">
    <i class="fas fa-exclamation-triangle mr-1"></i>
    No tienes regiones asignadas. Contacta a tu Coordinador para que te asigne una región.
</div>
@endif

{{-- Acceso rápido Técnico --}}
<div class="row mb-4">
    <div class="col-12">
        <div class="card card-outline card-secondary">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-link mr-1"></i> Acceso rápido</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 mb-2">
                        <a href="/emprendimientos" class="btn btn-block btn-primary">Emprendimientos</a>
                    </div>
                    <div class="col-md-3 mb-2">
                        <a href="/seguimientos-emprendimiento" class="btn btn-block btn-success">Seguimientos</a>
                    </div>
                    <div class="col-md-3 mb-2">
                        <a href="/preinscripciones" class="btn btn-block btn-info">Preinscripciones</a>
                    </div>
                    <div class="col-md-3 mb-2">
                        <a href="/emprendimientos/create" class="btn btn-block btn-warning">Nuevo Emprendimiento</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Últimos emprendimientos (Técnico) --}}
@if(isset($emprendimientos) && $emprendimientos->count() > 0)
<div class="row">
    <div class="col-md-12">
        <div class="card card-outline card-info">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-rocket mr-1"></i> Últimos Emprendimientos de mis Regiones</h3>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm table-hover mb-0">
                        <thead class="thead-light">
                            <tr><th>Nombre</th><th>Municipio</th><th>Estado</th></tr>
                        </thead>
                        <tbody>
                            @foreach($emprendimientos as $e)
                            <tr>
                                <td><a href="/emprendimientos/{{ $e->id_emprendimiento }}">{{ $e->nombre }}</a></td>
                                <td>{{ $e->municipio->nombre_municipio ?? '—' }}</td>
                                <td>
                                    <span class="badge badge-{{ $e->estado_proceso === 'activo' ? 'success' : 'warning' }}">
                                        {{ ucfirst($e->estado_proceso) }}
                                    </span>
                                </td>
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

@else
{{-- ═══════════════════════════════════════════════════════════
     DASHBOARD GENERAL: Admin / Coordinador / Emprendedor
     ══════════════════════════════════════════════════════════ --}}

<!-- Sección de Proyectos Activos -->
@if(isset($proyectos) && $proyectos->count() > 0)
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card card-outline card-success">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-project-diagram mr-1"></i> Proyectos Activos</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach($proyectos as $proyecto)
                    <div class="col-md-6 mb-3">
                        <div class="card border-success">
                            <div class="card-body">
                                <h5 class="card-title">{{ $proyecto->nombre_proyecto }}</h5>
                                <p class="card-text">{{ $proyecto->descripcion }}</p>
                                @if($proyecto->informacion_general)
                                    <div class="small text-muted">
                                        @if(isset($proyecto->informacion_general['convocatorias']))
                                            <p><strong>Convocatorias:</strong> {{ $proyecto->informacion_general['convocatorias'] }}</p>
                                        @endif
                                        @if(isset($proyecto->informacion_general['emprendimientos']))
                                            <p><strong>Emprendimientos:</strong> {{ $proyecto->informacion_general['emprendimientos'] }}</p>
                                        @endif
                                    </div>
                                @endif
                                <div class="mt-3">
                                    <span class="badge badge-info">{{ $proyecto->emprendimientos_count ?? 0 }} emprendimientos</span>
                                    <a href="{{ route('proyectos.show', ['proyecto' => $proyecto->id_proyecto]) }}" class="btn btn-sm btn-outline-success float-right">Ver emprendimientos</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<div class="row mb-4">
    <div class="col-md-12">
        <div class="card card-outline card-info">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-flask mr-1"></i> Preincubadora</h3>
            </div>
            <div class="card-body">
                <p class="mb-3">Registra nuevos emprendedores dentro de la preincubadora. Aquí puedes iniciar el proceso de preinscripción y gestión de candidatos antes de asignarlos a un emprendimiento formal.</p>
                <a href="{{ route('preinscripcion.create') }}" class="btn btn-primary">Registrar nuevo emprendedor</a>
            </div>
        </div>
    </div>
</div>

<!-- Sección de Bienvenida con Perfil -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card card-outline card-primary">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="mr-3">
                        @if($dashboardUsuario && $dashboardUsuario->foto_url)
                            <img src="{{ $dashboardUsuario->foto_url }}" alt="Foto de perfil" class="img-circle" width="80" height="80" style="object-fit: cover;">
                        @else
                            <div class="img-circle bg-primary d-flex align-items-center justify-content-center" style="width:80px; height:80px; color:white; font-weight:bold; font-size:28px;">
                                {{ $dashboardUsuario ? $dashboardUsuario->iniciales : 'U' }}
                            </div>
                        @endif
                    </div>
                    <div>
                        <h3 class="mb-1">¡Bienvenido{{ $dashboardUsuario ? ', ' . $dashboardUsuario->nombre : '' }}!</h3>
                        <p class="mb-0 text-muted">
                            {{ $dashboardUsuario && $dashboardUsuario->rol ? 'Rol: ' . $dashboardUsuario->rol->nombre_rol : 'Sistema de Seguimiento de Emprendedores' }}
                        </p>
                        <small class="text-muted">
                            {{ now()->format('l, d F Y') }}
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-12">
        <div class="card card-outline card-secondary">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-link mr-1"></i> Acceso rápido</h3>
            </div>
            <div class="card-body">
                @if($dashboardUsuario->esAdmin())
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <a href="/dashboard" class="btn btn-block btn-primary">Panel General</a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="/usuarios" class="btn btn-block btn-info">Usuarios</a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="/proyectos" class="btn btn-block btn-success">Proyectos</a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="/emprendimientos" class="btn btn-block btn-warning">Emprendimientos</a>
                        </div>
                    </div>
                @elseif($dashboardUsuario->esCoordinador())
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <a href="/emprendedores" class="btn btn-block btn-primary">Emprendedores</a>
                        </div>
                        <div class="col-md-4 mb-3">
                            <a href="/emprendimientos" class="btn btn-block btn-success">Emprendimientos</a>
                        </div>
                        <div class="col-md-4 mb-3">
                            <a href="/asesorias" class="btn btn-block btn-info">Asesorías</a>
                        </div>
                    </div>
                @elseif($dashboardUsuario->esTecnico())
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <a href="/seguimientos-emprendimiento" class="btn btn-block btn-primary">Seguimientos</a>
                        </div>
                        <div class="col-md-4 mb-3">
                            <a href="/emprendimientos" class="btn btn-block btn-success">Emprendimientos</a>
                        </div>
                        <div class="col-md-4 mb-3">
                            <a href="/profile" class="btn btn-block btn-info">Mi Perfil</a>
                        </div>
                    </div>
                @elseif($dashboardUsuario->esEmprendedor())
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <a href="/mi-perfil" class="btn btn-block btn-success">Mi Perfil</a>
                        </div>
                        <div class="col-md-6 mb-3">
                            <a href="/emprendimientos" class="btn btn-block btn-primary">Mis Emprendimientos</a>
                        </div>
                    </div>
                @elseif($dashboardUsuario->esIncubado())
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <a href="/mi-incubacion" class="btn btn-block btn-success">Mi Incubación</a>
                        </div>
                        <div class="col-md-6 mb-3">
                            <a href="/preinscripciones/crear" class="btn btn-block btn-primary">Preinscripción</a>
                        </div>
                    </div>
                @else
                    <p class="text-muted mb-0">Accede al sistema para ver tus opciones disponibles.</p>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>{{ $stats['emprendimientos'] }}</h3>
                <p>Emprendimientos</p>
            </div>
            <div class="icon"><i class="fas fa-rocket"></i></div>
            <a href="/emprendimientos" class="small-box-footer">Ver más <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>{{ $stats['emprendedores'] }}</h3>
                <p>Emprendedores</p>
            </div>
            <div class="icon"><i class="fas fa-users"></i></div>
            <a href="/emprendedores" class="small-box-footer">Ver más <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>{{ $stats['seguimientos_emp'] }}</h3>
                <p>Seguimientos</p>
            </div>
            <div class="icon"><i class="fas fa-clipboard-check"></i></div>
            <a href="/seguimientos-emprendimiento" class="small-box-footer">Ver más <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3>{{ $stats['usuarios'] }}</h3>
                <p>Usuarios</p>
            </div>
            <div class="icon"><i class="fas fa-user-shield"></i></div>
            <a href="/usuarios" class="small-box-footer">Ver más <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-4 col-6">
        <div class="info-box">
            <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-comments"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Asesorías</span>
                <span class="info-box-number">{{ $stats['asesorias'] }}</span>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card card-outline card-info">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-rocket mr-1"></i> Últimos Emprendimientos</h3>
                <div class="card-tools">
                    @if(auth()->user()->esAdmin() || auth()->user()->esCoordinador())
                    <a href="/emprendimientos/create" class="btn btn-sm btn-info">
                        <i class="fas fa-plus"></i> Nuevo
                    </a>
                    @endif
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm table-hover mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>Nombre</th>
                                <th>Categoría</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($emprendimientos as $e)
                                <tr>
                                    <td>
                                        <a href="/emprendimientos/{{ $e->id_emprendimiento }}" class="text-dark">{{ $e->nombre }}</a>
                                    </td>
                                    <td>{{ $e->categoria->nombre_categoria ?? '—' }}</td>
                                    <td>
                                        <span class="badge badge-{{ $e->estado_proceso === 'activo' ? 'success' : ($e->estado_proceso === 'finalizado' ? 'info' : 'warning') }}">
                                            {{ ucfirst($e->estado_proceso) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted">No hay emprendimientos registrados</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endif {{-- fin @else (no Técnico) --}}

@endsection

@push('styles')
<style>
    .card-outline.card-primary {
        border-color: #007bff !important;
    }
    .bg-primary {
        background-color: #007bff !important;
    }
</style>
@endpush
