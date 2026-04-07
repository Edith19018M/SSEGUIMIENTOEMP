<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inscripción Incubadora — SSISTEMALED</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body { background: linear-gradient(135deg, #1a2035 0%, #2d3a5e 100%); min-height: 100vh; font-family: 'Segoe UI', sans-serif; }
        .registro-card { max-width: 780px; margin: 40px auto; }
        .section-title { font-size: 0.78rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px;
                         color: #fff; background: #343a40; padding: 6px 12px; border-radius: 4px; margin: 1.5rem 0 1rem; }
        .card { border-radius: 12px; border: none; box-shadow: 0 10px 40px rgba(0,0,0,.3); }
        .card-header-custom { background: linear-gradient(135deg, #667eea, #764ba2); color:#fff; padding:30px; text-align:center; border-radius:12px 12px 0 0; }
        .card-header-custom h2 { font-weight:700; margin:0; }
        .card-header-custom p { opacity:.85; margin:6px 0 0; }
        .form-control { border-radius: 6px; }
        label { font-weight: 600; font-size: 0.9rem; }
        .required-mark::after { content: " *"; color: #dc3545; }
        #bloque-integrantes { display: none; }
    </style>
</head>
<body>
<div class="container">
    <div class="registro-card">

        <div class="card">
            <div class="card-header-custom">
                <i class="fas fa-seedling fa-2x mb-2"></i>
                <h2>Inscripción a la Incubadora</h2>
                <p>ACTIVA TU IDEA — Capital Semilla · SSISTEMALED</p>
            </div>
            <div class="card-body p-4">

                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $e)
                                <li>{{ $e }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="/registro-incubado" method="POST">
                    @csrf

                    {{-- ══ Datos personales ══ --}}
                    <div class="section-title"><i class="fas fa-user mr-1"></i> Datos Personales</div>

                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label class="required-mark">Nombre</label>
                            <input type="text" name="nombre" value="{{ old('nombre') }}" class="form-control @error('nombre') is-invalid @enderror" required>
                            @error('nombre')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-group col-md-6">
                            <label class="required-mark">Apellidos</label>
                            <input type="text" name="apellidos" value="{{ old('apellidos') }}" class="form-control @error('apellidos') is-invalid @enderror" required>
                            @error('apellidos')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-3">
                            <label class="required-mark">Edad</label>
                            <input type="number" name="edad" value="{{ old('edad') }}" class="form-control @error('edad') is-invalid @enderror" min="1" max="120" required>
                            @error('edad')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-group col-md-3">
                            <label class="required-mark">Sexo</label>
                            <select name="sexo" class="form-control @error('sexo') is-invalid @enderror" required>
                                <option value="">—</option>
                                <option value="Varón"  {{ old('sexo') === 'Varón'  ? 'selected' : '' }}>Varón</option>
                                <option value="Mujer"  {{ old('sexo') === 'Mujer'  ? 'selected' : '' }}>Mujer</option>
                                <option value="Otro"   {{ old('sexo') === 'Otro'   ? 'selected' : '' }}>Otro</option>
                            </select>
                            @error('sexo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-group col-md-6">
                            <label class="required-mark">Celular</label>
                            <input type="text" name="celular" value="{{ old('celular') }}" class="form-control @error('celular') is-invalid @enderror" required>
                            @error('celular')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    {{-- ══ Instituto ══ --}}
                    <div class="section-title"><i class="fas fa-university mr-1"></i> Instituto</div>

                    <div class="form-row">
                        <div class="form-group col-md-7">
                            <label class="required-mark">Instituto técnico al que perteneces</label>
                            <input type="text" name="instituto" value="{{ old('instituto') }}" class="form-control @error('instituto') is-invalid @enderror"
                                   placeholder="Ej: Instituto Tecnológico Ayacucho" required>
                            @error('instituto')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-group col-md-5">
                            <label class="required-mark">Carrera técnica</label>
                            <input type="text" name="carrera" value="{{ old('carrera') }}" class="form-control @error('carrera') is-invalid @enderror"
                                   placeholder="Ej: Gastronomía, Electrónica" required>
                            @error('carrera')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label>¿Participaste en la feria productiva interna de tu instituto?</label>
                        <div>
                            <div class="custom-control custom-radio custom-control-inline">
                                <input type="radio" id="feria_si" name="participaste_feria" value="1" class="custom-control-input"
                                       {{ old('participaste_feria') == '1' ? 'checked' : '' }}>
                                <label class="custom-control-label" for="feria_si">Sí</label>
                            </div>
                            <div class="custom-control custom-radio custom-control-inline">
                                <input type="radio" id="feria_no" name="participaste_feria" value="0" class="custom-control-input"
                                       {{ old('participaste_feria') == '0' ? 'checked' : '' }}>
                                <label class="custom-control-label" for="feria_no">No</label>
                            </div>
                        </div>
                    </div>

                    {{-- ══ Idea de negocio ══ --}}
                    <div class="section-title"><i class="fas fa-lightbulb mr-1"></i> Idea de Negocio</div>

                    <div class="form-group">
                        <label class="required-mark">Nombre del emprendimiento o idea de negocio</label>
                        <input type="text" name="nombre_idea" value="{{ old('nombre_idea') }}" class="form-control @error('nombre_idea') is-invalid @enderror" required>
                        @error('nombre_idea')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label class="required-mark">¿Tu emprendimiento es individual o grupal?</label>
                        <div>
                            <div class="custom-control custom-radio custom-control-inline">
                                <input type="radio" id="mod_ind" name="modalidad" value="individual" class="custom-control-input"
                                       {{ old('modalidad', 'individual') === 'individual' ? 'checked' : '' }}>
                                <label class="custom-control-label" for="mod_ind">Individual</label>
                            </div>
                            <div class="custom-control custom-radio custom-control-inline">
                                <input type="radio" id="mod_gru" name="modalidad" value="grupal" class="custom-control-input"
                                       {{ old('modalidad') === 'grupal' ? 'checked' : '' }}>
                                <label class="custom-control-label" for="mod_gru">Grupal</label>
                            </div>
                        </div>
                    </div>

                    <div id="bloque-integrantes">
                        <div class="form-group">
                            <label>Nombres y apellidos de los demás integrantes del equipo</label>
                            <textarea name="integrantes_grupo" class="form-control @error('integrantes_grupo') is-invalid @enderror"
                                      rows="3" placeholder="Un integrante por línea">{{ old('integrantes_grupo') }}</textarea>
                            @error('integrantes_grupo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="required-mark">Breve descripción del emprendimiento o idea de negocio</label>
                        <textarea name="descripcion_idea" class="form-control @error('descripcion_idea') is-invalid @enderror"
                                  rows="4" placeholder="¿Qué problema resuelve? ¿A quién va dirigido? ¿Qué hace diferente?">{{ old('descripcion_idea') }}</textarea>
                        @error('descripcion_idea')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label class="required-mark">¿Por qué quieres participar en el concurso ACTIVA TU IDEA – Capital Semilla?</label>
                        <textarea name="motivacion" class="form-control @error('motivacion') is-invalid @enderror"
                                  rows="3">{{ old('motivacion') }}</textarea>
                        @error('motivacion')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- ══ Acceso al sistema ══ --}}
                    <div class="section-title"><i class="fas fa-lock mr-1"></i> Acceso al Sistema</div>

                    <div class="form-row">
                        <div class="form-group col-md-12">
                            <label class="required-mark">Correo electrónico (será tu usuario de acceso)</label>
                            <input type="email" name="correo" value="{{ old('correo') }}" class="form-control @error('correo') is-invalid @enderror" required>
                            @error('correo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label class="required-mark">Contraseña</label>
                            <input type="password" name="contrasena" class="form-control @error('contrasena') is-invalid @enderror" required minlength="6">
                            @error('contrasena')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-group col-md-6">
                            <label class="required-mark">Confirmar contraseña</label>
                            <input type="password" name="contrasena_confirmation" class="form-control" required>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <a href="/login" class="text-white"><i class="fas fa-arrow-left mr-1"></i> Ya tengo cuenta</a>
                        <button type="submit" class="btn btn-warning btn-lg px-5 font-weight-bold">
                            <i class="fas fa-paper-plane mr-1"></i> Enviar inscripción
                        </button>
                    </div>
                </form>

            </div>
        </div>

    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
$(function () {
    $('input[name="modalidad"]').on('change', function () {
        $('#bloque-integrantes').toggle($(this).val() === 'grupal');
    });
    // Mostrar si venía con old('modalidad') = grupal
    if ($('input[name="modalidad"]:checked').val() === 'grupal') {
        $('#bloque-integrantes').show();
    }
});
</script>
</body>
</html>
