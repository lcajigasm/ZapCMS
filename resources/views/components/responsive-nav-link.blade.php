{{--
============================================================================
Componente Enlace de Navegación Responsivo - ZapCMS
============================================================================

Este componente proporciona enlaces de navegación optimizados para dispositivos
móviles y tablets. Incluye estados activos, efectos hover, transiciones suaves
y soporte completo para modo oscuro, diseñado específicamente para menús
colapsables en navegación responsiva.

Funcionalidades principales:
- Enlace de navegación para menús móviles
- Estado activo con indicador visual (borde izquierdo)
- Estados hover y focus con transiciones
- Soporte completo para modo oscuro
- Diseño de ancho completo para móviles
- Padding y espaciado optimizado para touch

Propiedades disponibles:
- active: boolean (por defecto: false) - Indica si el enlace está activo

Características técnicas:
- Tailwind CSS para estilos responsivos
- Lógica PHP para clases condicionales
- Merge de atributos con clases calculadas
- Transiciones CSS suaves (duration-150)
- Border-left como indicador de estado activo
- Font-medium para mejor legibilidad

Estados visuales:
- Activo: Borde índigo, fondo índigo claro, texto índigo
- Inactivo: Sin borde, fondo transparente, texto gris
- Hover: Fondo gris claro, texto más oscuro
- Focus: Similar a hover con outline
- Dark mode: Colores adaptados automáticamente

Casos de uso:
- Navegación móvil colapsable
- Menús hamburguesa
- Navegación en tablets
- Enlaces de secciones principales
- Menús de usuario en móviles

Ejemplo de uso:
<x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
    {{ __('Dashboard') }}
</x-responsive-nav-link>

<x-responsive-nav-link :href="route('profile.edit')" :active="request()->routeIs('profile.*')">
    {{ __('Profile') }}
</x-responsive-nav-link>

<x-responsive-nav-link href="/admin/posts" :active="false">
    Posts
</x-responsive-nav-link>

Diferencias con nav-link:
- Diseño de ancho completo (w-full)
- Padding específico para touch (ps-3 pe-4 py-2)
- Borde izquierdo como indicador activo
- Optimizado para navegación vertical
- Mayor área de toque para móviles

Integración con navegación:
- Usado en layouts/navigation.blade.php
- Parte del menú móvil colapsable
- Compatible con Alpine.js para interactividad
- Integración con sistema de rutas Laravel

Accesibilidad:
- Focus outline visible
- Área de toque adecuada para móviles
- Contraste suficiente en todos los estados
- Transiciones suaves para mejor UX
- Soporte para navegación por teclado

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
            ? 'block w-full ps-3 pe-4 py-2 border-l-4 border-indigo-400 dark:border-indigo-600 text-start text-base font-medium text-indigo-700 dark:text-indigo-300 bg-indigo-50 dark:bg-indigo-900/50 focus:outline-none focus:text-indigo-800 dark:focus:text-indigo-200 focus:bg-indigo-100 dark:focus:bg-indigo-900 focus:border-indigo-700 dark:focus:border-indigo-300 transition duration-150 ease-in-out'
            : 'block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-gray-600 dark:text-gray-400 hover:text-gray-800 dark:hover:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700 hover:border-gray-300 dark:hover:border-gray-500 focus:outline-none focus:text-gray-800 dark:focus:text-gray-200 focus:bg-gray-50 dark:focus:bg-gray-700 focus:border-gray-300 dark:focus:border-gray-500 transition duration-150 ease-in-out';
@endphp

{{-- Enlace de navegación responsivo con clases calculadas --}}
<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
