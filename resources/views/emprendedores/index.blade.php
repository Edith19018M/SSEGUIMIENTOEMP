@extends('layouts.app')

@section('title', 'Emprendedores')
@section('titulo', 'Emprendedores')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="/emprendimientos">Emprendimientos</a></li>
    <li class="breadcrumb-item active">Emprendedores</li>
@endsection

@section('content')
<div class="card card-outline card-warning">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-users mr-1"></i> Lista de Emprendedores</h3>
        <div class="card-tools d-flex flex-wrap gap-1">
            <form method="GET" action="/emprendedores" class="mr-2 d-flex">
                {{-- Filtro por estado --}}
                <select name="estado" class="form-control form-control-sm mr-1 no-select2" style="width:140px;"
                        onchange="this.form.submit()">
                    <option value="">Todos los estados</option>
                    <option value="activo"    {{ request('estado') === 'activo'    ? 'selected' : '' }}>Activo</option>
                    <option value="inactivo"  {{ request('estado') === 'inactivo'  ? 'selected' : '' }}>Inactivo</option>
                    <option value="abandono"  {{ request('estado') === 'abandono'  ? 'selected' : '' }}>Abandono</option>
                    <option value="egresado"  {{ request('estado') === 'egresado'  ? 'selected' : '' }}>Egresado</option>
                    @if($esAdmin)
                    <option value="eliminado" {{ request('estado') === 'eliminado' ? 'selected' : '' }}>Eliminados</option>
                    @endif
                </select>
                {{-- Búsqueda por texto --}}
                <div class="input-group input-group-sm">
                    <input type="text" name="busqueda" value="{{ request('busqueda') }}"
                           class="form-control" placeholder="Buscar nombre, CI, código...">
                    <div class="input-group-append">
                        <button class="btn btn-default" type="submit"><i class="fas fa-search"></i></button>
                        <a href="/emprendedores" class="btn btn-default"><i class="fas fa-times"></i></a>
                    </div>
                </div>
            </form>
            <a href="/emprendedores/create" class="btn btn-warning btn-sm">
                <i class="fas fa-plus"></i> Nuevo
            </a>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover mb-0">
            <thead class="thead-light">
                <tr>
                    <th>Código</th>
                    <th>Nombre Completo</th>
                    <th>CI</th>
                    <th>Celular</th>
                    <th>Carrera</th>
                    <th>Emprendimiento</th>
                    <th>Estado</th>
                    <th class="text-right">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($emprendedores as $emp)
                    @php $eliminado = !is_null($emp->deleted_at); @endphp
                    <tr class="{{ $eliminado ? 'table-secondary text-muted' : '' }}">
                        <td>
                            <span class="badge badge-{{ $eliminado ? 'secondary' : 'warning' }}">
                                {{ $emp->codigo }}
                            </span>
                        </td>
                        <td>
                            <strong>{{ $emp->nombre }} {{ $emp->apellidos }}</strong>
                            @if($emp->edad)
                                <br><small class="text-muted">{{ $emp->edad }} años — {{ $emp->sexo ?? '' }}</small>
                            @endif
                            @if($eliminado)
                                <br><small class="text-danger"><i class="fas fa-ban mr-1"></i>Eliminado {{ $emp->deleted_at->format('d/m/Y') }}</small>
                            @endif
                        </td>
                        <td>{{ $emp->ci ?? '—' }}</td>
                        <td>{{ $emp->celular ?? '—' }}</td>
                        <td>
                            {{ $emp->carrera ?? '—' }}
                            @if($emp->año_estudio)
                                <br><small class="text-muted">{{ $emp->año_estudio }}</small>
                            @endif
                        </td>
                        <td>
                            @if($emp->emprendimiento)
                                <a href="/emprendimientos/{{ $emp->emprendimiento->id_emprendimiento }}">
                                    {{ $emp->emprendimiento->nombre }}
                                </a>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td>
                            @if($eliminado)
                                <span class="badge badge-secondary">eliminado</span>
                            @else
                                <span class="badge badge-{{ $emp->estado_badge }}">{{ $emp->estado }}</span>
                                @if($esAdmin)
                                <form action="{{ route('emprendedores.estado', $emp->id_emprendedor) }}" method="POST" class="d-inline mt-1">
                                    @csrf
                                    <select name="estado" class="form-control form-control-sm no-select2 mt-1"
                                            style="width:110px; display:inline-block;"
                                            onchange="this.form.submit()"
                                            title="Cambiar estado">
                                        @foreach(\App\Models\Emprendedor::ESTADOS as $est)
                                            <option value="{{ $est }}" {{ $emp->estado === $est ? 'selected' : '' }}>
                                                {{ ucfirst($est) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </form>
                                @endif
                            @endif
                        </td>
                        <td class="text-right text-nowrap">
                            @if(!$eliminado)
                                <a href="/emprendedores/{{ $emp->id_emprendedor }}" class="btn btn-sm btn-outline-info" title="Ver">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="/emprendedores/{{ $emp->id_emprendedor }}/edit" class="btn btn-sm btn-outline-warning" title="Editar">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @if($esAdmin)
                                <form action="/emprendedores/{{ $emp->id_emprendedor }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('¿Dar de baja a este emprendedor? Quedará en el historial.')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Dar de baja">
                                        <i class="fas fa-user-slash"></i>
                                    </button>
                                </form>
                                @endif
                            @else
                                @if($esAdmin)
                                <form action="{{ route('emprendedores.restore', $emp->id_emprendedor) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('¿Restaurar este emprendedor?')">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-success" title="Restaurar">
                                        <i class="fas fa-undo"></i>
                                    </button>
                                </form>
                                @endif
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">
                            <i class="fas fa-users fa-2x mb-2 d-block"></i>
                            No se encontraron emprendedores.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">{{ $emprendedores->links() }}</div>
</div>
@endsection
