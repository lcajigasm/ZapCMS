{{--
    Vista Admin Posts Index - Listado de posts del panel de administración
    
    Esta vista presenta una tabla completa de todos los posts del blog con funcionalidades
    de gestión administrativa. Incluye búsqueda, filtrado, acciones CRUD y control de
    autorización granular para diferentes tipos de usuarios.
    
    Características principales:
    - Tabla responsiva con información completa de posts (título, autor, categoría, estado, fecha)
    - Búsqueda en tiempo real con componente reutilizable
    - Estados visuales diferenciados (publicado/borrador) con badges coloridos
    - Acciones contextuales basadas en permisos del usuario
    - Paginación integrada con Laravel
    - Soporte completo para modo oscuro
    - Confirmación de eliminación con JavaScript
    - Internacionalización completa
    - Truncado inteligente de títulos largos
    - Enlaces directos para previsualización de posts
    
    Permisos y autorización:
    - Todos los usuarios pueden ver posts
    - Solo administradores y autores pueden editar/eliminar sus propios posts
    - Confirmación obligatoria para eliminación
    
    @package resources/views/admin/posts
    @author Luis Cajigas
    @version 1.0
--}}

<x-app-layout>
    {{-- Encabezado de la página con título y botón de acción principal --}}
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
                {{ __('admin.posts.index.title') }}
            </h2>
            {{-- Botón para crear nuevo post --}}
            <a href="{{ route('admin.posts.create') }}">
                <x-primary-button>
                    {{ __('admin.posts.index.new_post') }}
                </x-primary-button>
            </a>
        </div>
    </x-slot>

    {{-- Contenedor principal con espaciado y centrado --}}
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- Alertas de estado para feedback del usuario --}}
            @if (session('success'))
                <x-success-alert :message="session('success')" />
            @endif

            @if (session('error'))
                <x-error-alert :message="session('error')" />
            @endif

            {{-- Tarjeta principal con tabla de posts --}}
            <div class="bg-white dark:bg-gray-700 dark:border dark:border-gray-500 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 border-b border-gray-200 dark:border-gray-500">
                    {{-- Componente de búsqueda reutilizable --}}
                    <x-search-input 
                        :placeholder="__('admin.posts.index.search')" 
                        :query="$query ?? ''"
                        class="mb-4"
                    />
                    
                    {{-- Contenedor con scroll horizontal para tabla responsiva --}}
                    <div class="overflow-x-auto">
                        {{-- Tabla principal de posts con diseño responsivo --}}
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-500">
                            {{-- Encabezados de columnas con estilos consistentes --}}
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">{{ __('admin.posts.index.columns.title') }}</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">{{ __('admin.posts.index.columns.author') }}</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">{{ __('admin.posts.index.columns.category') }}</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">{{ __('admin.posts.index.columns.status') }}</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">{{ __('admin.posts.index.columns.date') }}</th>
                                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">{{ __('admin.posts.index.columns.actions') }}</th>
                                </tr>
                            </thead>
                            {{-- Cuerpo de la tabla con iteración sobre posts --}}
                            <tbody class="bg-white dark:bg-gray-700 divide-y divide-gray-200 dark:divide-gray-500">
                                @foreach ($posts as $post)
                                    <tr>
                                        {{-- Columna: Título del post con truncado inteligente --}}
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900 dark:text-gray-100 truncate max-w-xs">
                                                {{ Str::length($post->title) > 30 ? Str::limit($post->title, 25) : $post->title }}
                                            </div>
                                        </td>
                                        {{-- Columna: Autor del post --}}
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-500 dark:text-gray-200">{{ $post->user->name }}</div>
                                        </td>
                                        {{-- Columna: Categoría del post --}}
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-500 dark:text-gray-200">{{ $post->category->name }}</div>
                                        </td>
                                        {{-- Columna: Estado de publicación con badges coloridos --}}
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if($post->is_published)
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                    {{ __('admin.posts.index.published') }}
                                                </span>
                                            @else
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                                    {{ __('admin.posts.index.draft') }}
                                                </span>
                                            @endif
                                        </td>
                                        {{-- Columna: Fecha de publicación formateada --}}
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-200">
                                            @if($post->published_at)
                                                {{ $post->published_at->format(__('admin.posts.index.date_format')) }}
                                            @else
                                                <span class="italic text-gray-400 dark:text-gray-500">{{ __('admin.posts.index.not_published') }}</span>
                                            @endif
                                        </td>
                                        {{-- Columna: Acciones disponibles con control de autorización --}}
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <div class="flex justify-end space-x-2">
                                                {{-- Botón Ver: siempre disponible, abre en nueva pestaña --}}
                                                <a href="{{ route('blog.show', $post) }}" target="_blank">
                                                    <x-view-button class="!py-1 !px-2 !text-xs">
                                                        {{ __('admin.posts.index.view') }}
                                                    </x-view-button>
                                                </a>
                                                
                                                {{-- Botones Editar/Eliminar: solo para admins y autores del post --}}
                                                @if(Auth::user()->is_admin || Auth::user()->id === $post->user_id)
                                                    {{-- Botón Editar --}}
                                                    <a href="{{ route('admin.posts.edit', $post) }}">
                                                        <x-secondary-button type="button" class="!py-1 !px-2 !text-xs">
                                                            {{ __('admin.posts.index.edit') }}
                                                        </x-secondary-button>
                                                    </a>
                                                
                                                    {{-- Formulario de eliminación con confirmación JavaScript --}}
                                                    <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" class="inline" onsubmit="return confirm('{{ __('admin.posts.index.confirm_delete') }}');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <x-danger-button type="submit" class="!py-1 !px-2 !text-xs">
                                                            {{ __('admin.posts.index.delete') }}
                                                        </x-danger-button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    {{-- Paginación de Laravel con estilos personalizados --}}
                    <div class="mt-4">
                        {{ $posts->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
