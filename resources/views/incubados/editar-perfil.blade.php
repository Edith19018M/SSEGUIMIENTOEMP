@extends('layouts.emprendedor')

@section('title', 'Editar Mi Perfil')
@section('titulo', 'Editar Mi Perfil')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('incubado.perfil') }}">Mi Incubación</a></li>
    <li class="breadcrumb-item active">Editar Perfil</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <form action="{{ route('incubado.actualizar') }}" method="POST">
            @csrf @method('PUT')
            <div class="card card-outline card-purple">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-user-edit mr-1"></i> Editar Mis Datos</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Nombre <span class="text-danger">*</span></label>
                                <input type="text" name="nombre"
                                       class="form-control @error('nombre') is-invalid @enderror"
                                       value="{{ old('nombre', $usuario->nombre) }}" required>
                                @error('nombre')<span class="invalid-feedback">{{ $message }}</span>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Apellido</label>
                                <input type="text" name="apellido"
                                       class="form-control @error('apellido') is-invalid @enderror"
                                       value="{{ old('apellido', $usuario->apellido) }}">
                                @error('apellido')<span class="invalid-feedback">{{ $message }}</span>@enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Teléfono / Celular</label>
                                <input type="text" name="telefono"
                                       class="form-control @error('telefono') is-invalid @enderror"
                                       value="{{ old('telefono', $usuario->telefono) }}">
                                @error('telefono')<span class="invalid-feedback">{{ $message }}</span>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Instituto / Universidad</label>
                                <input type="text" name="instituto"
                                       class="form-control @error('instituto') is-invalid @enderror"
                                       value="{{ old('instituto', $usuario->instituto) }}">
                                @error('instituto')<span class="invalid-feedback">{{ $message }}</span>@enderror
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Descripción de mi idea de negocio</label>
                        <textarea name="idea_negocio" rows="5"
                                  class="form-control @error('idea_negocio') is-invalid @enderror"
                                  placeholder="Describe tu idea de negocio...">{{ old('idea_negocio', $usuario->idea_negocio) }}</textarea>
                        @error('idea_negocio')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <a href="{{ route('incubado.perfil') }}" class="btn btn-secondary">
                        <i class="fas fa-times mr-1"></i> Cancelar
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save mr-1"></i> Guardar cambios
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
