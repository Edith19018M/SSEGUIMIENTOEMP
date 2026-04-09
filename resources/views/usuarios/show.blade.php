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
                @elseif(auth()->user()->esTecnico() && ($usuario->esEmprendedor() || $usuario->esIncubado()))
                <a href="{{ route('users.reset-password.form', $usuario->id_usuario) }}" class="btn btn-warning btn-sm btn-block mt-2">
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

                {{-- Datos de incubación --}}
                @if($usuario->en_incubacion)
                <hr>
                <div class="row mb-2">
                    <div class="col-12">
                        <strong><i class="fas fa-university mr-1 text-info"></i> Instituto</strong>
                        <p>{{ $usuario->instituto ?? '—' }}</p>
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-12">
                        <strong><i class="fas fa-lightbulb mr-1 text-warning"></i> Idea de Negocio</strong>
                        <p style="white-space: pre-wrap;">{{ $usuario->idea_negocio ?? '—' }}</p>
                    </div>
                </div>

                @can('solo.admin')
                <hr>
                <p class="font-weight-bold text-success"><i class="fas fa-arrow-up mr-1"></i> Promover a Emprendedor</p>
                <form action="{{ route('incubado.promover', $usuario->id_usuario) }}" method="POST"
                      onsubmit="return confirm('¿Promover a {{ $usuario->nombre }} como Emprendedor? Esta acción cambiará su rol y creará su registro en el sistema.')">
                    @csrf
                    <div class="form-group">
                        <label>Seleccionar Emprendimiento que gestionará <span class="text-danger">*</span></label>
                        <select name="id_emprendimiento"
                                class="form-control"
                                data-search-url="{{ route('buscar.emprendimientos') }}"
                                data-placeholder="— Buscar emprendimiento —"
                                required>
                            <option value=""></option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-level-up-alt mr-1"></i> Promover a Emprendedor
                    </button>
                </form>
                @endcan
                @endif

            </div>
        </div>
    </div>
</div>

<style>
    .bg-turquoise { background-color: #2CA6A4; }
</style>
@endsection
