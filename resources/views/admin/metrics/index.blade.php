<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('admin.metrics.index.title') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Filtro por fechas -->
            <div class="mb-6 bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
                    <form action="{{ route('admin.metrics.index') }}" method="GET" class="space-y-4 md:space-y-0 md:grid md:grid-cols-12 md:gap-4 items-end">
                        <div class="col-span-4">
                            <x-input-label for="start_date" :value="__('admin.metrics.index.start_date')" />
                            <x-text-input id="start_date" type="date" name="start_date" :value="$startDate->format('Y-m-d')" class="mt-1 block w-full" />
                        </div>
                        <div class="col-span-4">
                            <x-input-label for="end_date" :value="__('admin.metrics.index.end_date')" />
                            <x-text-input id="end_date" type="date" name="end_date" :value="$endDate->format('Y-m-d')" class="mt-1 block w-full" />
                        </div>
                        <div class="col-span-4 flex justify-end space-x-2">
                            <x-primary-button>
                                {{ __('admin.metrics.index.filter') }}
                            </x-primary-button>
                            <a href="{{ route('admin.metrics.export', request()->query()) }}" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:bg-green-700 active:bg-green-900 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                {{ __('admin.metrics.index.export_csv') }}
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Resumen de métricas -->
            <div class="mb-6 grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- Total de visitas -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 flex flex-col items-center">
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-2">{{ __('admin.metrics.index.total_visits') }}</h3>
                        <p class="text-3xl font-bold text-indigo-600 dark:text-indigo-400">{{ number_format($totalVisits) }}</p>
                    </div>
                </div>
                
                <!-- Visitas únicas -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 flex flex-col items-center">
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-2">{{ __('admin.metrics.index.unique_visits') }}</h3>
                        <p class="text-3xl font-bold text-indigo-600 dark:text-indigo-400">{{ number_format($uniqueVisits) }}</p>
                    </div>
                </div>
                
                <!-- Tiempo medio de visita -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 flex flex-col items-center">
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-2">{{ __('admin.metrics.index.average_visit_time') }}</h3>
                        <p class="text-3xl font-bold text-indigo-600 dark:text-indigo-400">
                            @if($avgDuration)
                                {{ floor($avgDuration / 60) }}m {{ round($avgDuration % 60) }}s
                            @else
                                0m 0s
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            <!-- Distribución por dispositivos -->
            <div class="mb-6 bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4">{{ __('admin.metrics.index.device_distribution') }}</h3>
                    <div class="grid grid-cols-3 gap-4 text-center">
                        <div>
                            <p class="text-gray-600 dark:text-gray-400">{{ __('admin.metrics.index.desktop') }}</p>
                            <p class="text-2xl font-semibold text-indigo-600 dark:text-indigo-400">
                                {{ $deviceStats['desktop']->total ?? 0 }}
                            </p>
                        </div>
                        <div>
                            <p class="text-gray-600 dark:text-gray-400">{{ __('admin.metrics.index.mobile') }}</p>
                            <p class="text-2xl font-semibold text-indigo-600 dark:text-indigo-400">
                                {{ $deviceStats['phone']->total ?? 0 }}
                            </p>
                        </div>
                        <div>
                            <p class="text-gray-600 dark:text-gray-400">{{ __('admin.metrics.index.tablet') }}</p>
                            <p class="text-2xl font-semibold text-indigo-600 dark:text-indigo-400">
                                {{ $deviceStats['tablet']->total ?? 0 }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Páginas más visitadas -->
            <div class="mb-6 bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4">{{ __('admin.metrics.index.top_pages') }}</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        {{ __('admin.metrics.index.page_title') }}
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        {{ __('admin.metrics.index.visits') }}
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        {{ __('admin.metrics.index.average_time') }}
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        {{ __('admin.metrics.index.actions') }}
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                @forelse ($topPages as $page)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                            <div class="truncate max-w-xs">{{ $page->title }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                            {{ number_format($page->visit_count) }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                            @if($page->avg_duration)
                                                {{ floor($page->avg_duration / 60) }}m {{ round($page->avg_duration % 60) }}s
                                            @else
                                                0m 0s
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                            <a href="/admin/metrics/page/{{ $page->visitable_id }}" class="inline-flex items-center px-3 py-1 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                                {{ __('admin.metrics.index.view_details') }}
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-4 text-center text-sm text-gray-500 dark:text-gray-400">
                                            {{ __('admin.metrics.index.no_data_available') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- URLs más visitadas (que no son páginas o posts específicos) -->
            <div class="mb-6 bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4">{{ __('admin.metrics.index.top_urls') }}</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        {{ __('admin.metrics.index.url') }}
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        {{ __('admin.metrics.index.visits') }}
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        {{ __('admin.metrics.index.average_time_lower') }}
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        {{ __('admin.metrics.index.actions') }}
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                @forelse ($topUrls as $url)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                            <div class="truncate max-w-xs">{{ $url->url }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                            {{ number_format($url->visit_count) }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                            @if($url->avg_duration)
                                                {{ floor($url->avg_duration / 60) }}m {{ round($url->avg_duration % 60) }}s
                                            @else
                                                0m 0s
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                            <a href="/admin/metrics/page/{{ md5($url->url) }}" class="inline-flex items-center px-3 py-1 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                                {{ __('admin.metrics.index.view_details') }}
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-4 text-center text-sm text-gray-500 dark:text-gray-400">
                                            {{ __('admin.metrics.index.no_data_available') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Posts más visitados -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4">{{ __('admin.metrics.index.top_posts') }}</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        {{ __('admin.metrics.index.post') }}
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        {{ __('admin.metrics.index.visits') }}
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        {{ __('admin.metrics.index.average_time') }}
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        {{ __('admin.metrics.index.actions') }}
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                @forelse ($topPosts as $post)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                            {{ $post->title }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                            {{ number_format($post->visit_count) }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                            @if($post->avg_duration)
                                                {{ floor($post->avg_duration / 60) }}m {{ round($post->avg_duration % 60) }}s
                                            @else
                                                0m 0s
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                            <a href="/admin/metrics/post/{{ $post->visitable_id }}" class="inline-flex items-center px-3 py-1 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                                {{ __('admin.metrics.index.view_details') }}
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-4 text-center text-sm text-gray-500 dark:text-gray-400">
                                            {{ __('admin.metrics.index.no_data_available') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
