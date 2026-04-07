@extends('layouts.app')

@section('title', 'Editar Emprendedor')
@section('titulo', 'Editar Emprendedor')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="/emprendedores">Emprendedores</a></li>
    <li class="breadcrumb-item"><a href="/emprendedores/{{ $emprendedor->id_emprendedor }}">{{ $emprendedor->nombre }}</a></li>
    <li class="breadcrumb-item active">Editar</li>
@endsection

@section('content')
<form action="/emprendedores/{{ $emprendedor->id_emprendedor }}" method="POST">
    @csrf @method('PUT')

    {{-- ══ BLOQUE 1: DATOS DE IDENTIDAD (solo lectura) ══ --}}
    <div class="card card-outline card-secondary mb-3">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-id-card mr-1"></i> Datos de Identidad
            </h3>
            <div class="card-tools">
                <span class="badge badge-secondary"><i class="fas fa-lock mr-1"></i> Solo lectura</span>
            </div>
        </div>
        <div class="card-body bg-light">
            <div class="row">
                <div class="col-md-2">
                    <div class="form-group mb-2">
                        <label class="text-muted small mb-0">Código</label>
                        <p class="font-weight-bold mb-0">
                            <span class="badge badge-warning">{{ $emprendedor->codigo }}</span>
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group mb-2">
                        <label class="text-muted small mb-0">Nombre</label>
                        <p class="font-weight-bold mb-0">{{ $emprendedor->nombre }}</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group mb-2">
                        <label class="text-muted small mb-0">Apellidos</label>
                        <p class="font-weight-bold mb-0">{{ $emprendedor->apellidos }}</p>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group mb-2">
                        <label class="text-muted small mb-0">Sexo</label>
                        <p class="mb-0">{{ $emprendedor->sexo ?? '—' }}</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-3">
                    <div class="form-group mb-2">
                        <label class="text-muted small mb-0">CI</label>
                        <p class="mb-0">{{ $emprendedor->ci ?? '—' }}</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group mb-2">
                        <label class="text-muted small mb-0">Carrera</label>
                        <p class="mb-0">{{ $emprendedor->carrera ?? '—' }}</p>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group mb-2">
                        <label class="text-muted small mb-0">Año de Estudio</label>
                        <p class="mb-0">{{ $emprendedor->año_estudio ?? '—' }}</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group mb-2">
                        <label class="text-muted small mb-0">Emprendimiento</label>
                        <p class="mb-0">
                            @if($emprendedor->emprendimiento)
                                <a href="/emprendimientos/{{ $emprendedor->emprendimiento->id_emprendimiento }}">
                                    {{ $emprendedor->emprendimiento->nombre }}
                                </a>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ══ BLOQUE 2: DATOS DE CONTACTO (editables) ══ --}}
    <div class="card card-outline card-warning">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-address-book mr-1"></i> Datos de Contacto
            </h3>
            <div class="card-tools">
                <span class="badge badge-warning"><i class="fas fa-edit mr-1"></i> Editable</span>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-2">
                    <div class="form-group">
                        <label>Edad</label>
                        <input type="number" name="edad"
                               value="{{ old('edad', $emprendedor->edad) }}"
                               class="form-control @error('edad') is-invalid @enderror"
                               min="1" max="120">
                        @error('edad')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Celular</label>
                        <input type="text" name="celular"
                               value="{{ old('celular', $emprendedor->celular) }}"
                               class="form-control @error('celular') is-invalid @enderror">
                        @error('celular')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Correo electrónico</label>
                        <input type="email" name="correo"
                               value="{{ old('correo', $emprendedor->correo) }}"
                               class="form-control @error('correo') is-invalid @enderror">
                        @error('correo')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group mb-0">
                        <label>Dirección</label>
                        <input type="text" name="direccion"
                               value="{{ old('direccion', $emprendedor->direccion) }}"
                               class="form-control @error('direccion') is-invalid @enderror">
                        @error('direccion')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-warning">
                <i class="fas fa-save mr-1"></i> Guardar cambios
            </button>
            <a href="/emprendedores/{{ $emprendedor->id_emprendedor }}" class="btn btn-secondary ml-2">
                <i class="fas fa-times mr-1"></i> Cancelar
            </a>
        </div>
    </div>

</form>
@endsection
