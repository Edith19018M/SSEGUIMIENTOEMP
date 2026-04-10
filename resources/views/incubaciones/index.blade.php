@extends('layouts.app')

@section('title', 'Incubaciones')
@section('titulo', 'Incubaciones')
@section('breadcrumb')
    <li class="breadcrumb-item active">Incubaciones</li>
@endsection

@section('content')
<div class="card card-outline card-warning">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-lightbulb mr-1"></i> Incubaciones</h3>
        <div class="card-tools d-flex align-items-center">
            <form method="GET" class="d-inline-flex align-items-center mr-2">
                <div class="input-group input-group-sm">
                    <input type="text" name="busqueda" class="form-control" placeholder="Buscar por nombre..."
                           value="{{ request('busqueda') }}">
                    <div class="input-group-append">
                        <button class="btn btn-default" type="submit"><i class="fas fa-search"></i></button>
                        @if(request('busqueda'))
                            <a href="/incubaciones" class="btn btn-default"><i class="fas fa-times"></i></a>
                        @endif
                    </div>
                </div>
            </form>
            @if(auth()->user()->esTecnico() || auth()->user()->esCoordinador() || auth()->user()->esAdmin())
            <a href="{{ route('incubaciones.create') }}" class="btn btn-sm btn-warning">
                <i class="fas fa-plus"></i> Nueva
            </a>
            @endif
        </div>
    </div>
    <div class="card-body p-0">
        @if($agrupadas->isEmpty())
            <p class="text-center text-muted py-4">
                <i class="fas fa-inbox fa-2x d-block mb-2"></i>
                No hay incubaciones registradas.
            </p>
        @else
            @foreach($agrupadas as $nombreProyecto => $porRegion)
                {{-- Cabecera de Proyecto --}}
                <div class="bg-light border-bottom px-3 py-2 d-flex align-items-center">
                    <i class="fas fa-folder-open text-warning mr-2"></i>
                    <strong class="text-warning">Proyecto: {{ $nombreProyecto }}</strong>
                </div>

                @foreach($porRegion as $nombreRegion => $incs)
                    {{-- Cabecera de Región --}}
                    <div class="bg-white border-bottom px-4 py-1">
                        <small class="text-muted"><i class="fas fa-map-marker-alt mr-1"></i> Región: <strong>{{ $nombreRegion }}</strong></small>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-sm table-hover mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>#</th>
                                    <th>Nombre</th>
                                    <th>Categoría</th>
                                    <th>Estado</th>
                                    <th class="text-center">Integrantes</th>
                                    <th class="text-right">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($incs as $inc)
                                <tr>
                                    <td>{{ $inc->id_emprendimiento }}</td>
                                    <td>{{ $inc->nombre }}</td>
                                    <td>{{ $inc->categoria->nombre_categoria ?? '—' }}</td>
                                    <td>
                                        <span class="badge badge-{{ $inc->estado_proceso === 'activo' ? 'success' : ($inc->estado_proceso === 'finalizado' ? 'info' : 'warning') }}">
                                            {{ ucfirst($inc->estado_proceso ?? 'pendiente') }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge badge-secondary">{{ $inc->emprendedores->count() }}</span>
                                    </td>
                                    <td class="text-right">
                                        <a href="/emprendimientos/{{ $inc->id_emprendimiento }}" class="btn btn-xs btn-info">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        @if(auth()->user()->esCoordinador() || auth()->user()->esAdmin())
                                        <a href="/incubados/{{ $inc->id_emprendimiento }}/promover" class="btn btn-xs btn-success" title="Promover a Emprendedor">
                                            <i class="fas fa-level-up-alt"></i>
                                        </a>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endforeach
            @endforeach
        @endif
    </div>
    <div class="card-footer text-muted">
        Total: {{ $agrupadas->flatten(2)->count() }} incubación(es)
    </div>
</div>
@endsection
