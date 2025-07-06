{{--
============================================================================
Componente Estado de Sesión de Autenticación - ZapCMS
============================================================================

Este componente muestra mensajes de estado relacionados con procesos de
autenticación como confirmaciones de envío de emails, éxito en operaciones
o información importante para el usuario. Proporciona feedback visual
consistente en todo el sistema de autenticación.

Funcionalidades principales:
- Visualización de mensajes de estado de autenticación
- Renderizado condicional (solo si hay estado)
- Estilos consistentes para mensajes de éxito
- Atributos HTML personalizables
- Integración con sistema de sesiones Laravel

Propiedades requeridas:
- status: string|null - Mensaje de estado a mostrar

Características técnicas:
- Renderizado condicional con @if
- Tailwind CSS para estilos
- Merge de atributos con clases por defecto
- Color verde para indicar éxito/confirmación
- Font medium para destacar el mensaje
- Tamaño de fuente pequeño (text-sm)

Estados visuales:
- Visible: Cuando hay mensaje de estado
- Oculto: Cuando no hay mensaje (null/empty)
- Color verde para mensajes positivos
- Tipografía destacada con font-medium

Casos de uso:
- Confirmación de envío de email de recuperación
- Confirmación de reenvío de verificación
- Mensajes de éxito en autenticación
- Feedback de operaciones completadas
- Estados de procesos de autenticación

Ejemplo de uso:
<x-auth-session-status :status="session('status')" />

<x-auth-session-status 
    :status="session('verification-sent')" 
    class="mb-4" 
/>

<x-auth-session-status 
    :status="$customMessage" 
    class="text-blue-600" 
/>

Integración con Laravel:
- Compatible con session() helper
- Funciona con flash messages
- Integración con procesos de autenticación
- Soporte para mensajes temporales
- Compatible con middleware de autenticación

Contextos de uso:
- Páginas de recuperación de contraseña
- Verificación de email
- Procesos de registro
- Confirmaciones de autenticación
- Feedback de operaciones de usuario

Accesibilidad:
- Contraste adecuado con color verde
- Texto legible con font-medium
- Estructura semántica simple
- Compatible con lectores de pantalla

@package resources/views/components
@author Luis Cajigas
@version 1.0
@framework Laravel Sessions, Tailwind CSS
@accessibility Contraste y legibilidad incluidos
============================================================================
--}}

{{-- Propiedades del componente --}}
@props(['status'])

{{-- Renderizado condicional del mensaje de estado --}}
@if ($status)
    <div {{ $attributes->merge(['class' => 'font-medium text-sm text-green-600']) }}>
        {{ $status }}
    </div>
@endif
