<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $proyecto->nombre_proyecto }} — CEMSE</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <style>
        body { background: #f2f5fb; color: #1b2431; font-family: 'Helvetica Neue', Arial, sans-serif; }
        .topbar { background: #1b3f80; }
        .topbar .nav-link { color: rgba(255,255,255,.9); font-weight: 600; letter-spacing: .02em; }
        .topbar .nav-link:hover { color: #fff; }
        .topbar .btn-login { border-radius: 40px; background: #ff6a00; border: 1px solid #ff6a00; color: white; padding: .65rem 1.5rem; font-weight: 700; }
        .topbar .btn-login:hover { background: #ff8d33; border-color: #ff8d33; }
        .page-title { text-align: center; padding: 3.5rem 0 1.5rem; }
        .page-title h1 { font-size: 3.2rem; font-weight: 800; letter-spacing: .2em; margin-bottom: .25rem; }
        .divider { width: 5rem; height: 4px; background: #1b3f80; margin: .75rem auto 0; }
        .sidebar-card { border-radius: 20px; padding: 1.8rem; color: white; }
        .sidebar-card.orange { background: #ff6a00; }
        .sidebar-card.red { background: #d12b33; }
        .sidebar-card h4, .sidebar-card h5 { font-weight: 800; }
        .sidebar-card ul { list-style: none; padding-left: 0; margin-top: 1rem; }
        .sidebar-card ul li { margin-bottom: .85rem; }
        .sidebar-card .recent-item { background: rgba(255,255,255,.12); border-radius: 16px; padding: 1rem; margin-top: 1.5rem; }
        .sidebar-card .recent-item img { width: 100%; border-radius: 14px; margin-bottom: 1rem; }
        .card-main { border-radius: 20px; border: 1px solid rgba(0,0,0,.08); overflow: hidden; min-height: 420px; }
        .card-main.orange { background: #ffc758; }
        .card-main.white { background: #fff; }
        .card-main .card-body { padding: 2rem; display: flex; flex-direction: column; justify-content: space-between; }
        .card-main.orange h3, .card-main.white h3 { font-size: 1.75rem; font-weight: 800; }
        .card-main.orange p, .card-main.white p { color: #4f4f4f; }
        .card-main.orange ul, .card-main.white ul { padding-left: 1.2rem; margin-top: 1rem; }
        .card-main.orange ul li, .card-main.white ul li { margin-bottom: .75rem; }
        .card-main .btn-read { border-radius: 40px; background: #1b3f80; border: none; color: #fff; padding: .85rem 1.5rem; font-weight: 700; }
        .card-main .btn-read:hover { background: #16356f; }
        .project-image { width: 100%; border-radius: 16px; object-fit: cover; margin-bottom: 1.2rem; }
        .card-small { border-radius: 20px; border: 1px solid rgba(0,0,0,.08); background: #fff; min-height: 320px; }
        .card-small .card-body { padding: 1.8rem; }
        .card-small h3 { font-size: 1.4rem; font-weight: 700; margin-bottom: 1rem; }
        .card-small p { color: #5f6771; }
        @media (max-width: 991px) {
            .topbar .nav-link { font-size: .95rem; }
            .page-title h1 { font-size: 2.5rem; }
        }
        @media (max-width: 767px) {
            .topbar .d-none.d-lg-flex { display: none !important; }
            .topbar { padding: 1rem 0; }
            .page-title { padding-top: 2rem; }
        }
    </style>
</head>
<body>
    <header class="topbar py-3">
        <div class="container d-flex flex-wrap align-items-center justify-content-between">
            <a href="{{ route('home') }}" class="navbar-brand text-white font-weight-bold mb-0">CEMSE</a>
            <nav class="d-none d-lg-flex align-items-center">
                <a class="nav-link px-3" href="{{ route('home') }}">Inicio</a>
                <a class="nav-link px-3" href="{{ route('home') }}#sobre-mi">Sobre mi</a>
                <a class="nav-link px-3" href="{{ route('emprendimientos.index') }}">Blog</a>
                <a class="nav-link px-3" href="{{ route('home') }}#recursos">Recursos</a>
                <a class="nav-link px-3" href="{{ route('home') }}#servicios">Servicios</a>
                <a class="nav-link px-3" href="{{ route('home') }}#contactos">Contactos</a>
            </nav>
            <a href="{{ route('login') }}" class="btn btn-login">INICIAR SESIÓN</a>
        </div>
    </header>

    <main class="container py-5">
        <div class="page-title">
            <h1>PROYECTO</h1>
            <div class="divider"></div>
        </div>

        <div class="row">
            <div class="col-lg-3 mb-4">
                <div class="sidebar-card orange">
                    <h4>CONVOCATORIAS</h4>
                    <ul>
                        <li>Recientes</li>
                        <li>Publicaciones</li>
                        <li>Indice</li>
                    </ul>
                </div>
                <div class="sidebar-card red mt-4">
                    <h5>Títulos recientes</h5>
                    <div class="recent-item">
                        <img src="https://via.placeholder.com/300x180/ffffff/333333?text=Imagen" alt="Título reciente">
                        <p>Los emprendimientos del proyecto aparecen aquí con su información más relevante y actual.</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-9">
                <div class="row">
                    @if($emprendimientos->count() > 0)
                        @foreach($emprendimientos as $index => $emprendimiento)
                            @php
                                $nombreEmprendimiento = $emprendimiento->nombre ?? $emprendimiento->nombre_emprendimiento ?? 'Emprendimiento';
                                $logoPath = $emprendimiento->logo ?? $emprendimiento->imagen ?? null;
                                $logoUrl = $logoPath
                                    ? (filter_var($logoPath, FILTER_VALIDATE_URL) ? $logoPath : asset("storage/{$logoPath}"))
                                    : 'https://via.placeholder.com/600x320/ffffff/333333?text=Logo';
                            @endphp
                            <div class="col-md-6 mb-4">
                                <div class="card-main {{ $index === 0 ? 'orange' : 'white' }} h-100">
                                    <div class="card-body d-flex flex-column">
                                        <div>
                                            <img src="{{ $logoUrl }}" alt="{{ $nombreEmprendimiento }}" class="project-image">
                                            <h3>{{ $nombreEmprendimiento }}</h3>
                                            <p class="mb-2 text-uppercase font-weight-bold">{{ $emprendimiento->sector_rubro ?? 'Sector no disponible' }}</p>
                                            <p class="text-muted mb-0">{{ $emprendimiento->municipio?->nombre_municipio ?? 'Municipio no disponible' }}</p>
                                        </div>
                                        <a href="{{ route('preinscripcion.create') }}" class="btn btn-read mt-3">Seguir leyendo</a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="col-12">
                            <div class="alert alert-secondary text-center" role="alert">
                                No hay emprendimientos activos para este proyecto.
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </main>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>