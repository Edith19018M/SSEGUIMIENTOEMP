@extends('layouts.app')

@section('title', 'Editar Región')
@section('titulo', 'Editar Región')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('regiones.index') }}">Regiones</a></li>
    <li class="breadcrumb-item active">Editar</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Editar: {{ $region->nombre_region }}</h3></div>
            <div class="card-body">
                <form action="{{ route('regiones.update', $region->id_region) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="form-group">
                        <label>Nombre de la región <span class="text-danger">*</span></label>
                        <input type="text" name="nombre_region" class="form-control @error('nombre_region') is-invalid @enderror"
                               value="{{ old('nombre_region', $region->nombre_region) }}" required>
                        @error('nombre_region') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label>Proyecto <span class="text-danger">*</span></label>
                        <select name="id_proyecto" class="form-control @error('id_proyecto') is-invalid @enderror" required>
                            <option value="">— Seleccionar proyecto —</option>
                            @foreach($proyectos as $p)
                                <option value="{{ $p->id_proyecto }}"
                                    {{ old('id_proyecto', $region->id_proyecto) == $p->id_proyecto ? 'selected' : '' }}>
                                    {{ $p->nombre_proyecto }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_proyecto') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('regiones.index') }}" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Actualizar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
