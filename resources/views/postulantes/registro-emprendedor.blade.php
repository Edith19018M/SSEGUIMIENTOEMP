<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registro de Emprendedor — SSISTEMALED</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap4-theme@1.0.0/dist/select2-bootstrap4.min.css">
    <style>
        body { background: #f4f6f9; }
        .registro-card { max-width: 760px; margin: 40px auto; }
    </style>
</head>
<body>
<div class="container">
<div class="registro-card">
    <div class="text-center mb-4">
        <h2><i class="fas fa-rocket text-warning"></i> SSISTEMALED</h2>
        <p class="text-muted">Registro de Emprendedor</p>
    </div>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="/registro-emprendedor" method="POST">
                @csrf

                <h5 class="text-primary mb-3"><i class="fas fa-user mr-1"></i> Datos Personales</h5>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Nombre <span class="text-danger">*</span></label>
                        <input type="text" name="nombre" value="{{ old('nombre') }}" class="form-control" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label>Apellidos <span class="text-danger">*</span></label>
                        <input type="text" name="apellidos" value="{{ old('apellidos') }}" class="form-control" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-4">
                        <label>C.I. <span class="text-danger">*</span></label>
                        <input type="text" name="ci" value="{{ old('ci') }}" class="form-control" required>
                    </div>
                    <div class="form-group col-md-3">
                        <label>Edad</label>
                        <input type="number" name="edad" value="{{ old('edad') }}" class="form-control" min="1" max="120">
                    </div>
                    <div class="form-group col-md-5">
                        <label>Sexo</label>
                        <select name="sexo" class="form-control">
                            <option value="">—</option>
                            <option value="M" {{ old('sexo')=='M' ? 'selected':'' }}>Masculino</option>
                            <option value="F" {{ old('sexo')=='F' ? 'selected':'' }}>Femenino</option>
                            <option value="Otro" {{ old('sexo')=='Otro' ? 'selected':'' }}>Otro</option>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Celular</label>
                        <input type="text" name="celular" value="{{ old('celular') }}" class="form-control">
                    </div>
                    <div class="form-group col-md-6">
                        <label>Correo electrónico <small class="text-muted">(será tu usuario de acceso)</small></label>
                        <input type="email" name="correo" value="{{ old('correo') }}" class="form-control">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Carrera</label>
                        <input type="text" name="carrera" value="{{ old('carrera') }}" class="form-control">
                    </div>
                    <div class="form-group col-md-6">
                        <label>Año de Estudio</label>
                        <input type="text" name="año_estudio" value="{{ old('año_estudio') }}" class="form-control">
                    </div>
                </div>

                <hr>
                <h5 class="text-primary mb-3"><i class="fas fa-rocket mr-1"></i> Emprendimiento</h5>

                {{-- Toggle tipo_registro --}}
                <div class="form-group">
                    <div class="btn-group btn-group-toggle w-100" data-toggle="buttons">
                        <label class="btn btn-outline-secondary {{ old('tipo_registro','existente')==='existente' ? 'active':'' }}">
                            <input type="radio" name="tipo_registro" value="existente"
                                   {{ old('tipo_registro','existente')==='existente' ? 'checked':'' }}
                                   onchange="toggleTipo()">
                            <i class="fas fa-search mr-1"></i> Unirme a un emprendimiento existente
                        </label>
                        <label class="btn btn-outline-warning {{ old('tipo_registro')==='nuevo' ? 'active':'' }}">
                            <input type="radio" name="tipo_registro" value="nuevo"
                                   {{ old('tipo_registro')==='nuevo' ? 'checked':'' }}
                                   onchange="toggleTipo()">
                            <i class="fas fa-plus mr-1"></i> Mi emprendimiento es nuevo
                        </label>
                    </div>
                </div>

                {{-- Bloque: existente --}}
                <div id="bloque-existente" style="{{ old('tipo_registro')==='nuevo' ? 'display:none':'' }}">
                    <div class="form-group">
                        <label>Emprendimiento <span class="text-danger">*</span></label>
                        <select name="emprendimiento_id" id="sel-emp" class="form-control">
                            <option value="">— Buscar —</option>
                            @foreach($emprendimientos as $e)
                                <option value="{{ $e->id_emprendimiento }}"
                                    {{ old('emprendimiento_id')==$e->id_emprendimiento ? 'selected':'' }}>
                                    {{ $e->nombre }}@if($e->region) — {{ $e->region->nombre_region }}@endif
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Bloque: nuevo --}}
                <div id="bloque-nuevo" style="{{ old('tipo_registro')==='nuevo' ? '':'display:none' }}">
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label>Nombre del emprendimiento <span class="text-danger">*</span></label>
                            <input type="text" name="emp_nombre" value="{{ old('emp_nombre') }}" class="form-control">
                        </div>
                        <div class="form-group col-md-6">
                            <label>Categoría <span class="text-danger">*</span></label>
                            <select name="emp_categoria_id" class="form-control">
                                <option value="">— Seleccionar —</option>
                                @foreach($categorias as $cat)
                                    <option value="{{ $cat->id_categoria }}" {{ old('emp_categoria_id')==$cat->id_categoria ? 'selected':'' }}>
                                        {{ $cat->nombre_categoria }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label>Región <span class="text-danger">*</span></label>
                            <select name="emp_region_id" class="form-control">
                                <option value="">— Seleccionar —</option>
                                @foreach($regiones as $reg)
                                    <option value="{{ $reg->id_region }}" {{ old('emp_region_id')==$reg->id_region ? 'selected':'' }}>
                                        {{ $reg->nombre_region }}@if($reg->proyecto) — {{ $reg->proyecto->nombre_proyecto }}@endif
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Sector / Rubro</label>
                            <input type="text" name="emp_sector_rubro" value="{{ old('emp_sector_rubro') }}" class="form-control" placeholder="Ej. Alimentación">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Dirección <small class="text-muted">(opcional)</small></label>
                        <input type="text" name="emp_direccion" value="{{ old('emp_direccion') }}" class="form-control">
                    </div>
                </div>

                <hr>
                <h5 class="text-primary mb-3"><i class="fas fa-lock mr-1"></i> Contraseña de Acceso</h5>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Contraseña <span class="text-danger">*</span></label>
                        <input type="password" name="contrasena" class="form-control" required minlength="6">
                    </div>
                    <div class="form-group col-md-6">
                        <label>Confirmar <span class="text-danger">*</span></label>
                        <input type="password" name="contrasena_confirmation" class="form-control" required>
                    </div>
                </div>

                <div class="alert alert-info py-2">
                    <i class="fas fa-info-circle mr-1"></i>
                    Tu solicitud será revisada por el técnico asignado antes de activarse.
                </div>

                <div class="d-flex justify-content-between align-items-center">
                    <a href="/login" class="text-muted"><i class="fas fa-arrow-left mr-1"></i> Ya tengo cuenta</a>
                    <button type="submit" class="btn btn-warning px-4">
                        <i class="fas fa-paper-plane mr-1"></i> Enviar Solicitud
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
function toggleTipo() {
    const esNuevo = document.querySelector('input[name="tipo_registro"]:checked')?.value === 'nuevo';
    document.getElementById('bloque-existente').style.display = esNuevo ? 'none' : '';
    document.getElementById('bloque-nuevo').style.display     = esNuevo ? '' : 'none';
}
$(function () {
    $('#sel-emp').select2({ theme: 'bootstrap4', placeholder: '— Buscar emprendimiento —', allowClear: true });
});
</script>
</body>
</html>
