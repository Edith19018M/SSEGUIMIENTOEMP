<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Preinscripción - SSISTEMALED</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .form-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
            margin: 20px auto;
            max-width: 900px;
        }
        .form-header {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .form-header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 10px;
        }
        .form-header p {
            font-size: 1.1rem;
            opacity: 0.9;
            margin: 0;
        }
        .form-body {
            padding: 40px;
        }
        .section-title {
            color: #667eea;
            font-weight: 600;
            font-size: 1.3rem;
            margin: 30px 0 20px 0;
            padding-bottom: 10px;
            border-bottom: 2px solid #f0f0f0;
        }
        .section-title i {
            margin-right: 10px;
        }
        .form-group label {
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }
        .form-control {
            border: 2px solid #e9ecef;
            border-radius: 8px;
            padding: 12px 16px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .btn-submit {
            background: linear-gradient(45deg, #667eea, #764ba2);
            border: none;
            padding: 15px 40px;
            font-size: 1.2rem;
            font-weight: 600;
            border-radius: 50px;
            color: white;
            width: 100%;
            margin-top: 20px;
            transition: all 0.3s ease;
        }
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
            color: white;
        }
        .btn-cancel {
            background: #6c757d;
            border: none;
            padding: 15px 40px;
            font-size: 1.2rem;
            font-weight: 600;
            border-radius: 50px;
            color: white;
            width: 100%;
            margin-top: 10px;
            transition: all 0.3s ease;
        }
        .btn-cancel:hover {
            background: #5a6268;
            transform: translateY(-2px);
            color: white;
        }
        .alert {
            border-radius: 10px;
            border: none;
        }
        .alert-danger {
            background: linear-gradient(45deg, #ff6b6b, #ee5a52);
            color: white;
        }
        .alert-info {
            background: linear-gradient(45deg, #74b9ff, #0984e3);
            color: white;
        }
        .invalid-feedback {
            font-weight: 500;
        }
        .required-field::after {
            content: " *";
            color: #dc3545;
            font-weight: bold;
        }
        @media (max-width: 768px) {
            .form-header h1 {
                font-size: 2rem;
            }
            .form-body {
                padding: 20px;
            }
            .btn-submit, .btn-cancel {
                padding: 12px 30px;
                font-size: 1.1rem;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="form-container">
        <div class="form-header">
            <h1><i class="fas fa-rocket"></i> Preinscripción</h1>
            <p>Sistema de Seguimiento de Emprendedores</p>
        </div>

        <div class="form-body">
            <form action="/preinscripciones" method="POST">
                @csrf

                @if ($errors->any())
                <div class="alert alert-danger">
                    <h5><i class="fas fa-exclamation-triangle"></i> Por favor corrige los siguientes errores:</h5>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <h5 class="section-title">
                    <i class="fas fa-user"></i> Información Personal
                </h5>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="nombre" class="required-field">Nombre</label>
                            <input type="text" name="nombre" id="nombre" class="form-control @error('nombre') is-invalid @enderror"
                                   value="{{ old('nombre') }}" required>
                            @error('nombre')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="apellido">Apellido</label>
                            <input type="text" name="apellido" id="apellido" class="form-control @error('apellido') is-invalid @enderror"
                                   value="{{ old('apellido') }}">
                            @error('apellido')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="correo" class="required-field">Correo Electrónico</label>
                            <input type="email" name="correo" id="correo" class="form-control @error('correo') is-invalid @enderror"
                                   value="{{ old('correo') }}" required>
                            @error('correo')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="telefono">Teléfono</label>
                            <input type="tel" name="telefono" id="telefono" class="form-control @error('telefono') is-invalid @enderror"
                                   value="{{ old('telefono') }}">
                            @error('telefono')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="ci">Cédula de Identidad</label>
                            <input type="text" name="ci" id="ci" class="form-control @error('ci') is-invalid @enderror"
                                   value="{{ old('ci') }}">
                            @error('ci')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="carrera">Carrera/Profesión</label>
                            <input type="text" name="carrera" id="carrera" class="form-control @error('carrera') is-invalid @enderror"
                                   value="{{ old('carrera') }}">
                            @error('carrera')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="año_estudio">Año de Estudio</label>
                    <input type="text" name="año_estudio" id="año_estudio" class="form-control @error('año_estudio') is-invalid @enderror"
                           value="{{ old('año_estudio') }}" placeholder="Ej: 2do Año, 4to Semestre">
                    @error('año_estudio')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- ══ Tipo de registro ══ --}}
                <h5 class="section-title">
                    <i class="fas fa-tag"></i> Tipo de Solicitud
                </h5>
                <div class="form-group">
                    <label>Rol solicitado</label>
                    <select name="rol_solicitado" id="rol_solicitado" class="form-control">
                        <option value="Emprendedor" {{ old('rol_solicitado', 'Emprendedor') === 'Emprendedor' ? 'selected' : '' }}>Emprendedor</option>
                        <option value="Incubado"    {{ old('rol_solicitado') === 'Incubado'    ? 'selected' : '' }}>Incubado (en proceso de incubación)</option>
                        <option value="Técnico"     {{ old('rol_solicitado') === 'Técnico'     ? 'selected' : '' }}>Técnico</option>
                        <option value="Coordinador" {{ old('rol_solicitado') === 'Coordinador' ? 'selected' : '' }}>Coordinador</option>
                    </select>
                </div>

                {{-- Campos adicionales solo para Incubado --}}
                <div id="bloque-incubado" style="display:none;">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Edad</label>
                                <input type="number" name="edad" value="{{ old('edad') }}" class="form-control" min="1" max="120">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Sexo</label>
                                <select name="sexo" class="form-control">
                                    <option value="">—</option>
                                    <option value="Varón" {{ old('sexo') === 'Varón' ? 'selected' : '' }}>Varón</option>
                                    <option value="Mujer" {{ old('sexo') === 'Mujer' ? 'selected' : '' }}>Mujer</option>
                                    <option value="Otro"  {{ old('sexo') === 'Otro'  ? 'selected' : '' }}>Otro</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>¿Participaste en la feria de tu instituto?</label>
                                <select name="participaste_feria" class="form-control">
                                    <option value="">—</option>
                                    <option value="1" {{ old('participaste_feria') == '1' ? 'selected' : '' }}>Sí</option>
                                    <option value="0" {{ old('participaste_feria') == '0' ? 'selected' : '' }}>No</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Instituto técnico al que perteneces</label>
                        <input type="text" name="instituto" value="{{ old('instituto') }}" class="form-control"
                               placeholder="Ej: Instituto Tecnológico Ayacucho">
                    </div>
                    <div class="form-group">
                        <label>Modalidad del emprendimiento</label>
                        <select name="modalidad" id="preinscripcion_modalidad" class="form-control">
                            <option value="individual" {{ old('modalidad', 'individual') === 'individual' ? 'selected' : '' }}>Individual</option>
                            <option value="grupal"     {{ old('modalidad') === 'grupal'     ? 'selected' : '' }}>Grupal</option>
                        </select>
                    </div>
                    <div id="bloque-integrantes-preinscripcion" style="display:none;">
                        <div class="form-group">
                            <label>Integrantes del equipo (un nombre por línea)</label>
                            <textarea name="integrantes_grupo" class="form-control" rows="3">{{ old('integrantes_grupo') }}</textarea>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>¿Por qué quieren participar en ACTIVA TU IDEA – Capital Semilla?</label>
                        <textarea name="motivacion" class="form-control" rows="3">{{ old('motivacion') }}</textarea>
                    </div>
                </div>

                <h5 class="section-title">
                    <i class="fas fa-rocket"></i> Información del Emprendimiento / Idea de Negocio
                </h5>

                <div class="form-group">
                    <label for="nombre_emprendimiento">Nombre del Emprendimiento</label>
                    <input type="text" name="nombre_emprendimiento" id="nombre_emprendimiento" class="form-control @error('nombre_emprendimiento') is-invalid @enderror"
                           value="{{ old('nombre_emprendimiento') }}">
                    @error('nombre_emprendimiento')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="descripcion_emprendimiento">Descripción del Emprendimiento</label>
                    <textarea name="descripcion_emprendimiento" id="descripcion_emprendimiento" class="form-control @error('descripcion_emprendimiento') is-invalid @enderror"
                              rows="4" placeholder="Describe tu idea de negocio, productos o servicios que ofreces...">{{ old('descripcion_emprendimiento') }}</textarea>
                    @error('descripcion_emprendimiento')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="sector_rubro">Sector/Rubro</label>
                            <input type="text" name="sector_rubro" id="sector_rubro" class="form-control @error('sector_rubro') is-invalid @enderror"
                                   value="{{ old('sector_rubro') }}" placeholder="Ej: Tecnología, Agrícola, Comercio">
                            @error('sector_rubro')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="categoria_id">Categoría</label>
                            <select name="categoria_id" id="categoria_id" class="form-control @error('categoria_id') is-invalid @enderror">
                                <option value="">Seleccionar...</option>
                                @foreach($categorias as $cat)
                                <option value="{{ $cat->id_categoria }}" {{ old('categoria_id') == $cat->id_categoria ? 'selected' : '' }}>
                                    {{ $cat->nombre_categoria }}
                                </option>
                                @endforeach
                            </select>
                            @error('categoria_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <h5 class="section-title">
                    <i class="fas fa-map-marker-alt"></i> Ubicación
                </h5>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="region_id">Región</label>
                            <select name="region_id" id="region_id" class="form-control @error('region_id') is-invalid @enderror">
                                <option value="">Seleccionar...</option>
                                @foreach($regiones as $region)
                                <option value="{{ $region->id_region }}" {{ old('region_id') == $region->id_region ? 'selected' : '' }}>
                                    {{ $region->nombre_region }}
                                </option>
                                @endforeach
                            </select>
                            @error('region_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="municipio_id">Municipio</label>
                            <select name="municipio_id" id="municipio_id" class="form-control @error('municipio_id') is-invalid @enderror">
                                <option value="">Seleccionar...</option>
                                @foreach($municipios as $mun)
                                <option value="{{ $mun->id_municipio }}" {{ old('municipio_id') == $mun->id_municipio ? 'selected' : '' }}>
                                    {{ $mun->nombre_municipio }}
                                </option>
                                @endforeach
                            </select>
                            @error('municipio_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="direccion">Dirección</label>
                    <textarea name="direccion" id="direccion" class="form-control @error('direccion') is-invalid @enderror"
                              rows="2" placeholder="Dirección completa de tu emprendimiento">{{ old('direccion') }}</textarea>
                    @error('direccion')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i>
                    <strong>Importante:</strong> Al enviar este formulario, tus datos serán revisados por nuestro equipo técnico.
                    Recibirás un correo electrónico con la confirmación de tu preinscripción y los siguientes pasos.
                </div>

                <button type="submit" class="btn-submit">
                    <i class="fas fa-paper-plane"></i> Enviar Preinscripción
                </button>

                <a href="/" class="btn-cancel">
                    <i class="fas fa-arrow-left"></i> Volver al Inicio
                </a>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
$(function () {
    function toggleIncubado() {
        var rol = $('#rol_solicitado').val();
        $('#bloque-incubado').toggle(rol === 'Incubado');
    }

    function toggleIntegrantes() {
        var mod = $('#preinscripcion_modalidad').val();
        $('#bloque-integrantes-preinscripcion').toggle(mod === 'grupal');
    }

    $('#rol_solicitado').on('change', toggleIncubado);
    $('#preinscripcion_modalidad').on('change', toggleIntegrantes);

    // Estado inicial (para old() values en validación fallida)
    toggleIncubado();
    toggleIntegrantes();
});
</script>
</body>
</html>