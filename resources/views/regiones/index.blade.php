@extends('layouts.app')

@section('title', 'Regiones')
@section('titulo', 'Regiones')
@section('breadcrumb')
    <li class="breadcrumb-item active">Regiones</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Regiones registradas</h3>
                <div class="card-tools">
                    <a href="{{ route('regiones.create') }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-plus"></i> Nueva Región
                    </a>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm table-hover mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Nombre</th>
                                <th>Proyecto</th>
                                <th>Emprendimientos</th>
                                <th class="text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($regiones as $region)
                            <tr>
                                <td>{{ $region->id_region }}</td>
                                <td>{{ $region->nombre_region }}</td>
                                <td>
                                    @if($region->proyecto)
                                        <span class="badge badge-info">{{ $region->proyecto->nombre_proyecto }}</span>
                                    @else
                                        <span class="badge badge-secondary">Sin proyecto</span>
                                    @endif
                                </td>
                                <td>{{ $region->emprendimientos_count }}</td>
                                <td class="text-right">
                                    <a href="{{ route('regiones.show', $region->id_region) }}" class="btn btn-xs btn-info" title="Ver">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('regiones.edit', $region->id_region) }}" class="btn btn-xs btn-warning" title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('regiones.destroy', $region->id_region) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('¿Eliminar región {{ $region->nombre_region }}?');">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-xs btn-danger" title="Eliminar">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">No hay regiones registradas.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Formulario rápido de creación --}}
    <div class="col-md-4">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Crear región rápida</h3></div>
            <div class="card-body">
                <form action="{{ route('regiones.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label>Nombre de la región <span class="text-danger">*</span></label>
                        <input type="text" name="nombre_region" class="form-control @error('nombre_region') is-invalid @enderror"
                               value="{{ old('nombre_region') }}" required>
                        @error('nombre_region') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label>Proyecto <span class="text-danger">*</span></label>
                        <select name="id_proyecto" class="form-control @error('id_proyecto') is-invalid @enderror" required>
                            <option value="">— Seleccionar —</option>
                            @foreach($proyectos as $p)
                                <option value="{{ $p->id_proyecto }}" {{ old('id_proyecto') == $p->id_proyecto ? 'selected' : '' }}>
                                    {{ $p->nombre_proyecto }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_proyecto') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">
                        <i class="fas fa-save mr-1"></i> Crear Región
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
