@extends('layouts.emprendedor')

@section('title', 'Mi Incubación')
@section('titulo', 'Mi Incubación')
@section('breadcrumb')
    <li class="breadcrumb-item active">Mi Incubación</li>
@endsection

@section('content')
<div class="row">

    {{-- ══ Datos personales ══ --}}
    <div class="col-md-5">
        <div class="card card-outline card-purple">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-user-graduate mr-1"></i> Mis Datos</h3>
                <div class="card-tools">
                    <span class="badge badge-warning">En Incubación</span>
                </div>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-5">Nombre</dt>
                    <dd class="col-sm-7">{{ $usuario->nombre }}</dd>

                    <dt class="col-sm-5">Correo</dt>
                    <dd class="col-sm-7">{{ $usuario->correo }}</dd>

                    <dt class="col-sm-5">Instituto</dt>
                    <dd class="col-sm-7">{{ $usuario->instituto ?? '—' }}</dd>
                </dl>
            </div>
        </div>
    </div>

    {{-- ══ Idea de negocio ══ --}}
    <div class="col-md-7">
        <div class="card card-outline card-warning">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-lightbulb mr-1"></i> Mi Idea de Negocio</h3>
            </div>
            <div class="card-body">
                @if($usuario->idea_negocio)
                    <p style="white-space: pre-wrap;">{{ $usuario->idea_negocio }}</p>
                @else
                    <p class="text-muted">No hay descripción registrada aún.</p>
                @endif
            </div>
        </div>
    </div>

</div>

<div class="card card-outline card-info mt-3">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-info-circle mr-1"></i> Estado de tu proceso</h3>
    </div>
    <div class="card-body">
        <p class="mb-1">
            <i class="fas fa-check-circle text-success mr-1"></i>
            Tu inscripción está registrada y en proceso de revisión por el equipo técnico.
        </p>
        <p class="mb-0">
            <i class="fas fa-arrow-right text-warning mr-1"></i>
            Una vez aprobado, serás promovido a <strong>Emprendedor</strong> y podrás acceder a todas las funcionalidades del sistema.
        </p>
    </div>
</div>

{{-- ══ Asesorías recibidas ══ --}}
@php $asesorias = $usuario->emprendimientoIncubacion?->asesorias ?? collect(); @endphp
<div class="card card-outline card-success mt-3">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-handshake mr-1"></i> Mis Asesorías</h3>
        <div class="card-tools">
            <a href="{{ route('asesorias.formulario') }}" class="btn btn-sm btn-success">
                <i class="fas fa-plus"></i> Nueva Asesoría
            </a>
        </div>
    </div>
    <div class="card-body p-0">
        @if($asesorias->isEmpty())
            <p class="text-muted p-3 mb-0">Aún no tienes asesorías registradas.</p>
        @else
            <table class="table table-sm table-hover mb-0">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Tipo</th>
                        <th>Temática</th>
                        <th>Compromisos</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($asesorias->sortByDesc('fecha') as $asesoria)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($asesoria->fecha)->format('d/m/Y') }}</td>
                        <td>{{ $asesoria->tipo }}</td>
                        <td>{{ Str::limit($asesoria->tematica, 50) }}</td>
                        <td>
                            <span class="badge badge-secondary">{{ $asesoria->compromisos->count() }}</span>
                        </td>
                        <td>
                            <a href="/asesorias/{{ $asesoria->id_asesoria }}" class="btn btn-xs btn-outline-info">Ver</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
@endsection
