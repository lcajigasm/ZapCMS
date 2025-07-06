{{--
============================================================================
Vista de Logs de API - ZapCMS
============================================================================

Esta vista proporciona una interfaz completa para visualizar y filtrar los
logs de actividad de la API del sistema. Permite a los administradores
monitorear el uso de la API, identificar patrones de acceso, detectar errores
y realizar auditorías de seguridad con filtros avanzados y paginación.

Funcionalidades principales:
- Visualización completa de logs de API
- Filtrado avanzado por múltiples criterios
- Tabla responsive con información detallada
- Paginación para grandes volúmenes de datos
- Códigos de estado con colores semánticos
- Información de usuarios y direcciones IP
- Rangos de fechas personalizables

Características técnicas:
- Layout de aplicación (x-app-layout)
- Formulario de filtros con GET method
- Tabla responsive con scroll horizontal
- Paginación Laravel integrada
- Colores dinámicos según método HTTP
- Manejo de errores con alertas
- Soporte completo para modo oscuro

Filtros disponibles:
- Método HTTP: GET, POST, PUT, PATCH, DELETE
- Código de estado: 200, 201, 204, 400, 401, 403, 404, 422, 500, 503
- Rango de fechas: desde/hasta con inputs date
- Usuario: Selector de todos los usuarios del sistema
- Reset de filtros con enlace directo

Información mostrada:
- Fecha y hora de la petición
- Método HTTP con colores distintivos
- Endpoint completo accedido
- Código de estado HTTP con colores semánticos
- Usuario autenticado o invitado
- Dirección IP del cliente

Estados visuales:
- Métodos HTTP con badges de colores:
  - GET: Azul (consulta)
  - POST: Verde (creación)
  - PUT/PATCH: Amarillo (actualización)
  - DELETE: Rojo (eliminación)
- Códigos de estado con colores semánticos
- Hover effects en filas de tabla

Casos de uso:
- Monitoreo de actividad de API
- Auditoría de seguridad
- Detección de errores y problemas
- Análisis de patrones de uso
- Investigación de incidentes
- Seguimiento de usuarios específicos

Filtrado avanzado:
- Combinación de múltiples filtros
- Persistencia de filtros en URL
- Reset rápido de todos los filtros
- Validación de rangos de fechas
- Filtro por usuario solo para administradores

Responsive design:
- Tabla con scroll horizontal en móviles
- Formulario de filtros adaptativo
- Grid responsive para campos de filtro
- Botones optimizados para touch
- Texto legible en todas las resoluciones

Integración con el sistema:
- Ruta: admin.api.logs
- Modelo: ApiLog personalizado
- Middleware: auth, admin
- Paginación automática
- Relaciones con User model

Manejo de errores:
- Alertas para errores de sistema
- Mensaje cuando no hay logs
- Validación de permisos
- Fallbacks para datos faltantes

Seguridad implementada:
- Validación de permisos de administrador
- Filtro de usuarios solo para admins
- Protección de datos sensibles
- Acceso controlado a logs

Optimizaciones:
- Paginación para rendimiento
- Índices en campos de filtro
- Consultas optimizadas
- Carga lazy de relaciones

@package resources/views/admin/api
@author Luis Cajigas
@version 1.0
@route /admin/api/logs
@middleware auth, admin
@framework Laravel, Tailwind CSS
============================================================================
--}}

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
            {{ __('admin.api_logs.index.title') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-medium mb-4">{{ __('admin.api_logs.index.description') }}</h3>

                    {{-- Mostrar mensaje de error si existe --}}
                    @if(isset($error))
                        <div class="mb-4 bg-red-100 dark:bg-red-900 border-l-4 border-red-500 text-red-700 dark:text-red-200 p-4" role="alert">
                            <p>{{ $error }}</p>
                        </div>
                    @endif

                    {{-- Filter Form --}}
                    <div class="mb-6 dark:bg-gray-800">
                        <form method="GET" action="{{ route('admin.api.logs') }}" class="bg-white dark:bg-gray-700 overflow-hidden shadow-sm sm:rounded-lg p-6 border-b border-gray-200 dark:border-gray-500">
                            <h4 class="font-medium text-lg mb-4 text-gray-800 dark:text-gray-200">{{ __('admin.api_logs.index.filters') }}</h4>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-4 mb-6">
                                <!-- Método HTTP -->
                                <div>
                                    <label for="method" class="block font-medium text-sm text-gray-700 dark:text-gray-300 mb-2">{{ __('admin.api_logs.index.method') }}</label>
                                    <select name="method" id="method" class="mt-1 block w-full py-2 px-3 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 dark:text-gray-200 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                        <option value="">{{ __('admin.api_logs.index.all_methods') }}</option>
                                        @foreach(['GET', 'POST', 'PUT', 'PATCH', 'DELETE'] as $httpMethod)
                                            <option value="{{ $httpMethod }}" {{ request('method') == $httpMethod ? 'selected' : '' }}>{{ $httpMethod }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Código de Estado -->
                                <div>
                                    <label for="status_code" class="block font-medium text-sm text-gray-700 dark:text-gray-300 mb-2">{{ __('admin.api_logs.index.status_code') }}</label>
                                    <select name="status_code" id="status_code" class="mt-1 block w-full py-2 px-3 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 dark:text-gray-200 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                        <option value="">{{ __('admin.api_logs.index.all_statuses') }}</option>
                                        @foreach([200, 201, 204, 400, 401, 403, 404, 422, 500, 503] as $statusCode)
                                            <option value="{{ $statusCode }}" {{ request('status_code') == $statusCode ? 'selected' : '' }}>{{ $statusCode }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                
                                <!-- Fecha desde -->
                                <div>
                                    <label for="date_from" class="block font-medium text-sm text-gray-700 dark:text-gray-300 mb-2">{{ __('admin.api_logs.index.date_range') }} - {{ __('common.from') }}</label>
                                    <input type="date" id="date_from" name="date_from" value="{{ request('date_from') }}" 
                                           class="mt-1 block w-full py-2 px-3 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 dark:text-gray-200 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                </div>
                                
                                <!-- Fecha hasta -->
                                <div>
                                    <label for="date_to" class="block font-medium text-sm text-gray-700 dark:text-gray-300 mb-2">{{ __('admin.api_logs.index.date_range') }} - {{ __('common.to') }}</label>
                                    <input type="date" id="date_to" name="date_to" value="{{ request('date_to') }}"
                                           class="mt-1 block w-full py-2 px-3 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 dark:text-gray-200 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                </div>
                                
                                <!-- Usuario (solo admins) -->
                                @can('viewAny', App\Models\User::class)
                                <div class="md:col-span-2">
                                    <label for="user_id" class="block font-medium text-sm text-gray-700 dark:text-gray-300 mb-2">{{ __('admin.api_logs.index.user') }}</label>
                                    <select name="user_id" id="user_id" class="mt-1 block w-full py-2 px-3 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 dark:text-gray-200 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                        <option value="">{{ __('admin.api_logs.index.all_users') }}</option>
                                        @foreach(\App\Models\User::orderBy('name')->get() as $user)
                                            <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @endcan
                            </div>
                            
                            <div class="flex items-center justify-end mt-4">
                                <a href="{{ route('admin.api.logs') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-md font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest hover:bg-gray-300 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150 mr-2">
                                    {{ __('admin.api_logs.index.reset_filters') }}
                                </a>
                                <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 dark:bg-indigo-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 dark:hover:bg-indigo-600 focus:bg-indigo-700 dark:focus:bg-indigo-600 active:bg-indigo-800 dark:active:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                                    {{ __('admin.api_logs.index.apply_filters') }}
                                </button>
                            </div>
                        </form>
                    </div>

                    @if($logs->isEmpty())
                        <p class="text-gray-500 dark:text-gray-400">{{ __('admin.api_logs.index.no_logs') }}</p>
                    @else
                        <div class="overflow-x-auto relative shadow-md sm:rounded-lg">
                            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                    <tr>
                                        <th scope="col" class="py-3 px-6">{{ __('admin.api_logs.index.columns.date') }}</th>
                                        <th scope="col" class="py-3 px-6">{{ __('admin.api_logs.index.columns.method') }}</th>
                                        <th scope="col" class="py-3 px-6">{{ __('admin.api_logs.index.columns.endpoint') }}</th>
                                        <th scope="col" class="py-3 px-6">{{ __('admin.api_logs.index.columns.status') }}</th>
                                        <th scope="col" class="py-3 px-6">{{ __('admin.api_logs.index.columns.user') }}</th>
                                        <th scope="col" class="py-3 px-6">{{ __('admin.api_logs.index.columns.ip') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($logs as $log)
                                        <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                            <td class="py-4 px-6">{{ $log->requested_at ? $log->requested_at->format('Y-m-d H:i:s') : __('common.not_available') }}</td>
                                            <td class="py-4 px-6">
                                                <span class="px-2 py-1 font-semibold leading-tight rounded-full {{ $log->method === 'GET' ? 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200' : 
                                                    ($log->method === 'POST' ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : 
                                                    ($log->method === 'PUT' || $log->method === 'PATCH' ? 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200' : 
                                                    'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200')) }}">
                                                    {{ $log->method }}
                                                </span>
                                            </td>
                                            <td class="py-4 px-6 break-all">{{ $log->endpoint }}</td>
                                            <td class="py-4 px-6">
                                                <span class="{{ $log->getStatusColorClass() }}">
                                                    {{ $log->status_code }}
                                                </span>
                                            </td>
                                            <td class="py-4 px-6">
                                                @if($log->user_id)
                                                    {{ $log->user->name ?? $log->user_id }}
                                                @else
                                                    <span class="text-gray-400 italic">{{ __('auth.guest') }}</span>
                                                @endif
                                            </td>
                                            <td class="py-4 px-6">{{ $log->ip_address ?? __('messages.not_available') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        {{-- Pagination Links --}}
                        <div class="mt-4">
                            {{ $logs->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
