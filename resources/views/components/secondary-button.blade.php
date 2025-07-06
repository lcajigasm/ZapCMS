{{--
============================================================================
Componente Botón Secundario - ZapCMS
============================================================================

Este componente define el botón secundario del sistema, utilizado para acciones
de menor importancia como cancelar, editar o acciones alternativas. Proporciona
estilos consistentes con soporte completo para modo oscuro y estados interactivos,
complementando al botón principal.

Funcionalidades principales:
- Botón secundario con estilos predefinidos del sistema
- Soporte completo para modo oscuro
- Estados interactivos (hover, focus, active, disabled)
- Transiciones suaves entre estados
- Atributos HTML personalizables
- Tipo button por defecto para evitar envíos accidentales

Características técnicas:
- Tailwind CSS para estilos responsivos
- Merge de atributos con valores por defecto
- Focus ring para accesibilidad
- Transiciones CSS suaves
- Tipografía consistente (uppercase, tracking)
- Colores adaptativos según tema
- Shadow-sm para profundidad sutil

Estados visuales:
- Normal: Fondo blanco con borde gris / Gris en modo oscuro
- Hover: Fondo gris claro / Gris más claro en modo oscuro
- Focus: Ring de enfoque índigo
- Disabled: Opacity reducida automáticamente
- Dark mode: Colores adaptados automáticamente

Casos de uso:
- Botones de cancelación en formularios
- Acciones de edición en tablas
- Botones alternativos en modales
- Navegación secundaria
- Acciones menos críticas

Ejemplo de uso:
<x-secondary-button type="button" onclick="cancelar()">
    Cancelar
</x-secondary-button>

<x-secondary-button>
    Editar
</x-secondary-button>

<x-secondary-button :disabled="true">
    No disponible
</x-secondary-button>

Integración con el sistema:
- Formularios de edición y creación
- Tablas de administración
- Modales de confirmación
- Navegación de páginas
- Acciones CRUD secundarias

Diferencias con primary-button:
- Colores más sutiles y menos llamativos
- Usado para acciones secundarias
- Fondo claro en lugar de oscuro
- Menor peso visual en la interfaz

@package resources/views/components
@author Luis Cajigas
@version 1.0
@framework Tailwind CSS
@accessibility Focus ring incluido
============================================================================
--}}

{{-- Botón secundario con estilos predefinidos y atributos personalizables --}}
<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center px-4 py-2 bg-white dark:bg-gray-500 border border-gray-300 dark:border-gray-400 rounded-md font-semibold text-xs text-gray-700 dark:text-gray-100 uppercase tracking-widest shadow-sm hover:bg-gray-50 dark:hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 disabled:opacity-25 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
