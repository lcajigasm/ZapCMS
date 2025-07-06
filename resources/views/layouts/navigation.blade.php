{{--
============================================================================
Navegación Principal del Panel de Administración - ZapCMS
============================================================================

Este componente define la barra de navegación principal del panel de
administración del ZapCMS. Proporciona acceso a todas las funcionalidades
del sistema con navegación responsive, gestión de temas y menús desplegables
organizados por categorías funcionales.

Funcionalidades principales:
- Navegación principal responsive con menú hamburguesa
- Sistema de temas (claro/oscuro/automático) con Alpine.js
- Menús desplegables organizados por categorías
- Indicadores visuales de página activa
- Avatar de usuario con información contextual
- Logout seguro con token CSRF
- Navegación adaptativa para móviles

Estructura de navegación:
- Panel/Dashboard: Acceso al panel principal
- Contenido: Posts, páginas, comentarios, categorías, tags
- API: Configuración, tokens y logs de API
- Administración: Usuarios, traducciones, SEO, métricas
- Usuario: Perfil, configuración de tema, logout

Características técnicas:
- Alpine.js para interactividad y gestión de estado
- Tailwind CSS para estilos responsivos
- Componentes Blade reutilizables (dropdown, responsive-nav-link)
- Detección de rutas activas con request()->routeIs()
- Iconos SVG optimizados para cada sección
- Transiciones suaves con Alpine.js
- Soporte completo para modo oscuro

Gestión de permisos:
- Verificación de autenticación con Auth::check()
- Control de acceso de administrador con is_admin
- Ocultación condicional de elementos según permisos
- Navegación adaptada al rol del usuario

Responsive design:
- Menú hamburguesa para dispositivos móviles
- Navegación colapsable con Alpine.js
- Adaptación automática de layout
- Preservación de funcionalidad en todos los tamaños
- Agrupación lógica en versión móvil

Componentes incluidos:
- x-dropdown: Menús desplegables del sistema
- x-responsive-nav-link: Enlaces de navegación responsive
- x-user-avatar: Avatar del usuario con tamaños variables
- x-application-logo: Logo de la aplicación

Casos de uso:
- Navegación principal del panel de administración
- Acceso rápido a todas las funcionalidades del CMS
- Gestión de configuración de usuario y tema
- Navegación contextual según permisos de usuario

Integración con el sistema:
- Rutas dinámicas basadas en configuración Laravel
- Traducciones automáticas con helper __()
- Detección de rutas activas para indicadores visuales
- Integración con sistema de autenticación Laravel
- Soporte para avatares personalizados de usuario

@package resources/views/layouts
@author Luis Cajigas
@version 1.0
@framework Laravel 11, Alpine.js, Tailwind CSS
@compatibility Modern browsers, responsive design
============================================================================
--}}

{{-- Navegación principal con Alpine.js para gestión de estado del menú móvil --}}
<nav x-data="{ 
    open: false,
    darkMode: 'system',
    init() {
        // Obtener tema actual
        this.darkMode = localStorage.getItem('darkMode') || 'system';
        
        // Listener para sincronizar cambios desde otros lugares
        this.$nextTick(() => {
            window.addEventListener('storage', (e) => {
                if (e.key === 'darkMode') {
                    this.darkMode = e.newValue || 'system';
                }
            });
        });
    },
    updateTheme() {
        // Guardar en localStorage
        localStorage.setItem('darkMode', this.darkMode);
        
        // Aplicar tema
        if (this.darkMode === 'dark' || (this.darkMode === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
        
        // Usar themeManager si está disponible
        if (window.themeManager) {
            window.themeManager.setDarkMode(this.darkMode);
        }
    }
}" class="bg-white dark:bg-gray-600 border-b border-gray-100 dark:border-gray-500">
    {{-- Contenedor principal de la navegación --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                {{-- Logo de la aplicación con enlace al dashboard --}}
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('admin.dashboard') }}">
                        <x-application-logo class="block h-9 w-auto fill-current text-gray-800 dark:text-gray-100" />
                    </a>
                </div>

                {{-- Enlaces de navegación principal (solo desktop) --}}
                <div class="hidden sm:-my-px sm:ms-10 sm:flex items-center space-x-6">
                    {{-- Panel - Elemento individual --}}
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center px-3 pt-1 pb-3 text-sm font-medium leading-5 text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 focus:outline-none transition duration-150 ease-in-out border-b-2 border-transparent">
                        <svg class="h-5 w-5 me-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z" />
                        </svg>
                        <span>{{ __('navbar.panel') }}</span>
                    </a>
                    
                    {{-- Grupo: Contenido Básico (Todos los usuarios) --}}
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" @click.away="open = false" class="flex items-center px-3 pt-1 pb-3 text-sm font-medium leading-5 text-gray-900 dark:text-gray-100 hover:text-indigo-700 dark:hover:text-indigo-300 focus:outline-none transition duration-150 ease-in-out" :class="{'relative after:absolute after:left-0 after:bottom-[-8px] after:w-full after:h-0.5 after:bg-indigo-500 dark:after:bg-indigo-300': {{ request()->routeIs('admin.posts.*') || request()->routeIs('admin.comments.*') ? 'true' : 'false' }}}">
                            <svg class="h-5 w-5 me-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1M19 8l-7 5-7-5M5 19h14a2 2 0 002-2V9a2 2 0 00-2-2H9a2 2 0 00-2 2v8a2 2 0 002 2z" />
                            </svg>
                            <span>{{ __('navbar.content') }}</span>
                            <svg class="ml-1 h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                        <div 
                            x-show="open" 
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="transform opacity-0 scale-95"
                            x-transition:enter-end="transform opacity-100 scale-100"
                            x-transition:leave="transition ease-in duration-75"
                            x-transition:leave-start="transform opacity-100 scale-100"
                            x-transition:leave-end="transform opacity-0 scale-95"
                            class="absolute z-50 mt-2 w-48 rounded-md shadow-lg origin-top-right right-0">
                            <div class="rounded-md ring-1 ring-black ring-opacity-5 py-1 bg-white dark:bg-gray-800 shadow-lg">
                                <a href="{{ route('admin.posts.index') }}" class="block px-4 py-2 text-sm leading-5 text-gray-800 dark:text-gray-200 hover:bg-indigo-50 dark:hover:bg-indigo-800 hover:text-indigo-700 dark:hover:text-indigo-100 focus:outline-none focus:bg-indigo-50 dark:focus:bg-indigo-900 transition duration-150 ease-in-out {{ request()->routeIs('admin.posts.*') ? 'bg-indigo-50 dark:bg-indigo-600 text-indigo-700 dark:text-white font-medium border-l-4 border-indigo-300 dark:border-yellow-400' : '' }}">
                                    <svg class="h-4 w-4 inline-block mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                    {{ __('navbar.posts') }}
                                </a>
                                <a href="{{ route('admin.comments.index') }}" class="block px-4 py-2 text-sm leading-5 text-gray-800 dark:text-gray-200 hover:bg-indigo-50 dark:hover:bg-indigo-800 hover:text-indigo-700 dark:hover:text-indigo-100 focus:outline-none focus:bg-indigo-50 dark:focus:bg-indigo-900 transition duration-150 ease-in-out {{ request()->routeIs('admin.comments.*') ? 'bg-indigo-50 dark:bg-indigo-600 text-indigo-700 dark:text-white font-medium border-l-4 border-indigo-300 dark:border-yellow-400' : '' }}">
                                    <svg class="h-4 w-4 inline-block mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                    </svg>
                                    {{ __('navbar.comments') }}
                                </a>
                                <a href="{{ route('admin.pages.index') }}" class="block px-4 py-2 text-sm leading-5 text-gray-800 dark:text-gray-200 hover:bg-indigo-50 dark:hover:bg-indigo-800 hover:text-indigo-700 dark:hover:text-indigo-100 focus:outline-none focus:bg-indigo-50 dark:focus:bg-indigo-900 transition duration-150 ease-in-out {{ request()->routeIs('admin.pages.*') ? 'bg-indigo-50 dark:bg-indigo-600 text-indigo-700 dark:text-white font-medium border-l-4 border-indigo-300 dark:border-yellow-400' : '' }}">
                                    <svg class="h-4 w-4 inline-block mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                    {{ __('navbar.pages') }}
                                </a>
                                @if(Auth::check() && Auth::user()->is_admin)
                                    <a href="{{ route('admin.categories.index') }}" class="block px-4 py-2 text-sm leading-5 text-gray-800 dark:text-gray-200 hover:bg-indigo-50 dark:hover:bg-indigo-800 hover:text-indigo-700 dark:hover:text-indigo-100 focus:outline-none focus:bg-indigo-50 dark:focus:bg-indigo-900 transition duration-150 ease-in-out {{ request()->routeIs('admin.categories.*') ? 'bg-indigo-50 dark:bg-indigo-600 text-indigo-700 dark:text-white font-medium border-l-4 border-indigo-300 dark:border-yellow-400' : '' }}">
                                        <svg class="h-4 w-4 inline-block mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                        </svg>
                                        {{ __('navbar.categories') }}
                                    </a>
                                    <a href="{{ route('admin.tags.index') }}" class="block px-4 py-2 text-sm leading-5 text-gray-800 dark:text-gray-200 hover:bg-indigo-50 dark:hover:bg-indigo-800 hover:text-indigo-700 dark:hover:text-indigo-100 focus:outline-none focus:bg-indigo-50 dark:focus:bg-indigo-900 transition duration-150 ease-in-out {{ request()->routeIs('admin.tags.*') ? 'bg-indigo-50 dark:bg-indigo-600 text-indigo-700 dark:text-white font-medium border-l-4 border-indigo-300 dark:border-yellow-400' : '' }}">
                                        <svg class="h-4 w-4 inline-block mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z" />
                                        </svg>
                                        {{ __('navbar.tags') }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>

                    @if(Auth::check() && Auth::user()->is_admin)
                        
                        {{-- Grupo: API --}}
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" @click.away="open = false" class="flex items-center px-3 pt-1 pb-3 text-sm font-medium leading-5 text-gray-900 dark:text-gray-100 hover:text-indigo-700 dark:hover:text-indigo-300 focus:outline-none transition duration-150 ease-in-out" :class="{'relative after:absolute after:left-0 after:bottom-[-8px] after:w-full after:h-0.5 after:bg-indigo-500 dark:after:bg-indigo-300': {{ request()->routeIs('admin.api.*') ? 'true' : 'false' }}}">
                                <svg class="h-5 w-5 me-1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 1 1-3 0m3 0a1.5 1.5 0 1 0-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-9.75 0h9.75" />
                                </svg>
                                <span>{{ __('navbar.api') }}</span>
                                <svg class="ml-1 h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>
                            <div 
                                x-show="open" 
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="transform opacity-0 scale-95"
                                x-transition:enter-end="transform opacity-100 scale-100"
                                x-transition:leave="transition ease-in duration-75"
                                x-transition:leave-start="transform opacity-100 scale-100"
                                x-transition:leave-end="transform opacity-0 scale-95"
                                class="absolute z-50 mt-2 w-48 rounded-md shadow-lg origin-top-right right-0">
                                <div class="rounded-md ring-1 ring-black ring-opacity-5 py-1 bg-white dark:bg-gray-800 shadow-lg">
                                    <a href="{{ route('admin.api.index') }}" class="block px-4 py-2 text-sm leading-5 text-gray-800 dark:text-gray-200 hover:bg-indigo-50 dark:hover:bg-indigo-800 hover:text-indigo-700 dark:hover:text-indigo-100 focus:outline-none focus:bg-indigo-50 dark:focus:bg-indigo-900 transition duration-150 ease-in-out {{ request()->routeIs('admin.api.index') ? 'bg-indigo-50 dark:bg-indigo-600 text-indigo-700 dark:text-white font-medium border-l-4 border-indigo-300 dark:border-yellow-400' : '' }}">
                                        <svg class="h-4 w-4 inline-block mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        {{ __('navbar.api_settings') }}
                                    </a>
                                    <a href="{{ route('admin.api.tokens') }}" class="block px-4 py-2 text-sm leading-5 text-gray-800 dark:text-gray-200 hover:bg-indigo-50 dark:hover:bg-indigo-800 hover:text-indigo-700 dark:hover:text-indigo-100 focus:outline-none focus:bg-indigo-50 dark:focus:bg-indigo-900 transition duration-150 ease-in-out {{ request()->routeIs('admin.api.tokens') ? 'bg-indigo-50 dark:bg-indigo-600 text-indigo-700 dark:text-white font-medium border-l-4 border-indigo-300 dark:border-yellow-400' : '' }}">
                                        <svg class="h-4 w-4 inline-block mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                                        </svg>
                                        {{ __('navbar.api_tokens') }}
                                    </a>
                                    <a href="{{ route('admin.api.logs') }}" class="block px-4 py-2 text-sm leading-5 text-gray-800 dark:text-gray-200 hover:bg-indigo-50 dark:hover:bg-indigo-800 hover:text-indigo-700 dark:hover:text-indigo-100 focus:outline-none focus:bg-indigo-50 dark:focus:bg-indigo-900 transition duration-150 ease-in-out {{ request()->routeIs('admin.api.logs') ? 'bg-indigo-50 dark:bg-indigo-600 text-indigo-700 dark:text-white font-medium border-l-4 border-indigo-300 dark:border-yellow-400' : '' }}">
                                        <svg class="h-4 w-4 inline-block mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                        {{ __('navbar.api_logs') }}
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                        {{-- Grupo: Administración --}}
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" @click.away="open = false" class="flex items-center px-3 pt-1 pb-3 text-sm font-medium leading-5 text-gray-900 dark:text-gray-100 hover:text-indigo-700 dark:hover:text-indigo-300 focus:outline-none transition duration-150 ease-in-out" :class="{'relative after:absolute after:left-0 after:bottom-[-8px] after:w-full after:h-0.5 after:bg-indigo-500 dark:after:bg-indigo-300': {{ request()->routeIs('admin.users.*') || request()->routeIs('admin.translations.*') || request()->routeIs('admin.metrics.*') || request()->routeIs('admin.seo.*') || request()->is('admin/logs*') ? 'true' : 'false' }}}">
                                <svg class="h-5 w-5 me-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                                <span>{{ __('navbar.administration') }}</span>
                                <svg class="ml-1 h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>
                            <div 
                                x-show="open" 
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="transform opacity-0 scale-95"
                                x-transition:enter-end="transform opacity-100 scale-100"
                                x-transition:leave="transition ease-in duration-75"
                                x-transition:leave-start="transform opacity-100 scale-100"
                                x-transition:leave-end="transform opacity-0 scale-95"
                                class="absolute z-50 mt-2 w-48 rounded-md shadow-lg origin-top-right right-0">
                                <div class="rounded-md ring-1 ring-black ring-opacity-5 py-1 bg-white dark:bg-gray-800 shadow-lg">
                                    <a href="{{ route('admin.users.index') }}" class="block px-4 py-2 text-sm leading-5 text-gray-800 dark:text-gray-200 hover:bg-indigo-50 dark:hover:bg-indigo-800 hover:text-indigo-700 dark:hover:text-indigo-100 focus:outline-none focus:bg-indigo-50 dark:focus:bg-indigo-900 transition duration-150 ease-in-out {{ request()->routeIs('admin.users.*') ? 'bg-indigo-50 dark:bg-indigo-600 text-indigo-700 dark:text-white font-medium border-l-4 border-indigo-300 dark:border-yellow-400' : '' }}">
                                        <svg class="h-4 w-4 inline-block mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                        </svg>
                                        {{ __('navbar.users') }}
                                    </a>
                                    <a href="{{ route('admin.translations.index') }}" class="block px-4 py-2 text-sm leading-5 text-gray-800 dark:text-gray-200 hover:bg-indigo-50 dark:hover:bg-indigo-800 hover:text-indigo-700 dark:hover:text-indigo-100 focus:outline-none focus:bg-indigo-50 dark:focus:bg-indigo-900 transition duration-150 ease-in-out {{ request()->routeIs('admin.translations.*') ? 'bg-indigo-50 dark:bg-indigo-600 text-indigo-700 dark:text-white font-medium border-l-4 border-indigo-300 dark:border-yellow-400' : '' }}">
                                        <svg class="h-4 w-4 inline-block mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129" />
                                        </svg>
                                        {{ __('navbar.translations') }}
                                    </a>
                                    <a href="{{ route('admin.seo.index') }}" class="block px-4 py-2 text-sm leading-5 text-gray-800 dark:text-gray-200 hover:bg-indigo-50 dark:hover:bg-indigo-800 hover:text-indigo-700 dark:hover:text-indigo-100 focus:outline-none focus:bg-indigo-50 dark:focus:bg-indigo-900 transition duration-150 ease-in-out {{ request()->routeIs('admin.seo.*') ? 'bg-indigo-50 dark:bg-indigo-600 text-indigo-700 dark:text-white font-medium border-l-4 border-indigo-300 dark:border-yellow-400' : '' }}">
                                        <svg class="h-4 w-4 inline-block mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                        </svg>
                                        {{ __('navbar.seo') }}
                                    </a>
                                    <a href="{{ route('admin.metrics.index') }}" class="block px-4 py-2 text-sm leading-5 text-gray-800 dark:text-gray-200 hover:bg-indigo-50 dark:hover:bg-indigo-800 hover:text-indigo-700 dark:hover:text-indigo-100 focus:outline-none focus:bg-indigo-50 dark:focus:bg-indigo-900 transition duration-150 ease-in-out {{ request()->routeIs('admin.metrics.*') ? 'bg-indigo-50 dark:bg-indigo-600 text-indigo-700 dark:text-white font-medium border-l-4 border-indigo-300 dark:border-yellow-400' : '' }}">
                                        <svg class="h-4 w-4 inline-block mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                        </svg>
                                        {{ __('navbar.metrics') }}
                                    </a>
                                    <a href="{{ url('/admin/logs') }}" class="block px-4 py-2 text-sm leading-5 text-gray-800 dark:text-gray-200 hover:bg-indigo-50 dark:hover:bg-indigo-800 hover:text-indigo-700 dark:hover:text-indigo-100 focus:outline-none focus:bg-indigo-50 dark:focus:bg-indigo-900 transition duration-150 ease-in-out {{ request()->is('admin/logs*') ? 'bg-indigo-50 dark:bg-indigo-600 text-indigo-700 dark:text-white font-medium border-l-4 border-indigo-300 dark:border-yellow-400' : '' }}">
                                        <svg class="h-4 w-4 inline-block mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                        {{ __('navbar.system_logs') }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Área de configuración: tema y usuario (solo desktop) --}}
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                {{-- Selector de tema con iconos dinámicos --}}
                <div class="ms-3 relative">
                    <x-dropdown align="right" width="w-auto">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 dark:text-gray-300 hover:text-gray-500 dark:hover:text-gray-100 hover:bg-gray-100 dark:hover:bg-gray-500 focus:outline-none focus:bg-gray-100 dark:focus:bg-gray-500 focus:text-gray-500 dark:focus:text-gray-100 transition duration-150 ease-in-out">
                                <!-- Iconos basados en el estado actual del tema -->
                                <svg x-show="darkMode === 'light'" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                                <svg x-show="darkMode === 'dark'" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" /></svg>
                                <svg x-show="darkMode === 'system'" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link class="!px-2 !py-1 flex justify-center" href="#" @click.prevent="darkMode = 'light'; updateTheme(); $dispatch('close')">
                                <!-- Icono Sol -->
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                            </x-dropdown-link>
                             <x-dropdown-link class="!px-2 !py-1 flex justify-center" href="#" @click.prevent="darkMode = 'dark'; updateTheme(); $dispatch('close')">
                                <!-- Icono Luna -->
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" /></svg>
                            </x-dropdown-link>
                             <x-dropdown-link class="!px-2 !py-1 flex justify-center" href="#" @click.prevent="darkMode = 'system'; updateTheme(); $dispatch('close')">
                                <!-- Icono Sistema -->
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                            </x-dropdown-link>
                        </x-slot>
                    </x-dropdown>
                </div>

                {{-- Menú de usuario con avatar y opciones --}}
                <div class="ms-3 relative">
                    <x-dropdown align="right" width="48" class="dark:bg-gray-800">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 dark:text-gray-200 bg-white dark:bg-gray-600 hover:text-gray-700 dark:hover:text-gray-50 hover:bg-gray-50 dark:hover:bg-gray-500 focus:outline-none transition ease-in-out duration-150">
                                <x-user-avatar :user="Auth::user()" size="sm" class="mr-2" />
                                <div>{{ Auth::user()?->name ?? 'Usuario' }}</div>

                                <div class="ms-1">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('admin.profile.edit')">
                                {{ __('navbar.profile') }}
                            </x-dropdown-link>

                            <!-- Autenticación -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault();
                                                    this.closest('form').submit();">
                                    {{ __('buttons.log_out') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                </div>
            </div>

            {{-- Botón hamburguesa para navegación móvil --}}
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 dark:text-gray-300 hover:text-gray-500 dark:hover:text-gray-100 hover:bg-gray-100 dark:hover:bg-gray-500 focus:outline-none focus:bg-gray-100 dark:focus:bg-gray-500 focus:text-gray-500 dark:focus:text-gray-100 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Menú de navegación responsive (solo móvil) --}}
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            {{-- Grupo: Dashboard (Responsive) --}}
            <div class="border-s-4 border-transparent px-3 py-1 dark:text-gray-100 font-medium text-xs text-gray-600 uppercase">Principal</div>
            <x-responsive-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
                <svg class="h-5 w-5 me-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z" />
                </svg>
                {{ __('navbar.dashboard') }}
            </x-responsive-nav-link>

            {{-- Grupo: Contenido (Responsive) - Visible para todos los usuarios --}}
            <div class="border-s-4 border-transparent mt-4 px-3 py-1 dark:text-gray-100 font-medium text-xs text-gray-600 uppercase">Contenido</div>
            <x-responsive-nav-link :href="route('admin.posts.index')" :active="request()->routeIs('admin.posts.*')">
                <svg class="h-5 w-5 me-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1M19 8l-7 5-7-5M5 19h14a2 2 0 002-2V9a2 2 0 00-2-2H9a2 2 0 00-2 2v8a2 2 0 002 2z" />
                </svg>
                {{ __('navbar.posts') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('admin.comments.index')" :active="request()->routeIs('admin.comments.*')">
                <svg class="h-5 w-5 me-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                </svg>
                {{ __('navbar.comments') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('admin.pages.index')" :active="request()->routeIs('admin.pages.*')">
                <svg class="h-5 w-5 me-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                {{ __('navbar.pages') }}
            </x-responsive-nav-link>

            @if(Auth::check() && Auth::user()->is_admin)

                {{-- Grupo: Taxonomía (Responsive) --}}
                <div class="border-s-4 border-transparent mt-4 px-3 py-1 dark:text-gray-100 font-medium text-xs text-gray-600 uppercase">Categorización</div>
                <x-responsive-nav-link :href="route('admin.categories.index')" :active="request()->routeIs('admin.categories.*')">
                    <svg class="h-5 w-5 me-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                    {{ __('navbar.categories') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.tags.index')" :active="request()->routeIs('admin.tags.*')">
                    <svg class="h-5 w-5 me-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z" />
                    </svg>
                    {{ __('navbar.tags') }}
                </x-responsive-nav-link>

                {{-- Grupo: API Management (Responsive) --}}
                <div class="border-s-4 border-transparent mt-4 px-3 py-1 dark:text-gray-100 font-medium text-xs text-gray-600 uppercase">API</div>
                <x-responsive-nav-link :href="route('admin.api.index')" :active="request()->routeIs('admin.api.index')">
                    <svg class="h-5 w-5 me-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 1 1-3 0m3 0a1.5 1.5 0 1 0-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-9.75 0h9.75" />
                    </svg>
                    {{ __('navbar.api_settings') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.api.tokens')" :active="request()->routeIs('admin.api.tokens')">
                    <svg class="h-5 w-5 me-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 0 1 3 3m3 0a6 6 0 0 1-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l5.964-5.964A6 6 0 1 1 21.75 8.25Z" />
                    </svg>
                    {{ __('navbar.api_tokens') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.api.logs')" :active="request()->routeIs('admin.api.logs')">
                    <svg class="h-5 w-5 me-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 0 1-2.25 2.25h-1.5m-6 0h1.5m-1.5-6h1.5m-1.5-6h1.5m-6 13.5V12A2.25 2.25 0 0 0 2.25 9.75V15M3 13.5h.75M3 15h.75M3 16.5h.75M9 13.5h-.75M9 15h-.75M9 16.5h-.75m-3-13.5H3.75c-.621 0-1.125.504-1.125 1.125V18a2.25 2.25 0 0 0 2.25 2.25h13.5A2.25 2.25 0 0 0 20.25 18V6.375c0-.621-.504-1.125-1.125-1.125h-1.5M17.25 9v-1.5M17.25 12v-1.5M17.25 15v-1.5M17.25 18v-1.5M12 9v-1.5m0 4.5v-1.5m0 4.5v-1.5m0 4.5v-1.5" />
                    </svg>
                    {{ __('navbar.api_logs') }}
                </x-responsive-nav-link>

                {{-- Grupo: Administración y Sistema (Responsive) --}}
                <div class="border-s-4 border-transparent mt-4 px-3 py-1 dark:text-gray-100 font-medium text-xs text-gray-600 uppercase">Administración</div>
                <x-responsive-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')">
                    <svg class="h-5 w-5 me-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    {{ __('navbar.users') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.translations.index')" :active="request()->routeIs('admin.translations.*')">
                    <svg class="h-5 w-5 me-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129" />
                    </svg>
                    {{ __('navbar.translations') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.seo.index')" :active="request()->routeIs('admin.seo.*')">
                    <svg class="h-5 w-5 me-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                    </svg>
                    {{ __('navbar.seo') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.metrics.index')" :active="request()->routeIs('admin.metrics.*')">
                    <svg class="h-5 w-5 me-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                    </svg>
                    {{ __('navbar.metrics') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link href="{{ url('/admin/logs') }}" :active="request()->is('admin/logs*')">
                    <svg class="h-5 w-5 me-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    {{ __('navbar.system_logs') }}
                </x-responsive-nav-link>
            @endif
        </div>

        {{-- Sección de usuario y configuración en móvil --}}
        <div class="pt-4 pb-1 border-t border-gray-200 dark:border-gray-500">
            <div class="px-4 flex items-center space-x-3">
                <div class="shrink-0">
                    <x-user-avatar :user="Auth::user()" size="lg" />
                </div>
                <div class="flex-1 min-w-0">
                    <div class="font-medium text-base text-gray-800 dark:text-gray-100 truncate">{{ Auth::user()?->name ?? 'Usuario' }}</div>
                    <div class="font-medium text-sm text-gray-500 dark:text-gray-400 truncate">{{ Auth::user()?->email ?? 'email@ejemplo.com' }}</div>
                </div>
            </div>

            <div class="mt-3 space-y-1">
                 <!-- Selector de Tema Responsive -->
                 {{-- <div class="px-4 py-2 text-sm text-gray-600 dark:text-gray-400">{{ __('Theme') }}</div> --}}
                <x-responsive-nav-link href="#" @click.prevent="darkMode = 'light'; updateTheme(); open = false" class="flex justify-center">
                    <!-- Icono Sol -->
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                </x-responsive-nav-link>
                <x-responsive-nav-link href="#" @click.prevent="darkMode = 'dark'; updateTheme(); open = false" class="flex justify-center">
                     <!-- Icono Luna -->
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" /></svg>
                </x-responsive-nav-link>
                <x-responsive-nav-link href="#" @click.prevent="darkMode = 'system'; updateTheme(); open = false" class="flex justify-center">
                     <!-- Icono Sistema -->
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                </x-responsive-nav-link>
                <!-- Fin Selector de Tema Responsive -->

                <x-responsive-nav-link :href="route('admin.profile.edit')">
                    {{ __('navbar.profile') }}
                </x-responsive-nav-link>

                <!-- Autenticación -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('buttons.log_out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
