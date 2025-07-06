{{--
============================================================================
Componente Mensajes de Error de Input - ZapCMS
============================================================================

Este componente muestra mensajes de error de validación para campos de formulario.
Proporciona una presentación consistente y accesible de errores, con soporte
para múltiples mensajes por campo y estilos adaptativos para modo oscuro.

Funcionalidades principales:
- Visualización de mensajes de error de validación
- Soporte para múltiples mensajes por campo
- Lista estructurada con espaciado consistente
- Colores de error estándar del sistema
- Renderizado condicional (solo si hay errores)
- Atributos HTML personalizables

Propiedades requeridas:
- messages: array|string - Mensajes de error a mostrar

Características técnicas:
- Renderizado condicional con @if
- Conversión automática a array para mensajes únicos
- Clases Tailwind CSS para estilos
- Lista HTML semántica (<ul><li>)
- Merge de atributos con clases por defecto
- Espaciado vertical entre mensajes

Estados visuales:
- Texto rojo para indicar error
- Tamaño de fuente pequeño (text-sm)
- Espaciado vertical entre múltiples mensajes
- Sin renderizado si no hay mensajes

Casos de uso:
- Errores de validación en formularios
- Mensajes de error de campos específicos
- Feedback visual de validación
- Errores de autenticación
- Validación en tiempo real

Ejemplo de uso:
<x-input-error :messages="$errors->get('email')" class="mt-2" />

<x-input-error :messages="['Campo requerido', 'Formato inválido']" />

<x-input-error 
    :messages="$errors->get('password')" 
    class="mt-2 text-red-500" 
/>

Integración con Laravel:
- Compatible con $errors de Laravel
- Funciona con validación de formularios
- Integración con Request validation
- Soporte para mensajes personalizados
- Compatible con old() helper

Accesibilidad:
- Estructura semántica con listas
- Colores de contraste adecuados
- Texto legible en diferentes tamaños
- Asociación implícita con campos de formulario

@package resources/views/components
@author Luis Cajigas
@version 1.0
@framework Laravel Validation, Tailwind CSS
@accessibility Estructura semántica incluida
============================================================================
--}}

{{-- Propiedades del componente --}}
@props(['messages'])

{{-- Renderizado condicional solo si hay mensajes de error --}}
@if ($messages)
    {{-- Lista de mensajes con estilos de error --}}
    <ul {{ $attributes->merge(['class' => 'text-sm text-red-600 space-y-1']) }}>
        @foreach ((array) $messages as $message)
            <li>{{ $message }}</li>
        @endforeach
    </ul>
@endif
