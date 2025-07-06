<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
            {{ __('admin.translations.index.title') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif

            <div class="bg-white dark:bg-gray-700 dark:border dark:border-gray-500 shadow-md rounded-lg overflow-hidden">
                @if (empty($languages))
                    <p class="text-gray-600 dark:text-gray-400">{{ __('admin.translations.index.no_languages') }}</p>
                    <p class="text-gray-600 dark:text-gray-300 mt-2">{{ __('admin.translations.index.ensure_publish') }}</p>
                @else
                    <div class="divide-y divide-gray-200 dark:divide-gray-500">
                        @foreach ($languages as $lang => $filesData)
                            <div class="p-6">
                                <h2 class="text-xl font-semibold mb-4 flex items-center text-gray-900 dark:text-gray-50">
                                    @if($lang === 'en')
                                        <span class="mr-3">🇬🇧</span>  {{ __('admin.translations.index.english') }} ({{ $lang }})
                                    @elseif($lang === 'es')
                                        <span class="mr-3">🇪🇸</span>  {{ __('admin.translations.index.spanish') }} ({{ $lang }})
                                    @else
                                        <span class="uppercase">{{ $lang }}</span>
                                    @endif
                                </h2>
                                @if (empty($filesData))
                                    <p class="text-gray-500 dark:text-gray-300">{{ __('admin.translations.index.no_files') }}</p>
                                @else
                                    <table class="min-w-full">
                                        <thead>
                                            <tr>
                                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">{{ __('admin.translations.index.columns.file') }}</th>
                                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">{{ __('admin.translations.index.columns.description') }}</th>
                                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">{{ __('admin.translations.index.columns.actions') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody class="bg-white dark:bg-gray-700 divide-y divide-gray-200 dark:divide-gray-500">
                                            @foreach ($filesData as $fileInfo)
                                                <tr>
                                                    <td class="px-4 py-2 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-gray-100">{{ $fileInfo['name'] }}.php</td>
                                                    <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-500 dark:text-gray-200">{{ $fileInfo['description'] }}</td>
                                                    <td class="px-4 py-2 whitespace-nowrap text-sm font-medium">
                                                        <a href="{{ route('admin.translations.edit', [$lang, $fileInfo['name']]) }}">
                                                            <x-secondary-button class="!py-1 !px-2 !text-xs">
                                                                {{ __('buttons.edit') }}
                                                            </x-secondary-button>
                                                        </a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout> 