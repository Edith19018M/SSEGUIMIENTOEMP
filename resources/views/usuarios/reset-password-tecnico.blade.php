@extends('layouts.app')

@section('title', 'Cambiar Contraseña — ' . $usuario->nombre)
@section('titulo', 'Cambiar Contraseña')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="/usuarios">Usuarios</a></li>
    <li class="breadcrumb-item"><a href="/usuarios/{{ $usuario->id_usuario }}">{{ $usuario->nombre }}</a></li>
    <li class="breadcrumb-item active">Cambiar Contraseña</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card card-outline card-warning">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-key mr-1"></i>
                    Cambiar contraseña de <strong>{{ $usuario->nombre_completo }}</strong>
                </h3>
            </div>
            <div class="card-body">
                <p class="text-muted">
                    <i class="fas fa-info-circle mr-1"></i>
                    Rol actual: <span class="badge badge-secondary">{{ $usuario->rol?->nombre_rol }}</span>
                </p>

                <form action="{{ route('users.reset-password', $usuario->id_usuario) }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label>Nueva contraseña <span class="text-danger">*</span></label>
                        <input type="password" name="contrasena_nueva"
                               class="form-control @error('contrasena_nueva') is-invalid @enderror"
                               minlength="8" required>
                        @error('contrasena_nueva') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label>Confirmar contraseña <span class="text-danger">*</span></label>
                        <input type="password" name="contrasena_nueva_confirmation"
                               class="form-control" required>
                    </div>

                    <div class="form-group">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="debe_cambiar"
                                   name="debe_cambiar_contrasena" value="1" checked>
                            <label class="custom-control-label" for="debe_cambiar">
                                Solicitar cambio de contraseña en el próximo inicio de sesión
                            </label>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="/usuarios/{{ $usuario->id_usuario }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left mr-1"></i> Cancelar
                        </a>
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-save mr-1"></i> Guardar contraseña
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
