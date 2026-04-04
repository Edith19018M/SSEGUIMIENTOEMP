@extends('layouts.app')

@section('title', 'Gestión de Preinscripciones')
@section('titulo', 'Preinscripciones')
@section('breadcrumb')
    <li class="breadcrumb-item active">Preinscripciones</li>
@endsection

@section('content')
<div class="card card-outline card-success">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-users mr-1"></i> Gestión de Preinscripciones</h3>
        <div class="card-tools d-flex flex-wrap gap-2">
            <form method="GET" action="/preinscripciones" class="d-flex flex-wrap gap-2 align-items-center">
                <input type="text" name="busqueda" value="{{ request('busqueda') }}" class="form-control form-control-sm min-w-0" placeholder="Buscar..." style="max-width: 280px;">
                <select name="estado" class="form-control form-control-sm flex-shrink-0" style="min-width: 130px;">
                    <option value="">Todos</option>
                    <option value="pendiente" {{ request('estado') == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                    <option value="validado" {{ request('estado') == 'validado' ? 'selected' : '' }}>Validado</option>
                    <option value="rechazado" {{ request('estado') == 'rechazado' ? 'selected' : '' }}>Rechazado</option>
                    <option value="convertido" {{ request('estado') == 'convertido' ? 'selected' : '' }}>Convertido</option>
                </select>
                <button class="btn btn-sm btn-default" type="submit"><i class="fas fa-search"></i></button>
                <a href="/preinscripciones" class="btn btn-sm btn-default"><i class="fas fa-times"></i></a>
            </form>
            <a href="/preinscripciones/exportar?estado={{ request('estado', 'pendiente') }}" class="btn btn-sm btn-success">
                <i class="fas fa-download"></i> Exportar CSV
            </a>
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
                        <th>CI</th>
                        <th>Rol Solicitado</th>
                        <th>Estado</th>
                        <th>Fecha</th>
                        <th class="text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($preinscripciones as $p)
                    <tr>
                        <td class="text-center">
                            <div class="img-circle bg-turquoise d-inline-flex align-items-center justify-content-center" style="width:40px; height:40px; color:white; font-weight:bold; font-size:14px;">
                                {{ $p->iniciales }}
                            </div>
                        </td>
                        <td>
                            <strong>{{ $p->nombre_completo }}</strong>
                        </td>
                        <td>
                            <small>{{ $p->correo }}</small>
                        </td>
                        <td>{{ $p->ci ?? '—' }}</td>
                        <td>
                            <span class="badge badge-info">{{ $p->rol_solicitado }}</span>
                        </td>
                        <td>
                            @if($p->estado === 'pendiente')
                                <span class="badge badge-warning">Pendiente</span>
                            @elseif($p->estado === 'validado')
                                <span class="badge bg-success" style="background-color: #7FBF3F;">Validado</span>
                            @elseif($p->estado === 'rechazado')
                                <span class="badge badge-danger">Rechazado</span>
                            @elseif($p->estado === 'convertido')
                                <span class="badge" style="background-color: #3A8D99; color:white;">Convertido</span>
                            @endif
                        </td>
                        <td>
                            <small>{{ $p->created_at->format('d/m/Y') }}</small>
                        </td>
                        <td class="text-right">
                            <a href="/preinscripciones/{{ $p->id_preinscripcion }}" class="btn btn-sm btn-outline-info" title="Ver">
                                <i class="fas fa-eye"></i>
                            </a>
                            @if($p->estado === 'pendiente')
                            <form action="/preinscripciones/{{ $p->id_preinscripcion }}/validar" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-success" title="Validar">
                                    <i class="fas fa-check"></i>
                                </button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">
                            <i class="fas fa-inbox fa-2x d-block mb-2"></i>
                            Sin preinscripciones
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer">
        {{ $preinscripciones->links() }}
    </div>
</div>

<style>
    .bg-turquoise { background-color: #2CA6A4; }
    .gap-2 { gap: 0.5rem; }
</style>
@endsection
