{{--
============================================================================
Componente Logo de la Aplicación - ZapCMS
============================================================================

Este componente renderiza el logo principal del ZapCMS utilizado en la
navegación y otras áreas de la interfaz administrativa. Proporciona una
imagen SVG optimizada con atributos personalizables para diferentes
contextos de uso.

Funcionalidades principales:
- Logo SVG optimizado para rendimiento
- Atributos personalizables mediante $attributes
- Texto alternativo para accesibilidad
- Integración con sistema de assets de Laravel
- Soporte para diferentes tamaños y contextos

Características técnicas:
- Imagen SVG vectorial escalable
- Asset servido desde public/images/
- Atributos dinámicos con Blade
- Alt text para lectores de pantalla
- Optimización automática de carga

Uso del componente:
- <x-application-logo class="h-8 w-8" />
- <x-application-logo class="h-12 w-12 text-blue-500" />
- Acepta cualquier atributo HTML estándar

Casos de uso:
- Logo en barra de navegación principal
- Encabezados de páginas administrativas
- Emails y documentos del sistema
- Páginas de autenticación
- Footer y elementos de marca

Personalización:
- Tamaño mediante clases CSS (h-*, w-*)
- Color mediante clases de Tailwind CSS
- Posicionamiento con clases de layout
- Efectos hover y transiciones

@package resources/views/components
@author Luis Cajigas
@version 1.0
@asset public/images/storm.svg
@accessibility Alt text incluido
============================================================================
--}}

{{-- Logo principal del ZapCMS con atributos personalizables --}}
<img src="{{ asset('images/storm.svg') }}" {{ $attributes }} alt="Logo Admin"/>
