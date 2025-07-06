{{--
============================================================================
Vista de Recuperación de Contraseña - ZapCMS
============================================================================

Esta vista proporciona el formulario para solicitar el restablecimiento de
contraseña. Permite a los usuarios ingresar su email para recibir un enlace
de recuperación, con validación completa y mensajes de estado informativos.

Funcionalidades principales:
- Formulario de solicitud de restablecimiento de contraseña
- Validación de dirección de email
- Mensajes informativos para el usuario
- Estado de sesión para feedback
- Protección CSRF automática
- Preservación de valores en caso de error

Características técnicas:
- Layout de invitado (x-guest-layout)
- Componentes Blade reutilizables
- Validación Laravel con mensajes de error
- Autoenfoque en campo email
- Clases Tailwind CSS para estilos
- Integración con sistema de autenticación Laravel
- Manejo de estados de sesión

Componentes utilizados:
- x-guest-layout: Layout para páginas no autenticadas
- x-auth-session-status: Mensajes de estado de sesión
- x-input-label: Etiqueta del campo email
- x-text-input: Campo de entrada de email
- x-input-error: Mensajes de error de validación
- x-primary-button: Botón de envío del formulario

Flujo de funcionamiento:
1. Usuario ingresa su dirección de email
2. Sistema valida formato del email
3. Se envía enlace de recuperación al email
4. Usuario recibe mensaje de confirmación
5. Redirección o mensaje de estado según resultado

Validación incluida:
- Email requerido
- Formato de email válido
- Verificación de existencia del email en sistema
- Mensajes de error específicos
- Indicadores visuales de campos inválidos

Estados de sesión:
- Éxito: Confirmación de envío de email
- Error: Problemas en el envío
- Validación: Errores de formato o datos
- Información: Instrucciones para el usuario

Seguridad implementada:
- Token CSRF en formulario
- Validación server-side completa
- Rate limiting para prevenir spam
- Verificación de email existente
- Logs de intentos de recuperación

Casos de uso:
- Usuarios que olvidaron su contraseña
- Recuperación de acceso al sistema
- Restablecimiento de credenciales
- Proceso de seguridad para cuentas comprometidas

Integración con Laravel:
- Sistema de autenticación nativo
- Notificaciones por email
- Queue system para envío de emails
- Throttling de requests
- Logging de actividad

@package resources/views/auth
@author Luis Cajigas
@version 1.0
@route /forgot-password
@middleware guest, throttle
============================================================================
--}}

<x-guest-layout>
    {{-- Mensaje informativo sobre el proceso de recuperación --}}
    <div class="mb-4 text-sm text-gray-600">
        {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
    </div>

    {{-- Estado de la Sesión para mostrar mensajes de confirmación o error --}}
    <x-auth-session-status class="mb-4" :status="session('status')" />

    {{-- Formulario de solicitud de restablecimiento de contraseña --}}
    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        {{-- Campo Dirección de Correo Electrónico --}}
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        {{-- Botón de envío del formulario --}}
        <div class="flex items-center justify-end mt-4">
            <x-primary-button>
                {{ __('Email Password Reset Link') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
