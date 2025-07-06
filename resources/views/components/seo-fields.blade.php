{{--
============================================================================
Componente Campos SEO - ZapCMS
============================================================================

Este componente proporciona un conjunto completo de campos para la optimización
SEO de posts y páginas. Incluye campos para metadatos, contadores de caracteres,
vista previa de resultados de búsqueda (SERP) y validación en tiempo real,
facilitando la optimización para motores de búsqueda.

Funcionalidades principales:
- Campos SEO completos (title, description, image, robots)
- Contadores de caracteres en tiempo real
- Vista previa SERP interactiva
- Validación de longitud de campos
- Valores por defecto inteligentes
- Soporte para modo oscuro
- Integración con modelos existentes

Campos incluidos:
- Meta Title: Título SEO (máximo 60 caracteres)
- Meta Description: Descripción SEO (máximo 160 caracteres)
- Meta Image: Imagen para redes sociales (1200x630px)
- Meta Robots: Directivas para motores de búsqueda

Propiedades disponibles:
- model: object opcional - Modelo con datos SEO existentes

Características técnicas:
- JavaScript vanilla para interactividad
- Contadores de caracteres dinámicos
- Vista previa SERP en tiempo real
- Validación visual de límites
- Componentes Blade reutilizables
- Responsive design completo

Vista previa SERP:
- Título clickeable en azul
- URL en verde con dominio actual
- Descripción en gris
- Actualización en tiempo real
- Simulación realista de Google

Contadores de caracteres:
- Meta Title: 0/60 caracteres
- Meta Description: 0/160 caracteres
- Cambio de color al exceder límites
- Actualización en tiempo real

Meta Robots opciones:
- Por defecto: Índice si publicado
- index, follow: Indexar y seguir enlaces
- noindex, follow: No indexar, seguir enlaces
- index, nofollow: Indexar, no seguir enlaces
- noindex, nofollow: No indexar, no seguir enlaces

Casos de uso:
- Optimización SEO de posts
- Configuración de metadatos de páginas
- Optimización para redes sociales
- Control de indexación
- Mejora de CTR en resultados

Integración con modelos:
- Carga valores existentes automáticamente
- Compatible con Post y Page models
- Soporte para old() values
- Validación Laravel integrada

JavaScript funcionalidades:
- Actualización de contadores en tiempo real
- Vista previa SERP dinámica
- Validación visual de límites
- Sincronización con título principal
- Event listeners optimizados

Responsive design:
- Layout adaptativo móvil/desktop
- Campos optimizados para touch
- Contadores visibles en móviles
- Vista previa responsive

Validación incluida:
- Límites de caracteres
- Formato de URLs de imagen
- Opciones válidas de robots
- Mensajes de error específicos

Optimizaciones SEO:
- Límites basados en mejores prácticas
- Sugerencias de uso
- Valores por defecto inteligentes
- Generación automática si está vacío

@package resources/views/components
@author Luis Cajigas
@version 1.0
@framework JavaScript, Tailwind CSS
@seo Optimización completa incluida
============================================================================
--}}

@props(['model' => null])

<div class="mt-6 p-4 border rounded-lg border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-800">
    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">
        {{ __('SEO') }}
        <span class="text-sm font-normal text-gray-500 dark:text-gray-400 ml-2">{{ __('Optimización para motores de búsqueda') }}</span>
    </h3>

    <!-- Meta Title -->
    <div class="mb-4">
        <x-input-label for="meta_title" :value="__('Meta Title')" />
        <div class="flex items-center">
            <x-text-input id="meta_title" class="block mt-1 w-full" type="text" name="meta_title" 
                :value="old('meta_title', $model?->meta_title)" maxlength="60" />
            <span id="meta_title_counter" class="ml-2 text-sm text-gray-500 dark:text-gray-400 min-w-[4rem] text-right">
                0/60
            </span>
        </div>
        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
            {{ __('Máximo 60 caracteres. Si se deja en blanco, se usará el título.') }}
        </p>
        <x-input-error :messages="$errors->get('meta_title')" class="mt-2" />
    </div>

    <!-- Meta Description -->
    <div class="mb-4">
        <x-input-label for="meta_description" :value="__('Meta Description')" />
        <div class="flex items-start">
            <textarea id="meta_description" name="meta_description" 
                class="border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full" 
                rows="3" maxlength="160">{{ old('meta_description', $model?->meta_description) }}</textarea>
            <span id="meta_description_counter" class="ml-2 text-sm text-gray-500 dark:text-gray-400 min-w-[4rem] text-right mt-1">
                0/160
            </span>
        </div>
        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
            {{ __('Máximo 160 caracteres. Si se deja en blanco, se generará automáticamente del contenido.') }}
        </p>
        <x-input-error :messages="$errors->get('meta_description')" class="mt-2" />
    </div>

    <!-- Meta Image -->
    <div class="mb-4">
        <x-input-label for="meta_image" :value="__('Imagen para redes sociales (1200x630px)')" />
        <x-text-input id="meta_image" class="block mt-1 w-full" type="text" name="meta_image" 
            :value="old('meta_image', $model?->meta_image)" placeholder="/images/ejemplo.jpg" />
        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
            {{ __('URL relativa a la imagen. Tamaño recomendado: 1200x630px. Si se deja en blanco, se usará la imagen destacada.') }}
        </p>
        <x-input-error :messages="$errors->get('meta_image')" class="mt-2" />
    </div>

    <!-- Meta Robots -->
    <div class="mb-4">
        <x-input-label for="meta_robots" :value="__('Meta Robots')" />
        <select id="meta_robots" name="meta_robots" 
            class="border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 dark:text-gray-200 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full">
            <option value="" {{ old('meta_robots', $model?->meta_robots) === null ? 'selected' : '' }}>{{ __('Por defecto (índice si publicado)') }}</option>
            <option value="index, follow" {{ old('meta_robots', $model?->meta_robots) === 'index, follow' ? 'selected' : '' }}>{{ __('Indexar y seguir enlaces') }}</option>
            <option value="noindex, follow" {{ old('meta_robots', $model?->meta_robots) === 'noindex, follow' ? 'selected' : '' }}>{{ __('No indexar, seguir enlaces') }}</option>
            <option value="index, nofollow" {{ old('meta_robots', $model?->meta_robots) === 'index, nofollow' ? 'selected' : '' }}>{{ __('Indexar, no seguir enlaces') }}</option>
            <option value="noindex, nofollow" {{ old('meta_robots', $model?->meta_robots) === 'noindex, nofollow' ? 'selected' : '' }}>{{ __('No indexar, no seguir enlaces') }}</option>
        </select>
        <x-input-error :messages="$errors->get('meta_robots')" class="mt-2" />
    </div>

    <!-- Vista previa SERP -->
    <div class="mt-6 p-4 border rounded-lg border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700">
        <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">{{ __('Vista previa en resultados de búsqueda') }}</h4>
        <div id="serp-preview" class="font-sans">
            <div id="serp-title" class="text-blue-600 dark:text-blue-400 text-xl mb-1 cursor-pointer hover:underline"></div>
            <div id="serp-url" class="text-green-700 dark:text-green-500 text-sm mb-1"></div>
            <div id="serp-description" class="text-gray-600 dark:text-gray-300 text-sm"></div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Contadores de caracteres
        const metaTitle = document.getElementById('meta_title');
        const metaTitleCounter = document.getElementById('meta_title_counter');
        const metaDescription = document.getElementById('meta_description');
        const metaDescriptionCounter = document.getElementById('meta_description_counter');
        
        // SERP Preview
        const serpTitle = document.getElementById('serp-title');
        const serpUrl = document.getElementById('serp-url');
        const serpDescription = document.getElementById('serp-description');
        const pageTitle = document.getElementById('title');
        
        // Función para actualizar contador
        function updateCounter(input, counter, maxLength) {
            const count = input.value.length;
            counter.textContent = `${count}/${maxLength}`;
            
            if (count > maxLength) {
                counter.classList.add('text-red-600', 'dark:text-red-400');
                counter.classList.remove('text-gray-500', 'dark:text-gray-400');
            } else {
                counter.classList.remove('text-red-600', 'dark:text-red-400');
                counter.classList.add('text-gray-500', 'dark:text-gray-400');
            }
        }
        
        // Función para actualizar vista previa SERP
        function updateSerpPreview() {
            // Título para SERP
            const titleValue = metaTitle.value || (pageTitle ? pageTitle.value : '');
            serpTitle.textContent = titleValue || '{{ $model?->title ?? "Título de la página" }}';
            
            // URL para SERP
            serpUrl.textContent = window.location.origin + '/{{ isset($model) && $model ? ($model->slug ?? "pagina") : "pagina" }}';
            
            // Description para SERP
            serpDescription.textContent = metaDescription.value || '{{ $model?->generateMetaDescription(160) ?? "Descripción de la página que se generará automáticamente del contenido. Esta descripción ayuda a los usuarios a entender el contenido de la página antes de hacer clic." }}';
        }
        
        // Inicializar contadores
        if (metaTitle && metaTitleCounter) {
            updateCounter(metaTitle, metaTitleCounter, 60);
            metaTitle.addEventListener('input', function() {
                updateCounter(this, metaTitleCounter, 60);
                updateSerpPreview();
            });
        }
        
        if (metaDescription && metaDescriptionCounter) {
            updateCounter(metaDescription, metaDescriptionCounter, 160);
            metaDescription.addEventListener('input', function() {
                updateCounter(this, metaDescriptionCounter, 160);
                updateSerpPreview();
            });
        }
        
        // Inicializar vista previa SERP
        updateSerpPreview();
        
        // Actualizar vista previa cuando cambia el título principal
        if (pageTitle) {
            pageTitle.addEventListener('input', updateSerpPreview);
        }
    });
</script>
@endpush
