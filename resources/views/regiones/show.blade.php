@extends('layouts.app')

@section('title', $region->nombre_region)
@section('titulo', $region->nombre_region)
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('regiones.index') }}">Regiones</a></li>
    <li class="breadcrumb-item active">{{ $region->nombre_region }}</li>
@endsection

@section('content')
<div class="row">
    {{-- Info de la región --}}
    <div class="col-md-5">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-map-marker-alt mr-1"></i> Información</h3>
                <div class="card-tools">
                    <a href="{{ route('regiones.edit', $region->id_region) }}" class="btn btn-xs btn-warning">
                        <i class="fas fa-edit"></i> Editar
                    </a>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-sm table-borderless">
                    <tr><th>ID</th><td>{{ $region->id_region }}</td></tr>
                    <tr><th>Nombre</th><td>{{ $region->nombre_region }}</td></tr>
                    <tr>
                        <th>Proyecto</th>
                        <td>
                            @if($region->proyecto)
                                <a href="{{ route('proyectos.show', $region->id_proyecto) }}">
                                    {{ $region->proyecto->nombre_proyecto }}
                                </a>
                            @else
                                <span class="text-muted">Sin proyecto</span>
                            @endif
                        </td>
                    </tr>
                    <tr><th>Municipios</th><td>{{ $region->municipios->count() }}</td></tr>
                    <tr><th>Emprendimientos</th><td>{{ $region->emprendimientos_count }}</td></tr>
                </table>
            </div>
        </div>

        {{-- Municipios --}}
        <div class="card">
            <div class="card-header"><h3 class="card-title">Municipios</h3></div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    @forelse($region->municipios as $mun)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            {{ $mun->nombre_municipio }}
                        </li>
                    @empty
                        <li class="list-group-item text-muted text-center">Sin municipios</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>

    {{-- Técnicos asignados --}}
    <div class="col-md-7">
        <div class="card">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-user-tie mr-1"></i> Técnicos Asignados</h3></div>
            <div class="card-body">
                @if($region->tecnicos->count() > 0)
                <table class="table table-sm">
                    <thead class="thead-light">
                        <tr><th>Nombre</th><th>Correo</th><th></th></tr>
                    </thead>
                    <tbody>
                        @foreach($region->tecnicos as $tec)
                        <tr>
                            <td>{{ $tec->nombre_completo }}</td>
                            <td>{{ $tec->correo }}</td>
                            <td class="text-right">
                                <form action="{{ route('regiones.tecnicos.quitar', [$region->id_region, $tec->id_usuario]) }}"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('¿Quitar a {{ $tec->nombre }} de esta región?');">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-xs btn-danger"><i class="fas fa-times"></i></button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @else
                    <p class="text-muted">No hay técnicos asignados a esta región.</p>
                @endif

                {{-- Formulario para asignar técnico --}}
                <hr>
                <form action="{{ route('regiones.tecnicos.asignar', $region->id_region) }}" method="POST">
                    @csrf
                    <div class="input-group">
                        <select name="usuario_id" class="form-control" required>
                            <option value="">— Seleccionar técnico —</option>
                            @foreach($tecnicosDisponibles as $tec)
                                <option value="{{ $tec->id_usuario }}">
                                    {{ $tec->nombre_completo }} ({{ $tec->correo }})
                                </option>
                            @endforeach
                        </select>
                        <div class="input-group-append">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Asignar
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
