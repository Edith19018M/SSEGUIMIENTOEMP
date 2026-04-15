@extends('layouts.app')

@section('title', 'Nueva Región')
@section('titulo', 'Nueva Región')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('regiones.index') }}">Regiones</a></li>
    <li class="breadcrumb-item active">Nueva</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Crear Región</h3></div>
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
                        @if(isset($proyectoSeleccionado))
                            <input type="text" class="form-control" value="{{ $proyectoSeleccionado->nombre_proyecto }}" readonly disabled>
                            <input type="hidden" name="id_proyecto" value="{{ $proyectoSeleccionado->id_proyecto }}">
                        @else
                            <select name="id_proyecto" class="form-control @error('id_proyecto') is-invalid @enderror" required>
                                <option value="">— Seleccionar proyecto —</option>
                                @foreach($proyectos as $p)
                                    <option value="{{ $p->id_proyecto }}" {{ old('id_proyecto') == $p->id_proyecto ? 'selected' : '' }}>
                                        {{ $p->nombre_proyecto }}
                                    </option>
                                @endforeach
                            </select>
                        @endif
                        @error('id_proyecto') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('regiones.index') }}" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
