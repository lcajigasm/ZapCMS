{{--
============================================================================
Vista de Registro de Usuario - ZapCMS
============================================================================

Esta vista proporciona el formulario de registro para nuevos usuarios del
ZapCMS. Incluye validación completa de campos, confirmación de contraseña,
gestión de errores y enlace de navegación al login para usuarios existentes.

Funcionalidades principales:
- Formulario de registro con campos requeridos
- Validación de nombre, email y contraseña
- Confirmación de contraseña obligatoria
- Preservación de valores en caso de error
- Mensajes de error específicos por campo
- Enlace de navegación al login
- Protección CSRF automática

Campos del formulario:
- Nombre: Campo requerido con autocompletado
- Email: Campo requerido con validación de formato
- Contraseña: Campo requerido con autocompletado seguro
- Confirmación: Campo requerido que debe coincidir

Características técnicas:
- Layout de invitado (x-guest-layout)
- Componentes Blade reutilizables
- Validación Laravel con mensajes de error
- Autocompletado HTML5 para mejor UX
- Clases Tailwind CSS para estilos
- Enfoque automático en campo nombre
- Integración con sistema de autenticación Laravel

Componentes utilizados:
- x-guest-layout: Layout para páginas no autenticadas
- x-input-label: Etiquetas de campos de formulario
- x-text-input: Campos de entrada de texto
- x-input-error: Mensajes de error de validación
- x-primary-button: Botón principal de registro

Validación incluida:
- Nombre requerido
- Email requerido y formato válido
- Contraseña requerida con requisitos de seguridad
- Confirmación de contraseña coincidente
- Mensajes de error específicos por campo
- Indicadores visuales de campos inválidos

Navegación:
- Enlace "¿Ya estás registrado?" al login
- Redirección automática tras registro exitoso
- Preservación de datos en caso de error

Seguridad implementada:
- Token CSRF en formulario
- Validación server-side completa
- Autocompletado seguro de contraseñas
- Sanitización automática de inputs
- Protección contra registros duplicados

Casos de uso:
- Registro de nuevos usuarios del sistema
- Creación de cuentas de administradores
- Onboarding de usuarios
- Acceso inicial al panel de administración

@package resources/views/auth
@author Luis Cajigas
@version 1.0
@route /register
@middleware guest
============================================================================
--}}

<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        {{-- Campo Nombre --}}
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        {{-- Campo Dirección de Correo Electrónico --}}
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        {{-- Campo Contraseña --}}
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        {{-- Campo Confirmar Contraseña --}}
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        {{-- Navegación y botón de registro --}}
        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
