{{--
============================================================================
Layout de Invitado - ZapCMS
============================================================================

Este layout está diseñado para páginas accesibles por usuarios no autenticados,
como login, registro, recuperación de contraseña y páginas públicas. Proporciona
una interfaz limpia y centrada con el logo de la aplicación y un contenedor
para el contenido específico de cada página.

Funcionalidades principales:
- Layout centrado y minimalista para páginas de autenticación
- Logo de la aplicación como elemento de marca
- Contenedor responsive para formularios
- Integración con sistema de cookies y consentimiento GDPR
- Meta tags optimizados para SEO y seguridad
- Soporte para assets compilados con Vite

Características técnicas:
- HTML5 semántico con meta tags completos
- Tailwind CSS para estilos responsivos
- Vite para compilación de assets
- CSRF token automático para seguridad
- Favicon personalizado del ZapCMS
- Fuentes optimizadas desde Bunny Fonts

Estructura del layout:
- Head con meta tags, título dinámico y assets
- Body con diseño centrado verticalmente
- Logo de la aplicación con enlace a inicio
- Contenedor principal para contenido dinámico
- Componente de consentimiento de cookies

Responsive design:
- Diseño adaptativo con flexbox
- Contenedor centrado en desktop
- Padding adaptativo para móviles
- Logo escalable según dispositivo
- Sombras y bordes redondeados en desktop

Casos de uso:
- Páginas de autenticación (login, registro)
- Recuperación de contraseña
- Verificación de email
- Páginas de error de autenticación
- Formularios públicos del sistema

Componentes incluidos:
- x-application-logo: Logo principal del ZapCMS
- x-cookie-consent: Componente de consentimiento GDPR
- Slot para contenido dinámico de cada página

Integración con el sistema:
- Detección automática del idioma de la aplicación
- Token CSRF para formularios seguros
- Configuración dinámica del título de la aplicación
- Directiva @cookieConsentStatus para cumplimiento GDPR
- Enlace al inicio desde el logo

Seguridad implementada:
- Meta tag CSRF token
- Favicon desde assets seguros
- Fuentes desde CDN confiable
- Sanitización automática de contenido
- Protección contra ataques XSS

@package resources/views/layouts
@author Luis Cajigas
@version 1.0
@framework Laravel 11, Tailwind CSS
@compatibility Modern browsers, responsive design
@middleware guest
============================================================================
--}}

<!DOCTYPE html>
{{-- HTML con configuración de idioma automática --}}
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        {{-- Meta tags básicos para SEO, responsive y seguridad --}}
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        {{-- Favicon personalizado del ZapCMS --}}
        <link rel="icon" href="{{ asset('images/favicon.ico') }}" type="image/x-icon">
        {{-- Título dinámico basado en configuración de la aplicación --}}
        <title>{{ config('app.name', 'zapCMS') }}</title>

        {{-- Fuentes optimizadas desde Bunny Fonts (alternativa a Google Fonts) --}}
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&amp;display=swap" rel="stylesheet">

        {{-- Compilación de assets con Vite para desarrollo y producción --}}
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        {{-- Directiva para estado de consentimiento de cookies --}}
        @cookieConsentStatus
    </head>
    {{-- Body con clases base para tipografía y antialiasing --}}
    <body class="font-sans text-gray-900 antialiased">
        {{-- Contenedor principal centrado verticalmente --}}
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100">
            {{-- Logo de la aplicación con enlace al inicio --}}
            <div>
                <a href="/">
                    <x-application-logo class="w-20 h-20 fill-current text-gray-500" />
                </a>
            </div>

            {{-- Contenedor principal para el contenido dinámico --}}
            <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg">
                {{ $slot }}
            </div>
        </div>
        {{-- Componente de consentimiento de cookies para cumplimiento GDPR --}}
        <x-cookie-consent/>
    </body>
</html>
