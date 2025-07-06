{{--
============================================================================
Layout del Blog - ZapCMS
============================================================================

Este layout proporciona la estructura base para todas las páginas del blog
público. Incluye navegación, búsqueda, sistema de temas, SEO optimizado,
sidebar opcional y diseño responsivo inspirado en Twenty Fifteen de WordPress.

Funcionalidades principales:
- Header con navegación y branding del sitio
- Sistema de búsqueda integrado
- Toggle de tema claro/oscuro con persistencia
- Sidebar opcional con layout de dos columnas
- Footer con información del sitio
- SEO optimizado con meta tags dinámicos
- Responsive design completo

Características técnicas:
- HTML5 semántico con estructura completa
- Meta tags SEO dinámicos según contenido
- Fonts de Google (Figtree y Noto Serif)
- Vite para compilación de assets
- Alpine.js y Tailwind CSS integrados
- JavaScript vanilla para toggle de tema
- Sticky header con navegación fija

Slots disponibles:
- title: Título de la página (opcional)
- description: Meta descripción (opcional)
- header: Contenido adicional en header (opcional)
- sidebar: Contenido del sidebar (opcional)
- slot: Contenido principal de la página

Estructura visual:
- Header sticky con branding y navegación
- Formulario de búsqueda integrado
- Layout de dos columnas con sidebar opcional
- Footer con información de copyright
- Diseño inspirado en Twenty Fifteen

Componentes integrados:
- x-meta-tags: Meta tags SEO dinámicos
- Sistema de navegación contextual
- Toggle de tema con iconos SVG
- Formulario de búsqueda
- Layout responsivo con table-cell

SEO y metadatos:
- Meta tags dinámicos para posts y páginas
- Open Graph y Twitter Cards
- Schema.org structured data
- Canonical URLs automáticas
- Hreflang para internacionalización
- Robots meta tags configurables

Sistema de temas:
- Soporte para modo claro/oscuro/automático
- Persistencia en localStorage
- Detección de preferencia del sistema
- Transiciones suaves entre temas
- Iconos adaptativos según tema

Casos de uso:
- Páginas del blog público
- Posts individuales
- Páginas estáticas
- Listados de categorías y etiquetas
- Resultados de búsqueda

Responsive design:
- Mobile-first approach
- Sidebar colapsable en móviles
- Navegación adaptativa
- Búsqueda responsive
- Layout de tabla para desktop

Integración con el sistema:
- Rutas del blog y homepage
- Sistema de autenticación
- Configuración de la aplicación
- Modelos Post y Page
- Sistema de búsqueda

@package resources/views/layouts
@author Luis Cajigas
@version 1.0
@framework Laravel, Tailwind CSS, Alpine.js
@seo Meta tags dinámicos incluidos
============================================================================
--}}

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? config('app.name', 'Laravel') }}</title>
    
    {{-- Meta tags SEO --}}
    @if(isset($model) && ($model instanceof \App\Models\Post || $model instanceof \App\Models\Page))
        <x-meta-tags 
            :title="$model->getMetaTitle() . ' | ' . config('app.name')"
            :description="$model->generateMetaDescription()"
            :url="url()->current()"
            :image="$model->getMetaImage() ? asset($model->getMetaImage()) : null"
            :type="$model instanceof \App\Models\Post ? 'article' : 'website'"
            :published-time="$model instanceof \App\Models\Post ? $model->published_at?->toIso8601String() : null"
            :modified-time="$model->updated_at->toIso8601String()"
            :author="$model->user?->name ?? config('app.name')"
            :robots="$model->getMetaRobots()"
            :hreflang="$model->hreflang_urls ?? null"
            :schema="$model->generateSchemaOrgData()"
        />
    @else
        <x-meta-tags 
            :title="$title ?? config('app.name', 'Laravel')"
            :description="$description ?? config('app.description', 'Blog CMS')"
            :url="url()->current()"
            :type="'website'"
        />
    @endif

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.bunny.net/css?family=noto-serif:400,400i,700,700i&amp;display=swap" rel="stylesheet">

    <!-- Scripts -->
            @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        .blog-body {
            font-family: 'Noto Serif', serif;
        }
        .sidebar-link {
            border-width: 0 0 1px 0;
            border-style: solid;
            border-color: rgba(51, 51, 51, 0.1);
        }
    </style>
</head>
<body class="font-sans antialiased bg-[#f1f1f1] dark:bg-gray-900 text-[#333] dark:text-gray-200 min-h-screen flex flex-col h-full">
    <!-- Header -->
    <header class="bg-[#ffffff] dark:bg-gray-900 sticky top-0 z-10 h-auto border-b border-[#eaeaea] dark:border-gray-800 shadow-sm">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <!-- Site Branding -->
            <div class="text-center md:text-left mb-4">
                <a href="{{ route('homepage') }}" class="text-2xl font-normal text-[#333] dark:text-white hover:opacity-80 transition-opacity">
                    {{ config('app.name', 'TwentyBlog') }}
                </a>
                <p class="text-sm text-[#767676] dark:text-gray-400 italic mt-1">{{ config('app.description', 'A Modern Blog') }}</p>
            </div>

            <!-- Navigation Menu y Theme Toggle -->            
            <nav class="mb-4 flex justify-between items-center" aria-label="Navegación principal">
                <ul class="flex space-x-8 items-center">
                    <li>
                        <a href="{{ route('homepage') }}" class="text-[#333] dark:text-gray-300 hover:text-[#707070] dark:hover:text-white transition-colors {{ request()->routeIs('homepage') ? 'font-medium' : '' }}">
                            Inicio
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('blog.index') }}" class="text-[#333] dark:text-gray-300 hover:text-[#707070] dark:hover:text-white transition-colors {{ request()->routeIs('blog.*') ? 'font-medium' : '' }}">
                            Blog
                        </a>
                    </li>
                    @auth
                    <li>
                        <a href="{{ route('dashboard') }}" class="text-[#333] dark:text-gray-300 hover:text-[#707070] dark:hover:text-white transition-colors">
                            Dashboard
                        </a>
                    </li>
                    @endauth
                </ul>
                
                <!-- Dark mode toggle -->
                <button id="theme-toggle" type="button" class="text-[#707070] dark:text-gray-400 hover:text-[#333] dark:hover:text-white focus:outline-none transition-colors">
                    <svg id="theme-toggle-dark-icon" class="hidden w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path>
                    </svg>
                    <svg id="theme-toggle-light-icon" class="hidden w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" fill-rule="evenodd" clip-rule="evenodd"></path>
                    </svg>
                </button>
            </nav>

            <!-- Search Form -->
            <div class="w-full mb-2">
                <form method="GET" action="{{ route('blog.index') }}" class="flex">
                    <input 
                        type="search" 
                        name="q" 
                        class="w-full py-2 px-3 bg-white border border-[#eaeaea] dark:border-gray-700 dark:bg-gray-800 text-[#333] dark:text-white text-sm focus:outline-none focus:border-[#333] dark:focus:border-gray-500 focus:ring-1 focus:ring-[#333] dark:focus:ring-gray-500 min-w-[220px]"
                        placeholder="Buscar..."
                        value="{{ request('q') ?? '' }}"
                    >
                    <button type="submit" class="px-4 py-2 bg-[#333] text-white hover:bg-[#444] dark:bg-gray-700 dark:hover:bg-gray-600 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </button>
                </form>
            </div>
            
            @if(isset($header))
                <div class="mt-4 mb-2">
                    {{ $header }}
                </div>
            @endif
        </div>
    </header>

    <!-- Page Content -->
    <main class="flex-grow w-full py-8">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            @if(isset($sidebar) && !empty(trim(strip_tags($sidebar))))
                <!-- Twenty Fifteen style with sidebar on left (dos columnas) -->
                <div class="w-full md:table" id="two-col-layout">
                    <div class="md:table-row">
                        <!-- Sidebar - Twenty Fifteen style on left -->
                        <div class="block md:table-cell md:w-80 md:border-r md:pr-8 border-[#eaeaea] dark:border-gray-800 align-top">
                            <div class="md:sticky md:top-24 blog-sidebar mb-6 md:mb-0">
                                {{ $sidebar }}
                            </div>
                        </div>
                        
                        <!-- Main Content - Twenty Fifteen style -->
                        <div class="block md:table-cell pl-0 md:pl-8 blog-body">
                            {{ $slot }}
                        </div>
                    </div>
                </div>
            @else
                <!-- Single column layout for individual posts -->
                <div class="w-full blog-body">
                    {{ $slot }}
                </div>
            @endif
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-[#ffffff] dark:bg-gray-900 border-t border-[#eaeaea] dark:border-gray-800 py-8 mt-auto">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col items-center">
                <div class="text-center mb-4">
                    <a href="{{ route('homepage') }}" class="text-xl text-[#333] dark:text-white hover:opacity-80 transition-opacity">
                        {{ config('app.name', 'TwentyBlog') }}
                    </a>
                </div>
                <!-- Iconos de redes sociales eliminados -->
                <div class="text-center text-[#707070] dark:text-gray-400 text-sm">
                    &copy; {{ date('Y') }} {{ config('app.name', 'Laravel') }}. Todos los derechos reservados.
                </div>
            </div>
        </div>
    </footer>
    
    <!-- Scripts -->    
    <script>
        // Theme toggle functionality
        const themeToggleBtn = document.getElementById('theme-toggle');
        const themeToggleDarkIcon = document.getElementById('theme-toggle-dark-icon');
        const themeToggleLightIcon = document.getElementById('theme-toggle-light-icon');

        // Change the icons inside the button based on previous settings
        if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
            themeToggleLightIcon.classList.remove('hidden');
        } else {
            document.documentElement.classList.remove('dark');
            themeToggleDarkIcon.classList.remove('hidden');
        }

        themeToggleBtn.addEventListener('click', function() {
            // Toggle icons inside button
            themeToggleDarkIcon.classList.toggle('hidden');
            themeToggleLightIcon.classList.toggle('hidden');

            // If set via local storage previously
            if (localStorage.getItem('color-theme')) {
                if (localStorage.getItem('color-theme') === 'light') {
                    document.documentElement.classList.add('dark');
                    localStorage.setItem('color-theme', 'dark');
                } else {
                    document.documentElement.classList.remove('dark');
                    localStorage.setItem('color-theme', 'light');
                }
            } else {
                // If NOT set via local storage previously
                if (document.documentElement.classList.contains('dark')) {
                    document.documentElement.classList.remove('dark');
                    localStorage.setItem('color-theme', 'light');
                } else {
                    document.documentElement.classList.add('dark');
                    localStorage.setItem('color-theme', 'dark');
                }
            }
        });
    </script>
    <x-cookie-consent/>
</body>
</html>
