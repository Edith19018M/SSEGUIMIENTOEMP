@extends('layouts.app')

@section('title', 'Formulario de Preinscripción')
@section('content')

<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card card-outline card-info">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-edit"></i> Formulario de Preinscripción</h3>
            </div>

            <form action="/preinscripciones" method="POST">
                @csrf
                <div class="card-body">
                    @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <h5 class="mb-3"><i class="fas fa-user"></i> Información Personal</h5>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="nombre">Nombre *</label>
                                <input type="text" name="nombre" id="nombre" class="form-control @error('nombre') is-invalid @enderror"
                                       value="{{ old('nombre') }}" required>
                                @error('nombre')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="apellido">Apellido</label>
                                <input type="text" name="apellido" id="apellido" class="form-control @error('apellido') is-invalid @enderror"
                                       value="{{ old('apellido') }}">
                                @error('apellido')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="correo">Correo Electrónico *</label>
                                <input type="email" name="correo" id="correo" class="form-control @error('correo') is-invalid @enderror"
                                       value="{{ old('correo') }}" required>
                                @error('correo')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="telefono">Teléfono</label>
                                <input type="tel" name="telefono" id="telefono" class="form-control @error('telefono') is-invalid @enderror"
                                       value="{{ old('telefono') }}">
                                @error('telefono')
                                <span class="invalid-feedback">{{ $message }}</span>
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
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="carrera">Carrera/Profesión</label>
                                <input type="text" name="carrera" id="carrera" class="form-control @error('carrera') is-invalid @enderror"
                                       value="{{ old('carrera') }}">
                                @error('carrera')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="año_estudio">Año de Estudio</label>
                        <input type="text" name="año_estudio" id="año_estudio" class="form-control @error('año_estudio') is-invalid @enderror"
                               value="{{ old('año_estudio') }}" placeholder="Ej: 2do Año, 4to Semestre">
                        @error('año_estudio')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <hr>

                    <h5 class="mb-3"><i class="fas fa-rocket"></i> Información del Emprendimiento</h5>

                    <div class="form-group">
                        <label for="nombre_emprendimiento">Nombre del Emprendimiento</label>
                        <input type="text" name="nombre_emprendimiento" id="nombre_emprendimiento" class="form-control @error('nombre_emprendimiento') is-invalid @enderror"
                               value="{{ old('nombre_emprendimiento') }}">
                        @error('nombre_emprendimiento')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="descripcion_emprendimiento">Descripción del Emprendimiento</label>
                        <textarea name="descripcion_emprendimiento" id="descripcion_emprendimiento" class="form-control @error('descripcion_emprendimiento') is-invalid @enderror"
                                  rows="4">{{ old('descripcion_emprendimiento') }}</textarea>
                        @error('descripcion_emprendimiento')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="sector_rubro">Sector/Rubro</label>
                                <input type="text" name="sector_rubro" id="sector_rubro" class="form-control @error('sector_rubro') is-invalid @enderror"
                                       value="{{ old('sector_rubro') }}" placeholder="Ej: Tecnología, Agrícola, Comercio">
                                @error('sector_rubro')
                                <span class="invalid-feedback">{{ $message }}</span>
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
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <hr>

                    <h5 class="mb-3"><i class="fas fa-map-marker-alt"></i> Ubicación</h5>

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
                                <span class="invalid-feedback">{{ $message }}</span>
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
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="direccion">Dirección</label>
                        <textarea name="direccion" id="direccion" class="form-control @error('direccion') is-invalid @enderror"
                                  rows="2">{{ old('direccion') }}</textarea>
                        @error('direccion')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <hr>

                    <h5 class="mb-3"><i class="fas fa-lock"></i> Rol Solicitado</h5>

                    <div class="form-group">
                        <label for="rol_solicitado">Rol *</label>
                        <select name="rol_solicitado" id="rol_solicitado" class="form-control @error('rol_solicitado') is-invalid @enderror" required>
                            <option value="">Seleccionar rol...</option>
                            <option value="Emprendedor" {{ old('rol_solicitado') == 'Emprendedor' ? 'selected' : '' }}>Emprendedor</option>
                            <option value="Coordinador Técnico" {{ old('rol_solicitado') == 'Coordinador Técnico' ? 'selected' : '' }}>Coordinador Técnico</option>
                            <option value="Super Admin" {{ old('rol_solicitado') == 'Super Admin' ? 'selected' : '' }}>Super Admin</option>
                        </select>
                        <small class="form-text text-muted">Selecciona el rol que deseas. Será validado por el equipo técnico.</small>
                        @error('rol_solicitado')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        Al enviar este formulario, tus datos serán revisados por nuestro equipo técnico. Recibirás un correo con la confirmación.
                    </div>
                </div>

                <div class="card-footer">
                    <a href="/" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary ml-auto">Enviar Preinscripción</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
