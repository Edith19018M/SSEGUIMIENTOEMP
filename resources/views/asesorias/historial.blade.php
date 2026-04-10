@extends('layouts.app')

@section('title', $titulo)
@section('titulo', $titulo)
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="/asesorias">Asesorías</a></li>
    <li class="breadcrumb-item active">Historial</li>
@endsection

@section('content')
@php
$estadoLabels = [
    'suspendido'   => ['label' => 'Suspendido',   'class' => 'badge-secondary'],
    'espera'       => ['label' => 'Espera',        'class' => 'badge-warning'],
    'no_realizado' => ['label' => 'No realizado',  'class' => 'badge-danger'],
    'en_proceso'   => ['label' => 'En proceso',    'class' => 'badge-info'],
    'ejecutado'    => ['label' => 'Ejecutado',     'class' => 'badge-success'],
];
@endphp

<div class="card card-outline card-primary">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-history mr-1"></i> {{ $titulo }}</h3>
        <div class="card-tools">
            <form method="GET" class="d-inline-flex align-items-center">
                <input type="text" name="busqueda" class="form-control form-control-sm mr-2"
                       placeholder="Buscar por emprendimiento..." value="{{ request('busqueda') }}">
                <button class="btn btn-sm btn-default"><i class="fas fa-search"></i></button>
                @if(request('busqueda'))
                    <a href="{{ request()->url() }}" class="btn btn-sm btn-default ml-1"><i class="fas fa-times"></i></a>
                @endif
            </form>
        </div>
    </div>
    <div class="card-body p-0">
        @if(empty($grupos))
            <p class="text-center text-muted py-4">
                <i class="fas fa-check-circle fa-2x d-block mb-2 text-success"></i>
                No hay actividades o compromisos pendientes.
            </p>
        @else
            @foreach($grupos as $grupo)
            @php
                $emp     = $grupo['emprendimiento'];
                $region  = $emp->region;
                $proyecto = $region?->proyecto;
                $emprendedores = $grupo['emprendedores'];
                $comps   = $grupo['compromisos'];
            @endphp
            <div class="border-bottom px-3 pt-3 pb-1">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="font-weight-bold mb-0">
                            <i class="fas fa-rocket mr-1 text-primary"></i>
                            <a href="/emprendimientos/{{ $emp->id_emprendimiento }}">{{ $emp->nombre }}</a>
                        </h6>
                        <small class="text-muted">
                            @if($proyecto) <span class="badge badge-info">{{ $proyecto->nombre_proyecto }}</span> @endif
                            @if($region)   <span class="badge badge-secondary">{{ $region->nombre_region }}</span> @endif
                        </small>
                    </div>
                    <div class="text-right">
                        @if($emprendedores->isNotEmpty())
                        <small class="text-muted">
                            <i class="fas fa-users mr-1"></i>
                            {{ $emprendedores->map(fn($e) => trim($e->nombre . ' ' . $e->apellidos))->implode(' · ') }}
                        </small>
                        @endif
                    </div>
                </div>
            </div>
            <table class="table table-sm table-hover mb-0">
                <thead class="thead-light">
                    <tr>
                        <th>Actividad / Compromiso</th>
                        <th style="width:160px;">Responsable</th>
                        <th style="width:110px;">Fecha</th>
                        <th style="width:120px;">Estado</th>
                        <th style="width:120px;">Asesoría</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($comps as $c)
                    <tr>
                        <td>{{ $c->actividad }}</td>
                        <td>{{ $c->responsable }}</td>
                        <td>{{ $c->fecha ? \Carbon\Carbon::parse($c->fecha)->format('d/m/Y') : '—' }}</td>
                        <td>
                            @php $est = $estadoLabels[$c->estado] ?? ['label' => $c->estado, 'class' => 'badge-secondary'] @endphp
                            <span class="badge {{ $est['class'] }}">{{ $est['label'] }}</span>
                        </td>
                        <td>
                            @if($c->asesoria)
                                <a href="/asesorias/{{ $c->asesoria->id_asesoria }}" class="text-info">
                                    {{ \Carbon\Carbon::parse($c->asesoria->fecha)->format('d/m/Y') }}
                                </a>
                            @else
                                —
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @endforeach
        @endif
    </div>
    <div class="card-footer text-muted">
        @php $total = collect($grupos)->sum(fn($g) => count($g['compromisos'])) @endphp
        Total: {{ $total }} actividad(es) pendiente(s) en {{ count($grupos) }} emprendimiento(s)
    </div>
</div>
@endsection
