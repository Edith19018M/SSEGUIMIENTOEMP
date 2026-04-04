<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Preinscripción Enviada - SSISTEMALED</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #7FBF3F 0%, #28a745 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .confirmation-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
            margin: 20px auto;
            max-width: 600px;
        }
        .confirmation-header {
            background: linear-gradient(45deg, #7FBF3F, #28a745);
            color: white;
            padding: 40px 30px;
            text-align: center;
        }
        .confirmation-header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 10px;
        }
        .confirmation-header p {
            font-size: 1.1rem;
            opacity: 0.9;
            margin: 0;
        }
        .confirmation-body {
            padding: 40px;
        }
        .success-icon {
            font-size: 80px;
            color: #7FBF3F;
            margin-bottom: 20px;
        }
        .reference-number {
            background: linear-gradient(45deg, #e3f2fd, #bbdefb);
            border: 2px solid #2196f3;
            border-radius: 10px;
            padding: 15px;
            margin: 20px 0;
            font-size: 1.2rem;
            font-weight: 600;
            color: #1976d2;
        }
        .user-info {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin: 20px 0;
            border-left: 4px solid #7FBF3F;
        }
        .user-info strong {
            color: #333;
        }
        .info-alert {
            background: linear-gradient(45deg, #fff3cd, #ffeaa7);
            border: 1px solid #f39c12;
            border-radius: 10px;
            padding: 20px;
            margin: 20px 0;
            color: #8b4513;
        }
        .status-alert {
            background: linear-gradient(45deg, #d4edda, #c3e6cb);
            border: 1px solid #28a745;
            border-radius: 10px;
            padding: 20px;
            margin: 20px 0;
            color: #155724;
        }
        .btn-home {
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
            width: 100%;
            text-align: center;
        }
        .btn-home:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
            color: white;
            text-decoration: none;
        }
        .timeline {
            position: relative;
            padding-left: 30px;
        }
        .timeline::before {
            content: '';
            position: absolute;
            left: 15px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: #7FBF3F;
        }
        .timeline-item {
            position: relative;
            margin-bottom: 20px;
        }
        .timeline-item::before {
            content: '';
            position: absolute;
            left: -22px;
            top: 5px;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #7FBF3F;
            border: 2px solid white;
        }
        .timeline-item.done::before {
            background: #28a745;
        }
        @media (max-width: 768px) {
            .confirmation-header h1 {
                font-size: 2rem;
            }
            .confirmation-body {
                padding: 20px;
            }
            .success-icon {
                font-size: 60px;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="confirmation-container">
        <div class="confirmation-header">
            <h1><i class="fas fa-check-circle"></i> ¡Preinscripción Enviada!</h1>
            <p>Sistema de Seguimiento de Emprendedores</p>
        </div>

        <div class="confirmation-body text-center">
            <i class="fas fa-check-circle success-icon"></i>

            <h2 class="mb-3" style="color: #333; font-weight: 600;">¡Gracias por tu Preinscripción!</h2>

            <p class="text-muted mb-4" style="font-size: 1.1rem;">
                Hemos recibido correctamente tu solicitud de preinscripción.
            </p>

            <div class="reference-number">
                <i class="fas fa-hashtag mr-2"></i>
                Número de Referencia: #{{ str_pad($preinscripcion->id_preinscripcion, 6, '0', STR_PAD_LEFT) }}
            </div>

            <div class="user-info">
                <h5 style="color: #7FBF3F; margin-bottom: 15px;">
                    <i class="fas fa-user mr-2"></i> Información Registrada
                </h5>
                <p class="mb-1">
                    <strong>{{ $preinscripcion->nombre_completo }}</strong>
                </p>
                <p class="mb-1">
                    <i class="fas fa-envelope mr-2"></i> {{ $preinscripcion->correo }}
                </p>
                <p class="mb-0">
                    <i class="fas fa-calendar mr-2"></i>
                    <small class="text-muted">{{ $preinscripcion->created_at->format('d/m/Y H:i') }}</small>
                </p>
            </div>

            <div class="info-alert">
                <h6 style="margin-bottom: 10px;">
                    <i class="fas fa-info-circle mr-2"></i> ¿Qué sucede ahora?
                </h6>
                <div class="timeline">
                    <div class="timeline-item done">
                        <strong>✓ Preinscripción Recibida</strong><br>
                        <small>Hemos registrado tu solicitud correctamente</small>
                    </div>
                    <div class="timeline-item">
                        <strong>⏳ Revisión por Equipo Técnico</strong><br>
                        <small>Tu información será evaluada en 2-3 días hábiles</small>
                    </div>
                    <div class="timeline-item">
                        <strong>📧 Notificación por Correo</strong><br>
                        <small>Recibirás un email con el resultado de la evaluación</small>
                    </div>
                    <div class="timeline-item">
                        <strong>🚀 Inicio del Proceso</strong><br>
                        <small>Si apruebas, comenzará tu proceso de incubación</small>
                    </div>
                </div>
            </div>

            <div class="status-alert">
                <h6 style="margin-bottom: 10px;">
                    <i class="fas fa-clipboard-check mr-2"></i> Estados Posibles
                </h6>
                <div style="text-align: left; display: inline-block;">
                    <p class="mb-1">
                        <i class="fas fa-check text-success mr-2"></i>
                        <strong>Aprobado:</strong> Se creará tu usuario y comenzará tu proceso de incubación
                    </p>
                    <p class="mb-0">
                        <i class="fas fa-times text-warning mr-2"></i>
                        <strong>Requiere Ajustes:</strong> Te contactaremos para completar información
                    </p>
                </div>
            </div>

            <div class="mt-4">
                <p class="text-muted mb-3">
                    <i class="fas fa-clock mr-2"></i>
                    Tiempo estimado de respuesta: <strong>2-3 días hábiles</strong>
                </p>

                <a href="/" class="btn-home">
                    <i class="fas fa-home mr-2"></i> Volver al Inicio
                </a>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>