{{--
============================================================================
Vista Principal de Administración de Páginas - ZapCMS
============================================================================

Esta vista proporciona la interfaz principal para la gestión de páginas del
CMS. Permite a los administradores visualizar, buscar, editar y eliminar
páginas, así como establecer la página de inicio del sitio web con una
tabla responsive y funcionalidades de búsqueda integradas.

Funcionalidades principales:
- Listado completo de páginas con paginación
- Búsqueda en tiempo real por título y contenido
- Creación de nuevas páginas desde botón principal
- Edición directa desde tabla de resultados
- Eliminación con confirmación de seguridad
- Establecimiento de página de inicio
- Enlaces directos para previsualización

Características técnicas:
- Layout de aplicación (x-app-layout)
- Tabla responsive con diseño adaptativo
- Componente de búsqueda reutilizable
- Paginación Laravel integrada
- Confirmación JavaScript para eliminación
- Badges especiales para página de inicio
- Soporte completo para modo oscuro

Información mostrada:
- Título de la página (limitado a 30 caracteres)
- Slug con enlace de previsualización
- Autor de la página
- Fecha de última actualización (formato humano)
- Acciones disponibles por página

Estados visuales:
- Badge especial para página de inicio
- Enlaces de previsualización en azul
- Botones de acción con colores semánticos
- Hover effects en filas de tabla
- Indicadores de estado responsive

Acciones disponibles:
- Editar: Acceso directo al formulario de edición
- Establecer como inicio: Solo para administradores
- Eliminar: Con confirmación obligatoria
- Previsualizar: Enlace directo a la página pública

Casos de uso:
- Gestión completa de páginas estáticas
- Administración de contenido del sitio
- Configuración de página de inicio
- Búsqueda y filtrado de páginas
- Mantenimiento de estructura del sitio

Búsqueda integrada:
- Componente x-search-input reutilizable
- Búsqueda por título y contenido
- Persistencia de query en URL
- Resultados en tiempo real
- Placeholder descriptivo

Responsive design:
- Tabla adaptativa para móviles
- Botones optimizados para touch
- Espaciado adecuado en dispositivos pequeños
- Texto legible en todas las resoluciones
- Scroll horizontal cuando sea necesario

Integración con el sistema:
- Rutas: admin.pages.*
- Modelo: Page con relaciones User
- Middleware: auth, admin
- Paginación automática
- Validación de permisos

Seguridad implementada:
- Confirmación antes de eliminar
- Validación de permisos de administrador
- Protección CSRF en formularios
- Acceso controlado a funciones críticas
- Sanitización de datos mostrados

Estados de página:
- Página normal: Visualización estándar
- Página de inicio: Badge distintivo y URL raíz
- Sin páginas: Mensaje informativo centrado

Optimizaciones:
- Paginación para rendimiento
- Límite de caracteres en título
- Carga lazy de relaciones
- Consultas optimizadas

@package resources/views/admin/pages
@author Luis Cajigas
@version 1.0
@route /admin/pages
@middleware auth, admin
@framework Laravel, Tailwind CSS
============================================================================
--}}

<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
                {{ __('admin.pages.index.title') }}
            </h2>
            <a href="{{ route('admin.pages.create') }}">
                <x-primary-button>
                    {{ __('admin.pages.index.new_page') }}
                </x-primary-button>
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            <div class="bg-white dark:bg-gray-700 dark:border dark:border-gray-500 shadow-sm sm:rounded-lg overflow-hidden">
                <div class="p-6">
                    <x-search-input 
                        :placeholder="__('admin.pages.index.search_placeholder')" 
                        :query="$query ?? ''"
                        class="mb-4"
                    />
                    
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-500">
                        <thead class="bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    {{ __('admin.pages.index.columns.title') }}
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    {{ __('admin.pages.index.columns.slug') }}
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    {{ __('admin.pages.index.columns.author') }}
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    {{ __('admin.pages.index.columns.updated') }}
                                </th>
                                <th scope="col" class="relative px-6 py-3">
                                    <span class="sr-only">{{ __('admin.pages.index.columns.actions') }}</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-700 divide-y divide-gray-200 dark:divide-gray-500">
                            @forelse ($pages as $page)
                                <tr class="page-row">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-gray-100 page-title">
                                        @if($page->is_homepage)
                                            <span class="badge-success">{{ Str::length($page->title) > 30 ? Str::limit($page->title, 25) : $page->title }}</span>
                                        @else
                                            {{ Str::length($page->title) > 30 ? Str::limit($page->title, 25) : $page->title }}
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-200 page-slug">
                                        @if($page->is_homepage)
                                            <a href="{{ url('/') }}" target="_blank" class="hover:underline text-blue-600 dark:text-blue-400">/</a>
                                        @else
                                            <a href="{{ url($page->slug) }}" target="_blank" class="hover:underline text-blue-600 dark:text-blue-400">/{{ $page->slug }}</a>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-200">
                                        {{ $page->user ? $page->user->name : 'N/A' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-200">
                                        {{ $page->updated_at->diffForHumans() }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                        <a href="{{ route('admin.pages.edit', $page) }}">
                                            <x-secondary-button type="button" class="!py-1 !px-2 !text-xs">
                                                {{ __('buttons.edit') }}
                                            </x-secondary-button>
                                        </a>
                                        
                                        @if(auth()->user()->is_admin && !$page->is_homepage)
                                            <form action="{{ route('admin.pages.setHomepage', $page) }}" method="POST" class="inline-block">
                                                @csrf
                                                @method('PATCH')
                                                <x-secondary-button type="submit" class="!py-1 !px-2 !text-xs bg-yellow-100 border-yellow-300 text-yellow-800 hover:bg-yellow-200 dark:bg-yellow-800 dark:border-yellow-700 dark:text-yellow-100 dark:hover:bg-yellow-700">
                                                    {{ __('admin.pages.index.actions.set_homepage') }}
                                                </x-secondary-button>
                                            </form>
                                        @endif
                                        
                                        <form action="{{ route('admin.pages.destroy', $page) }}" method="POST" class="inline-block" onsubmit="return confirm(this.dataset.confirmMessage)" data-confirm-message="{{ __('admin.pages.index.confirm_delete') }}">
                                            @csrf
                                            @method('DELETE')
                                            <x-danger-button type="submit" class="!py-1 !px-2 !text-xs">
                                                {{ __('buttons.delete') }}
                                            </x-danger-button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400 text-center">
                                        {{ __('admin.pages.index.no_pages') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($pages->hasPages())
                    <div class="p-6 bg-white dark:bg-gray-700 border-t border-gray-200 dark:border-gray-500">
                         {{ $pages->links() }}
                    </div>
                 @endif
            </div>
        </div>
    </div>

</x-app-layout>
