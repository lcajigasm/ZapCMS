<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
            {{ __('Desactivar Autenticación de Dos Factores') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-700 dark:border dark:border-gray-500 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="mb-4">
                        <p class="mb-4">{{ __('Para desactivar la autenticación de dos factores, ingresa el código de verificación generado por tu aplicación de autenticación.') }}</p>
                        
                        <form method="POST" action="{{ route('2fa.disable') }}">
                            @csrf
                            
                            <div class="mb-4">
                                <x-input-label for="verification_code" :value="__('Código de verificación')" />
                                <x-text-input id="verification_code" class="block mt-1 w-full" type="number" name="verification_code" required autofocus />
                                <x-input-error :messages="$errors->get('verification_code')" class="mt-2" />
                            </div>
                            
                            <div class="flex items-center gap-4">
                                <x-primary-button class="bg-red-600 hover:bg-red-700">{{ __('Desactivar 2FA') }}</x-primary-button>
                                <a href="{{ route('admin.profile.edit') }}" class="text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800">
                                    {{ __('Cancelar') }}
                                </a>
                            </div>
                        </form>
                    </div>

                    @if(config('app.debug') || app()->environment('local'))
                    <div class="mt-8 pt-4 border-t border-gray-200 dark:border-gray-600">
                        <h3 class="text-lg font-semibold mb-2 text-red-600 dark:text-red-400">{{ __('Opciones avanzadas') }}</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">{{ __('Estas opciones solo están disponibles en entorno de desarrollo.') }}</p>
                        
                        <div class="bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-700 rounded-lg p-4 mb-4">
                            <div class="flex items-center mb-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-red-500 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                                <span class="font-medium text-red-700 dark:text-red-300">{{ __('¡Atención!') }}</span>
                            </div>
                            <p class="text-sm text-red-600 dark:text-red-300 mb-3">
                                {{ __('La desactivación de emergencia omite la verificación del código 2FA. Solo usar en casos excepcionales donde no puedas generar códigos válidos.') }}
                            </p>
                        </div>
                        
                        <a href="{{ route('2fa.emergency-disable') }}" 
                           class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:bg-red-700 active:bg-red-800 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150"
                           onclick="return confirm('¿Estás seguro de que quieres desactivar el 2FA de emergencia? Esta acción no requiere verificación de código.')">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                            {{ __('Desactivación de emergencia (Solo desarrollo)') }}
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout> 