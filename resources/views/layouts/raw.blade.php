{{--
============================================================================
Layout Raw - ZapCMS
============================================================================

Este layout proporciona una estructura HTML mínima sin navegación ni elementos
de interfaz adicionales. Es ideal para páginas que necesitan control total
sobre su presentación, como páginas de error, landing pages especiales o
contenido que requiere diseño personalizado.

Funcionalidades principales:
- Estructura HTML5 básica sin navegación
- Sistema de temas Alpine.js integrado
- Prevención de flash de tema incorrecto
- Favicon y meta tags básicos
- Fonts optimizadas (Figtree y Noto Serif)
- Componente de consentimiento de cookies
- Estilos globales para mejor renderizado

Características técnicas:
- Alpine.js para gestión de temas
- Vite para compilación de assets
- LocalStorage para persistencia de tema
- Media queries para detección de preferencias
- Transiciones CSS suaves
- Optimización de renderizado de texto

Sistema de temas:
- Soporte para modo claro/oscuro/sistema
- Persistencia en localStorage
- Detección automática de preferencias del sistema
- Prevención de flash de contenido sin estilo
- Transiciones suaves entre temas
- Actualización reactiva con Alpine.js

Estructura del layout:
- HTML tag con Alpine.js data y funciones
- Head con meta tags básicos y optimizaciones
- Body minimalista con solo el contenido
- Componente de cookies al final

Casos de uso:
- Páginas de error (404, 500, etc.)
- Landing pages especiales
- Páginas de mantenimiento
- Contenido que requiere diseño personalizado
- Páginas sin navegación del sistema
- Vistas de impresión o exportación

Optimizaciones incluidas:
- Preconnect para fonts
- Text rendering optimizado
- Font smoothing para mejor legibilidad
- Scroll behavior suave
- Transiciones CSS para temas

Integración con el sistema:
- Configuración de la aplicación
- Sistema de assets con Vite
- Componente de consentimiento de cookies
- Token CSRF para seguridad

Diferencias con otros layouts:
- Sin navegación ni header/footer
- Estructura mínima y flexible
- Control total sobre el contenido
- Ideal para casos especiales

@package resources/views/layouts
@author Luis Cajigas
@version 1.0
@framework Alpine.js, Tailwind CSS, Vite
@theme Sistema de temas completo incluido
============================================================================
--}}

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="icon" href="{{ asset('images/favicon.ico') }}" type="image/x-icon">
    {{-- Título - Usará el título de la página si se pasa, o el nombre de la app --}}
    <title>@yield('title', config('app.name', 'zapCMS'))</title>

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.bunny.net/css?family=noto-serif:400,400i,700,700i&amp;display=swap" rel="stylesheet">

    {{-- Scripts y estilos de Vite --}}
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

    <style>
        /* Estilos adicionales para garantizar que la transición de temas sea suave */
        html {
            transition: background-color 0.3s ease, color 0.3s ease;
        }
        
        /* Asegurar que el scroll sea suave */
        html {
            scroll-behavior: smooth;
        }
        
        /* Ajuste global para el texto */
        body {
            text-rendering: optimizeLegibility;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
    </style>
</head>
<body class="font-sans antialiased">
    {{-- Directamente el contenido de la página --}}
    @yield('content')
    
    <x-cookie-consent/>
</body>
</html> 