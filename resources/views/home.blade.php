<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SSISTEMALED — Sistema de Seguimiento de Emprendedores</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <style>
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 100px 0;
            min-height: 60vh;
        }
        .hero-section h1 {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }
        .hero-section p {
            font-size: 1.3rem;
            margin-bottom: 2rem;
        }
        .feature-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: none;
            border-radius: 15px;
        }
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }
        .feature-icon {
            font-size: 3rem;
            color: #667eea;
            margin-bottom: 1rem;
        }
        .cta-button {
            background: linear-gradient(45deg, #667eea, #764ba2);
            border: none;
            padding: 15px 40px;
            font-size: 1.2rem;
            font-weight: 600;
            border-radius: 50px;
            color: white;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
        }
        .cta-button:hover {
            transform: scale(1.05);
            color: white;
            text-decoration: none;
        }
        .stats-section {
            background-color: #f8f9fa;
            padding: 60px 0;
        }
        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: #667eea;
        }
        .navbar-brand {
            font-weight: bold;
            font-size: 1.5rem;
        }
        .footer {
            background-color: #343a40;
            color: white;
            padding: 40px 0;
            margin-top: 60px;
        }
    </style>
</head>
<body>

    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/">
                <i class="fas fa-rocket text-warning mr-2"></i>
                SSISTEMALED
            </a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#inicio">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#servicios">Servicios</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#estadisticas">Estadísticas</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/login">Iniciar Sesión</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    {{-- Hero Section --}}
    <section class="hero-section" id="inicio">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1>Únete a Nuestra Preincubadora</h1>
                    <p class="lead">
                        Ingresa tus datos en nuestro formulario de preinscripción y comienza tu proceso
                        de incubación empresarial. Te guiaremos paso a paso en la creación y desarrollo
                        de tu emprendimiento.
                    </p>
                    <div class="d-flex flex-column flex-sm-row gap-3">
                        <a href="/preinscripciones/crear" class="cta-button">
                            <i class="fas fa-file-alt mr-2"></i>
                            Preinscribirme Ahora
                        </a>
                        <a href="#servicios" class="btn btn-outline-light btn-lg">
                            <i class="fas fa-info-circle mr-2"></i>
                            Conocer el Proceso
                        </a>
                    </div>
                </div>
                <div class="col-lg-6 text-center">
                    <img src="https://via.placeholder.com/500x400/667eea/ffffff?text=Emprendimiento" alt="Emprendimiento" class="img-fluid rounded shadow">
                </div>
            </div>
        </div>
    </section>

    {{-- Servicios Section --}}
    <section class="py-5" id="servicios">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="display-4 font-weight-bold">Nuestros Servicios</h2>
                    <p class="lead text-muted">Todo lo que necesitas para iniciar y crecer tu emprendimiento</p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="card feature-card h-100 text-center p-4">
                        <div class="card-body">
                            <i class="fas fa-seedling feature-icon"></i>
                            <h5 class="card-title font-weight-bold">Preincubadora Empresarial</h5>
                            <p class="card-text">
                                Ingresa a nuestra preincubadora completando el formulario de preinscripción.
                                Te acompañaremos desde la idea inicial hasta la creación de tu emprendimiento.
                            </p>
                            <a href="/preinscripciones/crear" class="btn btn-primary">
                                Preinscribirme
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="card feature-card h-100 text-center p-4">
                        <div class="card-body">
                            <i class="fas fa-chart-line feature-icon"></i>
                            <h5 class="card-title font-weight-bold">Proceso de Incubación</h5>
                            <p class="card-text">
                                Una vez preinscrito, recibirás seguimiento personalizado, asesorías especializadas
                                y herramientas para el desarrollo y crecimiento de tu emprendimiento.
                            </p>
                            <a href="/preinscripciones/crear" class="btn btn-primary">
                                Comenzar Proceso
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Estadísticas Section --}}
    <section class="stats-section" id="estadisticas">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="display-4 font-weight-bold">Nuestro Impacto</h2>
                    <p class="lead text-muted">Únete a una comunidad creciente de emprendedores exitosos</p>
                </div>
            </div>
            <div class="row text-center">
                <div class="col-md-3 mb-4">
                    <div class="stat-number">300+</div>
                    <p class="text-muted font-weight-bold">Ideas en Preincubadora</p>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="stat-number">150+</div>
                    <p class="text-muted font-weight-bold">Emprendimientos Creados</p>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="stat-number">200+</div>
                    <p class="text-muted font-weight-bold">Asesorías Realizadas</p>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="stat-number">85%</div>
                    <p class="text-muted font-weight-bold">Tasa de Éxito</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-primary text-white">
        <div class="container text-center">
            <h2 class="display-4 font-weight-bold mb-4">¿Tienes una Idea de Negocio?</h2>
            <p class="lead mb-4">
                No esperes más. Completa tu preinscripción y comienza tu proceso de incubación empresarial.
                Te guiaremos paso a paso en la creación de tu emprendimiento.
            </p>
            <div class="d-flex flex-column flex-sm-row justify-content-center gap-3">
                <a href="/preinscripciones/crear" class="cta-button">
                    <i class="fas fa-rocket mr-2"></i>
                    Iniciar Mi Preinscripción
                </a>
                <a href="#servicios" class="btn btn-outline-light btn-lg">
                    <i class="fas fa-question-circle mr-2"></i>
                    ¿Cómo Funciona?
                </a>
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5 class="font-weight-bold">SSISTEMALED</h5>
                    <p>Sistema de Seguimiento de Emprendedores para el desarrollo empresarial sostenible.</p>
                </div>
                <div class="col-md-4 mb-4">
                    <h5 class="font-weight-bold">Enlaces Rápidos</h5>
                    <ul class="list-unstyled">
                        <li><a href="/preinscripciones/crear" class="text-white">Preinscripción</a></li>
                        <li><a href="/login" class="text-white">Iniciar Sesión</a></li>
                        <li><a href="#servicios" class="text-white">Nuestros Servicios</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-4">
                    <h5 class="font-weight-bold">Contacto</h5>
                    <p>
                        <i class="fas fa-envelope mr-2"></i> info@ssistemaled.com<br>
                        <i class="fas fa-phone mr-2"></i> +1 (555) 123-4567<br>
                        <i class="fas fa-map-marker-alt mr-2"></i> Ciudad, País
                    </p>
                </div>
            </div>
            <hr class="my-4">
            <div class="text-center">
                <p>&copy; 2026 SSISTEMALED. Todos los derechos reservados.</p>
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