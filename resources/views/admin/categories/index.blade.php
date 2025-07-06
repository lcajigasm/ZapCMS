<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
                {{ __('admin.categories.index.title') }}
            </h2>
            <a href="{{ route('admin.categories.create') }}">
                <x-primary-button>
                    {{ __('admin.categories.index.new_category') }}
                </x-primary-button>
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <x-success-alert :message="session('success')" />
            @endif

            @if (session('error'))
                <x-error-alert :message="session('error')" />
            @endif

            <div class="bg-white dark:bg-gray-700 dark:border dark:border-gray-500 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 border-b border-gray-200 dark:border-gray-500">
                    <x-search-input 
                        :placeholder="__('admin.categories.index.search_placeholder')" 
                        :query="$query ?? ''"
                        class="mb-4"
                    />
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-500">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">{{ __('admin.categories.index.columns.name') }}</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">{{ __('admin.categories.index.columns.slug') }}</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">{{ __('admin.categories.index.columns.posts') }}</th>
                                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">{{ __('admin.categories.index.columns.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-700 divide-y divide-gray-200 dark:divide-gray-500">
                                @foreach ($categories as $category)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $category->name }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-500 dark:text-gray-200">{{ $category->slug }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-500 dark:text-gray-200">{{ $category->posts_count }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <div class="flex justify-end space-x-2">
                                                <a href="{{ route('blog.category', $category) }}" target="_blank">
                                                    <x-view-button class="!py-1 !px-2 !text-xs">
                                                        {{ __('admin.categories.index.actions.view') }}
                                                    </x-view-button>
                                                </a>
                                                
                                                <a href="{{ route('admin.categories.edit', $category) }}">
                                                    <x-secondary-button type="button" class="!py-1 !px-2 !text-xs">
                                                        {{ __('admin.categories.index.actions.edit') }}
                                                    </x-secondary-button>
                                                </a>
                                                
                                                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="inline" onsubmit="return confirm(this.getAttribute('data-confirm-message'))" data-confirm-message="{{ __('admin.categories.index.confirm_delete') }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <x-danger-button type="submit" class="!py-1 !px-2 !text-xs">
                                                        {{ __('admin.categories.index.actions.delete') }}
                                                    </x-danger-button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="mt-4">
                        {{ $categories->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
