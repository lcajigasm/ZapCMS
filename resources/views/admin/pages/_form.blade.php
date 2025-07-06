{{--
============================================================================
Formulario Compartido de Páginas - ZapCMS
============================================================================

Este formulario parcial proporciona todos los campos necesarios para crear
y editar páginas del CMS. Es reutilizado por las vistas de creación y edición,
incluyendo validación completa, editor TinyMCE, generación automática de slug,
campos SEO y funcionalidad de subida de imágenes.

Funcionalidades principales:
- Formulario completo para páginas estáticas
- Generación automática de slug desde título
- Editor TinyMCE con subida de imágenes
- Campos SEO integrados (componente x-seo-fields)
- Checkbox para establecer página de inicio
- Validación visual de errores
- Botones de acción personalizables

Características técnicas:
- Formulario parcial reutilizable
- JavaScript vanilla para generación de slug
- TinyMCE con configuración GPL
- Subida de imágenes con CSRF
- Componentes Blade reutilizables
- Soporte completo para modo oscuro
- Responsive design integrado

Campos del formulario:
- Título: Campo requerido con autoenfoque
- Slug: Generado automáticamente, editable manualmente
- Contenido: Editor TinyMCE con funcionalidades avanzadas
- Página de inicio: Checkbox para establecer como homepage
- Campos SEO: Componente completo integrado

JavaScript funcionalidades:
- Generación automática de slug desde título
- Limpieza y formateo de slug (espacios, caracteres especiales)
- Configuración completa de TinyMCE
- Subida de imágenes con drag & drop
- File picker personalizado para imágenes

Editor TinyMCE:
- Plugins avanzados (anchor, autolink, charmap, etc.)
- Toolbar personalizada con herramientas esenciales
- Subida de imágenes integrada
- Configuración GPL para auto-alojamiento
- File picker con vista previa
- Manejo de errores en uploads

Validación incluida:
- Título requerido
- Slug requerido y formato válido
- Contenido requerido
- Campos SEO opcionales
- Mensajes de error específicos por campo

Casos de uso:
- Creación de nuevas páginas
- Edición de páginas existentes
- Gestión de contenido estático
- Configuración SEO de páginas
- Establecimiento de página de inicio

Integración con el sistema:
- Usado por create.blade.php y edit.blade.php
- Ruta de subida: admin.upload.image
- Componente SEO: x-seo-fields
- Validación Laravel integrada
- Protección CSRF en uploads

Responsive design:
- Formulario adaptativo móvil/desktop
- Editor responsive
- Campos optimizados para touch
- Botones accesibles en móviles
- Layout flexible

Seguridad implementada:
- Token CSRF en formulario principal
- Protección CSRF en subida de imágenes
- Validación de tipos de archivo
- Sanitización de contenido
- Autorización de acceso

Optimizaciones:
- Generación de slug en tiempo real
- Configuración optimizada de TinyMCE
- Carga condicional de scripts
- Manejo eficiente de archivos
- Validación client-side y server-side

@package resources/views/admin/pages
@author Luis Cajigas
@version 1.0
@framework TinyMCE, JavaScript, Tailwind CSS
@uses x-seo-fields, x-input-label, x-text-input
============================================================================
--}}

@csrf

<div class="mb-4">
    <x-input-label for="title" :value="__('Título')" />
    <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" :value="old('title', $page->title ?? '')" required autofocus />
    <x-input-error class="mt-2" :messages="$errors->get('title')" />
</div>

<div class="mb-4">
    <x-input-label for="slug" :value="__('Slug')" />
    <x-text-input id="slug" name="slug" type="text" class="mt-1 block w-full" :value="old('slug', $page->slug ?? '')" required />
    <x-input-error class="mt-2" :messages="$errors->get('slug')" />
    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">{{ __('El slug se usará en la URL. Solo caracteres alfanuméricos y guiones') }}</p>
</div>

<div class="mb-4">
    <x-input-label for="content" :value="__('Contenido')" />
    <textarea id="content" name="content" rows="10" class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">{{ old('content', $page->content ?? '') }}</textarea>
    <x-input-error class="mt-2" :messages="$errors->get('content')" />
</div>

<div class="mb-4">
    <label for="is_homepage" class="inline-flex items-center">
        <input id="is_homepage" type="checkbox" class="rounded dark:bg-gray-700 border-gray-300 dark:border-gray-600 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:focus:ring-offset-gray-800" name="is_homepage" value="1" {{ old('is_homepage', $page->is_homepage ?? false) ? 'checked' : '' }}>
        <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">{{ __('Establecer como página de inicio') }}</span>
    </label>
    <x-input-error class="mt-2" :messages="$errors->get('is_homepage')" />
</div>

<!-- SEO Fields -->
<x-seo-fields :model="isset($page) ? $page : null" />

<div class="flex items-center justify-end mt-6">
    <a href="{{ route('admin.pages.index') }}">
        <x-secondary-button type="button" class="mr-4">
            {{ __('buttons.cancel') }}
        </x-secondary-button>
    </a>

    <x-primary-button>
        {{ $submitButtonText ?? __('buttons.create_page') }}
    </x-primary-button>
</div>

@push('scripts')
{{-- Incluir script local de TinyMCE --}}
<script src="{{ asset('vendor/tinymce/tinymce.min.js') }}" referrerpolicy="origin"></script>

<script>
    // Script para generar slug
    document.getElementById('title').addEventListener('input', function(e) {
        let title = e.target.value;
        let slug = title.toLowerCase()
                      .replace(/\s+/g, '-')           // Reemplazar espacios con -
                      .replace(/[^\w\-]+/g, '')      // Eliminar todos los caracteres que no sean palabras
                      .replace(/\-\-+/g, '-')         // Reemplazar múltiples - con uno solo -
                      .replace(/^-+/, '')             // Recortar - del inicio del texto
                      .replace(/-+$/, '');            // Recortar - del final del texto
        document.getElementById('slug').value = slug;
    });
    
    // Inicialización de TinyMCE
    tinymce.init({
        selector: 'textarea#content',
        license_key: 'gpl',  // Configuración GPL para uso auto-alojado
        plugins: 'anchor autolink charmap codesample emoticons image link lists media searchreplace table visualblocks wordcount code',
        toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link image media table | align lineheight | numlist bullist indent outdent | emoticons charmap | removeformat | code',
        // Configuración para la subida de imágenes
        images_upload_url: '{{ route("admin.upload.image") }}',
        automatic_uploads: true,
        images_reuse_filename: true,
        file_picker_types: 'image',
        // Opcional: configuración para mostrar diálogo mejorado
        file_picker_callback: function(callback, value, meta) {
            // Crear un input de tipo archivo temporal
            var input = document.createElement('input');
            input.setAttribute('type', 'file');
            input.setAttribute('accept', 'image/*');

            input.onchange = function() {
                var file = this.files[0];
                
                // Crear un lector de archivos para obtener una vista previa
                var reader = new FileReader();
                reader.onload = function () {
                    // Subir usando XMLHttpRequest nativo
                    var xhr, formData;
                    xhr = new XMLHttpRequest();
                    xhr.withCredentials = false;
                    xhr.open('POST', '{{ route("admin.upload.image") }}');
                    xhr.setRequestHeader('X-CSRF-TOKEN', '{{ csrf_token() }}');
                    
                    xhr.onload = function() {
                        var json;
                        if (xhr.status != 200) {
                            console.log('Error al subir el archivo. HTTP Error: ' + xhr.status);
                            return;
                        }
                        json = JSON.parse(xhr.responseText);
                        if (!json || typeof json.location != 'string') {
                            console.log('Error al subir el archivo. Respuesta inválida: ' + xhr.responseText);
                            return;
                        }
                        callback(json.location, {alt: file.name});
                    };
                    
                    formData = new FormData();
                    formData.append('file', file);
                    
                    xhr.send(formData);
                };
                reader.readAsDataURL(file);
            };
            
            input.click();
        },
        // Considera añadir un skin de modo oscuro para TinyMCE
        // skin: (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'oxide-dark' : 'oxide'),
        // content_css: (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'default')
        // Puede que necesites instalar skins de modo oscuro o configurarlos
    });
</script>
@endpush
