{{--
============================================================================
Layout Guest-Layout - ZapCMS
============================================================================

Este layout proporciona una estructura HTML simple y centrada para páginas
de invitados (no autenticados). Es utilizado principalmente para formularios
de autenticación como login, registro, recuperación de contraseña y
verificación de email.

Funcionalidades principales:
- Estructura HTML5 básica y limpia
- Diseño centrado vertical y horizontalmente
- Responsive design para móviles y desktop
- Meta tags básicos y favicon
- Fonts optimizadas (Figtree)
- Compilación de assets con Vite
- Fondo gris claro para contraste

Características técnicas:
- HTML5 semántico minimalista
- Flexbox para centrado perfecto
- Responsive breakpoints (sm:)
- Vite para compilación de assets
- Preconnect para optimización de fonts
- Token CSRF para seguridad

Estructura visual:
- Fondo gris claro (bg-gray-100)
- Contenedor centrado con min-height completa
- Padding adaptativo según dispositivo
- Flexbox para alineación perfecta
- Tipografía Figtree para legibilidad

Casos de uso:
- Formularios de login y registro
- Páginas de recuperación de contraseña
- Verificación de email
- Páginas de error de autenticación
- Cualquier página para usuarios no autenticados

Responsive design:
- Mobile-first approach
- Padding top adaptativo (pt-6 sm:pt-0)
- Justificación centrada en desktop (sm:justify-center)
- Layout flexible para diferentes tamaños

Diferencias con otros layouts:
- Sin navegación ni header/footer
- Diseño centrado específico para formularios
- Estructura minimalista y enfocada
- Optimizado para procesos de autenticación

Integración con el sistema:
- Usado por componente x-guest-layout
- Compatible con formularios de autenticación
- Configuración de la aplicación
- Sistema de assets con Vite

Optimizaciones incluidas:
- Preconnect para fonts
- Meta viewport para móviles
- Favicon configurado
- Antialiased para mejor renderizado
- CSRF token para seguridad

@package resources/views/layouts
@author Luis Cajigas
@version 1.0
@framework Tailwind CSS, Vite
@usage Páginas de autenticación
============================================================================
--}}

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <link rel="icon" href="{{ asset('images/favicon.ico') }}" type="image/x-icon">
        <title>{{ config('app.name', 'zapCMS') }}</title>

        <!-- Fuentes -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&amp;display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100">
            {{ $slot }}
        </div>
    </body>
</html> 