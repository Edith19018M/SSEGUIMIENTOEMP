@extends('layouts.app')

@section('title', 'Recuperar Contraseña')
@section('content')

<div class="row">
    <div class="col-md-6 mx-auto">
        <div class="card card-outline card-info">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-lock"></i> Recuperar Contraseña</h3>
            </div>

            <form action="/forgot-password" method="POST">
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

                    <p class="text-muted mb-4">
                        Ingresa tu correo electrónico y te enviaremos un enlace para recuperar tu contraseña.
                    </p>

                    <!-- Correo -->
                    <div class="form-group">
                        <label for="correo">Correo Electrónico *</label>
                        <input type="email" name="correo" id="correo"
                               class="form-control @error('correo') is-invalid @enderror"
                               value="{{ old('correo') }}"
                               placeholder="tu@email.com"
                               required>
                        @error('correo')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="alert alert-info" role="alert">
                        <i class="fas fa-info-circle"></i>
                        Revisa tu correo (incluida la carpeta de spam) para encontrar el enlace de recuperación.
                    </div>
                </div>

                <div class="card-footer">
                    <a href="/login" class="btn btn-secondary">Volver al Login</a>
                    <button type="submit" class="btn btn-primary ml-auto">Enviar Enlace</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
