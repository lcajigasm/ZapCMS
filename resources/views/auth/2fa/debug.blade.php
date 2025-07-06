<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
            {{ __('Depuración 2FA') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-700 dark:border dark:border-gray-500 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-semibold mb-4">{{ __('Información de Diagnóstico 2FA') }}</h3>
                    
                    <div class="mb-8">
                        <div class="bg-yellow-50 dark:bg-yellow-900/30 border-l-4 border-yellow-400 p-4 mb-4">
                            <p class="text-yellow-700 dark:text-yellow-300">
                                {{ __('Esta página muestra información de diagnóstico para ayudar a resolver problemas con la autenticación de dos factores.') }}
                            </p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        <div class="bg-gray-50 dark:bg-gray-800 p-4 rounded border border-gray-200 dark:border-gray-600">
                            <h4 class="font-medium mb-2 text-gray-900 dark:text-gray-100">{{ __('Estado del Usuario') }}</h4>
                            <p class="text-gray-700 dark:text-gray-300">{{ __('Usuario:') }} <span class="font-mono">{{ $user->email }}</span></p>
                            <p class="text-gray-700 dark:text-gray-300">{{ __('2FA Activado:') }} 
                                @if($is2FAEnabled)
                                    <span class="text-green-600 dark:text-green-400 font-medium">{{ __('Sí') }}</span>
                                @else
                                    <span class="text-red-600 dark:text-red-400 font-medium">{{ __('No') }}</span>
                                @endif
                            </p>
                        </div>

                        <div class="bg-gray-50 dark:bg-gray-800 p-4 rounded border border-gray-200 dark:border-gray-600">
                            <h4 class="font-medium mb-2 text-gray-900 dark:text-gray-100">{{ __('Información del Sistema') }}</h4>
                            <p class="text-gray-700 dark:text-gray-300">{{ __('Zona Horaria:') }} <span class="font-mono">{{ config('app.timezone') }}</span></p>
                            <p class="text-gray-700 dark:text-gray-300">{{ __('Hora Actual:') }} <span class="font-mono">{{ now() }}</span></p>
                            <p class="text-gray-700 dark:text-gray-300">{{ __('Entorno:') }} <span class="font-mono bg-blue-100 dark:bg-blue-900 px-2 py-1 rounded">{{ $environment ?? app()->environment() }}</span></p>
                        </div>
                    </div>

                    @if(isset($errorMessage) && $errorMessage)
                    <div class="mb-8 p-4 bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-700 rounded-lg">
                        <div class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-red-500 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span class="font-medium text-red-600 dark:text-red-400">{{ __('Error de diagnóstico:') }}</span>
                        </div>
                        <p class="text-red-700 dark:text-red-300 mt-2 font-mono text-sm">{{ $errorMessage }}</p>
                    </div>
                    @endif

                    <div class="mb-8">
                        <h4 class="font-medium mb-2">{{ __('Secretos 2FA') }}</h4>
                        <div class="overflow-x-auto">
                            <table class="min-w-full border border-gray-200 dark:border-gray-700">
                                <thead>
                                    <tr class="bg-gray-50 dark:bg-gray-800">
                                        <th class="py-2 px-4 border-b border-gray-200 dark:border-gray-700 text-left">{{ __('Fuente') }}</th>
                                        <th class="py-2 px-4 border-b border-gray-200 dark:border-gray-700 text-left">{{ __('Secreto') }}</th>
                                        <th class="py-2 px-4 border-b border-gray-200 dark:border-gray-700 text-left">{{ __('Estado') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="py-2 px-4 border-b border-gray-200 dark:border-gray-700">{{ __('Base de Datos') }}</td>
                                        <td class="py-2 px-4 border-b border-gray-200 dark:border-gray-700 font-mono">{{ $secretFromDb ?: 'No disponible' }}</td>
                                        <td class="py-2 px-4 border-b border-gray-200 dark:border-gray-700">
                                            @if($secretFromDb)
                                                @if($isSecretValid)
                                                    <span class="text-green-600 dark:text-green-400">{{ __('Válido') }}</span>
                                                @else
                                                    <span class="text-red-600 dark:text-red-400">{{ __('Formato inválido') }}</span>
                                                @endif
                                            @else
                                                <span class="text-yellow-600 dark:text-yellow-400">{{ __('No configurado') }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="py-2 px-4 border-b border-gray-200 dark:border-gray-700">{{ __('Sesión (Temporal)') }}</td>
                                        <td class="py-2 px-4 border-b border-gray-200 dark:border-gray-700 font-mono">{{ $secretFromSession ?: 'No disponible' }}</td>
                                        <td class="py-2 px-4 border-b border-gray-200 dark:border-gray-700">
                                            @if($secretFromSession)
                                                @if(preg_match('/^[A-Z2-7]+$/', $secretFromSession) && strlen($secretFromSession) >= 16)
                                                    <span class="text-green-600 dark:text-green-400">{{ __('Válido') }}</span>
                                                @else
                                                    <span class="text-red-600 dark:text-red-400">{{ __('Formato inválido') }}</span>
                                                @endif
                                            @else
                                                <span class="text-yellow-600 dark:text-yellow-400">{{ __('No disponible') }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    @if($currentCode)
                    <div class="mb-8">
                        <h4 class="font-medium mb-2">{{ __('Código Actual') }}</h4>
                        <div class="bg-gray-50 dark:bg-gray-800 p-4 rounded border border-gray-200 dark:border-gray-600">
                            <p class="mb-2">{{ __('Este es el código que debería mostrar tu aplicación de autenticación ahora mismo:') }}</p>
                            <p class="text-3xl font-mono font-bold text-center py-2">{{ $currentCode }}</p>
                            <p class="text-sm text-gray-500 dark:text-gray-400 text-center">{{ __('Si el código no coincide, podría haber un problema de sincronización de tiempo.') }}</p>
                        </div>
                    </div>
                    @endif

                    <div class="mt-12 pt-6 border-t border-gray-200 dark:border-gray-600">
                        <h4 class="font-medium mb-4">{{ __('Acciones') }}</h4>
                        <div class="flex flex-wrap gap-4">
                            <a href="{{ route('admin.profile.edit') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 dark:bg-gray-600 rounded hover:bg-gray-300 dark:hover:bg-gray-500">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                                </svg>
                                {{ __('Volver al perfil') }}
                            </a>
                            <a href="{{ route('2fa.setup') }}" class="inline-flex items-center px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                {{ __('Configurar 2FA') }}
                            </a>
                        </div>
                        
                        @if($is2FAEnabled)
                        <div class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-600">
                            <h4 class="font-medium text-red-600 dark:text-red-400 mb-3">{{ __('Opciones avanzadas') }}</h4>
                            <br>
                            <a href="{{ route('2fa.emergency-disable') }}" 
                               class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:bg-red-700 active:bg-red-800 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                                {{ __('Desactivar de emergencia') }}
                            </a>
                            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">{{ __('Esta opción desactivará completamente el 2FA sin necesidad de verificación. Usar solo en caso de emergencia.') }}</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>