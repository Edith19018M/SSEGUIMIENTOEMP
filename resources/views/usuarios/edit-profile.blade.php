@extends('layouts.app')

@section('title', 'Editar Perfil')
@section('content')

<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card card-outline card-info">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-user-edit"></i> Editar Perfil</h3>
            </div>

            <form action="/profile/update" method="POST" enctype="multipart/form-data">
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

                    @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                    @endif

                    <!-- Foto de Perfil -->
                    <div class="form-group text-center mb-4">
                        <label for="foto_perfil">Foto de Perfil</label>
                        <div class="mt-2 mb-3">
                            @if($usuario && $usuario->foto_url)
                                <img src="{{ $usuario->foto_url }}" alt="Perfil" class="img-circle" width="100" height="100" style="object-fit: cover;">
                            @elseif($usuario)
                                <div class="img-circle bg-turquoise d-inline-flex align-items-center justify-content-center" style="width:100px; height:100px; color:white; font-weight:bold; font-size:40px;">
                                    {{ $usuario->iniciales }}
                                </div>
                            @else
                                <div class="img-circle bg-secondary d-inline-flex align-items-center justify-content-center" style="width:100px; height:100px; color:white; font-weight:bold; font-size:40px;">
                                    ?
                                </div>
                            @endif
                        </div>
                        <input type="file" name="foto_perfil" id="foto_perfil" class="form-control-file @error('foto_perfil') is-invalid @enderror">
                        <small class="form-text text-muted">JPG, PNG, GIF (máx. 2MB)</small>
                        @error('foto_perfil')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror

                        @if($usuario && $usuario->foto_url)
                        <div class="mt-2">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" name="eliminar_foto" id="eliminar_foto" class="custom-control-input" value="1">
                                <label class="custom-control-label text-danger" for="eliminar_foto">
                                    <small>Eliminar foto de perfil actual</small>
                                </label>
                            </div>
                        </div>
                        @endif
                    </div>
                    </div>

                    <!-- Nombre -->
                    <div class="form-group">
                        <label for="nombre">Nombre *</label>
                        <input type="text" name="nombre" id="nombre" class="form-control @error('nombre') is-invalid @enderror"
                               value="{{ old('nombre', $usuario->nombre) }}" required>
                        @error('nombre')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Apellido -->
                    <div class="form-group">
                        <label for="apellido">Apellido</label>
                        <input type="text" name="apellido" id="apellido" class="form-control @error('apellido') is-invalid @enderror"
                               value="{{ old('apellido', $usuario->apellido) }}">
                        @error('apellido')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Teléfono -->
                    <div class="form-group">
                        <label for="telefono">Teléfono</label>
                        <input type="tel" name="telefono" id="telefono" class="form-control @error('telefono') is-invalid @enderror"
                               value="{{ old('telefono', $usuario->telefono) }}">
                        @error('telefono')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Biografía -->
                    <div class="form-group">
                        <label for="biografia">Biografía</label>
                        <textarea name="biografia" id="biografia" class="form-control @error('biografia') is-invalid @enderror"
                                  rows="4" maxlength="500">{{ old('biografia', $usuario->biografia) }}</textarea>
                        <small class="form-text text-muted">Máx. 500 caracteres</small>
                        @error('biografia')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Información de lectura -->
                    <div class="form-group">
                        <label>Correo</label>
                        <input type="email" class="form-control" value="{{ $usuario->correo }}" disabled>
                        <small class="form-text text-muted">No se puede cambiar el correo</small>
                    </div>
                </div>

                <div class="card-footer">
                    <a href="/profile" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary ml-auto">Guardar Cambios</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .bg-turquoise { background-color: #2CA6A4; }
</style>

<script>
    document.getElementById('eliminar_foto').addEventListener('change', function() {
        if (this.checked) {
            if (!confirm('¿Estás seguro de que quieres eliminar tu foto de perfil? Esta acción no se puede deshacer.')) {
                this.checked = false;
            }
        }
    });
</script>
@endsection
