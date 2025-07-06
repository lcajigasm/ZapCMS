{{--
============================================================================
Vista de Restablecimiento de Contraseña - ZapCMS
============================================================================

Esta vista proporciona el formulario para restablecer la contraseña del usuario
después de hacer clic en el enlace de recuperación recibido por email. Incluye
validación completa, confirmación de contraseña y token de seguridad.

Funcionalidades principales:
- Formulario de restablecimiento de contraseña
- Token de seguridad oculto para validación
- Campo de email prellenado desde el enlace
- Validación de nueva contraseña
- Confirmación de contraseña obligatoria
- Protección CSRF automática
- Preservación de valores en caso de error

Campos del formulario:
- Token: Campo oculto con token de restablecimiento
- Email: Campo prellenado desde el enlace de recuperación
- Contraseña: Nueva contraseña con requisitos de seguridad
- Confirmación: Confirmación que debe coincidir con la contraseña

Características técnicas:
- Layout de invitado (x-guest-layout)
- Componentes Blade reutilizables
- Validación Laravel con mensajes de error
- Autoenfoque en campo email
- Autocompletado HTML5 para mejor UX
- Clases Tailwind CSS para estilos
- Integración con sistema de autenticación Laravel

Componentes utilizados:
- x-guest-layout: Layout para páginas no autenticadas
- x-input-label: Etiquetas de campos de formulario
- x-text-input: Campos de entrada de texto
- x-input-error: Mensajes de error de validación
- x-primary-button: Botón principal de restablecimiento

Flujo de funcionamiento:
1. Usuario accede desde enlace de email
2. Token y email se cargan automáticamente
3. Usuario ingresa nueva contraseña
4. Sistema valida token, email y contraseña
5. Contraseña se actualiza y usuario es autenticado
6. Redirección al dashboard o página principal

Validación incluida:
- Token válido y no expirado
- Email requerido y formato válido
- Contraseña requerida con requisitos de seguridad
- Confirmación de contraseña coincidente
- Mensajes de error específicos por campo
- Indicadores visuales de campos inválidos

Seguridad implementada:
- Token CSRF en formulario
- Token de restablecimiento único y temporal
- Validación server-side completa
- Expiración automática de tokens
- Autocompletado seguro de contraseñas
- Invalidación de token tras uso exitoso

Estados posibles:
- Éxito: Contraseña restablecida correctamente
- Token inválido: Enlace expirado o manipulado
- Validación: Errores en campos del formulario
- Error: Problemas técnicos en el proceso

Casos de uso:
- Completar proceso de recuperación de contraseña
- Establecer nueva contraseña segura
- Recuperar acceso a cuenta comprometida
- Actualizar credenciales por seguridad

Integración con Laravel:
- Sistema de autenticación nativo
- Password reset tokens
- Validación de contraseñas
- Hash automático de contraseñas
- Logging de cambios de contraseña

@package resources/views/auth
@author Luis Cajigas
@version 1.0
@route /reset-password/{token}
@middleware guest
============================================================================
--}}

<x-guest-layout>
    {{-- Formulario de restablecimiento de contraseña --}}
    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        {{-- Token de Restablecimiento de Contraseña (campo oculto) --}}
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        {{-- Campo Dirección de Correo Electrónico (prellenado) --}}
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        {{-- Campo Nueva Contraseña --}}
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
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

        {{-- Botón de restablecimiento --}}
        <div class="flex items-center justify-end mt-4">
            <x-primary-button>
                {{ __('Reset Password') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
