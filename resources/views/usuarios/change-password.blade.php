@extends('layouts.app')

@section('title', 'Cambiar Contraseña')
@section('content')

<div class="row">
    <div class="col-md-6 mx-auto">
        <div class="card card-outline card-warning">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-key"></i> Cambiar Contraseña</h3>
            </div>

            <form action="/profile/change-password" method="POST">
                @csrf
                <div class="card-body">
                    @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                    @endif

                    <!-- Contraseña Actual -->
                    <div class="form-group">
                        <label for="contrasena_actual">Contraseña Actual *</label>
                        <input type="password" name="contrasena_actual" id="contrasena_actual"
                               class="form-control @error('contrasena_actual') is-invalid @enderror"
                               required>
                        @error('contrasena_actual')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Nueva Contraseña -->
                    <div class="form-group">
                        <label for="contrasena_nueva">Nueva Contraseña *</label>
                        <input type="password" name="contrasena_nueva" id="contrasena_nueva"
                               class="form-control @error('contrasena_nueva') is-invalid @enderror"
                               required minlength="8">
                        <small class="form-text text-muted">Mínimo 8 caracteres</small>
                        @error('contrasena_nueva')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Confirmar Nueva Contraseña -->
                    <div class="form-group">
                        <label for="contrasena_nueva_confirmation">Repetir Contraseña *</label>
                        <input type="password" name="contrasena_nueva_confirmation" id="contrasena_nueva_confirmation"
                               class="form-control @error('contrasena_nueva_confirmation') is-invalid @enderror"
                               required>
                        @error('contrasena_nueva_confirmation')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="alert alert-info" role="alert">
                        <i class="fas fa-info-circle"></i> 
                        Por seguridad, deberás iniciar sesión nuevamente después de cambiar tu contraseña.
                    </div>
                </div>

                <div class="card-footer">
                    <a href="/profile" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-warning ml-auto">Actualizar Contraseña</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
