<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SSISTEMALED — Sistema de Seguimiento de Emprendedores</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f1f3f6; color: #202020; }
        .topbar { background: #1b3f80; }
        .topbar .nav-link { color: rgba(255,255,255,.9); font-weight: 500; }
        .topbar .nav-link:hover, .topbar .nav-link.active { color: white; }
        .topbar .btn-login { border-radius: 40px; background: #ff6a00; border: 1px solid #ff6a00; color: white; padding: .6rem 1.4rem; font-weight: 700; }
        .topbar .btn-login:hover { background: #ff853f; border-color: #ff853f; }
        .hero { position: relative; min-height: 80vh; background: linear-gradient(90deg, rgba(27,63,128,.88), rgba(27,63,128,.55)), url('https://via.placeholder.com/1600x900/0e3978/ffffff?text=CEMSE') center/cover no-repeat; display: flex; align-items: center; }
        .hero .hero-content { max-width: 640px; }
        .hero h1 { font-size: 3.75rem; font-weight: 800; line-height: 1.05; letter-spacing: .5px; }
        .hero p { font-size: 1.15rem; line-height: 1.8; color: rgba(255,255,255,.9); }
        .btn-cta { background: #ff6a00; border: none; border-radius: 50px; padding: 1rem 2rem; font-size: 1rem; font-weight: 700; }
        .btn-cta:hover { background: #ff8c42; }
        .section-title { font-size: 2.3rem; font-weight: 800; letter-spacing: 1px; margin-bottom: 1.5rem; }
        .project-card { border-radius: 20px; border: 1px solid rgba(0,0,0,.08); background: white; min-height: 280px; transition: transform .25s ease, box-shadow .25s ease; }
        .project-card:hover { transform: translateY(-8px); box-shadow: 0 20px 45px rgba(0,0,0,.08); }
        .project-card .card-body { display: flex; flex-direction: column; justify-content: space-between; }
        .project-card h5 { font-weight: 700; }
        .project-card p { color: #5f6771; }
        .project-card .btn-outline-custom { border-color: #1b3f80; color: #1b3f80; }
        .project-card .btn-outline-custom:hover { background: #1b3f80; color: white; }
        .about-card { border-radius: 20px; border: 1px solid rgba(0,0,0,.08); background: white; }
        .about-card .btn-blog { border-radius: 50px; background: #1b3f80; border: none; color: white; padding: .8rem 1.6rem; }
        .about-card .btn-blog:hover { background: #16356f; }
        .calendar-card, .info-card { border-radius: 20px; background: white; border: 1px solid rgba(0,0,0,.08); }
        .info-card { padding: 2rem; }
        .footer-custom { background: #1b3f80; color: white; padding: 3rem 0; }
        .footer-custom a { color: rgba(255,255,255,.85); text-decoration: none; }
        .footer-custom a:hover { color: white; }
        @media (max-width: 991px) { .hero h1 { font-size: 2.7rem; } }
    </style>
</head>
<body>
    <header class="topbar py-3">
        <div class="container d-flex flex-wrap align-items-center justify-content-between">
            <a href="/" class="navbar-brand text-white font-weight-bold mb-0">CEMSE</a>
            <nav class="d-none d-lg-flex align-items-center">
                <a class="nav-link px-3" href="#inicio">Inicio</a>
                <a class="nav-link px-3" href="#sobre-mi">Sobre nosotros</a>
                <a class="nav-link px-3" href="#proyectos">Proyectos</a>
                <a class="nav-link px-3" href="{{ route('emprendimientos.publico') }}">Emprendimientos</a>
                <a class="nav-link px-3" href="#servicios">Servicios</a>
                <a class="nav-link px-3" href="#contactos">Contactos</a>
            </nav>
            <a href="/login" class="btn btn-login">Iniciar Sesión</a>
        </div>
    </header>

    <section class="hero" id="inicio">
        <div class="container">
            <div class="hero-content text-white">
                <span class="badge badge-warning text-dark px-3 py-2 font-weight-bold">Proyectos Activos</span>
                <h1 class="mt-4">Transforma tus ideas en emprendimientos con formación técnica y acompañamiento.</h1>
                <p class="mt-4">CEMSE impulsa el desarrollo de emprendedores con asesorías, capacitación y rutas claras para alcanzar resultados reales.</p>
                <a href="#proyectos" class="btn btn-cta mt-4">Ver Proyectos</a>
            </div>
        </div>
    </section>

    <section class="py-5" id="proyectos">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Proyectos</h2>
            </div>
            <div class="row">
                @foreach($proyectos as $proyecto)
                    <div class="col-md-4 mb-4">
                        <div class="project-card p-4 h-100">
                            <div>
                                <h5>{{ $proyecto->nombre_proyecto }}</h5>
                                <p>{{ Str::limit($proyecto->descripcion, 120) }}</p>
                            </div>
                            <a href="{{ route('proyecto.show', $proyecto) }}" class="btn btn-outline-custom btn-sm">Saber más</a>
                        </div>
                    </div>
                @endforeach
                @for($i = $proyectos->count(); $i < 3; $i++)
                    <div class="col-md-4 mb-4">
                        <div class="project-card p-4 h-100">
                            <div>
                                <h5>Proyecto {{ $i + 1 }}</h5>
                                <p>Próximamente más proyectos con convocatorias abiertas y servicios especializados.</p>
                            </div>
                            <a href="/login" class="btn btn-outline-custom btn-sm">Saber más</a>
                        </div>
                    </div>
                @endfor
            </div>
        </div>
    </section>

    <section class="py-5" id="sobre-mi" style="background: #eef2f9;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="about-card p-4 d-flex flex-column flex-md-row">
                        <div class="pr-md-4 mb-4 mb-md-0" style="flex:1;">
                            <h3 class="font-weight-bold">CEMSE</h3>
                            <p class="text-muted">Centro de Emprendimiento y Desarrollo Empresarial. Brindamos apoyo integral a emprendedores con formación especializada, asesorías técnicas y acompañamiento en todas las etapas del proceso emprendedor.</p>
                            <a href="#proyectos" class="btn btn-blog">Explora Proyectos</a>
                        </div>
                        <div class="flex-fill">
                            <h4>Sobre nosotros</h4>
                            <p class="text-muted">En CEMSE trabajamos con enfoque técnico y social para fortalecer emprendimientos desde la formación hasta la comercialización.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5" id="recursos">
        <div class="container">
            <div class="calendar-card p-5 text-center mb-4">
                <h2 class="section-title">Calendario</h2>
                <p class="text-muted">Próximos eventos y actividades de formación técnica para emprendedores.</p>
            </div>
        </div>
    </section>

    <section class="py-5" id="servicios">
        <div class="container">
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="info-card">
                        <h4>MISIÓN</h4>
                        <p>Lorem Ipsum es simplemente el texto de relleno de las imprentas y archivos de texto. Lorem Ipsum ha sido el texto de relleno estándar de las industrias desde el año 1500, cuando un impresor ...</p>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="info-card">
                        <h4>VISIÓN</h4>
                        <p>Lorem Ipsum es simplemente el texto de relleno de las imprentas y archivos de texto. Lorem Ipsum ha sido el texto de relleno estándar de las industrias desde el año 1500, cuando un impresor ...</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="footer-custom" id="contactos">
        <div class="container">
            <div class="row">
                <div class="col-md-6 mb-4">
                    <h5>CEMSE</h5>
                    <p>Centro de Emprendimiento y Desarrollo Empresarial</p>
                </div>
                <div class="col-md-3 mb-4">
                    <h5>Contacto</h5>
                    <p>Teléfono: (123) 456-7890</p>
                    <p>Correo: info@cemse.org</p>
                </div>
                <div class="col-md-3 mb-4">
                    <h5>Enlaces</h5>
                    <ul class="list-unstyled">
                        <li><a href="#inicio">Inicio</a></li>
                        <li><a href="#proyectos">Proyectos</a></li>
                        <li><a href="#servicios">Servicios</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
                        <i class="fas fa-envelope mr-2"></i> info@ssistemaled.com<br>
                        <i class="fas fa-phone mr-2"></i> +1 (555) 123-4567<br>
                        <i class="fas fa-map-marker-alt mr-2"></i> Ciudad, País
                    </p>
                </div>
            </div>
            <hr class="my-4">
            <div class="text-center">
                <p>&copy; 2026 CEMSE. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>
</html>