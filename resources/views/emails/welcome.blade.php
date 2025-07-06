<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenido a {{ config('app.name') }}</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .content {
            background-color: #f9f9f9;
            border-radius: 5px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .button {
            display: inline-block;
            background-color: #4f46e5;
            color: #ffffff;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 5px;
            font-weight: bold;
            margin: 20px 0;
        }
        .footer {
            font-size: 12px;
            color: #666;
            text-align: center;
            margin-top: 30px;
            padding-top: 10px;
            border-top: 1px solid #eee;
        }
        @media (prefers-color-scheme: dark) {
            body {
                background-color: #1f2937;
                color: #e5e7eb;
            }
            .content {
                background-color: #374151;
            }
            .footer {
                color: #9ca3af;
                border-top-color: #4b5563;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Bienvenido a {{ config('app.name') }}</h1>
    </div>
    
    <div class="content">
        <p>¡Hola {{ $user->name }}!</p>
        
        <p>Tu cuenta ha sido creada en nuestro sistema.</p>
        
        <p>Por favor, haz clic en el botón de abajo para establecer tu contraseña y acceder a la plataforma.</p>
        
        <div style="text-align: center;">
            <a href="{{ $url }}" class="button">Establecer contraseña</a>
        </div>
        
        <p>Este enlace caducará en 48 horas, así que por favor establece tu contraseña pronto.</p>
        
        <p>Si no esperabas esta invitación, por favor contacta con el administrador.</p>
    </div>
    
    <div class="footer">
        <p>Saludos cordiales,<br>El equipo de {{ config('app.name') }}</p>
    </div>
</body>
</html>
