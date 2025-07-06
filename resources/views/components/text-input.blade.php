{{--
============================================================================
Componente Campo de Texto - ZapCMS
============================================================================

Este componente proporciona un campo de entrada de texto estilizado y consistente
para formularios del sistema. Incluye soporte completo para modo oscuro, estados
de enfoque, validación visual y accesibilidad, manteniendo la coherencia visual
en toda la aplicación.

Funcionalidades principales:
- Campo de texto con estilos predefinidos del sistema
- Soporte completo para modo oscuro
- Estados de enfoque con ring visual
- Opción de deshabilitación
- Bordes y sombras consistentes
- Atributos HTML personalizables

Propiedades disponibles:
- disabled: boolean (por defecto: false)
- Todos los atributos HTML estándar de input

Características técnicas:
- Tailwind CSS para estilos responsivos
- Merge de atributos con clases por defecto
- Focus ring para accesibilidad
- Colores adaptativos según tema
- Border radius consistente
- Shadow-sm para profundidad sutil

Estados visuales:
- Normal: Border gris con fondo adaptativo
- Focus: Border y ring índigo
- Disabled: Estilos automáticos de deshabilitación
- Dark mode: Colores adaptados automáticamente

Casos de uso:
- Campos de texto en formularios
- Inputs de búsqueda
- Campos de configuración
- Formularios de autenticación
- Edición de contenido

Ejemplo de uso:
<x-text-input 
    type="text" 
    name="title" 
    placeholder="Título del post"
    value="{{ old('title') }}"
    required 
/>

<x-text-input 
    type="email" 
    name="email" 
    :disabled="true"
    value="{{ $user->email }}"
/>

Integración con el sistema:
- Formularios de autenticación
- Creación y edición de posts
- Configuración de usuario
- Búsquedas del sistema
- Campos de metadatos

Accesibilidad:
- Focus ring visible para navegación por teclado
- Soporte para lectores de pantalla
- Contraste adecuado en ambos temas
- Estados disabled claramente diferenciados

@package resources/views/components
@author Luis Cajigas
@version 1.0
@framework Tailwind CSS
@accessibility Focus ring y contraste incluidos
============================================================================
--}}

{{-- Propiedades del componente con valor por defecto --}}
@props(['disabled' => false])

{{-- Campo de texto con estilos predefinidos y atributos personalizables --}}
<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm']) !!}>
