@extends('layouts.app')

@section('title', 'Incubados')
@section('titulo', 'Incubados')
@section('breadcrumb')
    <li class="breadcrumb-item active">Incubados</li>
@endsection

@section('content')
<div class="card card-outline card-warning">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-seedling mr-1"></i> Lista de Incubados</h3>
    </div>
    <div class="card-body">
        <form method="GET" class="mb-3">
            <div class="input-group">
                <input type="text" name="busqueda" class="form-control" placeholder="Buscar por nombre o correo..."
                       value="{{ request('busqueda') }}">
                <div class="input-group-append">
                    <button class="btn btn-default" type="submit"><i class="fas fa-search"></i></button>
                </div>
            </div>
        </form>
        <div class="table-responsive">
            <table class="table table-sm table-hover">
                <thead class="thead-light">
                    <tr>
                        <th>#</th>
                        <th>Nombre</th>
                        <th>Correo</th>
                        <th>Incubación (proyecto)</th>
                        <th>Estado</th>
                        <th class="text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($incubados as $i)
                    <tr>
                        <td>{{ $i->id_usuario }}</td>
                        <td>{{ $i->nombre_completo }}</td>
                        <td>{{ $i->correo }}</td>
                        <td>
                            @if($i->emprendimientoIncubacion)
                                {{ $i->emprendimientoIncubacion->nombre }}
                                @if($i->emprendimientoIncubacion->region)
                                    <small class="text-muted">({{ $i->emprendimientoIncubacion->region->nombre_region }})</small>
                                @endif
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge badge-{{ $i->activo ? 'success' : 'secondary' }}">
                                {{ $i->activo ? 'Activo' : 'Inactivo' }}
                            </span>
                        </td>
                        <td class="text-right">
                            <a href="{{ route('users.show', $i->id_usuario) }}" class="btn btn-xs btn-info">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted">No hay incubados registrados.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $incubados->links() }}
    </div>
</div>
@endsection
