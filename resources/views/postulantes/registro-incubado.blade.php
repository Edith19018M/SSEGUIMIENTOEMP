<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inscripción Incubadora — SSISTEMALED</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body { background: linear-gradient(135deg,#1a2035,#2d3a5e); min-height:100vh; }
        .registro-card { max-width: 760px; margin: 40px auto; }
        .card { border-radius:12px; border:none; box-shadow:0 10px 40px rgba(0,0,0,.3); }
        .card-header-custom { background: linear-gradient(135deg,#667eea,#764ba2); color:#fff; padding:28px; text-align:center; border-radius:12px 12px 0 0; }
    </style>
</head>
<body>
<div class="container">
<div class="registro-card">
    <div class="card">
        <div class="card-header-custom">
            <i class="fas fa-seedling fa-2x mb-2"></i>
            <h3 class="mb-0">Inscripción a la Incubadora</h3>
            <p class="mb-0 mt-1" style="opacity:.85;">ACTIVA TU IDEA — SSISTEMALED</p>
        </div>
        <div class="card-body p-4">

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
            @endif

            <form action="/registro-incubado" method="POST">
                @csrf

                <h6 class="font-weight-bold text-uppercase text-muted mb-3">Datos Personales</h6>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Nombre <span class="text-danger">*</span></label>
                        <input type="text" name="nombre" value="{{ old('nombre') }}" class="form-control" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label>Apellidos</label>
                        <input type="text" name="apellidos" value="{{ old('apellidos') }}" class="form-control">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Celular <span class="text-danger">*</span></label>
                        <input type="text" name="celular" value="{{ old('celular') }}" class="form-control" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label>Correo <span class="text-danger">*</span> <small class="text-muted">(usuario de acceso)</small></label>
                        <input type="email" name="correo" value="{{ old('correo') }}" class="form-control" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Instituto / Universidad <span class="text-danger">*</span></label>
                    <input type="text" name="instituto" value="{{ old('instituto') }}" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Descripción de tu idea de negocio <span class="text-danger">*</span></label>
                    <textarea name="idea_negocio" class="form-control" rows="4" required>{{ old('idea_negocio') }}</textarea>
                </div>

                <hr>
                <h6 class="font-weight-bold text-uppercase text-muted mb-3">Incubación</h6>

                <div class="form-group">
                    <div class="btn-group btn-group-toggle w-100" data-toggle="buttons">
                        <label class="btn btn-outline-secondary {{ old('tipo_registro','nuevo')==='existente' ? 'active':'' }}">
                            <input type="radio" name="tipo_registro" value="existente"
                                   {{ old('tipo_registro')==='existente' ? 'checked':'' }}
                                   onchange="toggleTipo()">
                            <i class="fas fa-users mr-1"></i> Unirme a incubación existente
                        </label>
                        <label class="btn btn-outline-warning {{ old('tipo_registro','nuevo')==='nuevo' ? 'active':'' }}">
                            <input type="radio" name="tipo_registro" value="nuevo"
                                   {{ old('tipo_registro','nuevo')==='nuevo' ? 'checked':'' }}
                                   onchange="toggleTipo()">
                            <i class="fas fa-lightbulb mr-1"></i> Mi incubación es nueva
                        </label>
                    </div>
                </div>

                {{-- Bloque: existente --}}
                <div id="bloque-existente" style="{{ old('tipo_registro')==='existente' ? '':'display:none' }}">
                    <div class="form-group">
                        <label>Incubación existente <span class="text-danger">*</span></label>
                        <select name="emprendimiento_id" class="form-control">
                            <option value="">— Seleccionar —</option>
                            @foreach($incubaciones as $inc)
                                <option value="{{ $inc->id_emprendimiento }}" {{ old('emprendimiento_id')==$inc->id_emprendimiento ? 'selected':'' }}>
                                    {{ $inc->nombre }}@if($inc->region) — {{ $inc->region->nombre_region }}@endif
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Bloque: nueva --}}
                <div id="bloque-nuevo" style="{{ old('tipo_registro')==='existente' ? 'display:none':'' }}">
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label>Nombre de la incubación <span class="text-danger">*</span></label>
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
                            <input type="text" name="emp_sector_rubro" value="{{ old('emp_sector_rubro') }}" class="form-control">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Dirección <small class="text-muted">(opcional)</small></label>
                        <input type="text" name="emp_direccion" value="{{ old('emp_direccion') }}" class="form-control">
                    </div>
                </div>

                <hr>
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

                <div class="d-flex justify-content-between">
                    <a href="/login" class="btn btn-outline-secondary"><i class="fas fa-arrow-left mr-1"></i> Ya tengo cuenta</a>
                    <button type="submit" class="btn btn-warning px-4">
                        <i class="fas fa-paper-plane mr-1"></i> Enviar Solicitud
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function toggleTipo() {
    const val = document.querySelector('input[name="tipo_registro"]:checked')?.value;
    document.getElementById('bloque-existente').style.display = val === 'existente' ? '' : 'none';
    document.getElementById('bloque-nuevo').style.display     = val === 'nuevo'     ? '' : 'none';
}
</script>
</body>
</html>
