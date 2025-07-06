<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('admin.seo.analyze.title') }}: {{ $post->title }}
            </h2>
            <div class="flex items-center space-x-3">
                <a href="{{ route('admin.posts.edit', $post) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                    {{ __('admin.seo.analyze.edit_post') }}
                </a>
                <a href="{{ route('admin.seo.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                    {{ __('admin.seo.analyze.back') }}
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    
                    <div class="mb-8">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">{{ __('admin.seo.analyze.serp_preview') }}</h3>
                        <div class="border border-gray-300 dark:border-gray-700 rounded-lg p-4 bg-white dark:bg-gray-900">
                            <h4 class="text-xl text-blue-700 dark:text-blue-400 mb-1">{{ $serpPreview['title'] }}</h4>
                            <p class="text-sm text-green-600 dark:text-green-400 mb-1">{{ $serpPreview['url'] }}</p>
                            <p class="text-sm text-gray-800 dark:text-gray-300">{{ $serpPreview['description'] }}</p>
                        </div>
                    </div>
                    
                    <!-- Formulario de Metadatos SEO -->
                    <div class="mb-8">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">{{ __('admin.seo.analyze.seo_metadata') }}</h3>
                        
                        <form method="POST" action="{{ route('admin.seo.update', $post) }}" class="space-y-4">
                            @csrf
                            @method('PATCH')
                            
                            <div>
                                <x-input-label for="meta_title" :value="__('admin.seo.analyze.meta_title')" />
                                <div class="mt-1 mb-1">
                                    <x-text-input id="meta_title" name="meta_title" type="text" class="mt-1 block w-full" :value="old('meta_title', $post->meta_title ?? $post->title)" />
                                </div>
                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                    {{ __('admin.seo.analyze.meta_title_recommendation') }} <span id="meta_title_count" class="font-medium">{{ strlen($post->meta_title ?? $post->title) }}</span>
                                </p>
                                <x-input-error class="mt-2" :messages="$errors->get('meta_title')" />
                            </div>
                            
                            <div>
                                <x-input-label for="meta_description" :value="__('admin.seo.analyze.meta_description')" />
                                <div class="mt-1 mb-1">
                                    <textarea id="meta_description" name="meta_description" rows="3" class="block w-full rounded-md shadow-sm border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600">{{ old('meta_description', $post->meta_description ?? $post->generateMetaDescription()) }}</textarea>
                                </div>
                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                    {{ __('admin.seo.analyze.meta_description_recommendation') }} <span id="meta_description_count" class="font-medium">{{ strlen($post->meta_description ?? $post->generateMetaDescription()) }}</span>
                                </p>
                                <x-input-error class="mt-2" :messages="$errors->get('meta_description')" />
                            </div>
                            
                            <div>
                                <x-input-label for="canonical_url" :value="__('admin.seo.analyze.canonical_url')" />
                                <div class="mt-1 mb-1">
                                    <x-text-input id="canonical_url" name="canonical_url" type="url" class="mt-1 block w-full" :value="old('canonical_url', $post->canonical_url)" />
                                </div>
                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                    {{ __('admin.seo.analyze.canonical_url_help') }}
                                </p>
                                <x-input-error class="mt-2" :messages="$errors->get('canonical_url')" />
                            </div>
                            
                            <div class="flex justify-end">
                                <x-primary-button>
                                    {{ __('admin.seo.analyze.save_changes') }}
                                </x-primary-button>
                            </div>
                        </form>
                    </div>
                    
                    <!-- URLs y Slugs -->
                    <div class="mb-8">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">{{ __('admin.seo.analyze.urls_title') }}</h3>
                        
                        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                            <div class="mb-4">
                                <h4 class="text-md font-medium text-gray-900 dark:text-gray-100">{{ __('admin.seo.analyze.current_url') }}</h4>
                                <p class="text-sm text-blue-600 dark:text-blue-400 break-all">
                                    <a href="{{ route('blog.show', $post) }}" target="_blank" class="hover:underline">
                                        {{ route('blog.show', $post) }}
                                    </a>
                                </p>
                            </div>
                            
                            @if(count($previousSlugs) > 0)
                                <div>
                                    <h4 class="text-md font-medium text-gray-900 dark:text-gray-100 mb-2">{{ __('admin.seo.analyze.previous_urls') }} <span class="text-xs text-gray-500">{{ __('admin.seo.analyze.with_auto_redirect') }}</span></h4>
                                    <ul class="space-y-1">
                                        @foreach($previousSlugs as $oldSlug)
                                            <li class="text-sm text-gray-600 dark:text-gray-400 break-all">
                                                {{ route('blog.show', $oldSlug) }}
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </div>
                    </div>
                    
                    <!-- Análisis de Contenido -->
                    <div>
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">{{ __('admin.seo.analyze.content_analysis') }}</h3>
                        
                        <div class="space-y-4">
                            @foreach($seoSuggestions as $suggestion)
                                @php
                                    // Definir clases base según el tipo de sugerencia
                                    $cardClasses = 'p-4 rounded-lg border ';
                                    
                                    switch($suggestion['type']) {
                                        case 'success':
                                            $cardClasses .= 'bg-green-50 dark:bg-green-900/20 border-green-200 dark:border-green-800';
                                            $iconColor = 'text-green-600 dark:text-green-400';
                                            $textColor = 'text-green-700 dark:text-green-300';
                                            break;
                                        case 'warning':
                                            $cardClasses .= 'bg-yellow-50 dark:bg-yellow-900/20 border-yellow-200 dark:border-yellow-800';
                                            $iconColor = 'text-yellow-600 dark:text-yellow-400';
                                            $textColor = 'text-yellow-700 dark:text-yellow-300';
                                            break;
                                        case 'info':
                                            $cardClasses .= 'bg-blue-50 dark:bg-blue-900/20 border-blue-200 dark:border-blue-800';
                                            $iconColor = 'text-blue-600 dark:text-blue-400';
                                            $textColor = 'text-blue-700 dark:text-blue-300';
                                            break;
                                        default:
                                            $cardClasses .= 'bg-gray-50 dark:bg-gray-700 border-gray-200 dark:border-gray-600';
                                            $iconColor = 'text-gray-600 dark:text-gray-400';
                                            $textColor = 'text-gray-700 dark:text-gray-300';
                                    }
                                @endphp
                                <div class="{{ $cardClasses }}">
                                    <div class="flex items-start">
                                        @php
                                            // Definimos el contenido del svg según el tipo
                                            $svgPath = '';
                                            if ($suggestion['type'] == 'success') {
                                                $svgPath = '<path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>';
                                            } elseif ($suggestion['type'] == 'warning') {
                                                $svgPath = '<path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>';
                                            } elseif ($suggestion['type'] == 'info') {
                                                $svgPath = '<path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2h-1V9a1 1 0 00-1-1z" clip-rule="evenodd"></path>';
                                            }
                                        @endphp
                                        @if(!empty($svgPath))
                                            <svg class="w-5 h-5 {{ $iconColor }} mt-0.5 mr-3" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                                {!! $svgPath !!}
                                            </svg>
                                        @endif
                                        <p class="text-sm {{ $textColor }}">
                                            {{ $suggestion['message'] }}
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
    
    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const metaTitle = document.getElementById('meta_title');
            const metaTitleCount = document.getElementById('meta_title_count');
            const metaDescription = document.getElementById('meta_description');
            const metaDescriptionCount = document.getElementById('meta_description_count');
            
            metaTitle.addEventListener('input', function() {
                metaTitleCount.textContent = this.value.length;
                updateCounterColor(metaTitleCount, this.value.length, 30, 60, 70);
            });
            
            metaDescription.addEventListener('input', function() {
                metaDescriptionCount.textContent = this.value.length;
                updateCounterColor(metaDescriptionCount, this.value.length, 120, 160, 170);
            });
            
            // Inicializar colores
            updateCounterColor(metaTitleCount, metaTitle.value.length, 30, 60, 70);
            updateCounterColor(metaDescriptionCount, metaDescription.value.length, 120, 160, 170);
            
            function updateCounterColor(element, length, min, optimal, max) {
                // Reiniciar clases
                element.classList.remove('text-red-500', 'text-yellow-500', 'text-green-500');
                
                if (length < min || length > max) {
                    element.classList.add('text-red-500');
                } else if (length >= min && length <= optimal) {
                    element.classList.add('text-green-500');
                } else {
                    element.classList.add('text-yellow-500');
                }
            }
        });
    </script>
    @endpush
</x-app-layout>
