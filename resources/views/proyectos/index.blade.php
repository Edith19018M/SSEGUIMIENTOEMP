@extends('layouts.app')

@section('title', 'Proyectos')
@section('titulo', 'Gestión de Proyectos')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="/dashboard">Inicio</a></li>
    <li class="breadcrumb-item active">Proyectos</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-outline card-primary">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-project-diagram mr-1"></i> Proyectos</h3>
                <div class="card-tools">
                    <a href="{{ route('proyectos.create') }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-plus"></i> Nuevo Proyecto
                    </a>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm table-hover mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Descripción</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($proyectos as $proyecto)
                                <tr>
                                    <td>{{ $proyecto->id_proyecto }}</td>
                                    <td>{{ $proyecto->nombre_proyecto }}</td>
                                    <td>{{ $proyecto->descripcion }}</td>
                                    <td>
                                        <span class="badge badge-{{ $proyecto->activo ? 'success' : 'secondary' }}">
                                            {{ $proyecto->activo ? 'Activo' : 'Inactivo' }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('proyectos.show', $proyecto) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('proyectos.edit', $proyecto) }}" class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('proyectos.destroy', $proyecto) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Está seguro de eliminar este proyecto?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">No hay proyectos registrados</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($proyectos->hasPages())
            <div class="card-footer">
                {{ $proyectos->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection