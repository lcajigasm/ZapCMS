{{--
============================================================================
Vista de Edición de Posts - ZapCMS
============================================================================

Esta vista proporciona un formulario completo para editar posts existentes del
blog. Incluye todos los campos necesarios para la gestión de contenido, SEO,
categorización, etiquetado y configuración de publicación, con un editor
TinyMCE integrado y valores prellenados del post existente.

Funcionalidades principales:
- Formulario completo de edición de posts
- Valores prellenados del post existente
- Editor TinyMCE con subida de imágenes
- Selección de categoría con valor actual
- Sistema de etiquetas múltiples preseleccionadas
- Estados de publicación (publicado/borrador)
- Control de comentarios (habilitados/deshabilitados)
- Campos SEO integrados con valores existentes

Campos del formulario:
- Título: Campo requerido con valor actual
- Categoría: Selector con categoría actual seleccionada
- Etiquetas: Checkboxes con etiquetas actuales marcadas
- Contenido: Editor TinyMCE con contenido actual
- Estado de publicación: Radio buttons con estado actual
- Comentarios: Radio buttons con configuración actual
- Campos SEO: Componente con metadatos existentes

Características técnicas:
- Layout de aplicación (x-app-layout)
- Método PUT para actualización
- Componentes Blade reutilizables
- Validación Laravel con mensajes de error
- TinyMCE con configuración GPL
- Subida de imágenes con CSRF
- Responsive design completo
- Soporte para modo oscuro

Gestión de datos existentes:
- Valores prellenados con old() y datos del modelo
- Etiquetas preseleccionadas correctamente
- Estado de publicación actual mostrado
- Configuración de comentarios actual
- Metadatos SEO existentes cargados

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
- Mantiene estado actual del post

Control de comentarios:
- Habilitados: Permite comentarios en el post
- Deshabilitados: No permite comentarios
- Mantiene configuración actual del post

Validación incluida:
- Título requerido
- Categoría requerida
- Contenido requerido
- Validación de etiquetas
- Campos SEO opcionales
- Mensajes de error específicos

Casos de uso:
- Edición de posts existentes
- Actualización de contenido
- Cambio de estado de publicación
- Modificación de categorías y etiquetas
- Actualización de metadatos SEO

Integración con el sistema:
- Rutas del admin (admin.posts.update)
- Modelos Post, Category y Tag
- Sistema de subida de archivos
- Validación de formularios Laravel
- Componente SEO fields con modelo

Responsive design:
- Formulario adaptativo móvil/desktop
- Checkboxes con scroll para etiquetas
- Editor responsive
- Botones optimizados para touch

Seguridad implementada:
- Token CSRF en formulario
- Método PUT para actualización
- Validación server-side completa
- Protección en subida de imágenes
- Autorización de acceso

@package resources/views/admin/posts
@author Luis Cajigas
@version 1.0
@route /admin/posts/{post}/edit
@middleware auth, admin
============================================================================
--}}

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
            {{ __('posts.edit_post') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <x-success-alert :message="session('success')" />
            @endif

            <div class="bg-white dark:bg-gray-700 dark:border dark:border-gray-500 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 border-b border-gray-200 dark:border-gray-500">
                    <form method="POST" action="{{ route('admin.posts.update', $post) }}">
                        @csrf
                        @method('PUT')

                        <!-- Title -->
                        <div class="mb-4">
                            <x-input-label for="title" :value="__('posts.title')" />
                            <x-text-input id="title" class="block mt-1 w-full" type="text" name="title" :value="old('title', $post->title)" required autofocus />
                            <x-input-error :messages="$errors->get('title')" class="mt-2" />
                        </div>

                        <!-- Category -->
                        <div class="mb-4">
                            <x-input-label for="category_id" :value="__('posts.category')" />
                            <select id="category_id" name="category_id" class="border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 dark:text-gray-200 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full">
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id', $post->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
                        </div>

                        <!-- Tags -->
                        <div class="mb-4">
                            <x-input-label for="tags" :value="__('posts.tags')" />
                            <div class="mt-1 border border-gray-300 dark:border-gray-600 rounded-md p-2 max-h-48 overflow-y-auto dark:bg-gray-700">
                                @foreach($tags as $tag)
                                    <div class="flex items-center mb-2">
                                        <input type="checkbox" id="tag_{{ $tag->id }}" name="tags[]" value="{{ $tag->id }}"
                                               class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                                               {{ in_array($tag->id, old('tags', $selectedTags)) ? 'checked' : '' }}>
                                        <label for="tag_{{ $tag->id }}" class="ml-2 text-sm text-gray-700 dark:text-gray-300">{{ $tag->name }}</label>
                                    </div>
                                @endforeach
                            </div>
                            <x-input-error :messages="$errors->get('tags')" class="mt-2" />
                        </div>

                        <!-- Content -->
                        <div class="mb-4">
                            <x-input-label for="content" :value="__('posts.content')" />
                            <textarea id="content" name="content" class="tinymce border-gray-300 dark:border-gray-600 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full" rows="10">{{ old('content', $post->content) }}</textarea>
                            <x-input-error :messages="$errors->get('content')" class="mt-2" />
                        </div>

                        <!-- Published status radio buttons -->
                        <div class="block mt-4">
                            <span class="block font-medium text-sm text-gray-700 dark:text-gray-300 mb-2">{{ __('posts.publication_status') }}</span>
                            <div class="mt-2 space-y-2">
                                <div class="flex items-center">
                                    <input id="published" type="radio" 
                                        class="h-4 w-4 border-gray-300 text-indigo-600 focus:ring-indigo-500" 
                                        name="is_published" value="published" 
                                        {{ (old('is_published', $post->is_published ? 'published' : 'draft') == 'published') ? 'checked' : '' }}>
                                    <label for="published" class="ml-2 block text-sm text-gray-600 dark:text-gray-300">
                                        {{ __('posts.published') }}
                                    </label>
                                </div>
                                <div class="flex items-center">
                                    <input id="draft" type="radio" 
                                        class="h-4 w-4 border-gray-300 text-indigo-600 focus:ring-indigo-500" 
                                        name="is_published" value="draft" 
                                        {{ (old('is_published', $post->is_published ? 'published' : 'draft') == 'draft') ? 'checked' : '' }}>
                                    <label for="draft" class="ml-2 block text-sm text-gray-600 dark:text-gray-300">
                                        {{ __('posts.draft') }}
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Comments enabled radio buttons -->
                        <div class="block mt-6 mb-4">
                            <span class="block font-medium text-sm text-gray-700 dark:text-gray-300 mb-2">{{ __('posts.comments_status') }}</span>
                            
                            <div class="mt-2 space-y-2">
                                <div class="flex items-center">
                                    <input id="comments_enabled_true" type="radio" 
                                        class="h-4 w-4 border-gray-300 text-indigo-600 focus:ring-indigo-500" 
                                        name="comments_enabled" value="enabled" 
                                        {{ (old('comments_enabled') === 'enabled') || (old('comments_enabled', '') === '' && $post->comments_enabled) ? 'checked' : '' }}>
                                    <label for="comments_enabled_true" class="ml-2 block text-sm text-gray-600 dark:text-gray-300">
                                        {{ __('posts.comments_enabled') }}
                                    </label>
                                </div>
                                <div class="flex items-center">
                                    <input id="comments_enabled_false" type="radio" 
                                        class="h-4 w-4 border-gray-300 text-indigo-600 focus:ring-indigo-500" 
                                        name="comments_enabled" value="disabled" 
                                        {{ (old('comments_enabled') === 'disabled') || (old('comments_enabled', '') !== 'enabled' && !$post->comments_enabled) ? 'checked' : '' }}>
                                    <label for="comments_enabled_false" class="ml-2 block text-sm text-gray-600 dark:text-gray-300">
                                        {{ __('posts.comments_disabled') }}
                                    </label>
                                </div>
                            </div>
                        </div>
                        
                        <!-- SEO Fields -->
                        <x-seo-fields :model="$post" />

                        <div class="flex items-center justify-end mt-4">
                            <a href="{{ route('admin.posts.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 dark:bg-gray-700 border border-transparent rounded-md font-semibold text-xs text-gray-800 dark:text-gray-200 uppercase tracking-widest hover:bg-gray-300 dark:hover:bg-gray-600 active:bg-gray-300 dark:active:bg-gray-600 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150 mr-2">
                                {{ __('posts.cancel') }}
                            </a>
                            <x-primary-button>
                                {{ __('posts.update') }}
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
