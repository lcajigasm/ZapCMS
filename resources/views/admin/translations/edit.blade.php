<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
             {{-- Traducir toda la cadena del encabezado con marcadores de posición --}}
            {{ __('Edit Translations for :lang/:file', ['lang' => $lang, 'file' => $file . '.php']) }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Contenedor principal --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-lg sm:rounded-xl">
                
                {{-- Header de la página --}}
                <div class="bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-gray-700 dark:to-gray-600 px-6 py-4 border-b border-gray-200 dark:border-gray-600">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                                Editar Traducciones
                            </h3>
                            <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">
                                {{ $lang }}/{{ $file }}.php
                            </p>
                        </div>
                        
                        {{-- Botón volver --}}
                        <a href="{{ route('admin.translations.index') }}">
                            <x-secondary-button type="button" class="inline-flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                                </svg>
                                {{ __('buttons.back_to_index') }}
                            </x-secondary-button>
                        </a>
                    </div>
                </div>

                <div class="p-6">
                    {{-- Mensajes de alerta --}}
                    @if(session('success'))
                        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg relative mb-6" role="alert">
                            <div class="flex items-center">
                                <svg class="h-5 w-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                <span class="font-medium">{{ session('success') }}</span>
                            </div>
                        </div>
                    @endif
                    
                    @if(session('error'))
                        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg relative mb-6" role="alert">
                            <div class="flex items-center">
                                <svg class="h-5 w-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span class="font-medium">{{ session('error') }}</span>
                            </div>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg relative mb-6" role="alert">
                            <div class="flex items-start">
                                <svg class="h-5 w-5 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <div>
                                    <strong class="font-semibold">Error en la validación:</strong>
                                    <ul class="list-disc list-inside mt-2 space-y-1">
                                        @foreach ($errors->all() as $error)
                                            <li class="text-sm">{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- Información contextual --}}
                    <div class="mb-6 p-4 bg-blue-50 dark:bg-blue-900/20 border-l-4 border-blue-400 rounded-r-lg">
                        <div class="flex items-start">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-500 mr-3 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <div>
                                <p class="text-sm text-blue-700 dark:text-blue-300 font-medium mb-1">
                                    Traducciones Anidadas
                                </p>
                                <p class="text-sm text-blue-600 dark:text-blue-400">
                                    Las claves con puntos (ej: <code class="bg-blue-100 dark:bg-blue-800 px-1.5 py-0.5 rounded text-xs font-mono">admin.posts.title</code>) representan traducciones anidadas. Ahora puedes editarlas directamente.
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Contenido del formulario --}}
                    @if (empty($flattenedTranslations))
                        <div class="text-center py-12">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 48 48">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M34 40h10v-4a6 6 0 00-10.712-3.714M34 40H14m20 0v-4a9.971 9.971 0 00-.712-3.714M14 40H4v-4a6 6 0 0110.712-3.714M14 40v-4a9.971 9.971 0 01.712-3.714M28 16a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                            <h3 class="mt-4 text-lg font-medium text-gray-900 dark:text-gray-100">
                                Archivo vacío
                            </h3>
                            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                                {{ __('Este archivo de idioma está vacío o no se pudo cargar correctamente.') }}
                            </p>
                        </div>
                    @else
                        <form action="{{ route('admin.translations.update', [$lang, $file]) }}" method="POST" class="space-y-6">
                            @csrf
                            
                            {{-- Barra de herramientas --}}
                            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                                    
                                    {{-- Buscador --}}
                                    <div class="flex-1 max-w-md">
                                        <input 
                                            type="text" 
                                            id="translation-search" 
                                            placeholder="Buscar claves de traducción..." 
                                            class="block w-full px-4 py-2.5 text-sm text-gray-900 bg-white border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                        />
                                    </div>

                                    {{-- Contador de traducciones --}}
                                    <div class="flex items-center">
                                        <div class="inline-flex items-center px-3 py-1.5 bg-white dark:bg-gray-600 border border-gray-200 dark:border-gray-500 rounded-md text-sm text-gray-600 dark:text-gray-300">
                                            <svg class="w-4 h-4 mr-2 text-gray-500 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                            </svg>
                                            <span id="visible-count" class="font-medium text-gray-900 dark:text-white">{{ count($flattenedTranslations) }}</span>
                                            <span class="mx-1 text-gray-400">/</span>
                                            <span class="text-gray-600 dark:text-gray-300">{{ count($flattenedTranslations) }}</span>
                                            <span class="ml-1 text-gray-600 dark:text-gray-300">traducciones</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Lista de traducciones --}}
                            <div class="space-y-3" id="translations-container">
                                @foreach ($flattenedTranslations as $key => $value)
                                    <div class="translation-item bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg p-4 hover:shadow-md transition-shadow duration-200">
                                        
                                        {{-- Header del campo --}}
                                        <div class="flex items-center justify-between mb-3">
                                            <label for="translations_{{ str_replace('.', '_', $key) }}" class="flex items-center space-x-2">
                                                @if(str_contains($key, '.'))
                                                    <div class="flex-shrink-0">
                                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                            </svg>
                                                            Anidada
                                                        </span>
                                                    </div>
                                                @else
                                                    <div class="flex-shrink-0">
                                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-700 dark:bg-gray-600 dark:text-gray-300">
                                                            Simple
                                                        </span>
                                                    </div>
                                                @endif
                                                
                                                <code class="bg-gray-100 dark:bg-gray-600 px-2 py-1 rounded font-mono text-xs text-gray-800 dark:text-gray-200 break-all">
                                                    {{ $key }}
                                                </code>
                                            </label>
                                            
                                            <div class="text-xs text-gray-500 dark:text-gray-400">
                                                {{ strlen($value) }} caracteres
                                            </div>
                                        </div>
                                        
                                        {{-- Campo de entrada --}}
                                        <div class="space-y-2">
                                            @if(strlen($value) > 100)
                                                <textarea 
                                                    id="translations_{{ str_replace('.', '_', $key) }}" 
                                                    name="translations[{{ $key }}]" 
                                                    rows="4" 
                                                    class="block w-full border-gray-300 dark:border-gray-500 dark:bg-gray-600 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-400 focus:ring-indigo-500 dark:focus:ring-indigo-400 rounded-lg shadow-sm resize-vertical text-sm"
                                                    placeholder="Ingresa la traducción aquí..."
                                                >{{ $value }}</textarea>
                                            @else
                                                <input 
                                                    type="text"
                                                    id="translations_{{ str_replace('.', '_', $key) }}" 
                                                    name="translations[{{ $key }}]" 
                                                    value="{{ $value }}"
                                                    class="block w-full border-gray-300 dark:border-gray-500 dark:bg-gray-600 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-400 focus:ring-indigo-500 dark:focus:ring-indigo-400 rounded-lg shadow-sm text-sm"
                                                    placeholder="Ingresa la traducción aquí..."
                                                />
                                            @endif
                                            <x-input-error :messages="$errors->get('translations.' . $key)" class="mt-1" />
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            {{-- Botones de acción fijos --}}
                            <div class="sticky bottom-0 bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-600 px-6 py-4 -mx-6 -mb-6 rounded-b-xl">
                                <div class="flex items-center justify-end space-x-3">
                                    <a href="{{ route('admin.translations.index') }}">
                                        <x-secondary-button type="button">
                                            {{ __('buttons.cancel') }}
                                        </x-secondary-button>
                                    </a>
                                    <x-primary-button type="submit" class="inline-flex items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                        {{ __('buttons.save_changes') }}
                                    </x-primary-button>
                                </div>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- JavaScript mejorado --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('translation-search');
            const translationsContainer = document.getElementById('translations-container');
            const visibleCountSpan = document.getElementById('visible-count');
            const translationItems = translationsContainer.querySelectorAll('.translation-item');
            const totalCount = translationItems.length;

            // Función de búsqueda mejorada
            function filterTranslations() {
                const searchTerm = searchInput.value.toLowerCase().trim();
                let visibleCount = 0;

                translationItems.forEach(function(item) {
                    const label = item.querySelector('label code');
                    const input = item.querySelector('input, textarea');
                    
                    const keyText = label ? label.textContent.toLowerCase() : '';
                    const valueText = input ? input.value.toLowerCase() : '';
                    
                    const isVisible = keyText.includes(searchTerm) || valueText.includes(searchTerm) || searchTerm === '';
                    
                    if (isVisible) {
                        item.style.display = 'block';
                        item.style.opacity = '1';
                        visibleCount++;
                    } else {
                        item.style.display = 'none';
                        item.style.opacity = '0';
                    }
                });

                visibleCountSpan.textContent = visibleCount;
                
                // Mostrar mensaje si no hay resultados
                const noResults = translationsContainer.querySelector('.no-results');
                if (visibleCount === 0 && searchTerm !== '') {
                    if (!noResults) {
                        const noResultsDiv = document.createElement('div');
                        noResultsDiv.className = 'no-results text-center py-8';
                        noResultsDiv.innerHTML = `
                            <div class="text-gray-400">
                                <svg class="mx-auto h-12 w-12 mb-4" fill="none" stroke="currentColor" viewBox="0 0 48 48">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                                <p class="text-lg font-medium">No se encontraron traducciones</p>
                                <p class="text-sm mt-1">Intenta con otros términos de búsqueda</p>
                            </div>
                        `;
                        translationsContainer.appendChild(noResultsDiv);
                    }
                } else if (noResults) {
                    noResults.remove();
                }
            }

            // Event listeners
            searchInput.addEventListener('input', filterTranslations);
            searchInput.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    this.value = '';
                    filterTranslations();
                    this.blur();
                }
            });

            // Focus en el campo de búsqueda con Ctrl+F
            document.addEventListener('keydown', function(e) {
                if ((e.ctrlKey || e.metaKey) && e.key === 'f') {
                    e.preventDefault();
                    searchInput.focus();
                }
            });
        });
    </script>
</x-app-layout> 