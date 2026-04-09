@extends('layouts.app')

@section('title', 'Emprendimientos — CEMSE')

@push('styles')
    <style>
        .topbar-page { background: #1b3f80; }
        .topbar-page .nav-link { color: rgba(255,255,255,.9); font-weight: 500; }
        .topbar-page .btn-login { border-radius: 40px; background: #ff6a00; border: 1px solid #ff6a00; color: white; padding: .6rem 1.4rem; font-weight: 700; }
        .topbar-page .btn-login:hover { background: #ff853f; border-color: #ff853f; }
        .page-title { text-align: center; padding: 4rem 0 2rem; }
        .page-title h1 { font-size: 3rem; font-weight: 800; letter-spacing: 1px; }
        .emprendimientos-layout { padding-bottom: 4rem; }
        .featured-card { background: white; border-radius: 20px; border: 1px solid rgba(0,0,0,.08); min-height: 400px; transition: transform .25s ease, box-shadow .25s ease; }
        .featured-card:hover { transform: translateY(-6px); box-shadow: 0 18px 40px rgba(0,0,0,.08); }
        .featured-card .card-body { display: flex; flex-direction: column; justify-content: space-between; }
        .featured-card h5 { font-weight: 700; }
        .featured-card p { color: #6c757d; }
        .featured-card .btn-read { background: #1b3f80; color: white; border-radius: 40px; border: none; }
        .featured-card .btn-read:hover { background: #16356f; }
        .project-badge { background: #ff5722; color: white; padding: .25rem .5rem; border-radius: 20px; font-size: .8rem; font-weight: 600; }
        @media (max-width: 768px) { .page-title h1 { font-size: 2.3rem; } }
    </style>
@endpush

@section('content')
    <div class="container-fluid emprendimientos-layout">
        <div class="page-title">
            <h1>EMPRENDIMIENTOS</h1>
        </div>

        <div class="row">
            @foreach($emprendimientos as $emprendimiento)
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="featured-card h-100">
                        <div class="card-body d-flex flex-column">
                            <div>
                                @php
                                    $nombreEmprendimiento = $emprendimiento->nombre ?? $emprendimiento->nombre_emprendimiento ?? 'Emprendimiento';
                                    $logoPath = $emprendimiento->logo ?? $emprendimiento->imagen ?? null;
                                    $logoUrl = $logoPath
                                        ? (filter_var($logoPath, FILTER_VALIDATE_URL) ? $logoPath : asset("storage/{$logoPath}"))
                                        : 'https://via.placeholder.com/400x220/ffb347/ffffff?text=Logo';
                                @endphp
                                <div class="project-badge mb-3">{{ $emprendimiento->proyecto->nombre_proyecto }}</div>
                                <img src="{{ $logoUrl }}" alt="{{ $nombreEmprendimiento }}" class="img-fluid rounded mb-3">
                                <h5>{{ $nombreEmprendimiento }}</h5>
                                <p>{{ $emprendimiento->sector_rubro ?? 'Sector no disponible' }}</p>
                                <div class="mb-2">
                                    <small class="text-muted">
                                        <i class="fas fa-map-marker-alt mr-1"></i>
                                        {{ $emprendimiento->municipio->nombre_municipio }}, {{ $emprendimiento->municipio->region->nombre_region }}
                                    </small>
                                </div>
                                @if($emprendimiento->productos->count() > 0)
                                    <div class="mb-2">
                                        <small class="text-muted">
                                            <i class="fas fa-box mr-1"></i>
                                            {{ $emprendimiento->productos->count() }} producto(s)
                                        </small>
                                    </div>
                                @endif
                            </div>
                            <a href="{{ route('preinscripcion.create') }}" class="btn btn-read mt-3">Más Información</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if($emprendimientos->isEmpty())
            <div class="alert alert-secondary text-center" role="alert">
                No hay emprendimientos disponibles en este momento.
            </div>
        @endif
    </div>
@endsection