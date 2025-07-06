{{--
    Vista default-homepage.blade.php - Página de inicio por defecto del CMS
    
    Esta vista proporciona una página de inicio por defecto que se muestra cuando
    no se ha configurado una página de inicio personalizada en el sistema. Presenta
    un formulario de login centrado con diseño limpio y accesible, siguiendo las
    mejores prácticas de UX para autenticación.
    
    Funcionalidades incluidas:
    - Formulario de login con validación de errores
    - Opción "Recuérdame" para persistencia de sesión
    - Enlaces a recuperación de contraseña y registro
    - Diseño responsive y accesible
    - Integración con sistema de localización
    - Manejo de estados de sesión y errores
    - Logo de la aplicación como elemento visual
    
    Características técnicas:
    - Utiliza componentes Blade reutilizables (x-guest-layout, x-auth-card)
    - Integración con sistema de autenticación de Laravel
    - Protección CSRF automática
    - Validación de errores con mensajes localizados
    - Autocompletado y accesibilidad mejorada
    - Diseño con Tailwind CSS para consistencia visual
    
    Componentes utilizados:
    - x-guest-layout: Layout base para usuarios no autenticados
    - x-auth-card: Tarjeta de autenticación con estilos consistentes
    - x-application-logo: Logo de la aplicación
    - x-auth-session-status: Mensajes de estado de sesión
    - x-input-label: Etiquetas de campos de formulario
    - x-text-input: Campos de entrada de texto
    - x-input-error: Mensajes de error de validación
    - x-primary-button: Botón principal de acción
    
    Casos de uso:
    - Página de inicio cuando no hay página personalizada configurada
    - Punto de entrada para usuarios no autenticados
    - Formulario de acceso principal del sistema
    - Página de fallback para configuraciones incompletas
    
    Rutas relacionadas:
    - POST /login: Procesamiento del formulario de login
    - GET /password/request: Recuperación de contraseña
    - GET /register: Registro de nuevos usuarios
    
    @package Resources\Views
    @author Luis Cajigas
    @version 1.0
--}}

<x-guest-layout>
    <x-auth-card>
        {{-- Logo de la aplicación como elemento visual principal --}}
        <x-slot name="logo">
            <a href="/">
                <x-application-logo class="w-20 h-20 fill-current text-gray-500" />
            </a>
        </x-slot>

        {{-- Mostrar mensajes de estado de sesión (éxito, errores, etc.) --}}
        <x-auth-session-status class="mb-4" :status="session('status')" />

        {{-- Formulario de login con protección CSRF --}}
        <form method="POST" action="{{ route('login') }}">
            @csrf

            {{-- Campo de dirección de correo electrónico --}}
            <div>
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            {{-- Campo de contraseña --}}
            <div class="mt-4">
                <x-input-label for="password" :value="__('Password')" />
                <x-text-input id="password" class="block mt-1 w-full"
                                type="password"
                                name="password"
                                required autocomplete="current-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            {{-- Checkbox "Recuérdame" para persistencia de sesión --}}
            <div class="block mt-4">
                <label for="remember_me" class="inline-flex items-center">
                    <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                    <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
                </label>
            </div>

            {{-- Botón de envío del formulario --}}
            <div class="flex justify-center mt-6">
                <x-primary-button>
                    {{ __('Log in') }}
                </x-primary-button>
            </div>

            {{-- Enlaces de navegación: recuperación de contraseña y registro --}}
            <div class="flex justify-between items-center mt-6 pt-4 border-t border-gray-200">
                {{-- Enlace a recuperación de contraseña (si está habilitado) --}}
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-red-600 hover:text-red-800 hover:underline">
                        ¿Olvidaste tu contraseña?
                    </a>
                @else
                    <span></span> {{-- Placeholder para mantener el justify-between --}}
                @endif

                {{-- Enlace a registro de nuevos usuarios (si está habilitado) --}}
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="text-gray-700 hover:text-gray-900 hover:underline">
                        Regístrate aquí
                    </a>
                @else
                    <span></span> {{-- Placeholder para mantener el justify-between --}}
                @endif
            </div>

        </form>
    </x-auth-card>
</x-guest-layout> 