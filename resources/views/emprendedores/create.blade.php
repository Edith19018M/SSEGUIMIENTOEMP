@extends('layouts.app')

@section('title', 'Nuevo Emprendedor')
@section('titulo', 'Nuevo Emprendedor')
@section('breadcrumb')
    @if($emprendimiento_id)
        <li class="breadcrumb-item"><a href="/emprendimientos">Emprendimientos</a></li>
        <li class="breadcrumb-item"><a href="/emprendimientos/{{ $emprendimiento_id }}">Detalle</a></li>
    @else
        <li class="breadcrumb-item"><a href="/emprendedores">Emprendedores</a></li>
    @endif
    <li class="breadcrumb-item active">Nuevo</li>
@endsection

@section('content')
<form action="/emprendedores" method="POST" id="form-emprendedor">
    @csrf
    @if($emprendimiento_id)
        <input type="hidden" name="redirect_to" value="/emprendimientos/{{ $emprendimiento_id }}">
        <input type="hidden" name="tipo_registro" value="existente">
        <input type="hidden" name="id_emprendimiento" value="{{ $emprendimiento_id }}">
    @else
    {{-- Selector de modo --}}
    <div class="card card-outline card-info mb-3">
        <div class="card-body py-2">
            <div class="d-flex align-items-center">
                <strong class="mr-3">Tipo de registro:</strong>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="tipo_registro" id="modo_existente"
                           value="existente" {{ old('tipo_registro', 'existente') == 'existente' ? 'checked' : '' }}
                           onchange="toggleModo()">
                    <label class="form-check-label" for="modo_existente">
                        <i class="fas fa-search mr-1"></i> Unirse a emprendimiento existente
                    </label>
                </div>
                <div class="form-check form-check-inline ml-3">
                    <input class="form-check-input" type="radio" name="tipo_registro" id="modo_nuevo"
                           value="nuevo" {{ old('tipo_registro') == 'nuevo' ? 'checked' : '' }}
                           onchange="toggleModo()">
                    <label class="form-check-label" for="modo_nuevo">
                        <i class="fas fa-plus mr-1"></i> Crear nuevo emprendimiento
                    </label>
                </div>
            </div>
        </div>
    </div>

    {{-- Seleccionar emprendimiento existente --}}
    <div id="bloque-existente" class="card card-outline card-secondary mb-3" style="{{ old('tipo_registro') == 'nuevo' ? 'display:none' : '' }}">
        <div class="card-header"><h3 class="card-title">Seleccionar Emprendimiento</h3></div>
        <div class="card-body">
            <div class="form-group mb-0">
                <label>Emprendimiento <span class="text-danger">*</span></label>
                <select name="id_emprendimiento"
                        class="form-control @error('id_emprendimiento') is-invalid @enderror"
                        data-search-url="{{ route('buscar.emprendimientos') }}"
                        data-placeholder="— Buscar emprendimiento —">
                    <option value=""></option>
                    @if(old('id_emprendimiento'))
                        @php $selEmp = \App\Models\Emprendimiento::find(old('id_emprendimiento')) @endphp
                        @if($selEmp)
                            <option value="{{ $selEmp->id_emprendimiento }}" selected>{{ $selEmp->nombre }}</option>
                        @endif
                    @endif
                </select>
                @error('id_emprendimiento')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>
        </div>
    </div>

    {{-- Crear nuevo emprendimiento --}}
    <div id="bloque-nuevo" class="card card-outline card-info mb-3" style="{{ old('tipo_registro') == 'nuevo' ? '' : 'display:none' }}">
        <div class="card-header"><h3 class="card-title"><i class="fas fa-rocket mr-1"></i> Nuevo Emprendimiento</h3></div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-5">
                    <div class="form-group">
                        <label>Nombre del Emprendimiento <span class="text-danger">*</span></label>
                        <input type="text" name="emp_nombre" value="{{ old('emp_nombre') }}"
                               class="form-control @error('emp_nombre') is-invalid @enderror">
                        @error('emp_nombre')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Categoría <span class="text-danger">*</span></label>
                        <select name="emp_categoria" class="form-control @error('emp_categoria') is-invalid @enderror">
                            <option value="">— Seleccionar —</option>
                            @foreach($categorias as $cat)
                                <option value="{{ $cat->id_categoria }}" {{ old('emp_categoria') == $cat->id_categoria ? 'selected' : '' }}>
                                    {{ $cat->nombre_categoria }}
                                </option>
                            @endforeach
                        </select>
                        @error('emp_categoria')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Región <span class="text-danger">*</span></label>
                        <select name="emp_region" class="form-control @error('emp_region') is-invalid @enderror">
                            <option value="">— Seleccionar —</option>
                            @foreach($regiones as $reg)
                                <option value="{{ $reg->id_region }}" {{ old('emp_region') == $reg->id_region ? 'selected' : '' }}>
                                    {{ $reg->nombre_region }}@if($reg->proyecto) — {{ $reg->proyecto->nombre_proyecto }}@endif
                                </option>
                            @endforeach
                        </select>
                        @error('emp_region')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- Datos del Emprendedor --}}
    <div class="card card-outline card-warning">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-user-plus mr-1"></i> Datos del Emprendedor</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Nombre <span class="text-danger">*</span></label>
                        <input type="text" name="nombre" value="{{ old('nombre') }}"
                               class="form-control @error('nombre') is-invalid @enderror" required>
                        @error('nombre')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Apellidos <span class="text-danger">*</span></label>
                        <input type="text" name="apellidos" value="{{ old('apellidos') }}"
                               class="form-control @error('apellidos') is-invalid @enderror" required>
                        @error('apellidos')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label>Edad</label>
                        <input type="number" name="edad" value="{{ old('edad') }}"
                               class="form-control" min="1" max="120">
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label>Sexo</label>
                        <select name="sexo" class="form-control">
                            <option value="">—</option>
                            <option value="M" {{ old('sexo') == 'M' ? 'selected' : '' }}>Masculino</option>
                            <option value="F" {{ old('sexo') == 'F' ? 'selected' : '' }}>Femenino</option>
                            <option value="Otro" {{ old('sexo') == 'Otro' ? 'selected' : '' }}>Otro</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-3">
                    <div class="form-group">
                        <label>CI <span class="text-danger">*</span></label>
                        <input type="text" name="ci" value="{{ old('ci') }}"
                               class="form-control @error('ci') is-invalid @enderror" required>
                        @error('ci')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Celular</label>
                        <input type="text" name="celular" value="{{ old('celular') }}" class="form-control">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Correo electrónico</label>
                        <input type="email" name="correo" value="{{ old('correo') }}" class="form-control">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Dirección</label>
                        <input type="text" name="direccion" value="{{ old('direccion') }}" class="form-control">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Carrera</label>
                        <input type="text" name="carrera" value="{{ old('carrera') }}" class="form-control">
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label>Año de Estudio</label>
                        <input type="text" name="año_estudio" value="{{ old('año_estudio') }}"
                               class="form-control" placeholder="Ej. 3ro">
                    </div>
                </div>
            </div>
        </div>
        <div class="card-footer d-flex justify-content-between">
            <a href="{{ $emprendimiento_id ? '/emprendimientos/'.$emprendimiento_id : '/emprendedores' }}"
               class="btn btn-secondary">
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
function toggleModo() {
    const esNuevo = document.getElementById('modo_nuevo').checked;
    document.getElementById('bloque-existente').style.display = esNuevo ? 'none' : '';
    document.getElementById('bloque-nuevo').style.display     = esNuevo ? '' : 'none';
    // Remove required from hidden block's selects
    document.querySelectorAll('#bloque-existente select, #bloque-existente input').forEach(el => {
        el.required = !esNuevo && el.hasAttribute('data-required');
    });
}
// Mark selects that should be conditionally required
document.querySelector('#bloque-existente select')?.setAttribute('data-required', '1');
</script>
@endpush
@endsection
