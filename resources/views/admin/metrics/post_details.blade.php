<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                {{ __('admin.metrics.details.title') }}
            </h2>
            <a href="{{ route('admin.metrics.index') }}" class="text-sm text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300 transition-default">
                &larr; {{ __('admin.metrics.details.back_to_metrics') }}
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Información del post -->
            <div class="card mb-6">
                <div class="p-6">
                    <h3 class="stats-title mb-4">{{ __('admin.metrics.details.post_information') }}</h3>
                    <div class="mb-4">
                        <p class="form-label">{{ __('admin.metrics.details.title_label') }}</p>
                        <p class="mb-4 text-xl font-bold text-gray-800 dark:text-gray-200">{{ $post->title }}</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                        <div>
                            <p class="form-label">{{ __('admin.metrics.details.author_label') }}</p>
                            <p class="font-medium text-gray-800 dark:text-gray-200">{{ $post->user->name ?? __('admin.metrics.details.unknown') }}</p>
                        </div>
                        
                        <div>
                            <p class="form-label">{{ __('admin.metrics.details.category_label') }}</p>
                            <p class="font-medium text-gray-800 dark:text-gray-200">{{ $post->category->name ?? __('admin.metrics.details.no_category') }}</p>
                        </div>
                        
                        <div>
                            <p class="form-label">{{ __('admin.metrics.details.published_date_label') }}</p>
                            <p class="font-medium text-gray-800 dark:text-gray-200">{{ $post->published_at ? $post->published_at->format('d/m/Y') : __('admin.metrics.details.not_published') }}</p>
                        </div>
                    </div>
                    
                    <!-- Filtro por fechas -->
                    <div class="mt-6 border-t border-gray-200 dark:border-gray-700 pt-4">
                        <form action="{{ route('admin.metrics.post_details', ['post' => $post->id]) }}" method="GET" class="space-y-4">
                            <div class="grid grid-cols-12 gap-4 items-end">
                                <div class="col-span-5">
                                    <x-input-label for="start_date" :value="__('admin.metrics.index.start_date')" class="mb-1" />
                                    <x-text-input id="start_date" type="date" name="start_date" :value="$startDate->format('Y-m-d')" class="form-input" />
                                </div>
                                <div class="col-span-5">
                                    <x-input-label for="end_date" :value="__('admin.metrics.index.end_date')" class="mb-1" />
                                    <x-text-input id="end_date" type="date" name="end_date" :value="$endDate->format('Y-m-d')" class="form-input" />
                                </div>
                                <div class="col-span-2 flex justify-end">
                                    <button type="submit" class="btn-primary w-full">
                                        {{ __('admin.metrics.index.filter') }}
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Resumen de métricas para este post -->
            <div class="mb-6 grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- Total de visitas -->
                <div class="stats-card">
                    <div class="stats-card-content">
                        <h3 class="stats-title">{{ __('admin.metrics.details.total_visits') }}</h3>
                        <p class="stats-value">{{ number_format($totalVisits) }}</p>
                    </div>
                </div>
                
                <!-- Visitas únicas -->
                <div class="stats-card">
                    <div class="stats-card-content">
                        <h3 class="stats-title">{{ __('admin.metrics.details.unique_visits') }}</h3>
                        <p class="stats-value">{{ number_format($uniqueVisits) }}</p>
                    </div>
                </div>
                
                <!-- Tiempo medio de visita -->
                <div class="stats-card">
                    <div class="stats-card-content">
                        <h3 class="stats-title">{{ __('admin.metrics.details.average_visit_time') }}</h3>
                        <p class="stats-value">
                            @if($avgDuration)
                                {{ floor($avgDuration / 60) }}m {{ round($avgDuration % 60) }}s
                            @else
                                0m 0s
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            <!-- Sección de gráficos y estadísticas -->
            <div class="mb-6 grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- Distribución de navegadores -->
                <div class="card">
                    <div class="p-6">
                        <h3 class="stats-title">{{ __('admin.metrics.details.browsers') }}</h3>
                        <div class="space-y-3">
                            @forelse($browsers as $browser)
                                <div>
                                    <div class="flex justify-between mb-1">
                                        <span class="device-type">{{ $browser->browser ?: __('admin.metrics.details.unknown') }}</span>
                                        <span class="font-medium text-gray-700 dark:text-gray-300">{{ $browser->total }}</span>
                                    </div>
                                    <div class="progress-bar">
                                        <div class="progress-bar-fill" x-bind:style="{width: '{{ ($browser->total / max($totalVisits, 1)) * 100 }}%'}"></div>
                                    </div>
                                </div>
                            @empty
                                <p class="no-data">{{ __('admin.metrics.index.no_data_available') }}</p>
                            @endforelse
                        </div>
                    </div>
                </div>
                
                <!-- Distribución de sistemas operativos -->
                <div class="card">
                    <div class="p-6">
                        <h3 class="stats-title">{{ __('admin.metrics.details.operating_systems') }}</h3>
                        <div class="space-y-3">
                            @forelse($operatingSystems as $os)
                                <div>
                                    <div class="flex justify-between mb-1">
                                        <span class="device-type">{{ $os->operating_system ?: __('admin.metrics.details.unknown') }}</span>
                                        <span class="font-medium text-gray-700 dark:text-gray-300">{{ $os->total }}</span>
                                    </div>
                                    <div class="progress-bar">
                                        <div class="progress-bar-fill" x-bind:style="{width: '{{ ($os->total / max($totalVisits, 1)) * 100 }}%'}"></div>
                                    </div>
                                </div>
                            @empty
                                <p class="no-data">{{ __('admin.metrics.index.no_data_available') }}</p>
                            @endforelse
                        </div>
                    </div>
                </div>
                
                <!-- Distribución de dispositivos -->
                <div class="card">
                    <div class="p-6">
                        <h3 class="stats-title">{{ __('admin.metrics.details.devices') }}</h3>
                        <div class="space-y-3">
                            @forelse($deviceTypes as $device)
                                <div>
                                    <div class="flex justify-between mb-1">
                                        <span class="device-type">
                                            @if($device->device_type == 'desktop')
                                                {{ __('admin.metrics.index.desktop') }}
                                            @elseif($device->device_type == 'phone')
                                                {{ __('admin.metrics.index.mobile') }}
                                            @elseif($device->device_type == 'tablet')
                                                {{ __('admin.metrics.index.tablet') }}
                                            @else
                                                {{ $device->device_type ?: __('admin.metrics.details.unknown') }}
                                            @endif
                                        </span>
                                        <span class="font-medium text-gray-700 dark:text-gray-300">{{ $device->total }}</span>
                                    </div>
                                    <div class="progress-bar">
                                        <div class="progress-bar-fill" x-bind:style="{width: '{{ ($device->total / max($totalVisits, 1)) * 100 }}%'}"></div>
                                    </div>
                                </div>
                            @empty
                                <p class="no-data">{{ __('admin.metrics.index.no_data_available') }}</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Historial de visitas -->
            <div class="card">
                <div class="p-6">
                    <h3 class="stats-title mb-4">{{ __('admin.metrics.details.visit_history') }}</h3>
                    <div class="overflow-x-auto">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th scope="col">
                                        {{ __('admin.metrics.details.date_time') }}
                                    </th>
                                    <th scope="col">
                                        {{ __('admin.metrics.details.ip') }}
                                    </th>
                                    <th scope="col">
                                        {{ __('admin.metrics.details.browser') }}
                                    </th>
                                    <th scope="col">
                                        {{ __('admin.metrics.details.device') }}
                                    </th>
                                    <th scope="col">
                                        {{ __('admin.metrics.details.time') }}
                                    </th>
                                    <th scope="col" class="text-right">
                                        {{ __('admin.metrics.details.actions') }}
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($visits as $visit)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-default">
                                        <td class="table-cell">
                                            {{ $visit->created_at->format('d/m/Y H:i:s') }}
                                        </td>
                                        <td class="table-cell text-gray-500 dark:text-gray-400">
                                            {{ $visit->ip_address }}
                                        </td>
                                        <td class="table-cell">
                                            {{ $visit->browser ?: 'N/A' }}
                                        </td>
                                        <td class="table-cell text-gray-500 dark:text-gray-400">
                                            @if($visit->device_type == 'desktop')
                                                {{ __('admin.metrics.index.desktop') }}
                                            @elseif($visit->device_type == 'phone')
                                                {{ __('admin.metrics.index.mobile') }}
                                            @elseif($visit->device_type == 'tablet')
                                                {{ __('admin.metrics.index.tablet') }}
                                            @else
                                                {{ $visit->device_type ?: 'N/A' }}
                                            @endif
                                        </td>
                                        <td class="table-cell font-medium">
                                            @if($visit->duration_seconds)
                                                {{ gmdate('i\m s\s', $visit->duration_seconds) }}
                                            @else
                                                N/A
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <a href="#" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300 transition-default">
                                                {{ __('admin.metrics.details.view_details') }}
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-4 text-center">
                                            <p class="no-data">{{ __('admin.metrics.details.no_visits_recorded') }}</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Paginación -->
                    <div class="mt-4">
                        {{ $visits->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
