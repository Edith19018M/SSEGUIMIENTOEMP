<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tus credenciales de acceso</title>
    <style>
        body { font-family: Arial, sans-serif; color: #333; line-height: 1.6; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .credentials { background: #f4f4f4; border-left: 4px solid #007bff; padding: 15px; margin: 20px 0; }
        .credentials p { margin: 5px 0; }
        .btn { display: inline-block; padding: 10px 20px; background: #007bff; color: #fff;
               text-decoration: none; border-radius: 4px; margin-top: 15px; }
    </style>
</head>
<body>
<div class="container">
    <h2>Bienvenido/a al Sistema de Seguimiento de Emprendimientos</h2>
    <p>Hola <strong>{{ $nombreCompleto }}</strong>,</p>
    <p>Tu cuenta ha sido creada con el rol <strong>{{ $rol }}</strong>. A continuación tus credenciales de acceso:</p>

    <div class="credentials">
        <p><strong>Correo:</strong> {{ $correo }}</p>
        <p><strong>Contraseña temporal:</strong> {{ $contrasenaPlana }}</p>
    </div>

    <p>Por tu seguridad, cambia tu contraseña después del primer ingreso.</p>

    <a href="{{ url('/login') }}" class="btn">Iniciar sesión</a>

    <p style="margin-top: 30px; font-size: 12px; color: #777;">
        Si no solicitaste esta cuenta, ignora este correo o contacta al administrador.
    </p>
</div>
</body>
</html>
