{{--
============================================================================
Layout Principal de la Aplicación - ZapCMS
============================================================================

Este archivo define el layout base para todas las páginas autenticadas del
ZapCMS. Proporciona la estructura HTML fundamental, gestión de temas (modo
oscuro/claro), navegación principal y contenedores para el contenido dinámico.

Funcionalidades principales:
- Sistema de temas con modo oscuro/claro automático
- Gestión de estado del tema con Alpine.js y localStorage
- Navegación principal responsive
- Estructura base para páginas autenticadas
- Integración con sistema de cookies y consentimiento GDPR
- Soporte para scripts adicionales con stack
- Meta tags optimizados para SEO y seguridad

Características técnicas:
- Alpine.js para reactividad del tema
- Tailwind CSS para estilos responsivos
- Vite para compilación de assets
- CSRF token automático para seguridad
- Prefers-color-scheme para detección automática de tema
- LocalStorage para persistencia de preferencias
- Favicon personalizado del ZapCMS

Gestión de temas:
- 'light': Modo claro forzado
- 'dark': Modo oscuro forzado  
- 'system': Automático según preferencias del sistema
- Persistencia en localStorage
- Prevención de flash de tema incorrecto
- Listener para cambios en preferencias del sistema

Estructura del layout:
- Head con meta tags, título dinámico y assets
- Body con navegación principal incluida
- Header opcional para títulos de página
- Main container para contenido dinámico
- Footer con componente de consentimiento de cookies
- Stack para scripts adicionales

Componentes incluidos:
- layouts.navigation: Barra de navegación principal
- cookie-consent: Componente de consentimiento GDPR
- Slot para contenido dinámico de cada página
- Header opcional para títulos y breadcrumbs

Casos de uso:
- Base para todas las páginas del panel de administración
- Dashboard principal del CMS
- Páginas de gestión de contenido
- Configuración del sistema
- Perfiles de usuario

Integración con el sistema:
- Detección automática del idioma de la aplicación
- Token CSRF para formularios seguros
- Configuración dinámica del título de la aplicación
- Soporte para TinyMCE (comentado para configuración)
- Directiva @cookieConsentStatus para cumplimiento GDPR

@package resources/views/layouts
@author Luis Cajigas
@version 1.0
@framework Laravel 11, Alpine.js, Tailwind CSS
@compatibility Modern browsers, responsive design
============================================================================
--}}

<!DOCTYPE html>
{{-- HTML con configuración de idioma y gestión de temas con JavaScript estándar --}}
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
        
        <script>
            // Gestión de temas con JavaScript estándar - HTML5 válido
            (function() {
                let darkMode = localStorage.getItem('darkMode') || 'system';
                
                function updateTheme() {
                    if (darkMode === 'dark' || (darkMode === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                        document.documentElement.classList.add('dark');
                    } else {
                        document.documentElement.classList.remove('dark');
                    }
                }
                
                function setDarkMode(mode) {
                    darkMode = mode;
                    localStorage.setItem('darkMode', mode);
                    updateTheme();
                }
                
                // Prevenir flash del tema incorrecto
                updateTheme();
                
                // Listener para cambios en preferencias del sistema
                window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
                    if (darkMode === 'system') {
                        updateTheme();
                    }
                });
                
                // Exponer funciones globalmente para compatibilidad
                window.themeManager = {
                    getDarkMode: () => darkMode,
                    setDarkMode: setDarkMode,
                    updateTheme: updateTheme
                };
            })();
        </script>
        
        <!-- Arreglo para menús desplegables en producción -->
        @include('layouts.dropdown-fix')
        
        {{-- Editor TinyMCE (comentado para configuración personalizada) --}}
        
        {{-- Directiva para estado de consentimiento de cookies --}}
        @cookieConsentStatus
    </head>
    {{-- Body con clases base para tipografía y antialiasing --}}
    <body class="font-sans antialiased">
        {{-- Contenedor principal con altura mínima completa y fondo adaptativo --}}
        <div class="min-h-screen bg-gray-100 dark:bg-gray-600">
            {{-- Inclusión de la navegación principal --}}
            @include('layouts.navigation')

            {{-- Header opcional para títulos de página --}}
            @isset($header)
                <header class="bg-white dark:bg-gray-600 shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            {{-- Contenedor principal para el contenido dinámico --}}
            <main>
                {{ $slot }}
            </main>
        </div>
        
        {{-- Stack para scripts adicionales de páginas específicas --}}
        @stack('scripts')
        {{-- Componente de consentimiento de cookies para cumplimiento GDPR --}}
        <x-cookie-consent/>
    </body>
</html>
