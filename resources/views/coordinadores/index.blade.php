@extends('layouts.app')

@section('title', 'Coordinadores')
@section('titulo', 'Coordinadores')
@section('breadcrumb')
    <li class="breadcrumb-item active">Coordinadores</li>
@endsection

@section('content')
<div class="card card-outline card-danger">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-user-tie mr-1"></i> Lista de Coordinadores</h3>
        <div class="card-tools">
            <a href="{{ route('usuarios.create') }}" class="btn btn-sm btn-danger">
                <i class="fas fa-plus"></i> Nuevo Coordinador
            </a>
        </div>
    </div>
    <div class="card-body">
        <form method="GET" class="mb-3">
            <div class="input-group">
                <input type="text" name="busqueda" class="form-control"
                       placeholder="Buscar por nombre o correo..."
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
                        <th>Región</th>
                        <th>Estado</th>
                        <th class="text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($coordinadores as $c)
                    <tr>
                        <td>{{ $c->id_usuario }}</td>
                        <td>{{ $c->nombre }}</td>
                        <td>{{ $c->correo }}</td>
                        <td>{{ $c->region?->nombre_region ?? '—' }}</td>
                        <td>
                            <span class="badge badge-{{ $c->activo ? 'success' : 'secondary' }}">
                                {{ $c->activo ? 'Activo' : 'Inactivo' }}
                            </span>
                        </td>
                        <td class="text-right">
                            <a href="{{ route('users.show', $c->id_usuario) }}" class="btn btn-xs btn-info">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('users.edit', $c->id_usuario) }}" class="btn btn-xs btn-warning">
                                <i class="fas fa-edit"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted">No hay coordinadores registrados.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $coordinadores->links() }}
    </div>
</div>
@endsection
