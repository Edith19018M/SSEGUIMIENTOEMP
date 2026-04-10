@extends('layouts.app')

@section('title', 'Nueva Incubación')
@section('titulo', 'Nueva Incubación')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="/incubaciones">Incubaciones</a></li>
    <li class="breadcrumb-item active">Nueva</li>
@endsection

@section('content')
<form action="{{ route('incubaciones.store') }}" method="POST">
    @csrf

    {{-- Selector de modo --}}
    <div class="card card-outline card-info mb-3">
        <div class="card-body py-2">
            <div class="d-flex align-items-center">
                <strong class="mr-3">Tipo de registro:</strong>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="tipo_registro" id="modo_nueva"
                           value="nueva" {{ old('tipo_registro', 'nueva') == 'nueva' ? 'checked' : '' }}
                           onchange="toggleModoInc()">
                    <label class="form-check-label" for="modo_nueva">
                        <i class="fas fa-lightbulb mr-1"></i> Nueva idea de incubación
                    </label>
                </div>
                <div class="form-check form-check-inline ml-3">
                    <input class="form-check-input" type="radio" name="tipo_registro" id="modo_unirse"
                           value="unirse" {{ old('tipo_registro') == 'unirse' ? 'checked' : '' }}
                           onchange="toggleModoInc()">
                    <label class="form-check-label" for="modo_unirse">
                        <i class="fas fa-user-plus mr-1"></i> Unirse a incubación existente
                    </label>
                </div>
            </div>
        </div>
    </div>

    {{-- Bloque: Unirse a incubación existente --}}
    <div id="bloque-unirse" style="{{ old('tipo_registro') == 'unirse' ? '' : 'display:none' }}">
        <div class="card card-outline card-secondary mb-3">
            <div class="card-header"><h3 class="card-title">Seleccionar Incubación</h3></div>
            <div class="card-body">
                <div class="form-group mb-0">
                    <label>Incubación existente <span class="text-danger">*</span></label>
                    <select name="id_incubacion" class="form-control @error('id_incubacion') is-invalid @enderror">
                        <option value="">— Seleccionar —</option>
                        @foreach($incubacionesExistentes as $inc)
                            <option value="{{ $inc->id_emprendimiento }}" {{ old('id_incubacion') == $inc->id_emprendimiento ? 'selected' : '' }}>
                                {{ $inc->nombre }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_incubacion')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
            </div>
        </div>
    </div>

    {{-- Bloque: Datos de la nueva incubación --}}
    <div id="bloque-nueva" style="{{ old('tipo_registro') == 'unirse' ? 'display:none' : '' }}">
        <div class="card card-outline card-warning">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-lightbulb mr-1"></i> Datos de la Incubación</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Nombre <span class="text-danger">*</span></label>
                            <input type="text" name="nombre" value="{{ old('nombre') }}"
                                   class="form-control @error('nombre') is-invalid @enderror"
                                   placeholder="Nombre de la incubación">
                            @error('nombre')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Categoría <span class="text-danger">*</span></label>
                            <select name="categoria_id" class="form-control @error('categoria_id') is-invalid @enderror">
                                <option value="">— Seleccionar —</option>
                                @foreach($categorias as $cat)
                                    <option value="{{ $cat->id_categoria }}" {{ old('categoria_id') == $cat->id_categoria ? 'selected' : '' }}>
                                        {{ $cat->nombre_categoria }}
                                    </option>
                                @endforeach
                            </select>
                            @error('categoria_id')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Región <span class="text-danger">*</span></label>
                            <select name="region_id" class="form-control @error('region_id') is-invalid @enderror">
                                <option value="">— Seleccionar región —</option>
                                @foreach($regiones as $reg)
                                    <option value="{{ $reg->id_region }}" {{ old('region_id') == $reg->id_region ? 'selected' : '' }}>
                                        {{ $reg->nombre_region }}@if($reg->proyecto) — {{ $reg->proyecto->nombre_proyecto }}@endif
                                    </option>
                                @endforeach
                            </select>
                            @error('region_id')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>Estado</label>
                            <select name="estado_proceso" class="form-control">
                                <option value="pendiente" {{ old('estado_proceso') == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                                <option value="activo"    {{ old('estado_proceso') == 'activo'    ? 'selected' : '' }}>Activo</option>
                                <option value="finalizado"{{ old('estado_proceso') == 'finalizado'? 'selected' : '' }}>Finalizado</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>Sector / Rubro</label>
                            <input type="text" name="sector_rubro" value="{{ old('sector_rubro') }}"
                                   class="form-control" placeholder="Ej. Alimentación">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Dirección</label>
                            <input type="text" name="direccion" value="{{ old('direccion') }}" class="form-control">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Datos del incubado (siempre visible) --}}
    <div class="card card-outline card-warning">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-user-plus mr-1"></i> Datos del Incubado
                <small class="text-muted ml-2" id="subtitulo-incubado">— primer integrante</small>
            </h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Nombre <span class="text-danger">*</span></label>
                        <input type="text" name="emp_nombre" value="{{ old('emp_nombre') }}"
                               class="form-control @error('emp_nombre') is-invalid @enderror" required>
                        @error('emp_nombre')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Apellidos <span class="text-danger">*</span></label>
                        <input type="text" name="emp_apellidos" value="{{ old('emp_apellidos') }}"
                               class="form-control @error('emp_apellidos') is-invalid @enderror" required>
                        @error('emp_apellidos')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>
                <div class="col-md-1">
                    <div class="form-group">
                        <label>Edad</label>
                        <input type="number" name="emp_edad" value="{{ old('emp_edad') }}"
                               class="form-control" min="1" max="120">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Sexo</label>
                        <select name="emp_sexo" class="form-control">
                            <option value="">—</option>
                            <option value="M"    {{ old('emp_sexo') == 'M'    ? 'selected' : '' }}>Masculino</option>
                            <option value="F"    {{ old('emp_sexo') == 'F'    ? 'selected' : '' }}>Femenino</option>
                            <option value="Otro" {{ old('emp_sexo') == 'Otro' ? 'selected' : '' }}>Otro</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-2">
                    <div class="form-group">
                        <label>CI</label>
                        <input type="text" name="emp_ci" value="{{ old('emp_ci') }}" class="form-control">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Celular</label>
                        <input type="text" name="emp_celular" value="{{ old('emp_celular') }}" class="form-control">
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="form-group">
                        <label>Correo electrónico</label>
                        <input type="email" name="emp_correo" value="{{ old('emp_correo') }}"
                               class="form-control @error('emp_correo') is-invalid @enderror">
                        @error('emp_correo')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label>Año Estudio</label>
                        <input type="text" name="emp_año_estudio" value="{{ old('emp_año_estudio') }}"
                               class="form-control" placeholder="Ej. 3ro">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-5">
                    <div class="form-group">
                        <label>Carrera</label>
                        <input type="text" name="emp_carrera" value="{{ old('emp_carrera') }}" class="form-control">
                    </div>
                </div>
            </div>
        </div>
        <div class="card-footer d-flex justify-content-between">
            <a href="/incubaciones" class="btn btn-secondary">
                <i class="fas fa-times mr-1"></i> Cancelar
            </a>
            <button type="submit" class="btn btn-warning">
                <i class="fas fa-save mr-1"></i> Guardar
            </button>
        </div>
    </div>
</form>

@push('scripts')
<script>
function toggleModoInc() {
    const esUnirse = document.getElementById('modo_unirse').checked;
    document.getElementById('bloque-unirse').style.display = esUnirse ? '' : 'none';
    document.getElementById('bloque-nueva').style.display  = esUnirse ? 'none' : '';
    document.getElementById('subtitulo-incubado').textContent =
        esUnirse ? '— nuevo integrante' : '— primer integrante';
}
</script>
@endpush
@endsection
