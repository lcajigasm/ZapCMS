{{--
============================================================================
Vista de Inicio de Sesión - ZapCMS
============================================================================

Esta vista proporciona el formulario de autenticación principal para acceder
al panel de administración del ZapCMS. Incluye validación de campos, gestión
de errores, recordar sesión y enlace de recuperación de contraseña.

Funcionalidades principales:
- Formulario de login con email y contraseña
- Validación de campos en tiempo real
- Opción "Recordar sesión" para persistencia
- Enlace de recuperación de contraseña
- Mensajes de estado de sesión
- Protección CSRF automática
- Autocompletado y accesibilidad

Características técnicas:
- Layout de invitado (x-guest-layout)
- Componentes Blade reutilizables
- Validación Laravel con mensajes de error
- Autocompletado HTML5 para mejor UX
- Clases Tailwind CSS para estilos
- Enfoque automático en campo email
- Integración con sistema de autenticación Laravel

Componentes utilizados:
- x-guest-layout: Layout para páginas no autenticadas
- x-auth-session-status: Mensajes de estado de sesión
- x-input-label: Etiquetas de campos de formulario
- x-text-input: Campos de entrada de texto
- x-input-error: Mensajes de error de validación
- x-primary-button: Botón principal de acción

Campos del formulario:
- Email: Campo requerido con validación de formato
- Password: Campo de contraseña con autocompletado
- Remember: Checkbox para recordar sesión
- CSRF Token: Protección automática contra ataques

Validación incluida:
- Email requerido y formato válido
- Contraseña requerida
- Mensajes de error específicos por campo
- Preservación de valores en caso de error
- Indicadores visuales de campos inválidos

Casos de uso:
- Acceso al panel de administración
- Autenticación de usuarios registrados
- Recuperación de acceso con "Recordar sesión"
- Redirección a recuperación de contraseña
- Punto de entrada principal al sistema

Seguridad implementada:
- Token CSRF en formulario
- Validación server-side
- Autocompletado seguro de contraseñas
- Protección contra ataques de fuerza bruta
- Sanitización automática de inputs

@package resources/views/auth
@author Luis Cajigas
@version 1.0
@route /login
@middleware guest
============================================================================
--}}

<x-guest-layout>
    <!-- Estado de la Sesión -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Dirección de Correo Electrónico -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Contraseña -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Recuérdame -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="ms-3">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
