@extends('layouts.app')

@section('title', 'Preinscripción - ' . $preinscripcion->nombre_completo)
@section('titulo', 'Detalle de Preinscripción')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="/preinscripciones">Preinscripciones</a></li>
    <li class="breadcrumb-item active">{{ $preinscripcion->nombre_completo }}</li>
@endsection

@section('content')
<div class="row">
    <!-- Left: Summary -->
    <div class="col-md-4">
        <div class="card card-outline" style="border-top: 3px solid #2CA6A4;">
            <div class="card-body text-center pt-4">
                <div class="img-circle bg-turquoise d-inline-flex align-items-center justify-content-center mx-auto" style="width:80px; height:80px; color:white; font-weight:bold; font-size:28px;">
                    {{ $preinscripcion->iniciales }}
                </div>
                <h4 class="mt-3 mb-0">{{ $preinscripcion->nombre_completo }}</h4>
                <p class="text-muted mb-3">{{ $preinscripcion->correo }}</p>

                <div class="list-group list-group-unbordered mb-3">
                    <div class="list-group-item">
                        <div class="text-muted small">CI</div>
                        <strong>{{ $preinscripcion->ci ?? '—' }}</strong>
                    </div>
                    <div class="list-group-item">
                        <div class="text-muted small">Teléfono</div>
                        <strong>{{ $preinscripcion->telefono ?? '—' }}</strong>
                    </div>
                    <div class="list-group-item">
                        <div class="text-muted small">Rol Solicitado</div>
                        <strong><span class="badge badge-info">{{ $preinscripcion->rol_solicitado }}</span></strong>
                    </div>
                    <div class="list-group-item">
                        <div class="text-muted small">Estado</div>
                        <strong>
                            @if($preinscripcion->estado === 'pendiente')
                                <span class="badge badge-warning">Pendiente</span>
                            @elseif($preinscripcion->estado === 'validado')
                                <span class="badge bg-success" style="background-color: #7FBF3F;">Validado</span>
                            @elseif($preinscripcion->estado === 'rechazado')
                                <span class="badge badge-danger">Rechazado</span>
                            @elseif($preinscripcion->estado === 'convertido')
                                <span class="badge" style="background-color: #3A8D99; color:white;">Convertido</span>
                            @endif
                        </strong>
                    </div>
                </div>

                <!-- Timeline -->
                <div class="text-left">
                    <div class="timeline timeline-inverse">
                        <div class="time-label bg-light">
                            <span class="text-muted small">Fechas</span>
                        </div>
                        <div>
                            <i class="fas fa-pen-alt bg-light"></i>
                            <div class="timeline-item">
                                <span class="time"><i class="fas fa-clock"></i> {{ $preinscripcion->created_at->format('d/m/Y H:i') }}</span>
                                <h3 class="timeline-header">Preinscripción Creada</h3>
                            </div>
                        </div>

                        @if($preinscripcion->fecha_validacion)
                        <div>
                            <i class="fas fa-check bg-success"></i>
                            <div class="timeline-item">
                                <span class="time"><i class="fas fa-clock"></i> {{ $preinscripcion->fecha_validacion->format('d/m/Y H:i') }}</span>
                                <h3 class="timeline-header">{{ ucfirst($preinscripcion->estado) }}</h3>
                                <div class="timeline-body text-muted small">
                                    Por: <strong>{{ $preinscripcion->validador->nombre ?? 'Sistema' }}</strong>
                                    @if($preinscripcion->comentarios_validacion)
                                        <br><em>{{ $preinscripcion->comentarios_validacion }}</em>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Right: Details & Actions -->
    <div class="col-md-8">
        <!-- Personal Info -->
        <div class="card card-outline card-info mb-3">
            <div class="card-header">
                <h5 class="card-title"><i class="fas fa-user mr-2"></i>Información Personal</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Nombre</label>
                            <p class="form-control-plaintext font-weight-bold">{{ $preinscripcion->nombre }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Apellido</label>
                            <p class="form-control-plaintext font-weight-bold">{{ $preinscripcion->apellido }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Correo Electrónico</label>
                            <p class="form-control-plaintext"><a href="mailto:{{ $preinscripcion->correo }}">{{ $preinscripcion->correo }}</a></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Teléfono</label>
                            <p class="form-control-plaintext">{{ $preinscripcion->telefono ?? '—' }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Cédula de Identidad</label>
                            <p class="form-control-plaintext">{{ $preinscripcion->ci ?? '—' }}</p>
                        </div>
                    </div>
                </div>

                <!-- Academic -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Carrera</label>
                            <p class="form-control-plaintext">{{ $preinscripcion->carrera ?? '—' }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Año de Estudio</label>
                            <p class="form-control-plaintext">{{ $preinscripcion->año_estudio ?? '—' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Emprendimiento Info -->
        <div class="card card-outline card-warning mb-3">
            <div class="card-header">
                <h5 class="card-title"><i class="fas fa-briefcase mr-2"></i>Información del Emprendimiento</h5>
            </div>
            <div class="card-body">
                <div class="form-group">
                    <label>Nombre del Emprendimiento</label>
                    <p class="form-control-plaintext font-weight-bold">{{ $preinscripcion->nombre_emprendimiento }}</p>
                </div>
                <div class="form-group">
                    <label>Descripción</label>
                    <p class="form-control-plaintext text-justify">{{ $preinscripcion->descripcion_emprendimiento }}</p>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Sector/Rubro</label>
                            <p class="form-control-plaintext">{{ $preinscripcion->sector_rubro ?? '—' }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Categoría</label>
                            <p class="form-control-plaintext">{{ $preinscripcion->categoria->nombre ?? '—' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Ubicación Info -->
        <div class="card card-outline card-success mb-3">
            <div class="card-header">
                <h5 class="card-title"><i class="fas fa-map-marker-alt mr-2"></i>Ubicación</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Región</label>
                            <p class="form-control-plaintext">{{ $preinscripcion->region->nombre ?? '—' }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Municipio</label>
                            <p class="form-control-plaintext">{{ $preinscripcion->municipio->nombre ?? '—' }}</p>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-group">
                            <label>Dirección</label>
                            <p class="form-control-plaintext text-justify">{{ $preinscripcion->direccion ?? '—' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="card card-outline card-secondary">
            <div class="card-header">
                <h5 class="card-title">Acciones</h5>
            </div>
            <div class="card-body">
                <!-- Action Buttons -->
                <div class="btn-group btn-block mb-3" role="group">
                    @if($preinscripcion->estado === 'pendiente')
                        <button type="button" class="btn btn-success" data-toggle="modal" data-target="#modalValidar">
                            <i class="fas fa-check mr-1"></i> Validar
                        </button>
                        <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#modalRechazar">
                            <i class="fas fa-times mr-1"></i> Rechazar
                        </button>
                    @elseif($preinscripcion->estado === 'validado' && auth()->user()->rol->nombre === 'Super Admin')
                        <form action="/preinscripciones/{{ $preinscripcion->id_preinscripcion }}/convertir" method="POST" class="d-inline w-100">
                            @csrf
                            <button type="submit" class="btn btn-warning btn-block" onclick="return confirm('¿Convertir a usuario activo? Se generará un usuario con credenciales.');">
                                <i class="fas fa-arrow-right mr-1"></i> Convertir a Usuario
                            </button>
                        </form>
                    @endif
                </div>

                <!-- Delete/Return -->
                <div class="btn-group btn-block">
                    <a href="/preinscripciones" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left mr-1"></i> Volver
                    </a>
                    @if(auth()->user()->rol->nombre === 'Super Admin')
                    <form action="/preinscripciones/{{ $preinscripcion->id_preinscripcion }}" method="POST" class="d-inline w-50">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger btn-block" onclick="return confirm('¿Eliminar esta preinscripción?');">
                            <i class="fas fa-trash mr-1"></i> Eliminar
                        </button>
                    </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Validar -->
<div class="modal fade" id="modalValidar" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="border-top: 3px solid #7FBF3F;">
                <h4 class="modal-title"><i class="fas fa-check mr-2"></i>Validar Preinscripción</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form action="/preinscripciones/{{ $preinscripcion->id_preinscripcion }}/validar" method="POST">
                @csrf
                <div class="modal-body">
                    <p><strong>{{ $preinscripcion->nombre_completo }}</strong></p>
                    <p class="text-muted">Al validar, el usuario recibirá una notificación y sus datos estarán listos para conversión.</p>
                    <div class="form-group">
                        <label for="comentarios">Comentarios (Opcional)</label>
                        <textarea class="form-control" id="comentarios" name="comentarios_validacion" rows="4" placeholder="Notas internas sobre la validación..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-check mr-1"></i> Validar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Rechazar -->
<div class="modal fade" id="modalRechazar" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="border-top: 3px solid #E85D3F;">
                <h4 class="modal-title"><i class="fas fa-times mr-2"></i>Rechazar Preinscripción</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form action="/preinscripciones/{{ $preinscripcion->id_preinscripcion }}/rechazar" method="POST">
                @csrf
                <div class="modal-body">
                    <p><strong>{{ $preinscripcion->nombre_completo }}</strong></p>
                    <p class="text-muted alert alert-warning"><i class="fas fa-exclamation-triangle mr-2"></i>Esta acción no se puede deshacer.</p>
                    <div class="form-group">
                        <label for="comentariosRechazo">Motivo del Rechazo <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('comentarios_validacion') is-invalid @enderror" id="comentariosRechazo" name="comentarios_validacion" rows="4" placeholder="Por favor, indica el motivo del rechazo..." required></textarea>
                        @error('comentarios_validacion')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-times mr-1"></i> Rechazar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .bg-turquoise { background-color: #2CA6A4; }
    .text-justify { text-align: justify; }
</style>
@endsection
