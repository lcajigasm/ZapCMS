{{--
============================================================================
Vista de Edición de Perfil - ZapCMS
============================================================================

Esta vista proporciona una interfaz completa para que los usuarios gestionen
su perfil personal. Incluye múltiples secciones organizadas para actualizar
información personal, avatar, contraseña, autenticación de dos factores y
eliminación de cuenta.

Funcionalidades principales:
- Actualización de información personal (nombre, email)
- Gestión de avatar de usuario
- Cambio de contraseña con validación
- Configuración de autenticación de dos factores
- Opción de eliminación de cuenta
- Diseño modular con formularios separados

Características técnicas:
- Layout de aplicación (x-app-layout)
- Diseño responsivo con Tailwind CSS
- Formularios modulares incluidos como partials
- Soporte completo para modo oscuro
- Espaciado vertical consistente entre secciones
- Contenedores con ancho máximo para legibilidad

Secciones incluidas:
1. Información del perfil (nombre, email)
2. Avatar del usuario
3. Actualización de contraseña
4. Autenticación de dos factores
5. Eliminación de cuenta

Partials utilizados:
- profile.partials.update-profile-information-form
- profile.partials.update-avatar-form
- profile.partials.update-password-form
- profile.partials.two-factor-auth-form
- profile.partials.delete-user-form

Estructura visual:
- Header con título localizado
- Contenedor principal con padding responsivo
- Tarjetas individuales para cada sección
- Fondo blanco/gris oscuro según tema
- Sombras y bordes redondeados
- Ancho máximo para mejor legibilidad

Casos de uso:
- Actualización de datos personales
- Cambio de imagen de perfil
- Gestión de seguridad de cuenta
- Configuración de 2FA
- Eliminación de cuenta por parte del usuario

Seguridad implementada:
- Validación en cada formulario
- Confirmación para acciones críticas
- Autenticación de dos factores opcional
- Verificación de contraseña para cambios
- Proceso seguro de eliminación de cuenta

Integración con el sistema:
- Sistema de autenticación Laravel
- Gestión de archivos para avatars
- Validación de formularios
- Middleware de autenticación
- Políticas de autorización

Responsive design:
- Padding adaptativo (p-4 sm:p-8)
- Contenedores responsivos (sm:px-6 lg:px-8)
- Espaciado vertical consistente (space-y-6)
- Ancho máximo para legibilidad (max-w-xl)

@package resources/views/profile
@author Luis Cajigas
@version 1.0
@route /profile
@middleware auth
============================================================================
--}}

<x-app-layout>
    {{-- Header con título de la página --}}
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
            {{ __('admin.profile.title') }}
        </h2>
    </x-slot>

    {{-- Contenedor principal con espaciado vertical entre secciones --}}
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            {{-- Sección: Actualización de información del perfil --}}
            <div class="p-4 sm:p-8 bg-white dark:bg-gray-700 dark:border dark:border-gray-500 shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            {{-- Sección: Actualización de avatar --}}
            <div class="p-4 sm:p-8 bg-white dark:bg-gray-700 dark:border dark:border-gray-500 shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-avatar-form')
                </div>
            </div>

            {{-- Sección: Actualización de contraseña --}}
            <div class="p-4 sm:p-8 bg-white dark:bg-gray-700 dark:border dark:border-gray-500 shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            {{-- Sección: Autenticación de dos factores --}}
            <div class="p-4 sm:p-8 bg-white dark:bg-gray-700 dark:border dark:border-gray-500 shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.two-factor-auth-form')
                </div>
            </div>

            {{-- Sección: Eliminación de cuenta --}}
            <div class="p-4 sm:p-8 bg-white dark:bg-gray-700 dark:border dark:border-gray-500 shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
