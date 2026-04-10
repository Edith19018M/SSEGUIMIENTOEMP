@extends('layouts.app')

@section('title', 'Postulaciones')
@section('titulo', 'Postulaciones Pendientes')
@section('breadcrumb')
    <li class="breadcrumb-item active">Postulaciones</li>
@endsection

@section('content')
<div class="card card-outline card-warning">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-user-clock mr-1"></i> Postulaciones Pendientes</h3>
        <div class="card-tools">
            <form method="GET" class="d-inline-flex">
                <input type="text" name="busqueda" class="form-control form-control-sm mr-2"
                       placeholder="Buscar..." value="{{ request('busqueda') }}">
                <button class="btn btn-sm btn-default"><i class="fas fa-search"></i></button>
            </form>
        </div>
    </div>
    <div class="card-body p-0">
        @if($postulantes->isEmpty())
            <p class="text-center text-muted py-4"><i class="fas fa-check-circle fa-2x d-block mb-2 text-success"></i> No hay postulaciones pendientes.</p>
        @else
        <table class="table table-sm table-hover mb-0">
            <thead class="thead-light">
                <tr>
                    <th>Nombre</th>
                    <th>Tipo</th>
                    <th>Emprendimiento</th>
                    <th>Región</th>
                    <th>Fecha</th>
                    <th class="text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($postulantes as $p)
                @php
                    $regionNombre = $p->tipo_registro === 'existente'
                        ? ($p->emprendimientoExistente?->region?->nombre_region ?? '—')
                        : ($p->region?->nombre_region ?? '—');
                    $empNombre = $p->tipo_registro === 'existente'
                        ? ($p->emprendimientoExistente?->nombre ?? '—')
                        : ('(Nuevo) ' . ($p->emp_nombre ?? '—'));
                @endphp
                <tr>
                    <td>
                        {{ $p->nombre }} {{ $p->apellidos }}
                        <br><small class="text-muted">{{ $p->correo_acceso }}</small>
                    </td>
                    <td>
                        <span class="badge badge-{{ $p->tipo === 'emprendedor' ? 'primary' : 'purple' }}">
                            {{ ucfirst($p->tipo) }}
                        </span>
                    </td>
                    <td>{{ $empNombre }}</td>
                    <td>{{ $regionNombre }}</td>
                    <td>{{ $p->created_at->format('d/m/Y') }}</td>
                    <td class="text-center">
                        <a href="{{ route('postulaciones.show', $p->id) }}" class="btn btn-xs btn-info">
                            <i class="fas fa-eye"></i> Revisar
                        </a>
                        @if(auth()->user()->esAdmin())
                        <form action="{{ route('postulaciones.destroy', $p->id) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('¿Eliminar esta postulación?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-xs btn-outline-danger"><i class="fas fa-trash"></i></button>
                        </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>
    <div class="card-footer">
        {{ $postulantes->links() }}
    </div>
</div>

@if(auth()->user()->esAdmin())
<div class="mt-2">
    <a href="{{ route('postulaciones.rechazados') }}" class="btn btn-sm btn-outline-danger">
        <i class="fas fa-times-circle mr-1"></i> Ver Rechazados
    </a>
</div>
@endif
@endsection
