@extends('layouts.app')

@section('title', 'Enlace Enviado')
@section('content')

<div class="row">
    <div class="col-md-6 mx-auto">
        <div class="card card-outline card-success text-center">
            <div class="card-body py-5">
                <i class="fas fa-check-circle" style="font-size: 64px; color: #7FBF3F; margin-bottom: 20px;"></i>

                <h3 class="card-title mb-3">Enlace de Recuperación Enviado</h3>

                <p class="text-muted mb-3">
                    Hemos enviado un enlace de recuperación al correo:
                </p>

                <div class="alert alert-info" role="alert">
                    <strong>{{ $email }}</strong>
                </div>

                <p class="text-muted mb-4">
                    Revisa tu bandeja de entrada (y la carpeta de spam si es necesario). El enlace será válido por 24 horas.
                </p>

                <hr>

                <p class="text-muted small mb-3">
                    <i class="fas fa-info-circle"></i> 
                    ¿No recibiste el correo? Intenta:
                </p>
                <ul class="text-left text-muted small">
                    <li>Revisar la carpeta de spam o promociones</li>
                    <li>Verificar que escribiste correctamente tu correo</li>
                    <li>Solicitar un nuevo enlace si pasó mucho tiempo</li>
                </ul>

                <div class="mt-4">
                    <a href="/forgot-password" class="btn btn-outline-info">Solicitar Nuevo Enlace</a>
                    <a href="/login" class="btn btn-secondary">Volver al Login</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
