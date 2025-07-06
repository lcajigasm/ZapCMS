<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('admin.metrics.details.page_visits_title') }}
            </h2>
            <a href="{{ route('admin.metrics.index') }}" class="text-indigo-600 dark:text-indigo-400 hover:text-indigo-900 dark:hover:text-indigo-300 text-sm">
                &larr; {{ __('admin.metrics.details.back_to_metrics_lower') }}
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- URL e información general -->
            <div class="mb-6 bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4">{{ __('admin.metrics.details.url_information') }}</h3>
                    <div class="mb-4">
                        <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('admin.metrics.details.full_url') }}</p>
                        <p class="mb-4 text-indigo-600 dark:text-indigo-400 break-all">{{ $decodedUrl }}</p>
                    </div>
                    
                    <!-- Filtro por fechas -->
                    <form action="/admin/metrics/page/{{ md5($decodedUrl) }}" method="GET" class="space-y-4 md:space-y-0 md:grid md:grid-cols-12 md:gap-4 items-end">
                        <div class="col-span-4">
                            <x-input-label for="start_date" :value="__('admin.metrics.index.start_date')" />
                            <x-text-input id="start_date" type="date" name="start_date" :value="$startDate->format('Y-m-d')" class="mt-1 block w-full" />
                        </div>
                        <div class="col-span-4">
                            <x-input-label for="end_date" :value="__('admin.metrics.index.end_date')" />
                            <x-text-input id="end_date" type="date" name="end_date" :value="$endDate->format('Y-m-d')" class="mt-1 block w-full" />
                        </div>
                        <div class="col-span-4 flex justify-end">
                            <x-primary-button>
                                {{ __('admin.metrics.index.filter') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Estadísticas de visitas -->
            <div class="mb-6 bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4">{{ __('admin.metrics.details.visit_statistics') }}</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                        <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('admin.metrics.index.total_visits') }}</p>
                            <p class="text-2xl font-bold text-indigo-600 dark:text-indigo-400">{{ number_format($totalVisits) }}</p>
                        </div>
                        <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('admin.metrics.index.unique_visits') }}</p>
                            <p class="text-2xl font-bold text-indigo-600 dark:text-indigo-400">{{ number_format($uniqueVisits) }}</p>
                        </div>
                        <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('admin.metrics.index.average_visit_time') }}</p>
                            <p class="text-2xl font-bold text-indigo-600 dark:text-indigo-400">
                                @if($avgDuration)
                                    {{ floor($avgDuration / 60) }}m {{ round($avgDuration % 60) }}s
                                @else
                                    0m 0s
                                @endif
                            </p>
                        </div>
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
                            <p class="text-3xl font-bold text-indigo-600 dark:text-indigo-400">
                                {{ $deviceStats['desktop'] ?? 0 }}
                            </p>
                        </div>
                        <div>
                            <p class="text-gray-600 dark:text-gray-400">{{ __('admin.metrics.index.mobile') }}</p>
                            <p class="text-3xl font-bold text-indigo-600 dark:text-indigo-400">
                                {{ $deviceStats['phone'] ?? 0 }}
                            </p>
                        </div>
                        <div>
                            <p class="text-gray-600 dark:text-gray-400">{{ __('admin.metrics.index.tablet') }}</p>
                            <p class="text-3xl font-bold text-indigo-600 dark:text-indigo-400">
                                {{ $deviceStats['tablet'] ?? 0 }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Historial de visitas -->
            <div class="mb-6 bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4">{{ __('admin.metrics.details.visit_history') }}</h3>
                    
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        {{ __('admin.metrics.details.date_time_lower') }}
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        {{ __('admin.metrics.details.device') }}
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        {{ __('admin.metrics.details.duration') }}
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        {{ __('admin.metrics.details.actions') }}
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                @forelse ($visits as $visit)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                            {{ $visit->visited_at->format('d/m/Y H:i:s') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800 dark:bg-blue-800 dark:text-blue-100">
                                                {{ ucfirst($visit->device_type) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                            @if($visit->duration_seconds > 0)
                                                {{ floor($visit->duration_seconds / 60) }}m {{ $visit->duration_seconds % 60 }}s
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                            <a href="/admin/metrics/visit/{{ $visit->id }}" class="inline-flex items-center px-3 py-1 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                                {{ __('admin.metrics.details.view_details') }}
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
