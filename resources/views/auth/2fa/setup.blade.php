<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
            {{ __('Configurar Autenticación de Dos Factores') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-700 dark:border dark:border-gray-500 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="mb-4">
                        <!-- Indicador de progreso -->
                        <div class="mb-6">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-sm font-medium text-blue-700 dark:text-blue-400">Paso 1 de 3: Configuración</span>
                                <span class="text-sm text-gray-500 dark:text-gray-400">33%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2.5 dark:bg-gray-700">
                                <div class="bg-blue-600 h-2.5 rounded-full" style="width: 33%"></div>
                            </div>
                        </div>

                        <p class="mb-4">{{ __('Para configurar la autenticación de dos factores, sigue estos pasos:') }}</p>
                        
                        <ol class="list-decimal list-inside mb-6 space-y-2">
                            <li>{{ __('Descarga una aplicación de autenticación como Google Authenticator o Authy en tu teléfono.') }}</li>
                            <li>{{ __('Escanea el código QR que se muestra a continuación con la aplicación.') }}</li>
                            <li>{{ __('Ingresa el código de 6 dígitos generado por la aplicación.') }}</li>
                        </ol>
                        
                        <!-- Aplicaciones recomendadas -->
                        <div class="mb-6 p-4 bg-blue-50 dark:bg-blue-900/50 border border-blue-200 dark:border-blue-600 rounded-lg">
                            <h4 class="font-medium text-blue-900 dark:text-blue-100 mb-2">📱 Aplicaciones recomendadas:</h4>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-2 text-sm">
                                <div class="flex items-center space-x-2 text-gray-700 dark:text-gray-200">
                                    <span class="w-2 h-2 bg-green-500 rounded-full"></span>
                                    <span>Google Authenticator</span>
                                </div>
                                <div class="flex items-center space-x-2 text-gray-700 dark:text-gray-200">
                                    <span class="w-2 h-2 bg-green-500 rounded-full"></span>
                                    <span>Microsoft Authenticator</span>
                                </div>
                                <div class="flex items-center space-x-2 text-gray-700 dark:text-gray-200">
                                    <span class="w-2 h-2 bg-green-500 rounded-full"></span>
                                    <span>Authy</span>
                                </div>
                                <div class="flex items-center space-x-2 text-gray-700 dark:text-gray-200">
                                    <span class="w-2 h-2 bg-green-500 rounded-full"></span>
                                    <span>1Password</span>
                                </div>
                                <div class="flex items-center space-x-2 text-gray-700 dark:text-gray-200">
                                    <span class="w-2 h-2 bg-green-500 rounded-full"></span>
                                    <span>Bitwarden</span>
                                </div>
                                <div class="flex items-center space-x-2 text-gray-700 dark:text-gray-200">
                                    <span class="w-2 h-2 bg-green-500 rounded-full"></span>
                                    <span>LastPass Authenticator</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                            <!-- Código QR -->
                            <div class="text-center">
                                <h4 class="font-medium mb-3">🔲 Escanea este código QR</h4>
                                <div class="flex justify-center">
                                    <div class="p-4 bg-white dark:bg-gray-800 rounded-lg shadow-lg border">
                                        {!! $qrCodeSvg !!}
                                    </div>
                                </div>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">Código QR para configurar tu aplicación</p>
                            </div>

                            <!-- Código manual -->
                            <div>
                                <h4 class="font-medium mb-3 text-gray-900 dark:text-gray-100">🔤 O ingresa este código manualmente</h4>
                                <div class="mb-4">
                                    <label class="block text-sm font-medium mb-2 text-gray-700 dark:text-gray-300">Código secreto:</label>
                                    <div class="relative">
                                        <input type="text" 
                                               value="{{ $secret }}" 
                                               readonly 
                                               class="w-full font-mono bg-gray-100 dark:bg-gray-800 border border-gray-300 dark:border-gray-600 p-3 rounded text-center text-lg tracking-wider select-all focus:ring-2 focus:ring-blue-500 focus:border-transparent text-gray-900 dark:text-gray-100">
                                        <button type="button" 
                                                onclick="copyToClipboard('{{ $secret }}')" 
                                                class="absolute right-2 top-1/2 transform -translate-y-1/2 p-2 text-gray-600 hover:text-gray-800 dark:text-gray-300 dark:hover:text-gray-100 transition-colors hover:bg-gray-200 dark:hover:bg-gray-700 rounded"
                                                title="Copiar al portapapeles">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                            </svg>
                                        </button>
                                    </div>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Haz clic en el icono para copiar al portapapeles</p>
                                </div>
                                
                                <div class="text-sm text-gray-600 dark:text-gray-300 space-y-1">
                                    <p><strong>Parámetros TOTP:</strong></p>
                                    <ul class="list-disc list-inside space-y-1 text-xs ml-2">
                                        <li>Algoritmo: SHA1</li>
                                        <li>Dígitos: 6</li>
                                        <li>Intervalo: 30 segundos</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        @if(config('app.debug'))
                        <div class="mb-6 p-3 bg-gray-100 dark:bg-gray-800 rounded">
                            <details>
                                <summary class="cursor-pointer text-sm text-blue-600 dark:text-blue-400 flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    {{ __('Información técnica (Solo desarrollo)') }}
                                </summary>
                                <div class="mt-2 text-xs space-y-2">
                                    <div>
                                        <p><strong>{{ __('URL TOTP:') }}</strong></p>
                                        <code class="block p-2 bg-gray-200 dark:bg-gray-700 rounded whitespace-normal break-all">{{ $qrCodeUrl }}</code>
                                    </div>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-3">
                                        <div>
                                            <p><strong>Estado del secreto:</strong></p>
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                                ✓ Generado y guardado
                                            </span>
                                        </div>
                                        <div>
                                            <p><strong>Longitud del secreto:</strong></p>
                                            <span class="font-mono">{{ strlen($secret) }} caracteres</span>
                                        </div>
                                    </div>
                                </div>
                            </details>
                        </div>
                        @endif
                        
                        <form method="POST" action="{{ route('2fa.enable') }}" id="enable2faForm">
                            @csrf
                            
                            <div class="mb-4">
                                <x-input-label for="verification_code" :value="__('Código de verificación')" />
                                <div class="relative">
                                    <x-text-input id="verification_code" 
                                                  class="block mt-1 w-full text-center text-lg font-mono tracking-widest" 
                                                  type="text" 
                                                  name="verification_code" 
                                                  required 
                                                  autofocus 
                                                  placeholder="000000"
                                                  maxlength="6"
                                                  pattern="[0-9]{6}" />
                                    <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                                        <div id="codeTimer" class="text-sm text-gray-500 dark:text-gray-400"></div>
                                    </div>
                                </div>
                                <x-input-error :messages="$errors->get('verification_code')" class="mt-2" />
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Ingresa el código de 6 dígitos de tu aplicación de autenticación</p>
                            </div>
                            
                            <div class="flex items-center gap-4">
                                <x-primary-button id="enableBtn">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    {{ __('Activar 2FA') }}
                                </x-primary-button>
                                <a href="{{ route('admin.profile.edit') }}" class="text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800">
                                    {{ __('Cancelar') }}
                                </a>
                                @if(config('app.debug'))
                                <button type="button" 
                                        onclick="fillTestCode()" 
                                        class="text-sm text-yellow-600 dark:text-yellow-400 hover:text-yellow-800 dark:hover:text-yellow-200">
                                    🧪 Usar código de prueba
                                </button>
                                @endif
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

        <script>
        // Copiar al portapapeles
        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(function() {
                // Mostrar retroalimentación visual
                const button = event.target.closest('button');
                const originalContent = button.innerHTML;
                button.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>';
                setTimeout(() => {
                    button.innerHTML = originalContent;
                }, 2000);
            });
        }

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
                    document.getElementById('enable2faForm').submit();
                }, 500);
            }
        });

        // Función para rellenar código de prueba (solo en desarrollo)
        function fillTestCode() {
            document.getElementById('verification_code').value = '123456';
            document.getElementById('verification_code').focus();
        }

        // Temporizador visual para códigos TOTP (opcional)
        function updateTimer() {
            const now = new Date();
            const seconds = now.getSeconds();
            const remaining = 30 - (seconds % 30);
            const timerElement = document.getElementById('codeTimer');
            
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
        setInterval(updateTimer, 1000);
        updateTimer(); // Ejecutar inmediatamente
    </script>
</x-app-layout> 