{{--
============================================================================
Vista de Verificación de Email - ZapCMS
============================================================================

Esta vista se muestra a los usuarios que necesitan verificar su dirección de
email después del registro. Proporciona opciones para reenviar el email de
verificación y cerrar sesión, con mensajes informativos y de estado.

Funcionalidades principales:
- Mensaje informativo sobre la verificación de email
- Botón para reenviar email de verificación
- Mensaje de confirmación cuando se reenvía el email
- Opción de cerrar sesión
- Estados de sesión para feedback del usuario
- Protección CSRF en formularios

Características técnicas:
- Layout de invitado (x-guest-layout)
- Componentes Blade reutilizables
- Renderizado condicional de mensajes de estado
- Formularios separados para diferentes acciones
- Clases Tailwind CSS para estilos
- Integración con sistema de verificación Laravel

Componentes utilizados:
- x-guest-layout: Layout para páginas no autenticadas
- x-primary-button: Botón principal para reenvío
- Botón de logout estilizado manualmente

Estados de sesión:
- verification-link-sent: Confirmación de reenvío exitoso
- Sin estado: Primera visita a la página
- Error: Problemas en el reenvío (manejado por Laravel)

Flujo de funcionamiento:
1. Usuario se registra y es redirigido aquí
2. Sistema muestra mensaje informativo
3. Usuario puede reenviar email si no lo recibió
4. Sistema confirma el reenvío con mensaje verde
5. Usuario puede cerrar sesión si lo desea
6. Al verificar email, usuario es redirigido al dashboard

Acciones disponibles:
- Reenviar email de verificación
- Cerrar sesión y volver al login
- Verificar email (desde enlace en email)

Validación y seguridad:
- Token CSRF en ambos formularios
- Rate limiting para reenvío de emails
- Verificación de estado de autenticación
- Protección contra spam de verificación

Casos de uso:
- Usuarios recién registrados
- Reenvío de emails de verificación perdidos
- Cambio de cuenta durante proceso de verificación
- Problemas de entrega de email

Integración con Laravel:
- Sistema de verificación de email nativo
- Middleware de verificación
- Queue system para envío de emails
- Notificaciones por email
- Throttling de requests

Mensajes mostrados:
- Instrucciones iniciales de verificación
- Confirmación de reenvío exitoso
- Enlaces de acción claramente identificados

@package resources/views/auth
@author Luis Cajigas
@version 1.0
@route /verify-email
@middleware auth, throttle
============================================================================
--}}

<x-guest-layout>
    {{-- Mensaje informativo sobre el proceso de verificación --}}
    <div class="mb-4 text-sm text-gray-600">
        {{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}
    </div>

    {{-- Mensaje de confirmación cuando se reenvía el email de verificación --}}
    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 font-medium text-sm text-green-600">
            {{ __('A new verification link has been sent to the email address you provided during registration.') }}
        </div>
    @endif

    {{-- Contenedor de acciones disponibles --}}
    <div class="mt-4 flex items-center justify-between">
        {{-- Formulario para reenviar email de verificación --}}
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <div>
                <x-primary-button>
                    {{ __('Resend Verification Email') }}
                </x-primary-button>
            </div>
        </form>

        {{-- Formulario para cerrar sesión --}}
        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                {{ __('Log Out') }}
            </button>
        </form>
    </div>
</x-guest-layout>
