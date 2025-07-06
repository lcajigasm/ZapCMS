{{--
============================================================================
Vista de Detalle de Post del Blog - ZapCMS
============================================================================

Esta vista muestra el contenido completo de un post individual del blog con
todas sus características: metadatos, contenido, etiquetas, comentarios y
formulario para nuevos comentarios. Proporciona una experiencia de lectura
optimizada con navegación contextual y funcionalidades interactivas.

Funcionalidades principales:
- Visualización completa del contenido del post
- Breadcrumb de navegación contextual
- Metadatos del post (autor, fecha, categoría)
- Imagen destacada responsive
- Sistema de comentarios completo
- Formulario para nuevos comentarios
- Etiquetas clickeables
- SEO optimizado con meta tags dinámicos

Características técnicas:
- Layout de blog sin sidebar (columna única)
- Meta tags SEO dinámicos (título y descripción)
- Responsive design completo
- Soporte para modo oscuro
- Prose styling para contenido
- Validación de formularios
- Gestión de estados de sesión

Estructura del contenido:
- Breadcrumb de navegación
- Imagen destacada opcional
- Título y metadatos del post
- Contenido principal con prose styling
- Sección de etiquetas
- Lista de comentarios existentes
- Formulario para nuevos comentarios

Componentes del post:
- Título principal con tipografía destacada
- Metadatos (autor con icono, fecha, categoría)
- Imagen destacada con aspect ratio optimizado
- Contenido con prose styling avanzado
- Etiquetas como badges clickeables
- Breadcrumb con iconos SVG

Sistema de comentarios:
- Lista de comentarios con avatars Gravatar
- Información del autor y fecha relativa
- Botón de eliminación para administradores
- Formulario de nuevo comentario con validación
- Mensajes de éxito y error
- Campos requeridos (nombre, email, contenido)

SEO y metadatos:
- Título dinámico con nombre del post
- Meta descripción personalizada
- Breadcrumb para navegación
- URLs canónicas
- Structured data implícito

Estados condicionales:
- Imagen destacada opcional
- Comentarios solo si están habilitados
- Formulario solo si comentarios están activos
- Botones de admin solo para administradores
- Mensajes de estado de sesión

Casos de uso:
- Lectura completa de posts del blog
- Interacción con comentarios
- Navegación por categorías y etiquetas
- Compartir contenido específico
- Administración de comentarios

Integración con el sistema:
- Modelo Post con relaciones
- Sistema de comentarios
- Autenticación para funciones admin
- Validación de formularios Laravel
- Gravatar para avatars de comentarios

@package resources/views/blog
@author Luis Cajigas
@version 1.0
@route /blog/{post}
@layout x-blog-layout
============================================================================
--}}

<x-blog-layout>
    {{-- Meta tags SEO dinámicos --}}
    <x-slot name="title">{{ $post->title }} | Blog - {{ config('app.name') }}</x-slot>
    <x-slot name="description">{{ $metaDescription }}</x-slot>
    
    {{-- Sidebar vacío para layout de columna única --}}
    <x-slot name="sidebar"></x-slot>
    
    {{-- Header con título del post --}}
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h1 class="font-bold text-2xl md:text-3xl text-gray-800 dark:text-gray-100 truncate max-w-3xl">
                {{ $post->title }}
            </h1>
        </div>
    </x-slot>

    <div class="py-8 md:py-12">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Breadcrumb de navegación contextual --}}
            <nav class="flex mb-6 md:mb-8" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3 text-sm md:text-base">
                    <li class="inline-flex items-center">
                        <a href="{{ route('homepage') }}" class="text-gray-700 hover:text-blue-600 dark:text-gray-300 dark:hover:text-blue-400 inline-flex items-center transition-colors">
                            <svg class="w-4 h-4 md:w-5 md:h-5 mr-1.5 md:mr-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path>
                            </svg>
                            Home
                        </a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            <a href="{{ route('blog.index') }}" class="text-gray-700 hover:text-blue-600 dark:text-gray-300 dark:hover:text-blue-400 ml-1 md:ml-2 transition-colors">Blog</a>
                        </div>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            <a href="{{ route('blog.category', $post->category) }}" class="text-gray-700 hover:text-blue-600 dark:text-gray-300 dark:hover:text-blue-400 ml-1 md:ml-2 transition-colors">{{ $post->category->name }}</a>
                        </div>
                    </li>
                    <li aria-current="page">
                        <div class="flex items-center">
                            <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-gray-500 ml-1 md:ml-2 truncate max-w-xs">{{ $post->title }}</span>
                        </div>
                    </li>
                </ol>
            </nav>

            {{-- Contenedor principal del post --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-xl border border-gray-200 dark:border-gray-700">
                <div class="p-5 sm:p-6 md:p-8 bg-white dark:bg-gray-800">
                    <article>
                        {{-- Imagen destacada opcional --}}
                        @if($post->featured_image)
                        <div class="-mx-5 sm:-mx-6 md:-mx-8 -mt-5 sm:-mt-6 md:-mt-8 mb-6 rounded-t-xl overflow-hidden">
                            <img src="{{ $post->featured_image }}" alt="{{ $post->title }}" class="w-full h-48 sm:h-64 md:h-80 object-cover">
                        </div>
                        @endif
                        {{-- Título principal del post --}}
                        <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold mb-4 text-gray-900 dark:text-gray-100 leading-tight">{{ $post->title }}</h2>
                        
                        {{-- Metadatos del post (autor, fecha, categoría) --}}
                        <div class="flex flex-wrap items-center text-xs md:text-sm text-gray-500 dark:text-gray-400 mb-8 gap-y-2 gap-x-4">
                            <div class="flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"></path>
                                </svg>
                                <span>{{ $post->user->name }}</span>
                            </div>
                            <div class="flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"></path>
                                </svg>
                                <span>{{ $post->published_at ? $post->published_at->format('d/m/Y') : ($post->created_at ? $post->created_at->format('d/m/Y') : 'Sin fecha') }}</span>
                            </div>
                            <div class="flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z"></path>
                                </svg>
                                <a href="{{ route('blog.category', $post->category) }}" class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300">{{ $post->category->name }}</a>
                            </div>
                        </div>
                        
                        {{-- Contenido principal del post con prose styling --}}
                        <div class="prose prose-lg dark:prose-invert max-w-none mb-10 prose-img:rounded-lg prose-headings:font-bold prose-a:text-blue-600 dark:prose-a:text-blue-400">
                            {!! $post->content !!}
                        </div>
                        
                        {{-- Sección de etiquetas --}}
                        @if($post->tags->count() > 0)
                        <div class="mt-10 pt-6 border-t border-gray-200 dark:border-gray-700">
                            <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z"></path>
                                </svg>
                                Etiquetas
                            </h3>
                            <div class="flex flex-wrap gap-2.5 mt-4">
                                @foreach($post->tags as $tag)
                                <a href="{{ route('blog.tag', $tag) }}" 
                                   class="text-sm bg-blue-100 dark:bg-blue-900/50 text-blue-800 dark:text-blue-200 rounded-full px-3 py-1.5 hover:bg-blue-200 dark:hover:bg-blue-800 transition-colors shadow-sm">
                                    #{{ $tag->name }}
                                </a>
                                @endforeach
                            </div>
                        </div>
                        @endif
                        
                        {{-- Sección de comentarios existentes --}}
                        @if($post->comments->count() > 0)
                        <div class="mt-10 pt-6 border-t border-gray-200 dark:border-gray-700" id="comments">
                            <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-6 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 21h9a3.5 3.5 0 003.5-3.5V7a3.5 3.5 0 00-3.5-3.5h-9A3.5 3.5 0 004 7v10.5A3.5 3.5 0 007.5 21z" />
                                </svg>
                                {{ __('comments.comments_section') }} ({{ $post->comments->count() }})
                            </h3>

                            {{-- Lista de comentarios --}}
                            <div class="space-y-8">
                                @foreach($post->comments as $comment)
                                <div class="flex space-x-6 bg-white dark:bg-gray-800 p-5 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm">
                                    {{-- Avatar del comentario --}}
                                    <div class="flex-shrink-0">
                                        <img src="{{ $comment->gravatar_url }}" alt="avatar" class="w-12 h-12 rounded-full object-cover border-2 border-white dark:border-gray-700 shadow-sm">
                                    </div>
                                    <div class="flex-1">
                                        {{-- Header del comentario --}}
                                        <div class="flex items-center justify-between">
                                            <span class="font-semibold text-gray-900 dark:text-white">{{ $comment->name }}</span>
                                            <span class="text-xs text-gray-500 dark:text-gray-400">{{ $comment->created_at->diffForHumans() }}</span>
                                        </div>
                                        {{-- Contenido del comentario --}}
                                        <p class="mt-2 mb-3 text-gray-700 dark:text-gray-300">{{ $comment->content }}</p>
                                        {{-- Botón de eliminación para administradores --}}
                                        @auth
                                            @if(Auth::user()->is_admin)
                                            <div class="mt-3 flex justify-end">
                                                <form method="POST" action="{{ route('blog.comment.destroy', $comment) }}" onsubmit="return confirm('{{ __('comments.delete_comment_confirm') }}');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="flex items-center gap-1.5 px-4 py-2 bg-red-600 dark:bg-red-600 text-white rounded-md hover:bg-red-700 dark:hover:bg-red-700 transition-colors shadow-sm text-sm font-medium">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                        </svg>
                                                        {{ __('comments.delete') }}
                                                    </button>
                                                </form>
                                            </div>
                                            @endif
                                        @endauth
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        {{-- Formulario para nuevos comentarios --}}
                        @if($post->comments_enabled)
                        <div class="mt-10 pt-6 border-t border-gray-200 dark:border-gray-700" id="add-comment">
                            <h3 class="text-xl font-semibold text-gray-900 dark:text-gray-100 mt-8 mb-6 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                </svg>
                                {{ __('comments.add_comment') }}
                            </h3>

                            {{-- Mensajes de estado --}}
                            @if(session('success'))
                                <div class="p-4 mb-6 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg">
                                    <p class="text-green-700 dark:text-green-400">{{ session('success') }}</p>
                                </div>
                            @endif
                            @if(session('error'))
                                <div class="p-4 mb-6 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg">
                                    <p class="text-red-700 dark:text-red-400">{{ session('error') }}</p>
                                </div>
                            @endif
                            {{-- Formulario de nuevo comentario --}}
                            <form method="POST" action="{{ route('blog.comment.store', $post) }}" class="space-y-6 bg-white dark:bg-gray-800 p-6 rounded-lg border border-gray-200 dark:border-gray-700 shadow-md">
                                @csrf
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <x-input-label for="name" :value="__('common.name')" class="text-gray-700 dark:text-gray-300" />
                                        <x-text-input id="name" name="name" type="text" class="mt-2 block w-full" :value="old('name')" required />
                                        <x-input-error :messages="$errors->get('name')" class="mt-1" />
                                    </div>
                                    <div>
                                        <x-input-label for="email" :value="__('common.email')" class="text-gray-700 dark:text-gray-300" />
                                        <x-text-input id="email" name="email" type="email" class="mt-2 block w-full" :value="old('email')" required />
                                        <x-input-error :messages="$errors->get('email')" class="mt-1" />
                                    </div>
                                </div>
                                <div>
                                    <x-input-label for="content" :value="__('blog.comment')" class="text-gray-700 dark:text-gray-300" />
                                    <textarea id="content" name="content" rows="4" class="mt-2 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 focus:border-indigo-500 focus:ring-indigo-500" required>{{ old('content') }}</textarea>
                                    <x-input-error :messages="$errors->get('content')" class="mt-1" />
                                </div>
                                <div class="mt-6">
                                    <x-primary-button class="py-3 px-6 text-base">{{ __('buttons.add_comment') }}</x-primary-button>
                                </div>
                            </form>
                        </div>
                        @elseif($post->comments->count() > 0)
                        <!-- Mensaje de comentarios deshabilitados -->
                        <div class="mt-10 pt-6 border-t border-gray-200 dark:border-gray-700">
                            <div class="p-4 bg-blue-50 dark:bg-blue-900/20 text-blue-700 dark:text-blue-400 rounded-lg border border-blue-200 dark:border-blue-800">
                                <p>{{ __('comments.comments_disabled') }}</p>
                            </div>
                        </div>
                        @endif
                        
                        <!-- Edit link for author or admin -->
                        @auth
                            @if(Auth::user()->is_admin || Auth::user()->id === $post->user_id)
                            <div class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                                <a href="{{ route('admin.posts.edit', $post) }}" 
                                   class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-lg font-semibold text-sm text-white hover:bg-gray-700 transition-colors shadow-sm hover:shadow focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-1 dark:focus:ring-offset-gray-900">
                                    {{ __('blog.edit_post') }}
                                </a>
                            </div>
                            @endif
                        @endauth
                    </article>
                </div>
            </div>
        </div>
    </div>
    
    <!-- We already have SEO metadata in the layout x-slots -->
</x-blog-layout>
