@extends('layouts.app')

@section('title', 'Promover Incubamiento')
@section('titulo', 'Promover Incubamiento a Emprendimiento')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="/usuarios">Usuarios</a></li>
    <li class="breadcrumb-item active">Promover Incubamiento</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">

        {{-- Advertencia --}}
        <div class="alert alert-warning">
            <i class="fas fa-exclamation-triangle mr-1"></i>
            <strong>Acción colectiva:</strong> Esta operación promoverá a <strong>todos</strong>
            los integrantes del incubamiento a Emprendedor. Esta acción no se puede deshacer fácilmente.
        </div>

        {{-- Info del incubamiento --}}
        @if($emprendimientoIdea)
        <div class="card card-outline card-info mb-4">
            <div class="card-header"><h3 class="card-title">Incubamiento a promover</h3></div>
            <div class="card-body">
                <p><strong>Nombre de la idea:</strong> {{ $emprendimientoIdea->nombre }}</p>
                <p><strong>Estado actual:</strong>
                    <span class="badge badge-warning">{{ ucfirst($emprendimientoIdea->estado_proceso) }}</span>
                </p>
            </div>
        </div>
        @endif

        {{-- Integrantes afectados --}}
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-users mr-1"></i>
                    Integrantes afectados ({{ $integrantes->count() }})
                </h3>
            </div>
            <div class="card-body p-0">
                @if($integrantes->isEmpty())
                    <div class="p-3 text-center text-muted">No se encontraron integrantes con rol Incubado en este grupo.</div>
                @else
                <table class="table table-sm mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th>#</th>
                            <th>Nombre completo</th>
                            <th>Correo</th>
                            <th>Estado actual</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($integrantes as $i => $incubado)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $incubado->nombre_completo }}</td>
                            <td>{{ $incubado->correo }}</td>
                            <td><span class="badge badge-secondary">Incubado</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @endif
            </div>
        </div>

        {{-- Formulario de confirmación --}}
        @if($integrantes->isNotEmpty())
        <div class="card card-outline card-success">
            <div class="card-header"><h3 class="card-title">Confirmar Promoción</h3></div>
            <div class="card-body">
                <form action="{{ route('incubado.promover', $usuarioAncla->id_usuario) }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label>Emprendimiento de destino <span class="text-danger">*</span></label>
                        <p class="text-muted small">
                            Selecciona el emprendimiento real al que se asignarán todos los integrantes,
                            o selecciona la propia idea (que pasará a estado "activo").
                        </p>
                        <select name="id_emprendimiento" class="form-control @error('id_emprendimiento') is-invalid @enderror" required>
                            <option value="">— Seleccionar emprendimiento —</option>
                            @if($emprendimientoIdea)
                            <optgroup label="Mismo incubamiento (convertir en emprendimiento real)">
                                <option value="{{ $emprendimientoIdea->id_emprendimiento }}" selected>
                                    {{ $emprendimientoIdea->nombre }} (idea actual)
                                </option>
                            </optgroup>
                            @endif
                            @if($emprendimientosDestino->count() > 0)
                            <optgroup label="Emprendimientos reales existentes">
                                @foreach($emprendimientosDestino as $emp)
                                <option value="{{ $emp->id_emprendimiento }}">
                                    {{ $emp->nombre }}
                                </option>
                                @endforeach
                            </optgroup>
                            @endif
                        </select>
                        @error('id_emprendimiento') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>

                    <div class="d-flex justify-content-between mt-3">
                        <a href="/usuarios/{{ $usuarioAncla->id_usuario }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left mr-1"></i> Cancelar
                        </a>
                        <button type="submit" class="btn btn-success"
                                onclick="return confirm('¿Confirmar promoción colectiva de {{ $integrantes->count() }} integrante(s)?');">
                            <i class="fas fa-level-up-alt mr-1"></i>
                            Promover {{ $integrantes->count() }} integrante(s) a Emprendedor
                        </button>
                    </div>
                </form>
            </div>
        </div>
        @else
        <div class="text-center mt-3">
            <a href="/usuarios/{{ $usuarioAncla->id_usuario }}" class="btn btn-secondary">Volver</a>
        </div>
        @endif

    </div>
</div>
@endsection
