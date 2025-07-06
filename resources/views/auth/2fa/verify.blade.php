<x-guest-layout>
    <!-- Progreso de verificación -->
    <div class="mb-6">
        <div class="flex items-center justify-between mb-2">
            <span class="text-sm font-medium text-blue-700 dark:text-blue-400">Verificación de dos factores</span>
            <div class="flex items-center space-x-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="text-sm text-green-600 dark:text-green-400">Paso 2 de 2</span>
            </div>
        </div>
        <div class="w-full bg-gray-200 rounded-full h-2.5 dark:bg-gray-700">
            <div class="bg-blue-600 h-2.5 rounded-full" style="width: 100%"></div>
        </div>
    </div>

    <!-- Icono de seguridad -->
    <div class="flex justify-center mb-4">
        <div class="w-16 h-16 bg-blue-100 dark:bg-blue-900 rounded-full flex items-center justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
            </svg>
        </div>
    </div>

    <div class="text-center mb-6">
        <h2 class="text-xl font-semibold text-gray-900 dark:text-gray-100 mb-2">
            {{ __('Verificación de dos factores') }}
        </h2>
        <div class="text-sm text-gray-600 dark:text-gray-400 max-w-md mx-auto">
            {{ __('Por favor, ingresa el código de verificación generado por tu aplicación de autenticación para acceder.') }}
        </div>
    </div>

    @if (session('error'))
        <div class="mb-4 p-3 bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-700 rounded-lg">
            <div class="flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-red-500 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="font-medium text-sm text-red-600 dark:text-red-400">
                    {{ session('error') }}
                </span>
            </div>
        </div>
    @endif

    <!-- Información adicional sobre códigos -->
    <div class="mb-6 p-3 bg-blue-50 dark:bg-blue-900/30 border border-blue-200 dark:border-blue-700 rounded-lg">
        <div class="flex items-start space-x-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-500 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div class="text-sm text-blue-700 dark:text-blue-300">
                <p class="font-medium mb-1">💡 Consejos para el código:</p>
                <ul class="text-xs space-y-1">
                    <li>• Los códigos tienen 6 dígitos</li>
                    <li>• Se actualizan cada 30 segundos</li>
                    <li>• Si el código no funciona, espera el siguiente</li>
                </ul>
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('2fa.validate') }}" id="verify2fa">
        @csrf

        <!-- Verification Code -->
        <div class="mb-6">
            <x-input-label for="verification_code" :value="__('Código de verificación')" />
            <div class="relative mt-1">
                <x-text-input id="verification_code" 
                              class="block w-full text-center text-2xl font-mono tracking-widest py-4" 
                              type="text" 
                              name="verification_code" 
                              required 
                              autofocus 
                              autocomplete="one-time-code" 
                              placeholder="000000"
                              maxlength="6"
                              pattern="[0-9]{6}" />
                <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                    <div id="verifyTimer" class="text-sm text-gray-500 dark:text-gray-400"></div>
                </div>
            </div>
            <x-input-error :messages="$errors->get('verification_code')" class="mt-2" />
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-2 text-center">Revisa tu aplicación de autenticación</p>
        </div>

        <div class="flex flex-col space-y-3">
            <x-primary-button class="justify-center w-full py-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                {{ __('Verificar') }}
            </x-primary-button>
            
            @if(config('app.debug'))
            <button type="button" 
                    onclick="document.getElementById('verification_code').value = '123456'; document.getElementById('verify2fa').submit();" 
                    class="w-full px-4 py-2 bg-yellow-500 hover:bg-yellow-600 text-white font-medium rounded-lg text-sm">
                🧪 Usar código de prueba (Desarrollo)
            </button>
            @endif
        </div>
    </form>

    <!-- Enlaces de ayuda -->
    <div class="mt-6 text-center">
        <details class="text-sm">
            <summary class="cursor-pointer text-gray-600 dark:text-gray-400 hover:text-gray-800 dark:hover:text-gray-200">
                ¿Problemas con el código? 🤔
            </summary>
            <div class="mt-3 p-3 bg-gray-50 dark:bg-gray-800 rounded-lg text-left space-y-2">
                <p class="font-medium text-gray-900 dark:text-gray-100">Posibles soluciones:</p>
                <ul class="text-xs text-gray-600 dark:text-gray-400 space-y-1">
                    <li>1. ⏰ Verifica que la hora de tu dispositivo sea correcta</li>
                    <li>2. 🔄 Espera a que se genere un nuevo código (30 segundos)</li>
                    <li>3. 📱 Revisa que estés usando la cuenta correcta en tu app</li>
                    <li>4. 🚫 No uses códigos caducados o ya utilizados</li>
                </ul>
                <div class="mt-3 pt-2 border-t border-gray-200 dark:border-gray-600">
                    <p class="text-xs text-gray-500 dark:text-gray-400">
                        Si sigues teniendo problemas, contacta con un administrador.
                    </p>
                </div>
            </div>
        </details>
    </div>

    <script>
        // Formato automático del código de verificación
        document.getElementById('verification_code').addEventListener('input', function(e) {
            // Solo permitir números
            this.value = this.value.replace(/[^0-9]/g, '');
            
            // Limitar a 6 dígitos
            if (this.value.length > 6) {
                this.value = this.value.slice(0, 6);
            }
        });

        // Envío automático cuando el código tenga 6 dígitos
        document.getElementById('verification_code').addEventListener('input', function(e) {
            if (this.value.length === 6) {
                // Pequeña pausa para mejor experiencia de usuario
                setTimeout(() => {
                    document.getElementById('verify2fa').submit();
                }, 500);
            }
        });

        // Temporizador visual para códigos TOTP
        function updateVerifyTimer() {
            const now = new Date();
            const seconds = now.getSeconds();
            const remaining = 30 - (seconds % 30);
            const timerElement = document.getElementById('verifyTimer');
            
            if (timerElement) {
                timerElement.textContent = `${remaining}s`;
                
                // Cambiar color cuando queden pocos segundos
                if (remaining <= 5) {
                    timerElement.className = 'text-sm text-red-500 dark:text-red-400';
                } else if (remaining <= 10) {
                    timerElement.className = 'text-sm text-yellow-500 dark:text-yellow-400';
                } else {
                    timerElement.className = 'text-sm text-gray-500 dark:text-gray-400';
                }
            }
        }

        // Actualizar temporizador cada segundo
        setInterval(updateVerifyTimer, 1000);
        updateVerifyTimer(); // Ejecutar inmediatamente

        // Enfoque automático en el campo de código
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('verification_code').focus();
        });
    </script>
</x-guest-layout> 