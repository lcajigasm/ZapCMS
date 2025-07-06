{{--
============================================================================
Vista Principal de Administración de API - ZapCMS
============================================================================

Esta vista proporciona la interfaz principal para la administración de la API
del sistema. Permite a los administradores habilitar o deshabilitar globalmente
la funcionalidad de la API con una interfaz intuitiva de botones de activación
y desactivación, junto con indicadores visuales del estado actual.

Funcionalidades principales:
- Activación/desactivación global de la API
- Indicador visual del estado actual de la API
- Interfaz de botones intuitiva para cambio de estado
- Envío automático de formulario al cambiar estado
- Mensajes de confirmación de cambios
- Configuración de retención de logs (oculta)

Características técnicas:
- Layout de aplicación (x-app-layout)
- JavaScript vanilla para interactividad
- Formulario con método PATCH
- Campo oculto para configuración de logs
- Botones de estado con estilos dinámicos
- Protección CSRF integrada

Estados visuales:
- Indicador circular verde/rojo según estado
- Texto de estado con colores semánticos
- Botones activos resaltados con colores distintivos
- Hover effects para mejor UX
- Soporte completo para modo oscuro

Interfaz de usuario:
- Diseño centrado en la funcionalidad principal
- Botones grandes y accesibles
- Indicadores claros del estado actual
- Confirmación visual de cambios
- Layout responsive para móviles

JavaScript funcionalidades:
- setApiState(): Función para cambiar estado de API
- Envío automático de formulario
- Manipulación del DOM para actualizar valores
- Sin dependencias externas

Campos del formulario:
- api_enabled: Estado de la API (0/1)
- api_log_retention_days: Días de retención de logs (fijo en 30)
- Protección CSRF automática

Casos de uso:
- Activación inicial de la API
- Desactivación temporal para mantenimiento
- Gestión de configuración global
- Control de acceso a endpoints
- Administración de sistema

Integración con el sistema:
- Ruta: admin.api.settings.update
- Middleware: auth, admin
- Configuración global de API
- Sistema de logs integrado
- Validación de permisos

Responsive design:
- Layout adaptativo móvil/desktop
- Botones optimizados para touch
- Espaciado adecuado en móviles
- Texto legible en todas las resoluciones

Seguridad implementada:
- Token CSRF en formulario
- Validación de permisos de administrador
- Método PATCH para actualización
- Sanitización de entrada
- Protección contra CSRF

Estados de la API:
- Habilitada: Endpoints accesibles con tokens válidos
- Deshabilitada: Todos los endpoints devuelven 503
- Cambio inmediato al enviar formulario

@package resources/views/admin/api
@author Luis Cajigas
@version 1.0
@route /admin/api
@middleware auth, admin
@framework JavaScript, Tailwind CSS
============================================================================
--}}

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
            {{ __('api.management') }}
        </h2>
    </x-slot>
    
    <script>
        // Función para establecer el estado de la API al valor especificado
        function setApiState(value) {
            // Obtener el campo oculto y asignar el valor (0 o 1)
            const apiEnabledInput = document.getElementById('api_enabled_input');
            apiEnabledInput.value = value;
            
            // Enviar el formulario automáticamente
            document.getElementById('apiSettingsForm').submit();
        }
    </script>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- Session Status --}}
            @if (session('success'))
                <x-success-alert :message="session('success')" />
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-medium mb-4">{{ __('api.settings.general_configuration') }}</h3>

                    {{-- Formulario para habilitar/deshabilitar API --}}
                    <form method="POST" action="{{ route('admin.api.settings.update') }}" id="apiSettingsForm">
                        @csrf
                        @method('PATCH')
                        
                        {{-- Hidden input for API log retention days (required by controller but not shown in this UI) --}}
                        <input type="hidden" name="api_log_retention_days" value="30">
                        
                        <div class="flex items-center justify-between py-4 mb-4 border-b border-gray-200 dark:border-gray-700">
                            <div>
                                <h4 class="text-base font-medium text-gray-800 dark:text-gray-200">{{ __('api.settings.enable_globally') }}</h4>
                                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">{{ __('api.settings.enable_globally_description') }}</p>
                            </div>
                            
                            <div class="flex items-center justify-between gap-12">
                                <!-- Indicador de estado de la API -->
                                <div class="flex items-center">
                                    <div class="mr-2 w-3 h-3 rounded-full {{ $apiEnabled ? 'bg-green-500' : 'bg-red-500' }}"></div>
                                    <span class="font-medium text-base">{{ __('api.settings.status') }}:</span>
                                    <span id="apiStatusText" class="ml-2 font-bold text-base {{ $apiEnabled ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' }}">
                                        {{ $apiEnabled ? __('api.settings.enabled') : __('api.settings.disabled') }}
                                    </span>
                                </div>
                                
                                <!-- Grupo de botones independientes -->
                                <div class="flex items-center bg-gray-200 dark:bg-gray-700 rounded-lg overflow-hidden ml-4">
                                    <!-- Botón de activación -->
                                    <button 
                                        type="button"
                                        onclick="setApiState(1)"
                                        class="px-4 py-2 {{ $apiEnabled ? 'bg-green-500 text-white font-bold' : 'text-gray-700 dark:text-gray-300 hover:bg-green-100 dark:hover:bg-green-900' }}"
                                    >
                                        {{ __('api.settings.activate') }}
                                    </button>
                                    
                                    <!-- Botón de desactivación -->
                                    <button 
                                        type="button"
                                        onclick="setApiState(0)"
                                        class="px-4 py-2 {{ !$apiEnabled ? 'bg-red-500 text-white font-bold' : 'text-gray-700 dark:text-gray-300 hover:bg-red-100 dark:hover:bg-red-900' }}"
                                    >
                                        {{ __('api.settings.deactivate') }}
                                    </button>
                                </div>
                                
                                <!-- Campo único para el estado de la API -->
                                <input type="hidden" id="api_enabled_input" name="api_enabled" value="{{ $apiEnabled ? '1' : '0' }}">
                            </div>
                        </div>
                        
                        {{-- Botón explícito para guardar cambios --}}
                        <div class="flex justify-end mt-3">
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-800 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                                {{ __('api.settings.save_changes') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
