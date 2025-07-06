{{--
============================================================================
Componente Enlace de Navegación - ZapCMS
============================================================================

Este componente proporciona enlaces de navegación para la barra de navegación
principal del sistema. Incluye estados activos, efectos hover, transiciones
suaves y soporte completo para modo oscuro, diseñado para navegación horizontal
en desktop y tablets.

Funcionalidades principales:
- Enlace de navegación para barra principal
- Estado activo con indicador visual (borde inferior)
- Estados hover y focus con transiciones
- Soporte completo para modo oscuro
- Diseño inline-flex para navegación horizontal
- Padding y espaciado optimizado para desktop

Propiedades disponibles:
- active: boolean (por defecto: false) - Indica si el enlace está activo

Características técnicas:
- Tailwind CSS para estilos responsivos
- Lógica PHP para clases condicionales
- Merge de atributos con clases calculadas
- Transiciones CSS suaves (duration-150)
- Border-bottom como indicador de estado activo
- Font-medium para mejor legibilidad

Estados visuales:
- Activo: Borde índigo inferior, texto gris oscuro/blanco
- Inactivo: Sin borde, texto gris claro
- Hover: Texto más oscuro, borde gris
- Focus: Similar a hover con outline
- Dark mode: Colores adaptados automáticamente

Casos de uso:
- Navegación principal del sistema
- Menús de navegación horizontal
- Enlaces de secciones principales
- Navegación en desktop y tablets
- Barras de navegación superiores

Ejemplo de uso:
<x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
    {{ __('Dashboard') }}
</x-nav-link>

<x-nav-link :href="route('admin.posts.index')" :active="request()->routeIs('admin.posts.*')">
    {{ __('Posts') }}
</x-nav-link>

<x-nav-link href="/admin/users" :active="false">
    Usuarios
</x-nav-link>

Diferencias con responsive-nav-link:
- Diseño inline-flex para navegación horizontal
- Padding específico para desktop (px-1 pt-1)
- Borde inferior como indicador activo
- Optimizado para navegación horizontal
- Menor área de toque, más compacto

Integración con navegación:
- Usado en layouts/navigation.blade.php
- Parte de la barra de navegación principal
- Compatible con Alpine.js para interactividad
- Integración con sistema de rutas Laravel

Accesibilidad:
- Focus outline visible
- Contraste suficiente en todos los estados
- Transiciones suaves para mejor UX
- Soporte para navegación por teclado
- Indicadores visuales claros de estado

@package resources/views/components
@author Luis Cajigas
@version 1.0
@framework Tailwind CSS
@accessibility Focus y contraste incluidos
============================================================================
--}}

{{-- Propiedades del componente --}}
@props(['active'])

{{-- Lógica PHP para determinar clases CSS según estado activo --}}
@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-1 pt-1 border-b-2 border-indigo-400 dark:border-indigo-600 text-sm font-medium leading-5 text-gray-900 dark:text-gray-100 focus:outline-none focus:border-indigo-700 dark:focus:border-indigo-300 transition duration-150 ease-in-out'
            : 'inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200 hover:border-gray-300 dark:hover:border-gray-500 focus:outline-none focus:text-gray-700 dark:focus:text-gray-200 focus:border-gray-300 dark:focus:border-gray-500 transition duration-150 ease-in-out';
@endphp

{{-- Enlace de navegación con clases calculadas --}}
<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
