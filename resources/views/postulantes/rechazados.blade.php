@extends('layouts.app')

@section('title', 'Postulaciones Rechazadas')
@section('titulo', 'Postulaciones Rechazadas')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="/postulaciones">Postulaciones</a></li>
    <li class="breadcrumb-item active">Rechazadas</li>
@endsection

@section('content')
<div class="card card-outline card-danger">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-times-circle mr-1"></i> Postulaciones Rechazadas</h3>
    </div>
    <div class="card-body p-0">
        @if($rechazados->isEmpty())
            <p class="text-center text-muted py-4">No hay registros rechazados.</p>
        @else
        <table class="table table-sm table-hover mb-0">
            <thead class="thead-light">
                <tr>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Tipo</th>
                    <th>Región</th>
                    <th>Rechazado por</th>
                    <th>Fecha</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($rechazados as $r)
                <tr>
                    <td>{{ $r->nombre }}</td>
                    <td>{{ $r->correo_acceso }}</td>
                    <td><span class="badge badge-secondary">{{ ucfirst($r->tipo) }}</span></td>
                    <td>{{ $r->region?->nombre_region ?? '—' }}</td>
                    <td>{{ $r->rechazadoPor?->nombre ?? '—' }}</td>
                    <td>{{ $r->created_at->format('d/m/Y') }}</td>
                    <td>
                        <form action="{{ route('rechazados.destroy', $r->id) }}" method="POST"
                              onsubmit="return confirm('¿Eliminar este registro?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-xs btn-outline-danger"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>
    <div class="card-footer">{{ $rechazados->links() }}</div>
</div>

<a href="/postulaciones" class="btn btn-secondary mt-2"><i class="fas fa-arrow-left mr-1"></i> Volver</a>
@endsection
