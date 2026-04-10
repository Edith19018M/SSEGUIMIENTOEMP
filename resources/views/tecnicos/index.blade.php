@extends('layouts.app')

@section('title', 'Técnicos')
@section('titulo', 'Técnicos')
@section('breadcrumb')
    <li class="breadcrumb-item active">Técnicos</li>
@endsection

@section('content')
<div class="card card-outline card-info">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-user-cog mr-1"></i> Lista de Técnicos</h3>
        <div class="card-tools">
            <a href="{{ route('usuarios.create') }}" class="btn btn-sm btn-primary">
                <i class="fas fa-plus"></i> Nuevo Técnico
            </a>
        </div>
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
                        <th>Regiones asignadas</th>
                        <th>Estado</th>
                        <th class="text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tecnicos as $t)
                    <tr>
                        <td>{{ $t->id_usuario }}</td>
                        <td>{{ $t->nombre_completo }}</td>
                        <td>{{ $t->correo }}</td>
                        <td>
                            @forelse($t->regiones as $reg)
                                <span class="badge badge-info mr-1">{{ $reg->nombre_region }}</span>
                            @empty
                                <span class="text-muted">Sin asignar</span>
                            @endforelse
                        </td>
                        <td>
                            <span class="badge badge-{{ $t->activo ? 'success' : 'secondary' }}">
                                {{ $t->activo ? 'Activo' : 'Inactivo' }}
                            </span>
                        </td>
                        <td class="text-right">
                            <a href="{{ route('users.show', $t->id_usuario) }}" class="btn btn-xs btn-info">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('users.edit', $t->id_usuario) }}" class="btn btn-xs btn-warning">
                                <i class="fas fa-edit"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted">No hay técnicos registrados.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $tecnicos->links() }}
    </div>
</div>
@endsection
