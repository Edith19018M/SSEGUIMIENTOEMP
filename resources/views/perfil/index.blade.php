@extends('layouts.emprendedor')

@section('title', 'Mi Perfil')
@section('titulo', 'Mi Perfil')

@section('breadcrumb')
    <li class="breadcrumb-item active">Mi Perfil</li>
@endsection

@section('content')
<div class="row mb-3">
    <div class="col-md-12">
        <div class="card card-outline card-primary">
            <div class="card-body py-3">
                <div class="d-flex align-items-center">
                    <div class="mr-3">
                        <div class="img-circle bg-primary d-flex align-items-center justify-content-center"
                             style="width:70px;height:70px;color:white;font-weight:bold;font-size:26px;">
                            {{ $usuario ? $usuario->iniciales : 'U' }}
                        </div>
                    </div>
                    <div>
                        <h4 class="mb-0">¡Bienvenido, {{ $emprendedor->nombre }} {{ $emprendedor->apellidos }}!</h4>
                        <small class="text-muted">Emprendedor · {{ now()->format('d/m/Y') }}</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    {{-- Datos Personales --}}
    <div class="col-md-5">
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-user mr-1"></i> Datos Personales</h3>
                <div class="card-tools">
                    <a href="/mi-perfil/editar" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i> Editar</a>
                </div>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-5">Nombre</dt>
                    <dd class="col-sm-7">{{ $emprendedor->nombre }} {{ $emprendedor->apellidos }}</dd>

                    <dt class="col-sm-5">C.I.</dt>
                    <dd class="col-sm-7">{{ $emprendedor->ci ?? '—' }}</dd>

                    <dt class="col-sm-5">Edad</dt>
                    <dd class="col-sm-7">{{ $emprendedor->edad ?? '—' }}</dd>

                    <dt class="col-sm-5">Sexo</dt>
                    <dd class="col-sm-7">{{ $emprendedor->sexo ?? '—' }}</dd>

                    <dt class="col-sm-5">Celular</dt>
                    <dd class="col-sm-7">{{ $emprendedor->celular ?? '—' }}</dd>

                    <dt class="col-sm-5">Correo</dt>
                    <dd class="col-sm-7">{{ $emprendedor->correo ?? '—' }}</dd>

                    <dt class="col-sm-5">Dirección</dt>
                    <dd class="col-sm-7">{{ $emprendedor->direccion ?? '—' }}</dd>

                    <dt class="col-sm-5">Carrera</dt>
                    <dd class="col-sm-7">{{ $emprendedor->carrera ?? '—' }}</dd>

                    <dt class="col-sm-5">Año Estudio</dt>
                    <dd class="col-sm-7">{{ $emprendedor->año_estudio ?? '—' }}</dd>

                    <dt class="col-sm-5">Código</dt>
                    <dd class="col-sm-7"><span class="badge badge-primary">{{ $emprendedor->codigo ?? '—' }}</span></dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-md-7">
        {{-- Mi Emprendimiento --}}
        @php $emp = $emprendedor->emprendimiento; @endphp
        <div class="card card-success card-outline">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-rocket mr-1"></i> Mi Emprendimiento</h3>
            </div>
            <div class="card-body">
                @if($emp)
                    <dl class="row mb-0">
                        <dt class="col-sm-4">Nombre</dt>
                        <dd class="col-sm-8"><strong>{{ $emp->nombre }}</strong></dd>

                        <dt class="col-sm-4">Estado</dt>
                        <dd class="col-sm-8">
                            <span class="badge badge-{{ $emp->estado_proceso === 'activo' ? 'success' : 'secondary' }}">
                                {{ ucfirst($emp->estado_proceso ?? '—') }}
                            </span>
                        </dd>

                        <dt class="col-sm-4">Región</dt>
                        <dd class="col-sm-8">{{ $emp->region?->nombre_region ?? '—' }}</dd>

                        <dt class="col-sm-4">Proyecto</dt>
                        <dd class="col-sm-8">{{ $emp->region?->proyecto?->nombre_proyecto ?? '—' }}</dd>
                    </dl>
                @else
                    <p class="text-muted mb-0">No tienes un emprendimiento vinculado aún.</p>
                @endif
            </div>
        </div>

        {{-- Compañeros del mismo emprendimiento --}}
        @if($emp && $emp->emprendedores->count() > 1)
        <div class="card card-info card-outline">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-users mr-1"></i> Compañeros de Emprendimiento</h3>
            </div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead class="thead-light"><tr><th>Nombre</th><th>CI</th><th>Celular</th></tr></thead>
                    <tbody>
                        @foreach($emp->emprendedores->where('id_emprendedor', '!=', $emprendedor->id_emprendedor) as $comp)
                        <tr>
                            <td>{{ $comp->nombre }} {{ $comp->apellidos }}</td>
                            <td>{{ $comp->ci ?? '—' }}</td>
                            <td>{{ $comp->celular ?? '—' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif
    </div>
</div>

{{-- Otros emprendimientos del proyecto --}}
@if($otrosEmprendimientos->isNotEmpty())
<div class="card card-outline card-secondary mt-2">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-sitemap mr-1"></i>
            Otros Emprendimientos del Proyecto
            <small class="text-muted ml-2">{{ $emp?->region?->proyecto?->nombre_proyecto }}</small>
        </h3>
    </div>
    <div class="card-body p-0">
        <table class="table table-sm mb-0">
            <thead class="thead-light"><tr><th>Nombre</th><th>Región</th><th>Estado</th></tr></thead>
            <tbody>
                @foreach($otrosEmprendimientos as $otro)
                <tr>
                    <td>{{ $otro->nombre }}</td>
                    <td>{{ $otro->region?->nombre_region ?? '—' }}</td>
                    <td><span class="badge badge-secondary">{{ ucfirst($otro->estado_proceso ?? '—') }}</span></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

@endsection
