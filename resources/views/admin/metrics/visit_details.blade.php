<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Detalles de Visita') }}
            </h2>
            <div>
                @if($visit->visitable_type == 'App\Models\Post')
                    <a href="/admin/metrics/post/{{ $visit->visitable_id }}" class="text-indigo-600 dark:text-indigo-400 hover:text-indigo-900 dark:hover:text-indigo-300 text-sm mr-4">
                        &larr; {{ __('Volver a detalles de post') }}
                    </a>
                @else
                    <a href="/admin/metrics/page/{{ md5($visit->url) }}" class="text-indigo-600 dark:text-indigo-400 hover:text-indigo-900 dark:hover:text-indigo-300 text-sm mr-4">
                        &larr; {{ __('Volver a detalles de URL') }}
                    </a>
                @endif
                <a href="{{ route('admin.metrics.index') }}" class="text-indigo-600 dark:text-indigo-400 hover:text-indigo-900 dark:hover:text-indigo-300 text-sm">
                    &larr; {{ __('Volver a Métricas') }}
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Información general de la visita -->
            <div class="mb-6 bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4">{{ __('Información General') }}</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h4 class="font-semibold text-gray-700 dark:text-gray-300 mb-2">{{ __('Detalles de Visita') }}</h4>
                            
                            <div class="mb-4">
                                <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('URL Visitada:') }}</p>
                                <p class="mb-2 text-indigo-600 dark:text-indigo-400 break-all">{{ $visit->url }}</p>
                            </div>

                            <div class="mb-4">
                                <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('Fecha y Hora:') }}</p>
                                <p class="mb-2 font-medium text-gray-800 dark:text-gray-200">{{ $visit->visited_at->format('d/m/Y H:i:s') }}</p>
                            </div>

                            <div class="mb-4">
                                <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('Duración:') }}</p>
                                <p class="mb-2 font-medium text-gray-800 dark:text-gray-200">
                                    @if($visit->duration_seconds > 0)
                                        {{ floor($visit->duration_seconds / 60) }}m {{ $visit->duration_seconds % 60 }}s
                                    @else
                                        {{ __('No disponible') }}
                                    @endif
                                </p>
                            </div>

                            <div class="mb-4">
                                <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('Visita Única:') }}</p>
                                <p class="mb-2 font-medium text-gray-800 dark:text-gray-200">
                                    @if($visit->is_unique)
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800 dark:bg-green-800 dark:text-green-100">
                                            {{ __('Sí') }}
                                        </span>
                                    @else
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300">
                                            {{ __('No') }}
                                        </span>
                                    @endif
                                </p>
                            </div>

                            <div class="mb-4">
                                <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('URL de Referencia:') }}</p>
                                <p class="mb-2 font-medium text-gray-800 dark:text-gray-200 break-all">
                                    {{ $visit->referer_url ?: __('Directa') }}
                                </p>
                            </div>
                        </div>
                        
                        <div>
                            <h4 class="font-semibold text-gray-700 dark:text-gray-300 mb-2">{{ __('Detalles del Visitante') }}</h4>
                            
                            <div class="mb-4">
                                <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('Dirección IP:') }}</p>
                                <p class="mb-2 font-medium text-gray-800 dark:text-gray-200">{{ $visit->ip_address }}</p>
                            </div>

                            <div class="mb-4">
                                <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('Navegador:') }}</p>
                                <p class="mb-2 font-medium text-gray-800 dark:text-gray-200">
                                    {{ $visit->browser }} {{ $visit->browser_version }}
                                </p>
                            </div>

                            <div class="mb-4">
                                <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('Sistema Operativo:') }}</p>
                                <p class="mb-2 font-medium text-gray-800 dark:text-gray-200">
                                    {{ $visit->operating_system }}
                                </p>
                            </div>

                            <div class="mb-4">
                                <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('Tipo de Dispositivo:') }}</p>
                                <p class="mb-2 font-medium text-gray-800 dark:text-gray-200">
                                    @if($visit->device_type == 'desktop')
                                        {{ __('Escritorio') }}
                                    @elseif($visit->device_type == 'phone')
                                        {{ __('Móvil') }}
                                    @elseif($visit->device_type == 'tablet')
                                        {{ __('Tablet') }}
                                    @else
                                        {{ $visit->device_type }}
                                    @endif
                                </p>
                            </div>

                            <div class="mb-4">
                                <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('Resolución de Pantalla:') }}</p>
                                <p class="mb-2 font-medium text-gray-800 dark:text-gray-200">
                                    @if($visit->screen_width && $visit->screen_height)
                                        {{ $visit->screen_width }}x{{ $visit->screen_height }}
                                    @else
                                        {{ __('No disponible') }}
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Datos adicionales del dispositivo -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4">{{ __('Datos Detallados del Dispositivo') }}</h3>
                    
                    @if($visit->device_data)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                <thead class="bg-gray-50 dark:bg-gray-700">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                            {{ __('Propiedad') }}
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                            {{ __('Valor') }}
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                    @foreach($visit->device_data as $key => $value)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                                {{ $key }}
                                            </td>
                                            <td class="px-6 py-4 text-sm text-gray-500 dark:text-gray-400">
                                                @if(is_array($value) || is_object($value))
                                                    <pre class="text-xs">{{ json_encode($value, JSON_PRETTY_PRINT) }}</pre>
                                                @elseif(is_bool($value))
                                                    {{ $value ? 'true' : 'false' }}
                                                @else
                                                    {{ $value }}
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-gray-500 dark:text-gray-400 text-sm">{{ __('No hay datos detallados disponibles para esta visita.') }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
