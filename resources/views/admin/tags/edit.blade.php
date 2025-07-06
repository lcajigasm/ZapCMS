<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
            {{ __('admin.tags.edit.title') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 bg-green-100 border-l-4 border-green-500 text-green-700 p-4" role="alert">
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            <div class="bg-white dark:bg-gray-700 dark:border dark:border-gray-500 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 border-b border-gray-200 dark:border-gray-500">
                    <form method="POST" action="{{ route('admin.tags.update', $tag) }}">
                        @csrf
                        @method('PUT')

                        <!-- Name -->
                        <div class="mb-4">
                            <x-input-label for="name" :value="__('admin.tags.edit.name')" />
                            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name', $tag->name)" required autofocus />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <!-- Slug -->
                        <div class="mb-4">
                            <x-input-label for="slug" :value="__('admin.tags.edit.slug')" />
                            <x-text-input id="slug" class="block mt-1 w-full" type="text" name="slug" :value="old('slug', $tag->slug)" required />
                            <x-input-error :messages="$errors->get('slug')" class="mt-2" />
                            <p class="text-sm text-gray-500 dark:text-gray-300 mt-1">{{ __('admin.tags.edit.slug_help') }}</p>
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <a href="{{ route('admin.tags.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-800 uppercase tracking-widest hover:bg-gray-300 active:bg-gray-300 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150 mr-2">
                                {{ __('admin.tags.edit.cancel') }}
                            </a>
                            <x-primary-button>
                                {{ __('admin.tags.edit.update') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const nameInput = document.getElementById('name');
            const slugInput = document.getElementById('slug');
            let originalSlug = slugInput.value;
            
            nameInput.addEventListener('input', function() {
                // Solo actualizar slug si no ha sido cambiado manualmente
                if (slugInput.value === originalSlug) {
                    // Convertir nombre a formato slug
                    slugInput.value = nameInput.value
                        .toLowerCase()
                        .replace(/\s+/g, '-')           // Reemplazar espacios con -
                        .replace(/[^\w\-]+/g, '')       // Eliminar todos los caracteres no alfanuméricos
                        .replace(/\-\-+/g, '-')         // Reemplazar múltiples - con un solo -
                        .replace(/^-+/, '')             // Quitar - del inicio del texto
                        .replace(/-+$/, '');            // Quitar - del final del texto
                    originalSlug = slugInput.value;
                }
            });

            
            slugInput.addEventListener('input', function() {
                originalSlug = slugInput.value;
            });
        });
    </script>
    @endpush
</x-app-layout>
