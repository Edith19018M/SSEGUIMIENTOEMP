@extends('layouts.app')

@section('title', 'Usuarios')
@section('titulo', 'Gestión de Usuarios')
@section('breadcrumb')
    <li class="breadcrumb-item active">Usuarios</li>
@endsection

@section('content')
<div class="card card-outline card-info">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-users-cog mr-1"></i> Gestión de Usuarios</h3>
        <div class="card-tools d-flex flex-wrap gap-2">
            <form method="GET" action="/usuarios" class="d-flex flex-wrap gap-2 align-items-center mr-2">
                <div class="input-group input-group-sm flex-wrap" style="min-width:0;">
                    <input type="text" name="busqueda" value="{{ request('busqueda') }}" class="form-control min-w-0" placeholder="Buscar...">
                    <select name="rol_id" class="form-control ml-1 flex-shrink-0" style="min-width:130px">
                        <option value="">Todos los roles</option>
                        @foreach($roles as $rol)
                            <option value="{{ $rol->id_rol }}" {{ request('rol_id') == $rol->id_rol ? 'selected' : '' }}>
                                {{ $rol->nombre_rol }}
                            </option>
                        @endforeach
                    </select>
                    <div class="input-group-append">
                        <button class="btn btn-default" type="submit"><i class="fas fa-search"></i></button>
                        <a href="/usuarios" class="btn btn-default"><i class="fas fa-times"></i></a>
                    </div>
                </div>
            </form>
            <a href="/usuarios/create" class="btn btn-info btn-sm"><i class="fas fa-plus"></i> Nuevo</a>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover mb-0">
                <thead class="thead-light">
                    <tr>
                        <th>Avatar</th>
                        <th>Nombre</th>
                        <th>Correo</th>
                        <th>Rol</th>
                        <th>Región</th>
                        <th>Municipio</th>
                        <th class="text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($usuarios as $u)
                        <tr>
                            <td class="text-center">
                                @if($u->foto_url)
                                    <img src="{{ $u->foto_url }}" alt="Perfil" class="img-circle" width="40" height="40" style="object-fit: cover;">
                                @else
                                    <div class="img-circle bg-turquoise d-inline-flex align-items-center justify-content-center" style="width:40px; height:40px; color:white; font-weight:bold; font-size:14px;">
                                        {{ $u->iniciales }}
                                    </div>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $u->nombre_completo }}</strong>
                                @if($u->id_usuario == session('usuario_id'))
                                    <span class="badge badge-info ml-1">Tú</span>
                                @endif
                            </td>
                            <td>{{ $u->correo }}</td>
                            <td>
                                <span class="badge" style="background-color: #2CA6A4; color:white;">{{ $u->rol->nombre_rol ?? '—' }}</span>
                            </td>
                            <td>{{ $u->region->nombre_region ?? '—' }}</td>
                            <td>{{ $u->municipio->nombre_municipio ?? '—' }}</td>
                            <td class="text-right">
                                <a href="/usuarios/{{ $u->id_usuario }}" class="btn btn-sm btn-outline-info" title="Ver"><i class="fas fa-eye"></i></a>
                                <a href="/usuarios/{{ $u->id_usuario }}/edit" class="btn btn-sm btn-outline-warning" title="Editar"><i class="fas fa-edit"></i></a>
                                @if($u->id_usuario != session('usuario_id') && auth()->user()->rol->nombre_rol === 'Super Admin')
                                    <form action="/usuarios/{{ $u->id_usuario }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('¿Eliminar este usuario?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar"><i class="fas fa-trash"></i></button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4"><i class="fas fa-inbox fa-2x d-block mb-2"></i>Sin usuarios registrados.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer">{{ $usuarios->links() }}</div>
</div>

<style>
    .bg-turquoise { background-color: #2CA6A4; }
    .gap-2 { gap: 0.5rem; }
    @media (max-width: 768px) {
        .card-tools { flex-direction: column; }
        .d-flex.flex-wrap { flex-direction: column; }
    }
</style>
@endsection
