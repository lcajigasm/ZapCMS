{{--
============================================================================
Vista de Gestión de Tokens de API - ZapCMS
============================================================================

Esta vista proporciona una interfaz completa para la gestión de tokens de API
del sistema. Permite crear, visualizar y revocar tokens de acceso, incluyendo
documentación de uso, ejemplos de implementación y una tabla detallada de
todos los tokens existentes con sus metadatos y estadísticas de uso.

Funcionalidades principales:
- Creación de nuevos tokens de API para usuarios
- Listado completo de tokens existentes
- Revocación de tokens con confirmación
- Documentación integrada de uso
- Ejemplos de código cURL y headers
- Información de último uso y estadísticas
- Enlace directo a documentación completa

Características técnicas:
- Layout de aplicación (x-app-layout)
- Formularios con validación Laravel
- Tabla responsive con datos de tokens
- Componentes Blade reutilizables
- Confirmación JavaScript para revocación
- Manejo de estados de sesión
- Soporte completo para modo oscuro

Formulario de creación:
- Selector de usuario con lista completa
- Campo de nombre descriptivo para el token
- Validación de campos requeridos
- Creación automática con permisos por defecto
- Mensajes de error específicos por campo

Información de uso:
- Sección de "Cómo usar" con ejemplos
- Header de autorización Bearer
- Ejemplo de cURL completo
- Formato de respuesta JSON
- Enlace a documentación externa

Tabla de tokens:
- Nombre descriptivo del token
- Permisos/habilidades asignadas
- Fecha de creación formateada
- Último uso con formato humano
- Acciones de revocación con confirmación

Estados de sesión:
- token-created: Muestra token recién creado
- success: Confirmación de acciones exitosas
- error: Mensajes de error específicos
- Alertas con componentes dedicados

Casos de uso:
- Generación de tokens para aplicaciones externas
- Gestión de acceso programático
- Revocación de tokens comprometidos
- Auditoría de uso de API
- Integración con sistemas terceros

Seguridad implementada:
- Confirmación antes de revocar tokens
- Validación de permisos de administrador
- Protección CSRF en formularios
- Tokens únicos por usuario/aplicación
- Registro de último uso

Responsive design:
- Tabla con scroll horizontal en móviles
- Formularios adaptados para touch
- Botones optimizados para dispositivos móviles
- Layout flexible para diferentes resoluciones

Integración con el sistema:
- Rutas: admin.api.tokens.*
- Modelos: User, PersonalAccessToken
- Middleware: auth, admin
- Validación Laravel integrada
- Sistema de permisos Sanctum

Estados visuales:
- Iconos descriptivos para diferentes secciones
- Colores semánticos para acciones
- Estados hover para mejor UX
- Indicadores de estado de tokens
- Formato de fechas legible

JavaScript funcionalidades:
- Confirmación de revocación con confirm()
- Sin dependencias externas
- Manejo de eventos de formulario
- Prevención de envíos accidentales

@package resources/views/admin/api
@author Luis Cajigas
@version 1.0
@route /admin/api/tokens
@middleware auth, admin
@framework Laravel Sanctum, Tailwind CSS
============================================================================
--}}

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
            {{ __('api.tokens.management') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="flex justify-between items-center mb-6">
                        <div>
                            <h3 class="text-lg font-medium mb-1">{{ __('api.tokens.manage_tokens') }}</h3>
                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('api.tokens.manage_tokens_description') }}</p>
                        </div>
                        <a href="{{ url('/docu') }}" target="_blank">
                            <x-view-button>
                                {{ __('api.tokens.view_documentation') }}
                            </x-view-button>
                        </a>
                    </div>
                    
                    <!-- Información de uso rápido -->
                    <div class="mb-6 bg-gray-50 dark:bg-gray-700 p-4 rounded-lg border border-gray-200 dark:border-gray-600">
                        <h4 class="text-md font-medium mb-2 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-blue-500" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                            </svg>
                            {{ __('api.tokens.how_to_use') }}
                        </h4>
                        <div class="grid md:grid-cols-2 gap-4 text-sm">
                            <div class="space-y-2">
                                <p class="text-sm text-gray-700 dark:text-gray-300 mb-1">{{ __('api.tokens.include_token') }}</p>
                                <div class="bg-gray-200 dark:bg-gray-800 p-2 rounded font-mono text-sm overflow-x-auto">
                                    {{ __('api.tokens.authorization_header', ['token' => '[tu-token-aquí]']) }}
                                </div>
                            </div>
                            <div class="space-y-2">
                                <p class="text-sm text-gray-700 dark:text-gray-300 mt-3 mb-1">{{ __('api.tokens.curl_example') }}</p>
                                <div class="bg-gray-200 dark:bg-gray-800 p-2 rounded font-mono text-sm overflow-x-auto">
                                    curl -X 'GET' \
                                      '{{ url('/api/v1/posts') }}' \
                                      -H 'accept: application/json' \
                                      -H 'Authorization: Bearer {token}'
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Display Newly Created Token --}}
                    @if (session('status') === 'token-created' && session('token'))
                        <x-token-created-alert :token="session('token')" />
                    @endif

                     {{-- Display Error Messages (e.g., for revoke failure) --}}
                     @if (session('error'))
                        <x-error-alert :message="session('error')" />
                    @endif
                    
                    {{-- Display Success Messages (e.g., for revoke success) --}}
                    @if (session('success'))
                        <x-success-alert :message="session('success')" />
                    @endif

                    {{-- Create Token Form --}}
                    <form action="{{ route('admin.api.tokens.store') }}" method="POST" class="mb-6 border dark:border-gray-700 p-4 rounded-lg">
                        @csrf
                        <h4 class="text-md font-medium mb-2">{{ __('api.tokens.create_new') }}</h4>
                        
                        <div class="mb-4">
                            <label for="user_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('auth.user') }}</label>
                            <select name="user_id" id="user_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 dark:bg-gray-900 dark:border-gray-600 dark:text-gray-300 dark:focus:ring-offset-gray-800" required>
                                <option value="">{{ __('auth.select_user') }}</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                                @endforeach
                            </select>
                            @error('user_id')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div class="mb-4">
                            <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('api.tokens.token_name') }}</label>
                            <input type="text" name="name" id="name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 dark:bg-gray-900 dark:border-gray-600 dark:text-gray-300 dark:focus:ring-offset-gray-800" required>
                            @error('name')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        {{-- Funcionalidad de selección de permisos disponible en futuras versiones --}}
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 dark:bg-indigo-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 dark:hover:bg-indigo-600 focus:bg-indigo-700 dark:focus:bg-indigo-600 active:bg-indigo-800 dark:active:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                            {{ __('api.tokens.create_button') }}
                        </button>
                    </form>

                    {{-- Token List Table --}}
                    @if($tokens->isEmpty())
                        <div class="text-center py-8">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-gray-100">{{ __('api.tokens.no_tokens_title') }}</h3>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ __('api.tokens.no_tokens_description') }}</p>
                        </div>
                    @else
                        <div class="overflow-x-auto relative shadow-md sm:rounded-lg mt-4">
                            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                    <tr>
                                        <th scope="col" class="py-3 px-6">{{ __('api.tokens.columns.name') }}</th>
                                        <th scope="col" class="py-3 px-6">{{ __('api.tokens.columns.abilities') }}</th>
                                        <th scope="col" class="py-3 px-6">{{ __('api.tokens.columns.created') }}</th>
                                        <th scope="col" class="py-3 px-6">{{ __('api.tokens.columns.last_used') }}</th>
                                        <th scope="col" class="py-3 px-6">{{ __('api.tokens.columns.actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($tokens as $token)
                                        <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                            <td class="py-4 px-6 font-medium text-gray-900 whitespace-nowrap dark:text-white">{{ $token->name }}</td>
                                            <td class="py-4 px-6">
                                                {{-- Display abilities, join if it's an array --}}
                                                @if(is_array($token->abilities))
                                                    {{ implode(', ', $token->abilities) }}
                                                @else
                                                    {{ $token->abilities ?? '*' }} {{-- Default to * if null/empty --}}
                                                @endif
                                            </td>
                                            <td class="py-4 px-6">{{ $token->created_at->format('Y-m-d H:i:s') }}</td>
                                            <td class="py-4 px-6">{{ $token->last_used_at ? $token->last_used_at->diffForHumans() : __('Nunca') }}</td>
                                            <td class="py-4 px-6">
                                                {{-- Revoke Token Form --}}
                                                <form action="{{ route('admin.api.tokens.destroy', $token->id) }}" method="POST" class="inline-block"
                                                      onsubmit="return confirm('{{ __('api.tokens.revoke_confirmation') }}');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <x-danger-button type="submit" class="!py-1 !px-2 !text-xs" title="{{ __('api.tokens.revoke_tooltip') }}">
                                                        {{ __('api.tokens.revoke') }}
                                                    </x-danger-button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
