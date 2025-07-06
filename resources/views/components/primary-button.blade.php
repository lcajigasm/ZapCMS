{{--
============================================================================
Componente Botón Principal - ZapCMS
============================================================================

Este componente define el botón principal del sistema, utilizado para acciones
primarias como envío de formularios, confirmaciones y acciones destacadas.
Proporciona estilos consistentes con soporte completo para modo oscuro y
estados interactivos.

Funcionalidades principales:
- Botón principal con estilos predefinidos del sistema
- Soporte completo para modo oscuro
- Estados interactivos (hover, focus, active)
- Transiciones suaves entre estados
- Atributos HTML personalizables
- Tipo submit por defecto para formularios

Características técnicas:
- Tailwind CSS para estilos responsivos
- Merge de atributos con valores por defecto
- Focus ring para accesibilidad
- Transiciones CSS suaves
- Tipografía consistente (uppercase, tracking)
- Colores adaptativos según tema

Estados visuales:
- Normal: Gris oscuro / Índigo en modo oscuro
- Hover: Gris más oscuro / Índigo más claro
- Focus: Ring de enfoque índigo
- Active: Gris muy oscuro / Índigo muy oscuro
- Disabled: Automático con opacity reducida

Casos de uso:
- Botones de envío de formularios
- Acciones principales en modales
- Confirmaciones importantes
- Botones de guardado
- Acciones destacadas en interfaces

Ejemplo de uso:
<x-primary-button type="submit">
    Guardar cambios
</x-primary-button>

<x-primary-button type="button" onclick="confirmar()">
    Confirmar acción
</x-primary-button>

Integración con el sistema:
- Formularios de autenticación
- Creación y edición de contenido
- Confirmaciones de acciones
- Botones de navegación principales
- Acciones CRUD destacadas

@package resources/views/components
@author Luis Cajigas
@version 1.0
@framework Tailwind CSS
@accessibility Focus ring incluido
============================================================================
--}}

{{-- Botón principal con estilos predefinidos y atributos personalizables --}}
<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 bg-gray-800 dark:bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white dark:text-gray-100 uppercase tracking-widest hover:bg-gray-700 dark:hover:bg-indigo-500 focus:bg-gray-700 dark:focus:bg-indigo-500 active:bg-gray-900 dark:active:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
