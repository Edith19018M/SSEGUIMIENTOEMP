<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'SSISTEMALED_EMP')</title>

    <!-- AdminLTE + Bootstrap + FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

    <style>
        :root {
            --primary: #1F7A73; /* Verde profundo */
            --turquoise: #2CA6A4;
            --blue-elegant: #2F4F6F;
            --orange-warm: #F28C28;
            --yellow-soft: #F2C94C;
            --coral: #E85D3F;
            --background: #F5F7F6;
            --neutral-gray: #D9E1E0;
            --text-primary: #2B2B2B;
            --text-secondary: #6B6B6B;
            --disabled: #A0A0A0;
            --success: #7FBF3F;
            --success-alt: #3A8D99;
            --cta: #F06543;
            --surface: #FFFFFF;
            --border: #D9E1E0;
            --white: #FFFFFF;
            --button-bg: #F5F7F6;
            --button-hover: #D9E1E0;
            --button-text: #2B2B2B;
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        html, body {
            max-width: 100vw;
            overflow-x: hidden;
            overflow-y: auto;
            width: 100%;
            height: 100%;
            margin: 0;
            padding: 0;
        }

        body {
            background: var(--background) !important;
            color: var(--text-primary) !important;
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
        }

        .main-header, .main-footer {
            background: #1F7A73 !important;
            color: #ffffff !important;
        }

        .main-sidebar {
            background: #2ca6a4 !important;
            position: fixed !important;
            top: 0;
            left: 0;
            height: 100vh;
            width: 250px;
            z-index: 1031;
            transition: transform 0.2s ease;
        }

        .brand-link {
            background: #1F7A73 !important;
            color: #ffffff !important;
        }

        .wrapper,
        .main-header,
        .main-footer,
        .content-wrapper {
            margin-left: 0 !important;
        }

        .sidebar-mini .main-sidebar {
            width: 250px !important;
        }

        .sidebar-mini:not(.sidebar-collapse) .content-wrapper,
        .sidebar-mini:not(.sidebar-collapse) .main-header,
        .sidebar-mini:not(.sidebar-collapse) .main-footer {
            margin-left: 250px !important;
            width: calc(100% - 250px) !important;
        }

        .sidebar-mini.sidebar-collapse .main-sidebar {
            margin-left: -250px !important;
        }

        .sidebar-mini.sidebar-collapse .content-wrapper,
        .sidebar-mini.sidebar-collapse .main-header,
        .sidebar-mini.sidebar-collapse .main-footer {
            margin-left: 0 !important;
            width: 100% !important;
        }

        @media (max-width: 992px) {
            .sidebar-mini:not(.sidebar-collapse) .content-wrapper,
            .sidebar-mini:not(.sidebar-collapse) .main-header,
            .sidebar-mini:not(.sidebar-collapse) .main-footer {
                margin-left: 0 !important;
            }
        }

        @media (max-width: 576px) {
            html, body {
                overflow-x: hidden !important;
            }

            .main-sidebar {
                width: 280px !important;
                max-width: 85vw !important;
            }
        }

        .sidebar-dark-primary .nav-sidebar>.nav-item>.nav-link.active, .sidebar-dark-primary .nav-sidebar>.nav-item>.nav-link:hover {
            background: #2f4f6f !important;
            color: #ffffff !important;
        }

        .nav-link, .navbar,.main-header .navbar-nav .nav-link {
            color: #ffffff !important;
        }

        .breadcrumb-item a,
        .breadcrumb-item.active,
        .content-header h1,
        .content-header .mb-2 {
            color: #ffffff !important;
        }

        .content-wrapper {
            background: var(--background) !important;
            overflow-x: hidden;
            width: 100% !important;
        }

        /* Tablas responsivas y evitando overflow de texto */
        .table-responsive {
            overflow-x: auto !important;
            -webkit-overflow-scrolling: touch;
            max-width: 100% !important;
        }

        .table-responsive .table {
            width: 100% !important;
            min-width: 100% !important;
            table-layout: fixed;
        }

        .table-responsive .table th,
        .table-responsive .table td {
            min-width: 0;
            white-space: normal;
            word-wrap: break-word;
            overflow-wrap: break-word;
            text-overflow: ellipsis;
            overflow: hidden;
        }

        .table-responsive .table td.text-right {
            white-space: normal;
        }

        .min-w-0 {
            min-width: 0 !important;
        }

        .input-group.flex-wrap {
            flex-wrap: wrap !important;
            gap: 0.3rem;
        }

        .card-tools form .input-group {
            flex: 0 1 auto;
            min-width: 0;
            max-width: 32rem;
        }

        .card-tools form .form-control,
        .card-tools form select {
            min-width: 0;
            max-width: 24rem;
        }

        .card-tools form select {
            max-width: 220px;
        }

        /* Estilos para imágenes de perfil */
        .img-circle {
            border-radius: 50% !important;
            object-fit: cover;
            display: block !important;
            max-width: 100% !important;
            height: auto !important;
        }

        .table-responsive .table td.text-right .btn {
            margin-left: 0.18rem;
            margin-bottom: 0.18rem;
        }

        /* Mejor visualización en pantallas pequeñas */
        @media (max-width: 992px) {
            .main-header .navbar-nav,
            .main-header .navbar-nav.ml-auto {
                flex-wrap: wrap;
            }

            .card-tools,
            .card-tools form,
            .card-tools .input-group,
            .card-tools .btn {
                width: 100%;
            }

            .card-tools .btn {
                margin-top: 0.4rem;
            }
        }

        @media (max-width: 768px) {
            .content-wrapper,
            .wrapper {
                min-width: 0;
                overflow-x: hidden;
            }

            .main-header .navbar-nav .nav-item {
                width: 100%;
            }

            .main-header .navbar-nav .nav-link {
                display: block;
                width: 100%;
                padding: 0.55rem 0.75rem;
            }

            .card-tools .form-control,
            .card-tools select,
            .card-tools .input-group-append .btn {
                width: 100%;
            }

            .table-responsive {
                margin-bottom: 1rem;
                overflow-x: auto;
            }
        }

        @media (max-width: 576px) {
            body {
                padding: 0.75rem;
            }

            .main-sidebar {
                width: 100%;
            }

            .login-card {
                margin: 1rem auto;
            }
        }

        .table-responsive .table td.text-right {
            display: flex;
            justify-content: flex-end;
            gap: 0.25rem;
            flex-wrap: wrap;
        }

        .card, .small-box, .info-box, .content-wrapper, .content-header, .content {
            background: var(--surface) !important;
            border-color: var(--border) !important;
            color: var(--text-primary) !important;
            box-shadow: 0 10px 24px rgba(44, 44, 44, 0.07);
        }

        .card-header, .info-box .info-box-text, .small-box .inner h3, .small-box .inner p,
        .content-wrapper h1, .content-wrapper h2, .content-wrapper h3, .content-wrapper p,
        .breadcrumb a, .breadcrumb .breadcrumb-item,
        .form-control, label {
            color: var(--text-primary) !important;
        }

        /* Rebaja la herencia de texto blanco en fondos claros */
        .card .text-white, .content-wrapper .text-white, .small-box .text-white {
            color: var(--text-primary) !important;
        }

        .text-white-on-primary { color: #ffffff !important; }

        .small-box.bg-info {
            background: linear-gradient(135deg, var(--turquoise), var(--blue-elegant)) !important;
            border: 1px solid var(--blue-elegant);
        }

        .small-box.bg-success {
            background: linear-gradient(135deg, var(--success), var(--success-alt)) !important;
            border: 1px solid var(--success);
        }

        .small-box.bg-warning {
            background: linear-gradient(135deg, var(--yellow-soft), var(--orange-warm)) !important;
            border: 1px solid var(--yellow-soft);
        }

        .small-box.bg-danger {
            background: linear-gradient(135deg, var(--cta), var(--coral)) !important;
            border: 1px solid var(--cta);
        }

        .btn-primary {
            background: var(--turquoise) !important;
            border-color: var(--turquoise) !important;
            color: var(--white) !important;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: var(--blue-elegant) !important;
            border-color: var(--blue-elegant) !important;
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.18);
        }

        .btn-success { background: var(--success) !important; border-color: var(--success) !important; color: var(--white) !important; }
        .btn-warning { background: var(--yellow-soft) !important; border-color: var(--yellow-soft) !important; color: var(--text-primary) !important; }
        .btn-danger { background: var(--cta) !important; border-color: var(--cta) !important; color: var(--white) !important; }

        .badge-success { background: var(--success) !important; color: var(--white) !important; }
        .badge-warning { background: var(--yellow-soft) !important; color: var(--text-primary) !important; }
        .badge-danger { background: var(--cta) !important; color: var(--white) !important; }
        .badge-info { background: var(--blue-elegant) !important; color: var(--white) !important; }

        .card { border-radius: 14px !important; }

        @keyframes riseIn {
            0% { opacity: 0; transform: translateY(30px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        @keyframes floatBubble {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }

        @keyframes glowPulse {
            0% { box-shadow: 0 0 0 0 rgba(229, 57, 53, 0.55); }
            70% { box-shadow: 0 0 0 20px rgba(229, 57, 53, 0); }
            100% { box-shadow: 0 0 0 0 rgba(229, 57, 53, 0); }
        }

        .card, .small-box, .info-box, .content-header, .main-header, .main-footer {
            animation: none !important;
        }

        .small-box:hover, .card:hover, .info-box:hover {
            animation: none !important;
        }

        .no-motion, .no-motion * {
            animation: none !important;
            transition: none !important;
        }

        .btn-primary:focus, .btn-primary.focus {
            animation: glowPulse 1.2s ease-out;
            outline: none;
            box-shadow: 0 0 0 0.25rem rgba(28, 138, 122, 0.3) !important;
        }

        .gradient-principal {
            background: linear-gradient(90deg, var(--turquoise), var(--blue-elegant), var(--success));
            background-size: 300% 300%;
            animation: gradientShift 6s ease infinite;
            color: white;
        }

        .gradient-secundario {
            background: linear-gradient(90deg, var(--orange-warm), var(--coral), var(--yellow-soft));
            background-size: 300% 300%;
            animation: gradientShift 6s ease infinite;
            color: white;
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .text-surface { color: var(--surface) !important; }
        .text-accent { color: var(--turquoise) !important; }
        .bg-face-1 { background-color: var(--neutral-gray) !important; }

        .disabled, [disabled] {
            color: var(--disabled) !important;
            pointer-events: none;
            opacity: 0.7 !important;
        }

        .card-title, .navbar .nav-link, .sidebar .nav-link { color: var(--text-primary) !important; }
        .sidebar .nav-link:hover { color: var(--white) !important; }
        .status-success { color: var(--success) !important; }
        .status-warning { color: var(--yellow-soft) !important; }
        .status-error { color: var(--cta) !important; }
        .status-info { color: var(--blue-elegant) !important; }

        @keyframes spinAsync {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        @keyframes pulseScale {
            0%, 100% { transform: scale(1); opacity: 0.95; }
            50% { transform: scale(1.04); opacity: 1; }
        }

        .overlay-loading {
            position: fixed;
            inset: 0;
            background: rgba(31, 122, 115, 0.88);
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            color: #ffffff;
            font-size: 1.05rem;
            font-weight: 600;
            text-align: center;
            transition: opacity 0.25s ease;
        }

        .overlay-loading.hidden {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
        }

        .overlay-loading .spinner {
            width: 64px;
            height: 64px;
            border: 8px solid rgba(255, 255, 255, 0.35);
            border-top-color: #f2c94c;
            border-radius: 50%;
            animation: spinAsync 1.2s linear infinite;
            margin-bottom: 12px;
        }

        .overlay-loading .bubble {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #ffffff;
            margin: 0 5px;
            animation: pulseScale 1.2s ease-in-out infinite;
        }

        .overlay-loading .bubble:nth-child(2) { animation-delay: 0.15s; }
        .overlay-loading .bubble:nth-child(3) { animation-delay: 0.30s; }

        /* Estilos para Dropdown de Usuario */
        .dropdown-menu {
            border: 1px solid #ddd;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            border-radius: 4px;
            padding: 0;
        }

        .dropdown-menu .dropdown-header {
            background-color: #1F7A73;
            color: white;
            font-weight: bold;
            padding: 10px 15px;
            border-radius: 4px 4px 0 0;
        }

        .dropdown-menu .dropdown-item {
            color: #333;
            padding: 8px 15px;
            transition: background-color 0.2s ease;
        }

        .dropdown-menu .dropdown-item:hover {
            background-color: #f5f7f6;
            color: #1F7A73;
        }

        .dropdown-menu .dropdown-item.text-danger:hover {
            background-color: #ffe6e6;
            color: #dc3545;
        }

        .dropdown-menu .dropdown-divider {
            margin: 5px 0;
        }

        .dropdown-toggle::after {
            display: none;
        }
    </style>

    <!-- Select2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap4-theme@1.0.0/dist/select2-bootstrap4.min.css">
    <style>
        /* Ajuste de altura y bordes para Select2 con Bootstrap 4 */
        .select2-container--bootstrap4 .select2-selection--single {
            height: calc(1.5em + .75rem + 2px) !important;
        }
        .select2-container--bootstrap4 .select2-selection--single .select2-selection__rendered {
            line-height: calc(1.5em + .75rem) !important;
        }
        .select2-container--bootstrap4 .select2-selection--single .select2-selection__arrow {
            height: calc(1.5em + .75rem) !important;
        }
        /* Hacerlo full-width dentro del form-group */
        .select2-container { width: 100% !important; }
    </style>

    @stack('styles')
</head>
<body class="hold-transition sidebar-mini layout-fixed no-motion">
<div class="wrapper">

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const loader = document.getElementById('page-loader');
        if (!loader) return;
        setTimeout(function () {
            loader.classList.add('hidden');
        }, 700);
    });

    function showPageLoader() {
        const loader = document.getElementById('page-loader');
        if (!loader) return;
        loader.classList.remove('hidden');
    }

    function hidePageLoader() {
        const loader = document.getElementById('page-loader');
        if (!loader) return;
        loader.classList.add('hidden');
    }
</script>

    {{-- Navbar --}}
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                    <i class="fas fa-bars"></i>
                </a>
            </li>
            <li class="nav-item d-none d-sm-inline-block">
                @php $authUser = auth()->user(); @endphp
                @php $homeUrl = $authUser ? ($authUser->esIncubado() ? '/mi-incubacion' : ($authUser->esEmprendedor() ? '/mi-perfil' : '/dashboard')) : '/'; @endphp
                <a href="{{ $homeUrl }}" class="nav-link font-weight-bold">SSISTEMALED — Emprendedores</a>
            </li>
        </ul>
        <ul class="navbar-nav ml-auto">
            @if($authUser)
            <!-- User Dropdown --><li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    @if($authUser->foto_url)
                        <img src="{{ $authUser->foto_url }}" alt="Foto de perfil" class="img-circle" width="28" height="28" style="object-fit: cover;">
                    @else
                        <i class="fas fa-user-circle"></i>
                    @endif
                    <span class="ml-1 d-none d-sm-inline">{{ $authUser->nombre }}</span>
                </a>
                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="userDropdown">
                    <div class="dropdown-header text-center">
                        @if($authUser->foto_url)
                            <img src="{{ $authUser->foto_url }}" alt="Foto de perfil" class="img-circle mb-2" width="48" height="48" style="object-fit: cover;">
                        @else
                            <i class="fas fa-user-circle fa-2x mb-2"></i>
                        @endif
                        <div>{{ $authUser->nombre }}</div>
                        <small class="text-muted">{{ $authUser->rol?->nombre_rol ?? 'Sin rol' }}</small>
                    </div>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="/profile">
                        <i class="fas fa-eye mr-2"></i> Ver Perfil
                    </a>
                    <a class="dropdown-item" href="/profile/edit">
                        <i class="fas fa-edit mr-2"></i> Editar Perfil
                    </a>
                    <a class="dropdown-item" href="/profile/change-password">
                        <i class="fas fa-lock mr-2"></i> Cambiar Contraseña
                    </a>
                    <div class="dropdown-divider"></div>
                    <form action="/logout" method="POST" class="d-inline w-100">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">
                            <i class="fas fa-sign-out-alt mr-2"></i> Salir
                        </button>
                    </form>
                </div>
            </li>
            @else
            <!-- Login Link for Public Pages -->
            <li class="nav-item">
                <a class="nav-link" href="/login">
                    <i class="fas fa-sign-in-alt mr-1"></i> Iniciar Sesión
                </a>
            </li>
            @endif
        </ul>
    </nav>

    <div id="page-loader" class="overlay-loading">
        <div class="spinner"></div>
    </div>

    {{-- Sidebar --}}
    @if($authUser)
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="/dashboard" class="brand-link text-center">
            <span class="brand-text font-weight-bold">
                <i class="fas fa-rocket text-warning mr-1"></i> EMP
            </span>
        </a>
        <div class="sidebar">
            <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                <div class="image">
                    @if($authUser && $authUser->foto_url)
                        <img src="{{ $authUser->foto_url }}" class="img-circle elevation-2" alt="Foto de perfil" style="width: 2.2rem; height: 2.2rem; object-fit: cover;">
                    @else
                        <i class="fas fa-user-circle fa-2x text-white"></i>
                    @endif
                </div>
                <div class="info ml-2">
                    <a href="#" class="d-block text-white">{{ $authUser->nombre }}</a>
                    <small class="text-muted">{{ $authUser->rol?->nombre_rol ?? 'Sin rol' }}</small>
                </div>
            </div>
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

                    @if($authUser->esIncubado())
                    {{-- Sidebar reducido para Incubado --}}
                    <li class="nav-item">
                        <a href="/mi-incubacion" class="nav-link {{ request()->is('mi-incubacion') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-seedling"></i>
                            <p>Mi Incubación</p>
                        </a>
                    </li>
                    @else
                    {{-- Sidebar completo para Admin / Coordinador / Técnico / Emprendedor --}}
                    <li class="nav-item">
                        <a href="/dashboard" class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    {{-- Proyectos (solo Admin) --}}
                    @if($authUser->esAdmin())
                    <li class="nav-item">
                        <a href="/proyectos" class="nav-link {{ request()->is('proyectos*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-project-diagram"></i>
                            <p>Proyectos</p>
                        </a>
                    </li>
                    @endif

                    {{-- Regiones (Coordinador+) --}}
                    @if($authUser->esAdmin() || $authUser->esCoordinador())
                    <li class="nav-item">
                        <a href="/regiones" class="nav-link {{ request()->is('regiones*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-map-marked-alt"></i>
                            <p>Regiones</p>
                        </a>
                    </li>
                    @endif

                    {{-- Emprendimientos --}}
                    @php $empOpen = request()->is('emprendimientos*') || request()->is('emprendedores*') || request()->is('asesorias*') || request()->is('seguimientos-emprendimiento*'); @endphp
                    <li class="nav-item has-treeview {{ $empOpen ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link {{ $empOpen ? 'active' : '' }}">
                            <i class="nav-icon fas fa-rocket"></i>
                            <p>Emprendimientos <i class="right fas fa-angle-left"></i></p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="/emprendimientos" class="nav-link {{ request()->is('emprendimientos') || (request()->is('emprendimientos/*') && !request()->is('emprendimientos/create')) ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Listar Emprendimientos</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="/emprendedores" class="nav-link {{ request()->is('emprendedores*') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Emprendedores</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="/asesorias" class="nav-link {{ request()->is('asesorias') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Asesorías</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('asesorias.historial') }}" class="nav-link {{ request()->is('asesorias/historial') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Historial Asesoría</p>
                                </a>
                            </li>
                            @if($authUser->esAdmin() || $authUser->esCoordinador() || $authUser->esTecnico())
                            <li class="nav-item">
                                <a href="/emprendimientos/create" class="nav-link {{ request()->is('emprendimientos/create') ? 'active' : '' }}">
                                    <i class="far fa-plus-square nav-icon"></i>
                                    <p>Nuevo</p>
                                </a>
                            </li>
                            @endif
                        </ul>
                    </li>

                    {{-- Incubaciones --}}
                    @php $incOpen = request()->is('incubaciones*') || request()->is('incubados*'); @endphp
                    <li class="nav-item has-treeview {{ $incOpen ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link {{ $incOpen ? 'active' : '' }}">
                            <i class="nav-icon fas fa-lightbulb"></i>
                            <p>Incubaciones <i class="right fas fa-angle-left"></i></p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="/incubaciones" class="nav-link {{ request()->routeIs('incubaciones.index') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Listar</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="/incubados" class="nav-link {{ request()->is('incubados') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Incubados</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="/asesorias" class="nav-link {{ request()->is('asesorias') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Asesoría</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('incubaciones.asesorias') }}" class="nav-link {{ request()->routeIs('incubaciones.asesorias') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Historial Asesoría</p>
                                </a>
                            </li>
                            @if($authUser->esAdmin() || $authUser->esCoordinador() || $authUser->esTecnico())
                            <li class="nav-item">
                                <a href="/incubaciones/create" class="nav-link {{ request()->routeIs('incubaciones.create') ? 'active' : '' }}">
                                    <i class="far fa-plus-square nav-icon"></i>
                                    <p>Nuevo</p>
                                </a>
                            </li>
                            @endif
                        </ul>
                    </li>

                    {{-- Postulaciones (Técnico+) --}}
                    @php $postOpen = request()->is('postulaciones*') || request()->is('rechazados*'); @endphp
                    <li class="nav-item has-treeview {{ $postOpen ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link {{ $postOpen ? 'active' : '' }}">
                            <i class="nav-icon fas fa-user-clock"></i>
                            <p>Postulaciones <i class="right fas fa-angle-left"></i></p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="/postulaciones" class="nav-link {{ request()->is('postulaciones') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Pendientes</p>
                                </a>
                            </li>
                            @if($authUser->esAdmin())
                            <li class="nav-item">
                                <a href="/postulaciones-rechazadas" class="nav-link {{ request()->is('postulaciones-rechazadas') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon text-danger"></i>
                                    <p>Rechazadas</p>
                                </a>
                            </li>
                            @endif
                        </ul>
                    </li>

                    {{-- Coordinadores (solo Admin) --}}
                    @if($authUser->esAdmin())
                    @php $coordOpen = request()->is('coordinadores*'); @endphp
                    <li class="nav-item has-treeview {{ $coordOpen ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link {{ $coordOpen ? 'active' : '' }}">
                            <i class="nav-icon fas fa-user-tie"></i>
                            <p>Coordinadores <i class="right fas fa-angle-left"></i></p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="/coordinadores" class="nav-link {{ request()->is('coordinadores') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Listar</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('usuarios.create') }}" class="nav-link">
                                    <i class="far fa-plus-square nav-icon"></i>
                                    <p>Nuevo</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                    @endif

                    {{-- Técnicos (Admin y Coordinador) --}}
                    @if($authUser->esAdmin() || $authUser->esCoordinador())
                    @php $tecOpen = request()->is('tecnicos*'); @endphp
                    <li class="nav-item has-treeview {{ $tecOpen ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link {{ $tecOpen ? 'active' : '' }}">
                            <i class="nav-icon fas fa-user-cog"></i>
                            <p>Técnicos <i class="right fas fa-angle-left"></i></p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="/tecnicos" class="nav-link {{ request()->is('tecnicos') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Listar</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('usuarios.create') }}" class="nav-link">
                                    <i class="far fa-plus-square nav-icon"></i>
                                    <p>Nuevo</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                    @endif

                    @endif {{-- fin @else (no incubado) --}}

                    @if($authUser->esAdmin())
                    <li class="nav-item has-treeview {{ request()->is('usuarios*') || request()->is('roles*') || request()->is('categorias*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link {{ request()->is('usuarios*') || request()->is('roles*') || request()->is('categorias*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-cog"></i>
                            <p>Administración <i class="right fas fa-angle-left"></i></p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="/usuarios" class="nav-link {{ request()->is('usuarios*') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Usuarios</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="/roles" class="nav-link {{ request()->is('roles*') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Roles</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="/categorias/emprendimiento" class="nav-link {{ request()->is('categorias*') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Categorías</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                    @elseif($authUser->esCoordinador())
                    <li class="nav-item has-treeview {{ request()->is('usuarios*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link {{ request()->is('usuarios*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-users-cog"></i>
                            <p>Gestión <i class="right fas fa-angle-left"></i></p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="/usuarios" class="nav-link {{ request()->is('usuarios*') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Usuarios</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                    @endif
                </ul>
            </nav>
        </div>
    </aside>
    @endif

    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">@yield('titulo', 'Inicio')</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ $authUser ? '/dashboard' : '/' }}">{{ $authUser ? 'Dashboard' : 'Inicio' }}</a></li>
                            @yield('breadcrumb')
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <section class="content">
            <div class="container-fluid">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                        <i class="fas fa-check-circle"></i> {{ session('success') }}
                    </div>
                @endif
                @if(session('warning'))
                    <div class="alert alert-warning alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                        <i class="fas fa-exclamation-triangle"></i> {{ session('warning') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                        <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                    </div>
                @endif
                @if(session('credenciales'))
                @php $cred = session('credenciales'); @endphp
                <div class="callout callout-info">
                    <h5><i class="fas fa-key mr-1"></i> Credenciales de acceso del nuevo usuario</h5>
                    <p class="mb-1"><strong>Correo:</strong> <code>{{ $cred['correo'] }}</code></p>
                    <p class="mb-0"><strong>Contraseña:</strong> <code>{{ $cred['contrasena'] }}</code>
                        <small class="text-muted ml-2">— el usuario deberá cambiarla en su primer ingreso</small>
                    </p>
                </div>
                @endif
                @yield('content')
            </div>
        </section>
    </div>

    <footer class="main-footer text-sm">
        <strong>SSISTEMALED — Emprendedores</strong> &copy; {{ date('Y') }} — Sistema de Seguimiento
        <div class="float-right d-none d-sm-inline-block">
            <b>Versión</b> 1.0
        </div>
    </footer>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
<!-- Select2 -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(function () {
    /**
     * Inicializa Select2 en todos los <select> del DOM.
     *
     * Modos:
     *   data-search-url  →  AJAX (mínimo 2 chars, debounce 300ms)
     *   sin data-search-url → local (filtra las opciones ya renderizadas)
     *
     * Opciones extra vía atributos:
     *   data-placeholder   → texto del placeholder
     *   data-allow-clear   → "true" para mostrar botón de limpiar
     *   data-minimum-input → chars mínimos para AJAX (default 0: muestra todo al abrir)
     */
    function initSelect2(context) {
        context = context || document;

        $(context).find('select').not('.no-select2').not('.select2-hidden-accessible').each(function () {
            var $el       = $(this);
            var url       = $el.data('search-url');
            var minInput  = parseInt($el.data('minimum-input') || 0, 10);
            var placeholder = $el.data('placeholder') || $el.find('option[value=""]').text() || '— Buscar —';
            var allowClear  = $el.data('allow-clear') !== false;

            var base = {
                theme: 'bootstrap4',
                language: 'es',
                placeholder: placeholder,
                allowClear: allowClear,
                width: '100%',
            };

            if (url) {
                /* ── MODO AJAX ─────────────────────────────────────── */
                $el.select2($.extend(base, {
                    minimumInputLength: minInput,
                    ajax: {
                        url: url,
                        dataType: 'json',
                        delay: 300,
                        data: function (params) {
                            return { q: params.term, page: params.page || 1 };
                        },
                        processResults: function (data) {
                            return { results: data.items, pagination: { more: data.more } };
                        },
                        cache: true
                    }
                }));
            } else {
                /* ── MODO LOCAL ────────────────────────────────────── */
                $el.select2($.extend(base, {
                    minimumResultsForSearch: 6  /* oculta buscador si hay ≤5 opciones */
                }));
            }
        });
    }

    /* Select2 en español */
    $.fn.select2.defaults.set('language', {
        errorLoading:    function () { return 'No se pudieron cargar los resultados.'; },
        inputTooShort:   function (args) { var r = args.minimum - args.input.length; return 'Por favor ingresa ' + r + ' caracter' + (r === 1 ? '' : 'es') + ' más.'; },
        loadingMore:     function () { return 'Cargando más resultados…'; },
        maximumSelected: function (args) { return 'Sólo puedes seleccionar ' + args.maximum + ' elemento' + (args.maximum === 1 ? '' : 's') + '.'; },
        noResults:       function () { return 'No se encontraron resultados.'; },
        searching:       function () { return 'Buscando…'; },
        removeAllItems:  function () { return 'Eliminar todos los elementos'; }
    });

    initSelect2();

    /* Re-inicializar si se inyecta HTML dinámico (modales, etc.) */
    $(document).on('s2:reinit', function (e) { initSelect2(e.detail || document); });
});
</script>
@stack('scripts')
</body>
</html>
