{{--
============================================================================
Vista de Creación de Posts - ZapCMS
============================================================================

Esta vista proporciona un formulario completo para crear nuevos posts del blog.
Incluye todos los campos necesarios para la gestión de contenido, SEO,
categorización, etiquetado y configuración de publicación, con un editor
TinyMCE integrado para contenido rico.

Funcionalidades principales:
- Formulario completo de creación de posts
- Editor TinyMCE con subida de imágenes
- Selección de categoría obligatoria
- Sistema de etiquetas múltiples
- Estados de publicación (publicado/borrador)
- Control de comentarios (habilitados/deshabilitados)
- Campos SEO integrados
- Validación completa de formularios

Campos del formulario:
- Título: Campo requerido con autoenfoque
- Categoría: Selector desplegable de categorías existentes
- Etiquetas: Checkboxes múltiples con scroll
- Contenido: Editor TinyMCE con funcionalidades avanzadas
- Estado de publicación: Radio buttons (publicado/borrador)
- Comentarios: Radio buttons (habilitados/deshabilitados)
- Campos SEO: Componente x-seo-fields integrado

Características técnicas:
- Layout de aplicación (x-app-layout)
- Componentes Blade reutilizables
- Validación Laravel con mensajes de error
- TinyMCE con configuración GPL
- Subida de imágenes con CSRF
- Responsive design completo
- Soporte para modo oscuro

Editor TinyMCE:
- Plugins avanzados (listas, enlaces, imágenes, tablas)
- Toolbar personalizada con herramientas esenciales
- Subida de imágenes integrada
- Configuración GPL para auto-alojamiento
- Handler personalizado para uploads
- Protección CSRF en uploads

Estados de publicación:
- Publicado: Post visible en el blog público
- Borrador: Post guardado pero no visible
- Valor por defecto: Publicado

Control de comentarios:
- Habilitados: Permite comentarios en el post
- Deshabilitados: No permite comentarios
- Valor por defecto: Deshabilitados

Validación incluida:
- Título requerido
- Categoría requerida
- Contenido requerido
- Validación de etiquetas
- Campos SEO opcionales
- Mensajes de error específicos

Casos de uso:
- Creación de nuevos posts del blog
- Gestión de contenido por administradores
- Publicación de artículos
- Gestión de borradores
- Configuración SEO de posts

Integración con el sistema:
- Rutas del admin (admin.posts.store)
- Modelos Category y Tag
- Sistema de subida de archivos
- Validación de formularios Laravel
- Componente SEO fields

Responsive design:
- Formulario adaptativo móvil/desktop
- Checkboxes con scroll para etiquetas
- Editor responsive
- Botones optimizados para touch

Seguridad implementada:
- Token CSRF en formulario
- Validación server-side completa
- Protección en subida de imágenes
- Sanitización de contenido
- Autorización de acceso

@package resources/views/admin/posts
@author Luis Cajigas
@version 1.0
@route /admin/posts/create
@middleware auth, admin
============================================================================
--}}

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
            {{ __('Nueva Entrada de Blog') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-700 dark:border dark:border-gray-500 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 border-b border-gray-200 dark:border-gray-500">
                    <form method="POST" action="{{ route('admin.posts.store') }}">
                        @csrf

                        <!-- Title -->
                        <div class="mb-4">
                            <x-input-label for="title" :value="__('Título')" />
                            <x-text-input id="title" class="block mt-1 w-full" type="text" name="title" :value="old('title')" required autofocus />
                            <x-input-error :messages="$errors->get('title')" class="mt-2" />
                        </div>

                        <!-- Category -->
                        <div class="mb-4">
                            <x-input-label for="category_id" :value="__('Categoría')" />
                            <select name="category_id" id="category_id" class="mt-1 block w-full py-2 px-3 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 dark:text-gray-200 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
                        </div>

                        <!-- Tags -->
                        <div class="mb-4">
                            <x-input-label for="tags" :value="__('Etiquetas')" />
                            <div class="mt-1 border border-gray-300 dark:border-gray-600 rounded-md p-2 max-h-48 overflow-y-auto">
                                @foreach($tags as $tag)
                                    <div class="flex items-center mb-2">
                                        <input type="checkbox" id="tag_{{ $tag->id }}" name="tags[]" value="{{ $tag->id }}"
                                               class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                                               {{ in_array($tag->id, old('tags', [])) ? 'checked' : '' }}>
                                        <label for="tag_{{ $tag->id }}" class="ml-2 text-sm text-gray-700 dark:text-gray-300">{{ $tag->name }}</label>
                                    </div>
                                @endforeach
                            </div>
                            <x-input-error :messages="$errors->get('tags')" class="mt-2" />
                        </div>

                        <!-- Content -->
                        <div class="mb-4">
                            <x-input-label for="content" :value="__('Contenido')" />
                            <textarea id="content" name="content" class="tinymce border-gray-300 dark:border-gray-600 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full" rows="10">{{ old('content') }}</textarea>
                            <x-input-error :messages="$errors->get('content')" class="mt-2" />
                        </div>

                        <!-- Published status radio buttons -->
                        <div class="block mt-4">
                            <span class="block font-medium text-sm text-gray-700 dark:text-gray-300 mb-2">{{ __('Estado de Publicación:') }}</span>
                            <div class="mt-2 space-y-2">
                                <div class="flex items-center">
                                    <input id="published" type="radio" 
                                        class="h-4 w-4 border-gray-300 text-indigo-600 focus:ring-indigo-500" 
                                        name="is_published" value="published" {{ old('is_published', 'published') === 'published' ? 'checked' : '' }}>
                                    <label for="published" class="ml-2 block text-sm text-gray-600 dark:text-gray-300">
                                        {{ __('Publicado') }}
                                    </label>
                                </div>
                                <div class="flex items-center">
                                    <input id="draft" type="radio" 
                                        class="h-4 w-4 border-gray-300 text-indigo-600 focus:ring-indigo-500" 
                                        name="is_published" value="draft" {{ old('is_published') === 'draft' ? 'checked' : '' }}>
                                    <label for="draft" class="ml-2 block text-sm text-gray-600 dark:text-gray-300">
                                        {{ __('Borrador') }}
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Comments enabled radio buttons -->
                        <div class="block mt-6 mb-4">
                            <span class="block font-medium text-sm text-gray-700 dark:text-gray-300 mb-2">{{ __('Estado de Comentarios:') }}</span>
                            
                            <div class="mt-2 space-y-2">
                                <div class="flex items-center">
                                    <input id="comments_enabled_true" type="radio" 
                                        class="h-4 w-4 border-gray-300 text-indigo-600 focus:ring-indigo-500" 
                                        name="comments_enabled" value="enabled" 
                                        {{ old('comments_enabled', 'enabled') === 'enabled' ? 'checked' : '' }}>
                                    <label for="comments_enabled_true" class="ml-2 block text-sm text-gray-600 dark:text-gray-300">
                                        {{ __('Comentarios habilitados') }}
                                    </label>
                                </div>
                                <div class="flex items-center">
                                    <input id="comments_enabled_false" type="radio" 
                                        class="h-4 w-4 border-gray-300 text-indigo-600 focus:ring-indigo-500" 
                                        name="comments_enabled" value="disabled" 
                                        {{ old('comments_enabled', 'enabled') === 'disabled' ? 'checked' : '' }}>
                                    <label for="comments_enabled_false" class="ml-2 block text-sm text-gray-600 dark:text-gray-300">
                                        {{ __('Comentarios deshabilitados') }}
                                    </label>
                                </div>
                            </div>
                        </div>
                        
                        <!-- SEO Fields -->
                        <x-seo-fields />

                        <div class="flex items-center justify-end mt-4">
                            <a href="{{ route('admin.posts.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 dark:bg-gray-700 border border-transparent rounded-md font-semibold text-xs text-gray-800 dark:text-gray-200 uppercase tracking-widest hover:bg-gray-300 dark:hover:bg-gray-600 active:bg-gray-300 dark:active:bg-gray-600 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150 mr-2">
                                {{ __('Cancelar') }}
                            </a>
                            <x-primary-button>
                                {{ __('Guardar') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    {{-- Incluir script local de TinyMCE --}}
    <script src="{{ asset('vendor/tinymce/tinymce.min.js') }}" referrerpolicy="origin"></script>
    <script>
        tinymce.init({
            selector: '.tinymce',
            license_key: 'gpl',  // Configuración GPL para uso auto-alojado
            plugins: 'advlist autolink lists link image charmap preview anchor searchreplace visualblocks code fullscreen insertdatetime media table code help wordcount',
            toolbar: 'undo redo | formatselect | bold italic backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat | help',
            images_upload_url: '{{ route("admin.upload.image") }}',
            images_upload_handler: function (blobInfo, success, failure) {
                var xhr, formData;
                xhr = new XMLHttpRequest();
                xhr.withCredentials = false;
                xhr.open('POST', '{{ route("admin.upload.image") }}');
                var token = '{{ csrf_token() }}';
                xhr.setRequestHeader("X-CSRF-Token", token);
                xhr.onload = function() {
                    var json;
                    if (xhr.status != 200) {
                        failure('HTTP Error: ' + xhr.status);
                        return;
                    }
                    json = JSON.parse(xhr.responseText);
                    if (!json || typeof json.location != 'string') {
                        failure('Invalid JSON: ' + xhr.responseText);
                        return;
                    }
                    success(json.location);
                };
                formData = new FormData();
                formData.append('file', blobInfo.blob(), blobInfo.filename());
                xhr.send(formData);
            }
        });
    </script>
    @endpush
</x-app-layout>
