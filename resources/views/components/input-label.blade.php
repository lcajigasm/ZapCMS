{{--
============================================================================
Componente Etiqueta de Campo - ZapCMS
============================================================================

Este componente proporciona etiquetas consistentes para campos de formulario
en todo el sistema. Ofrece estilos unificados, soporte para modo oscuro y
flexibilidad para usar tanto propiedades como contenido slot.

Funcionalidades principales:
- Etiquetas de formulario con estilos consistentes
- Soporte completo para modo oscuro
- Flexibilidad de contenido (prop value o slot)
- Tipografía optimizada para legibilidad
- Atributos HTML personalizables
- Asociación automática con campos de formulario

Propiedades disponibles:
- value: string opcional - Texto de la etiqueta
- Slot alternativo si no se proporciona value

Características técnicas:
- Elemento HTML label semántico
- Tailwind CSS para estilos responsivos
- Merge de atributos con clases por defecto
- Font weight medium para destacar
- Colores adaptativos según tema
- Block display para layout consistente

Estados visuales:
- Modo claro: Texto gris oscuro (text-gray-700)
- Modo oscuro: Texto gris claro (text-gray-300)
- Font medium para mejor legibilidad
- Tamaño de fuente pequeño (text-sm)

Casos de uso:
- Etiquetas de campos de formulario
- Labels para inputs de texto
- Etiquetas de checkboxes y radios
- Formularios de autenticación
- Formularios de configuración

Ejemplo de uso:
<x-input-label for="email" :value="__('Email')" />

<x-input-label for="password">
    {{ __('Password') }}
</x-input-label>

<x-input-label for="name" :value="__('Name')" class="font-bold" />

Integración con formularios:
- Asociación con campos mediante atributo 'for'
- Compatible con validación Laravel
- Usado en formularios de autenticación
- Integración con componentes de input
- Soporte para internacionalización

Accesibilidad:
- Elemento label semántico
- Asociación correcta con campos de formulario
- Contraste adecuado en ambos temas
- Legibilidad optimizada con font-medium
- Soporte para lectores de pantalla

@package resources/views/components
@author Luis Cajigas
@version 1.0
@framework Tailwind CSS
@accessibility Label semántico incluido
============================================================================
--}}

{{-- Propiedades del componente --}}
@props(['value'])

{{-- Etiqueta de formulario con estilos consistentes --}}
<label {{ $attributes->merge(['class' => 'block font-medium text-sm text-gray-700 dark:text-gray-300']) }}>
    {{ $value ?? $slot }}
</label>
