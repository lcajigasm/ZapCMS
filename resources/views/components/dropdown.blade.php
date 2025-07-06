{{--
============================================================================
Componente Dropdown - ZapCMS
============================================================================

Este componente proporciona un menú desplegable reutilizable con animaciones
suaves y soporte completo para modo oscuro. Utiliza Alpine.js para la
interactividad y ofrece múltiples opciones de configuración para alineación,
ancho y estilos personalizados.

Funcionalidades principales:
- Menú desplegable con trigger personalizable
- Animaciones de entrada y salida suaves
- Cierre automático al hacer clic fuera
- Soporte completo para modo oscuro
- Múltiples opciones de alineación
- Anchos configurables
- Clases CSS personalizables

Propiedades disponibles:
- align: 'left', 'right', 'top' (por defecto: 'right')
- width: '48' o valor personalizado (por defecto: '48')
- contentClasses: clases CSS para el contenido
- class: clases adicionales para el contenedor

Características técnicas:
- Alpine.js para gestión de estado reactivo
- Transiciones CSS con Tailwind
- Z-index alto para superposición correcta
- Ring shadow para efecto de profundidad
- Soporte RTL automático
- Responsive design integrado

Slots disponibles:
- trigger: Elemento que activa el dropdown
- content: Contenido del menú desplegable

Casos de uso:
- Menús de usuario en navegación
- Selectores de tema
- Menús contextuales
- Filtros y opciones
- Acciones de tabla

Ejemplo de uso:
<x-dropdown align="right" width="48">
    <x-slot name="trigger">
        <button>Abrir menú</button>
    </x-slot>
    <x-slot name="content">
        <a href="#">Opción 1</a>
        <a href="#">Opción 2</a>
    </x-slot>
</x-dropdown>

Integración con el sistema:
- Usado en navegación principal
- Menús de usuario y configuración
- Selectores de tema
- Acciones contextuales en tablas
- Filtros de contenido

@package resources/views/components
@author Luis Cajigas
@version 1.0
@framework Alpine.js, Tailwind CSS
@compatibility Modern browsers, responsive design
============================================================================
--}}

{{-- Propiedades del componente con valores por defecto --}}
@props(['align' => 'right', 'width' => '48', 'contentClasses' => 'py-1 bg-white dark:bg-gray-700', 'class' => ''])

@php
// Configuración de clases de alineación según la propiedad align
$alignmentClasses = match ($align) {
    'left' => 'ltr:origin-top-left rtl:origin-top-right start-0',
    'top' => 'origin-top',
    default => 'ltr:origin-top-right rtl:origin-top-left end-0',
};

// Configuración del ancho del dropdown
$width = match ($width) {
    '48' => 'w-48',
    default => $width,
};
@endphp

{{-- Contenedor principal con Alpine.js para gestión de estado --}}
<div class="relative" x-data="{ open: false }" @click.outside="open = false" @close.stop="open = false">
    {{-- Trigger del dropdown --}}
    <div @click="open = ! open">
        {{ $trigger }}
    </div>

    {{-- Contenido del dropdown con animaciones --}}
    <div x-show="open"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-75"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="absolute z-50 mt-2 {{ $width }} rounded-md shadow-lg {{ $alignmentClasses }}"
            @click="open = false">
        {{-- Contenedor interno con ring shadow y clases personalizables --}}
        <div class="rounded-md ring-1 ring-black ring-opacity-5 dark:ring-gray-500/20 {{ $contentClasses }} {{ $class }}">
            {{ $content }}
        </div>
    </div>
</div>
