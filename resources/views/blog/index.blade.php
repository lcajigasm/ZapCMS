{{--
============================================================================
Vista Principal del Blog - ZapCMS
============================================================================

Esta vista representa la página principal del blog público del ZapCMS. Proporciona
una interfaz completa para navegar, filtrar y buscar contenido del blog con
sidebar de categorías y etiquetas, listado de posts con paginación y funcionalidad
de búsqueda avanzada.

Funcionalidades principales:
- Listado de posts con paginación automática
- Filtrado por categorías con contadores de posts
- Filtrado por etiquetas con navegación intuitiva
- Búsqueda de contenido con resultados destacados
- Sidebar con navegación contextual
- Imágenes destacadas responsive
- Extractos automáticos de contenido
- Metadatos SEO dinámicos

Características técnicas:
- Layout de blog con sidebar (x-blog-layout)
- Títulos y descripciones SEO dinámicas
- Responsive design completo
- Soporte para modo oscuro
- JavaScript para funcionalidad de búsqueda
- Paginación Laravel integrada
- Breadcrumbs contextuales

Estructura de contenido:
- Header con título dinámico según contexto
- Sidebar con categorías, etiquetas y navegación
- Listado principal de posts con metadatos
- Paginación al final del contenido
- Mensaje de estado cuando no hay resultados

Estados de la vista:
- Vista general: Todos los posts del blog
- Filtro por categoría: Posts de una categoría específica
- Filtro por etiqueta: Posts con etiqueta específica
- Búsqueda: Resultados de búsqueda con query destacada
- Sin resultados: Mensaje informativo y sugerencias

Componentes del post:
- Título con enlace al post completo
- Metadatos (fecha, categoría, autor)
- Imagen destacada opcional
- Extracto del contenido (300 caracteres)
- Etiquetas como enlaces
- Enlace "Continuar leyendo"

Navegación del sidebar:
- "Todas las entradas" para vista general
- Lista de categorías con contadores
- Nube de etiquetas clickeables
- Botón "Volver" en vistas filtradas

SEO y metadatos:
- Títulos dinámicos según contexto
- Descripciones meta adaptativas
- Structured data para posts
- URLs amigables para categorías/etiquetas
- Alt text en imágenes

Casos de uso:
- Página principal del blog público
- Navegación por categorías de contenido
- Búsqueda de artículos específicos
- Descubrimiento de contenido por etiquetas
- Lectura secuencial de posts

Integración con el sistema:
- Datos desde controlador BlogController
- Modelos Post, Category, Tag
- Paginación automática de Laravel
- Sistema de búsqueda integrado
- Contadores de posts por categoría

@package resources/views/blog
@author Luis Cajigas
@version 1.0
@route /blog, /blog/category/{category}, /blog/tag/{tag}, /blog/search
@layout x-blog-layout
============================================================================
--}}

<x-blog-layout>
    {{-- Título dinámico SEO según contexto (categoría, etiqueta, búsqueda o general) --}}
    <x-slot name="title">{{ isset($currentCategory) ? $currentCategory->name : (isset($currentTag) ? 'Etiqueta: ' . $currentTag->name : (isset($query) ? 'Búsqueda: ' . $query : 'Blog')) }} - {{ config('app.name') }}</x-slot>
    
    {{-- Descripción meta dinámica para SEO --}}
    <x-slot name="description">{{ isset($currentCategory) ? 'Artículos en la categoría ' . $currentCategory->name : (isset($currentTag) ? 'Artículos con etiqueta ' . $currentTag->name : (isset($query) ? 'Resultados para ' . $query : 'Últimas publicaciones del blog')) }}</x-slot>
    
    {{-- Header principal con título contextual --}}
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h1 class="font-normal text-2xl md:text-3xl text-[#333] dark:text-white">
                {{ isset($currentCategory) ? $currentCategory->name : (isset($currentTag) ? 'Etiqueta: ' . $currentTag->name : (isset($query) ? 'Resultados para: "' . $query . '"' : 'Blog')) }}
            </h1>
        </div>
    </x-slot>

    {{-- Sidebar con navegación por categorías y etiquetas --}}
    <x-slot name="sidebar">
        {{-- Sección de categorías con contadores --}}
        <div class="mb-8">
            <h2 class="text-lg font-normal mb-4 text-[#333] dark:text-white pb-2 border-b border-[#eaeaea] dark:border-gray-700">Categorías</h2>
            
            <ul class="space-y-0.5">
                {{-- Enlace para mostrar todas las entradas --}}
                <li>
                    <a href="{{ route('blog.index') }}" 
                        class="block py-2 sidebar-link text-[#333] dark:text-gray-200 hover:text-[#707070] dark:hover:text-white {{ !isset($currentCategory) && !isset($currentTag) && !isset($query) ? 'font-medium' : '' }}">
                        Todas las entradas
                    </a>
                </li>
                {{-- Lista de categorías con contadores de posts --}}
                @foreach($categories as $category)
                <li>
                    <a href="{{ route('blog.category', $category) }}" 
                        class="block py-2 sidebar-link text-[#333] dark:text-gray-200 hover:text-[#707070] dark:hover:text-white {{ isset($currentCategory) && $currentCategory->id === $category->id ? 'font-medium' : '' }}">
                        {{ $category->name }}
                        <span class="text-[#707070] dark:text-gray-400 ml-1">({{ $category->posts_count }})</span>
                    </a>
                </li>
                @endforeach
            </ul>
        </div>
        
        {{-- Sección de etiquetas como nube de tags --}}
        <div class="mb-8">
            <h2 class="text-lg font-normal mb-4 text-[#333] dark:text-white pb-2 border-b border-[#eaeaea] dark:border-gray-700">Etiquetas</h2>
            
            <div class="flex flex-wrap gap-2">
                @foreach($tags as $tag)
                <a href="{{ route('blog.tag', $tag) }}" 
                   class="text-[#707070] dark:text-gray-400 hover:text-[#333] dark:hover:text-white {{ isset($currentTag) && $currentTag->id === $tag->id ? 'font-medium text-[#333] dark:text-white' : '' }}">
                    {{ $tag->name }}
                </a>
                @endforeach
            </div>
        </div>
        
        {{-- Botón de navegación para volver a vista general --}}
        @if(isset($currentCategory) || isset($currentTag) || isset($query))
        <div class="mb-8">
            <a href="{{ route('blog.index') }}" class="flex items-center text-[#707070] dark:text-gray-400 hover:text-[#333] dark:hover:text-white transition-colors">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Volver a todas las entradas
            </a>
        </div>
        @endif
    </x-slot>
    
    {{-- Contenido principal del blog --}}
    <div>
        {{-- Indicador de búsqueda activa --}}
        @if(isset($query))
        <div class="mb-6 text-sm text-[#707070] dark:text-gray-400">
            Mostrando resultados para: <span class="italic">"{{ $query }}"</span>
        </div>
        @endif

        {{-- Lista de posts o mensaje de sin resultados --}}
        @if($posts->count() > 0)
            <div class="space-y-12">
                @foreach($posts as $post)
                {{-- Artículo individual con estructura completa --}}
                <article class="pb-12 mb-8 border-b border-[#eaeaea] dark:border-gray-800 last:border-0 last:mb-0 last:pb-0">
                    {{-- Header del post con título y metadatos --}}
                    <header class="mb-6">
                        <h2 class="text-xl sm:text-2xl font-normal mb-2">
                            <a href="{{ route('blog.show', $post) }}" class="text-[#333] dark:text-white hover:text-[#707070] dark:hover:text-gray-300 transition-colors">
                                {{ $post->title }}
                            </a>
                        </h2>
                        
                        {{-- Metadatos del post (fecha, categoría, autor) --}}
                        <div class="flex flex-wrap items-center text-sm text-[#707070] dark:text-gray-400 gap-x-4 gap-y-1">
                            @if($post->created_at)
                            <time datetime="{{ $post->created_at->format('Y-m-d') }}">
                                {{ $post->created_at->format('F j, Y') }}
                            </time>
                            @else
                            <span>Sin fecha</span>
                            @endif
                            
                            @if($post->category)
                            <span class="flex items-center">
                                <span>·</span>
                                <a href="{{ route('blog.category', $post->category) }}" class="ml-4 hover:text-[#333] dark:hover:text-white transition-colors">
                                    {{ $post->category->name }}
                                </a>
                            </span>
                            @endif
                            
                            <span class="flex items-center">
                                <span>·</span>
                                <span class="ml-4">{{ $post->user->name }}</span>
                            </span>
                        </div>
                    </header>
                    
                    {{-- Imagen destacada opcional --}}
                    @if($post->featured_image)
                    <div class="mb-6">
                        <a href="{{ route('blog.show', $post) }}" class="block">
                            <img src="{{ $post->featured_image }}" alt="{{ $post->title }}" class="w-full h-auto">
                        </a>
                    </div>
                    @endif
                    
                    {{-- Extracto del contenido --}}
                    <div class="prose dark:prose-invert max-w-none mb-6 text-[#707070] dark:text-gray-300">
                        {!! Str::limit(strip_tags($post->content), 300) !!}
                    </div>
                    
                    {{-- Footer con etiquetas y enlace de lectura --}}
                    <footer class="flex justify-between items-center">
                        <div class="flex flex-wrap gap-2">
                            @foreach($post->tags as $tag)
                            <a href="{{ route('blog.tag', $tag) }}" class="text-sm text-[#707070] dark:text-gray-400 hover:text-[#333] dark:hover:text-white transition-colors">
                                #{{ $tag->name }}
                            </a>
                            @endforeach
                        </div>
                        
                        <a href="{{ route('blog.show', $post) }}" class="text-sm text-[#333] dark:text-white hover:text-[#707070] dark:hover:text-gray-300 transition-colors">
                            Continuar leyendo
                            <span class="sr-only">{{ $post->title }}</span>
                        </a>
                    </footer>
                </article>
                @endforeach
            </div>
            
            {{-- Paginación de Laravel --}}
            <div class="mt-10">
                {{ $posts->links() }}
            </div>
        @else
            {{-- Mensaje cuando no hay resultados --}}
            <div class="text-center py-16 border-b border-[#eaeaea] dark:border-gray-800 text-[#707070] dark:text-gray-400">
                <h2 class="text-lg font-normal mb-4 text-[#333] dark:text-white">No se encontraron entradas</h2>
                <p>Intenta con otra búsqueda o categoría.</p>
            </div>
        @endif
    </div>
    {{-- JavaScript para funcionalidad de búsqueda --}}
    <script>
        // Funcionalidad para el formulario de búsqueda
        document.addEventListener('DOMContentLoaded', function() {
            const searchToggleBtn = document.getElementById('search-toggle');
            const searchContainer = document.getElementById('search-container');
            const closeSearchBtn = document.getElementById('close-search');
            
            if (searchToggleBtn && searchContainer && closeSearchBtn) {
                searchToggleBtn.addEventListener('click', function() {
                    searchContainer.classList.toggle('hidden');
                    if (!searchContainer.classList.contains('hidden')) {
                        searchContainer.querySelector('input[name="search"]').focus();
                    }
                });
                
                closeSearchBtn.addEventListener('click', function() {
                    searchContainer.classList.add('hidden');
                });
            }
        });
    </script>
</x-blog-layout>
