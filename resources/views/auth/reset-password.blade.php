@extends('layouts.app')

@section('title', 'Actualizar Contraseña')
@section('content')

<div class="row">
    <div class="col-md-6 mx-auto">
        <div class="card card-outline card-info">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-key"></i> Actualizar Contraseña</h3>
            </div>

            <form action="/reset-password" method="POST">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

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

                    <!-- Correo -->
                    <div class="form-group">
                        <label for="correo">Correo Electrónico *</label>
                        <input type="email" name="correo" id="correo"
                               class="form-control @error('correo') is-invalid @enderror"
                               value="{{ old('correo') }}"
                               required>
                        @error('correo')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Nueva Contraseña -->
                    <div class="form-group">
                        <label for="contrasena">Nueva Contraseña *</label>
                        <input type="password" name="contrasena" id="contrasena"
                               class="form-control @error('contrasena') is-invalid @enderror"
                               required minlength="8">
                        <small class="form-text text-muted">Mínimo 8 caracteres</small>
                        @error('contrasena')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Confirmar Contraseña -->
                    <div class="form-group">
                        <label for="contrasena_confirmation">Repetir Contraseña *</label>
                        <input type="password" name="contrasena_confirmation" id="contrasena_confirmation"
                               class="form-control @error('contrasena_confirmation') is-invalid @enderror"
                               required>
                        @error('contrasena_confirmation')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="alert alert-info" role="alert">
                        <i class="fas fa-info-circle"></i>
                        Este enlace es válido por 24 horas. Luego deberás solicitar uno nuevo.
                    </div>
                </div>

                <div class="card-footer">
                    <a href="/login" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary ml-auto">Actualizar Contraseña</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
