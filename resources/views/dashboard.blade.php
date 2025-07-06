{{--
    Vista Dashboard - Panel de administración principal del CMS
    
    Esta vista presenta el dashboard principal del sistema de administración,
    mostrando estadísticas generales, posts recientes y métricas del sistema.
    Utiliza el layout de aplicación y componentes de Tailwind CSS para una
    interfaz moderna y responsiva.
    
    Características principales:
    - Estadísticas generales del sistema (usuarios, páginas, posts)
    - Tabla de posts recientes con acciones rápidas
    - Integración con Laravel Pulse para métricas del servidor
    - Soporte completo para modo oscuro
    - Diseño responsivo con Tailwind CSS
    - Internacionalización completa
    
    @package resources/views
    @author Luis Cajigas
    @version 1.0
--}}

<x-app-layout>
    {{-- Encabezado de la página con título localizado --}}
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
            {{ __('dashboard.dashboard_title') }}
        </h2>
    </x-slot>

    {{-- Contenedor principal con fondo adaptativo para modo oscuro --}}
    <div class="py-12 bg-gray-50 dark:bg-gray-900">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- Mensaje de bienvenida con fecha actual localizada --}}
            <div class="mb-8 text-center">
                <h2 class="text-3xl font-semibold text-gray-800 dark:text-white">{{ __('dashboard.welcome_message') }}</h2>
                <p class="mt-2 text-gray-600 dark:text-gray-400">{{ __('dashboard.today_date', ['date' => now()->locale(app()->getLocale())->isoFormat('dddd, D [de] MMMM [de] YYYY')]) }}</p>
            </div>
            
            {{-- Grid de estadísticas generales del sistema --}}
            {{-- Diseño responsivo: 1 columna en móvil, 2 en tablet, 4 en desktop --}}
            <div class="mb-8 grid gap-6 md:grid-cols-2 lg:grid-cols-4">
                
                {{-- Tarjeta: Total de Usuarios --}}
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg">
                    <div class="p-6">
                        <div class="uppercase text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">{{ __('dashboard.total_users') }}</div>
                        <div class="flex items-center justify-between">
                            <p class="text-3xl text-gray-800 dark:text-white">{{ $stats['total_users'] }}</p>
                            {{-- Icono SVG de usuarios --}}
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-indigo-500 dark:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                                <circle cx="9" cy="7" r="4" />
                                <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                            </svg>
                        </div>
                    </div>
                </div>

                {{-- Tarjeta: Total de Páginas --}}
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg">
                    <div class="p-6">
                        <div class="uppercase text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">{{ __('dashboard.total_pages') }}</div>
                        <div class="flex items-center justify-between">
                            <p class="text-3xl text-gray-800 dark:text-white">{{ $stats['total_pages'] }}</p>
                            {{-- Icono SVG de documento --}}
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-indigo-500 dark:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                <polyline points="14 2 14 8 20 8" />
                                <line x1="16" y1="13" x2="8" y2="13" />
                                <line x1="16" y1="17" x2="8" y2="17" />
                                <polyline points="10 9 9 9 8 9" />
                            </svg>
                        </div>
                    </div>
                </div>

                {{-- Tarjeta: Total de Posts --}}
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg">
                    <div class="p-6">
                        <div class="uppercase text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">{{ __('dashboard.total_posts') }}</div>
                        <div class="flex items-center justify-between">
                            <p class="text-3xl text-gray-800 dark:text-white">{{ $stats['total_posts'] }}</p>
                            {{-- Icono SVG de post/artículo --}}
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-indigo-500 dark:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                                <path d="M4.5 9.5V5a2 2 0 0 1 2-2h11a2 2 0 0 1 2 2v4.5" />
                            </svg>
                        </div>
                    </div>
                </div>

                {{-- Tarjeta: Posts del Usuario Actual --}}
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg">
                    <div class="p-6">
                        <div class="uppercase text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">{{ __('dashboard.your_posts') }}</div>
                        <div class="flex items-center justify-between">
                            <p class="text-3xl text-gray-800 dark:text-white">{{ $stats['your_posts'] }}</p>
                            {{-- Icono SVG de edición --}}
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-indigo-500 dark:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Sección de Posts Recientes --}}
            <div class="flex items-center mb-4">
                {{-- Icono de sección --}}
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-500 dark:text-white mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                </svg>
                <h3 class="text-xl font-medium text-gray-800 dark:text-white">{{ __('dashboard.recent_posts') }}</h3>
            </div>
            
            {{-- Tabla de posts recientes con diseño responsivo --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden rounded-lg shadow-sm mb-8">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    {{-- Encabezados de la tabla --}}
                    <thead>
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">{{ __('dashboard.title') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">{{ __('dashboard.status') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">{{ __('dashboard.published_at') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">{{ __('dashboard.actions') }}</th>
                        </tr>
                    </thead>
                    {{-- Cuerpo de la tabla con iteración sobre posts recientes --}}
                    <tbody>
                        @foreach($recent_posts as $post)
                            <tr class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
                                {{-- Columna: Título del post --}}
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800 dark:text-white">
                                    {{ $post->title }}
                                </td>
                                {{-- Columna: Estado de publicación con badges coloridos --}}
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($post->is_published)
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                            {{ __('dashboard.published') }}
                                        </span>
                                    @else
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200">
                                            {{ __('dashboard.draft') }}
                                        </span>
                                    @endif
                                </td>
                                {{-- Columna: Fecha de publicación formateada --}}
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                    {{ $post->published_at ? $post->published_at->format('d/m/Y H:i') : '-' }}
                                </td>
                                {{-- Columna: Acciones rápidas (Ver y Editar) --}}
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <div class="flex space-x-2">
                                        {{-- Botón Ver (abre en nueva pestaña) --}}
                                        <a href="{{ route('blog.show', $post->slug) }}" target="_blank" class="px-3 py-1 bg-blue-500 hover:bg-blue-600 text-white rounded-md text-xs font-medium uppercase transition-colors duration-150 dark:bg-blue-600 dark:hover:bg-blue-700">
                                            {{ __('dashboard.view') }}
                                        </a>
                                        {{-- Botón Editar --}}
                                        <a href="{{ route('admin.posts.edit', $post) }}" class="px-3 py-1 bg-white hover:bg-gray-100 text-gray-700 border border-gray-300 rounded-md text-xs font-medium uppercase transition-colors duration-150 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600 dark:hover:bg-gray-600">
                                            {{ __('dashboard.edit') }}
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Sección de Métricas del Sistema (solo para usuarios autorizados) --}}
            @can('viewPulse')
                <div class="flex items-center mb-4">
                    {{-- Icono de métricas --}}
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-500 dark:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path d="M22 12h-4l-3 9L9 3l-3 9H2" />
                    </svg>
                    <h3 class="text-xl font-medium text-gray-800 dark:text-white">{{ __('dashboard.system_metrics') }}</h3>
                </div>
                
                {{-- Tarjeta de métricas con enlace a Laravel Pulse --}}
                <div class="bg-white dark:bg-gray-800 overflow-hidden rounded-lg shadow-sm mb-8">
                    <div class="p-6">
                        <p class="text-gray-600 dark:text-gray-400">{{ __('dashboard.metrics_description') }}</p>
                        
                        {{-- Botón centrado para acceder a las métricas del servidor --}}
                        <div class="text-center mt-6">
                            <a href="{{ route('pulse') }}" 
                               target="_blank"
                               class="inline-flex items-center px-4 py-2 bg-blue-500 hover:bg-blue-600 dark:bg-blue-600 dark:hover:bg-blue-700 border border-transparent rounded-md text-white text-sm font-medium shadow-sm transition-colors duration-150 ease-in-out">
                                {{-- Icono de estadísticas --}}
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                </svg>
                                {{ __('dashboard.view_server_stats') }}
                            </a>
                        </div>
                    </div>
                </div>
            @endcan

            {{-- Sección de Administración de Base de Datos (solo para administradores) --}}
            @if(Auth::user()->is_admin)
                <div class="flex items-center mb-4">
                    {{-- Icono de base de datos --}}
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-red-500 dark:text-red-400 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s8-1.79 8-4" />
                    </svg>
                    <h3 class="text-xl font-medium text-gray-800 dark:text-white">{{ __('admin.database.title') }}</h3>
                    
                    {{-- Badge de entorno --}}
                    <span class="ml-3 px-2 py-1 text-xs font-medium rounded-full 
                        @if(config('app.env') === 'production') 
                            bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200
                        @else 
                            bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200
                        @endif">
                        {{ strtoupper(config('app.env')) }}
                    </span>
                </div>
                
                {{-- Tarjeta de gestión de base de datos --}}
                <div class="bg-white dark:bg-gray-800 overflow-hidden rounded-lg shadow-sm mb-8 border-l-4 border-red-500 dark:border-red-400">
                    <div class="p-6">
                        <p class="text-gray-600 dark:text-gray-400 mb-4">{{ __('admin.database.description') }}</p>
                        
                                                 {{-- Aviso de entorno --}}
                         <div class="mb-6 p-4 rounded-lg 
                             @if(config('app.env') === 'production') 
                                 bg-orange-50 border border-orange-200 dark:bg-orange-900/20 dark:border-orange-800
                             @else 
                                 bg-yellow-50 border border-yellow-200 dark:bg-yellow-900/20 dark:border-yellow-800
                             @endif">
                             <p class="text-sm font-medium 
                                 @if(config('app.env') === 'production') 
                                     text-orange-800 dark:text-orange-200
                                 @else 
                                     text-yellow-800 dark:text-yellow-200
                                 @endif">
                                 {{ __('admin.database.environment_notice', ['env' => strtoupper(config('app.env'))]) }}
                             </p>
                             @if(config('app.env') === 'production')
                                 <p class="text-sm text-orange-600 dark:text-orange-300 mt-1">
                                     ⚠️ Funcionalidad habilitada para fines educativos. En un entorno real de producción esto estaría bloqueado.
                                 </p>
                             @else
                                 <p class="text-sm text-yellow-600 dark:text-yellow-300 mt-1">
                                     {{ __('admin.database.dev_only_notice') }}
                                 </p>
                             @endif
                         </div>
                        
                        {{-- Botones de acción --}}
                        <div class="grid gap-4 md:grid-cols-2">
                            {{-- Botón Migración Completa --}}
                            <div class="border rounded-lg p-4 dark:border-gray-700">
                                <h4 class="font-semibold text-gray-800 dark:text-white mb-2">
                                    {{ __('admin.database.migrate_fresh_title') }}
                                </h4>
                                <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">
                                    {{ __('admin.database.migrate_fresh_description') }}
                                </p>
                                
                                                                 {{-- Botón activo para todos los entornos (proyecto educativo) --}}
                                 <button id="migrate-fresh-btn" 
                                         class="w-full px-4 py-2 
                                         @if(config('app.env') === 'production')
                                             bg-orange-600 hover:bg-orange-700 dark:bg-orange-700 dark:hover:bg-orange-800
                                         @else
                                             bg-red-600 hover:bg-red-700 dark:bg-red-700 dark:hover:bg-red-800
                                         @endif
                                         text-white rounded-md text-sm font-medium transition-colors duration-150">
                                     <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 inline mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                         <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                     </svg>
                                     {{ __('admin.database.migrate_fresh_button') }}
                                     @if(config('app.env') === 'production')
                                         <span class="text-xs">(Educativo)</span>
                                     @endif
                                 </button>
                            </div>
                            
                            {{-- Botón Estado de Migraciones --}}
                            <div class="border rounded-lg p-4 dark:border-gray-700">
                                <h4 class="font-semibold text-gray-800 dark:text-white mb-2">
                                    {{ __('admin.database.migration_status_title') }}
                                </h4>
                                <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">
                                    {{ __('admin.database.migration_status_description') }}
                                </p>
                                
                                <button id="migration-status-btn" 
                                        class="w-full px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-md text-sm font-medium transition-colors duration-150 dark:bg-blue-700 dark:hover:bg-blue-800">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 inline mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                                    </svg>
                                    {{ __('admin.database.check_status_button') }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- Modal de Confirmación para Migración --}}
    <div id="migrate-modal" class="hidden fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            {{-- Overlay de fondo --}}
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
            
            {{-- Contenedor del modal --}}
            <div class="inline-block align-bottom bg-white dark:bg-gray-800 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                {{-- Contenido del modal --}}
                <div class="bg-white dark:bg-gray-800 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        {{-- Icono de advertencia --}}
                        <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 dark:bg-red-900 sm:mx-0 sm:h-10 sm:w-10">
                            <svg class="h-6 w-6 text-red-600 dark:text-red-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z" />
                            </svg>
                        </div>
                        
                        {{-- Contenido del modal --}}
                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                            <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-white" id="modal-title">
                                {{ __('admin.database.warning_title') }}
                            </h3>
                            
                                                         <div class="mt-2">
                                 <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">
                                     {{ __('admin.database.warning_message') }}
                                 </p>
                                 
                                 @if(config('app.env') === 'production')
                                     {{-- Advertencia especial para producción --}}
                                     <div class="mb-4 p-3 bg-orange-100 dark:bg-orange-900/30 border border-orange-300 dark:border-orange-700 rounded-md">
                                         <p class="text-sm font-medium text-orange-800 dark:text-orange-200">
                                             🎓 <strong>Proyecto Educativo:</strong> Esta funcionalidad está habilitada únicamente para fines educativos. 
                                             En un entorno real de producción, esta operación estaría completamente bloqueada.
                                         </p>
                                     </div>
                                 @endif
                                 
                                 {{-- Lista de advertencias --}}
                                 <ul class="text-sm text-red-600 dark:text-red-400 space-y-1 mb-4">
                                     @foreach(__('admin.database.warning_details') as $detail)
                                         <li class="flex items-start">
                                             <span class="mr-2">•</span>
                                             <span>{{ $detail }}</span>
                                         </li>
                                     @endforeach
                                 </ul>
                                
                                {{-- Campo de confirmación --}}
                                <div class="mb-4">
                                    <label for="confirm-input" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        {{ __('admin.database.type_confirm') }}
                                    </label>
                                    <input type="text" 
                                           id="confirm-input" 
                                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-red-500 focus:border-red-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-red-500 dark:focus:border-red-500" 
                                           placeholder="{{ __('admin.database.confirm_placeholder') }}">
                                    <div id="confirm-error" class="hidden mt-1 text-sm text-red-600 dark:text-red-400"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                {{-- Botones del modal --}}
                <div class="bg-gray-50 dark:bg-gray-700 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button type="button" 
                            id="confirm-migrate-btn" 
                            class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm disabled:opacity-50 disabled:cursor-not-allowed dark:bg-red-700 dark:hover:bg-red-800" 
                            disabled>
                        <span id="migrate-btn-text">{{ __('admin.database.confirm_migrate') }}</span>
                        <svg id="migrate-loading" class="hidden animate-spin ml-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    </button>
                    
                    <button type="button" 
                            id="cancel-migrate-btn" 
                            class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm dark:bg-gray-600 dark:text-gray-300 dark:border-gray-600 dark:hover:bg-gray-700">
                        {{ __('admin.database.cancel') }}
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal de Resultado --}}
    <div id="result-modal" class="hidden fixed inset-0 z-50 overflow-y-auto" aria-labelledby="result-modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            {{-- Overlay de fondo --}}
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
            
            {{-- Contenedor del modal --}}
            <div class="inline-block align-bottom bg-white dark:bg-gray-800 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full">
                {{-- Contenido del modal --}}
                <div class="bg-white dark:bg-gray-800 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        {{-- Icono dinámico --}}
                        <div id="result-icon" class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full sm:mx-0 sm:h-10 sm:w-10">
                            <!-- Se llenará dinámicamente con JavaScript -->
                        </div>
                        
                        {{-- Contenido del modal --}}
                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                            <h3 id="result-title" class="text-lg leading-6 font-medium text-gray-900 dark:text-white">
                                <!-- Se llenará dinámicamente -->
                            </h3>
                            
                            <div class="mt-2">
                                <p id="result-message" class="text-sm text-gray-500 dark:text-gray-400">
                                    <!-- Se llenará dinámicamente -->
                                </p>
                                
                                {{-- Detalles técnicos (colapsable) --}}
                                <div id="technical-details" class="hidden mt-4">
                                    <button type="button" id="toggle-details" class="text-sm text-blue-600 hover:text-blue-500 dark:text-blue-400 dark:hover:text-blue-300">
                                        {{ __('admin.database.technical_details') }} ▼
                                    </button>
                                    <div id="details-content" class="hidden mt-2 p-3 bg-gray-100 dark:bg-gray-700 rounded-md">
                                        <pre id="command-output" class="text-xs text-gray-800 dark:text-gray-200 whitespace-pre-wrap overflow-auto max-h-60"></pre>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                {{-- Botón de cerrar --}}
                <div class="bg-gray-50 dark:bg-gray-700 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button type="button" 
                            id="close-result-btn" 
                            class="w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:w-auto sm:text-sm dark:bg-gray-600 dark:text-gray-300 dark:border-gray-600 dark:hover:bg-gray-700">
                        {{ __('admin.database.close') }}
                    </button>
                </div>
            </div>
        </div>
    </div>

        {{-- Se incluirá el JavaScript para la gestión de base de datos desde un archivo separado --}}
    <script src="{{ asset('js/database-management.js') }}" defer></script>
</x-app-layout>
