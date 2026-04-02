@extends('layouts.app')

@section('title', 'Preinscripción Enviada')
@section('content')

<div class="row">
    <div class="col-md-6 mx-auto">
        <div class="card card-outline card-success text-center">
            <div class="card-body py-5">
                <i class="fas fa-check-circle" style="font-size: 64px; color: #7FBF3F; margin-bottom: 20px;"></i>

                <h3 class="card-title mb-3">¡Gracias por tu Preinscripción!</h3>

                <p class="text-muted mb-3">
                    Hemos recibido correctamente tu solicitud.
                </p>

                <div class="alert alert-info" role="alert">
                    <strong>Número de Referencia:</strong> #{{ str_pad($preinscripcion->id_preinscripcion, 6, '0', STR_PAD_LEFT) }}
                </div>

                <p class="text-muted mb-2">
                    <strong>{{ $preinscripcion->nombre_completo }}</strong><br>
                    {{ $preinscripcion->correo }}<br>
                    <small class="text-muted">{{ $preinscripcion->created_at->format('d/m/Y H:i') }}</small>
                </p>

                <hr>

                <p class="text-muted mb-4">
                    <i class="fas fa-info-circle"></i> 
                    Nuestro equipo técnico revisará tu información.<br>
                    Recibirás un correo en los próximos 2-3 días laborales.
                </p>

                <div class="alert alert-warning" role="alert">
                    <small>
                        <strong>Estados esperados:</strong><br>
                        ✓ Si apruebas → Se creará tu usuario en el sistema<br>
                        ✗ Si algo no está correcto → Te lo comunicaremos por correo
                    </small>
                </div>

                <div class="mt-4">
                    <a href="/" class="btn btn-primary">Volver al Inicio</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
