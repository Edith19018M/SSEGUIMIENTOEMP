@extends('layouts.app')

@section('title', $usuario->nombre_completo)
@section('content')

<div class="row">
    <!-- Lado izquierdo: Información de perfil -->
    <div class="col-md-4">
        <div class="card card-info">
            <div class="card-header">
                <h3 class="card-title">Perfil</h3>
            </div>
            <div class="card-body text-center">
                @if($usuario->foto_url)
                    <img src="{{ $usuario->foto_url }}" alt="Perfil" class="img-circle" width="120" height="120" style="object-fit: cover; margin-bottom: 15px;">
                @else
                    <div class="img-circle bg-turquoise d-inline-flex align-items-center justify-content-center" style="width:120px; height:120px; color:white; font-weight:bold; font-size:48px; margin-bottom:15px;">
                        {{ $usuario->iniciales }}
                    </div>
                @endif
                <h4 class="font-weight-bold">{{ $usuario->nombre_completo }}</h4>
                <p class="text-muted mb-2">
                    <span class="badge" style="background-color: #2CA6A4; color:white;">{{ $usuario->rol->nombre_rol ?? 'Sin Rol' }}</span>
                </p>
                @if(auth()->user()->id_usuario == $usuario->id_usuario)
                <a href="/profile/edit" class="btn btn-primary btn-sm btn-block">
                    <i class="fas fa-edit"></i> Editar Perfil
                </a>
                <a href="/profile/change-password" class="btn btn-warning btn-sm btn-block mt-2">
                    <i class="fas fa-key"></i> Cambiar Contraseña
                </a>
                @endif
            </div>
        </div>
    </div>

    <!-- Lado derecho: Información completa -->
    <div class="col-md-8">
        <div class="card card-outline card-info">
            <div class="card-header">
                <h3 class="card-title">Información del Usuario</h3>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Nombre Completo</strong>
                        <p>{{ $usuario->nombre_completo }}</p>
                    </div>
                    <div class="col-md-6">
                        <strong>Correo</strong>
                        <p>{{ $usuario->correo }}</p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Teléfono</strong>
                        <p>{{ $usuario->telefono ?? '—' }}</p>
                    </div>
                    <div class="col-md-6">
                        <strong>Rol</strong>
                        <p><span class="badge" style="background-color: #2CA6A4; color:white;">{{ $usuario->rol->nombre_rol ?? 'Sin Rol' }}</span></p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Región</strong>
                        <p>{{ $usuario->region->nombre_region ?? '—' }}</p>
                    </div>
                    <div class="col-md-6">
                        <strong>Municipio</strong>
                        <p>{{ $usuario->municipio->nombre_municipio ?? '—' }}</p>
                    </div>
                </div>

                @if($usuario->biografia)
                <div class="row mb-3">
                    <div class="col-12">
                        <strong>Biografía</strong>
                        <p>{{ $usuario->biografia }}</p>
                    </div>
                </div>
                @endif

                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Última Conexión</strong>
                        <p>{{ $usuario->ultimo_login ? $usuario->ultimo_login->format('d/m/Y H:i') : 'Sin registro' }}</p>
                    </div>
                    <div class="col-md-6">
                        <strong>Usuario desde</strong>
                        <p>{{ $usuario->created_at->format('d/m/Y') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-turquoise { background-color: #2CA6A4; }
</style>
@endsection
