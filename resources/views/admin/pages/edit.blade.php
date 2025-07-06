{{--
============================================================================
Vista de Edición de Páginas - ZapCMS
============================================================================

Esta vista proporciona la interfaz para editar páginas existentes en el CMS.
Utiliza el mismo formulario compartido (_form.blade.php) que la vista de
creación, pero con valores prellenados del modelo de página existente y
método PUT para actualización.

Funcionalidades principales:
- Formulario completo de edición de páginas
- Valores prellenados del modelo existente
- Integración con formulario compartido reutilizable
- Validación completa de campos
- Editor TinyMCE con contenido actual
- Campos SEO con metadatos existentes

Características técnicas:
- Layout de aplicación (x-app-layout)
- Inclusión de formulario parcial (_form)
- Método PUT para actualización
- Protección CSRF automática
- Título dinámico con nombre de página
- Soporte completo para modo oscuro

Datos prellenados:
- Título actual de la página
- Slug existente (editable)
- Contenido completo con formato
- Estado de página de inicio
- Metadatos SEO existentes
- Configuración actual de la página

Casos de uso:
- Actualización de contenido de páginas
- Modificación de metadatos SEO
- Cambio de slug de página
- Actualización de título
- Modificación de estado de página de inicio

Integración con el sistema:
- Ruta: admin.pages.update
- Formulario compartido: admin.pages._form
- Modelo: Page pasado como parámetro
- Middleware: auth, admin
- Validación Laravel integrada

Validación incluida:
- Título requerido y único (excepto actual)
- Slug único y formato válido (excepto actual)
- Contenido requerido
- Campos SEO opcionales
- Validación de página de inicio única

Responsive design:
- Formulario adaptativo móvil/desktop
- Editor responsive con contenido existente
- Botones optimizados para touch
- Layout flexible para diferentes resoluciones

Seguridad implementada:
- Token CSRF en formulario
- Método PUT para actualización
- Validación server-side completa
- Sanitización de contenido
- Autorización de acceso

Diferencias con create:
- Método PUT en lugar de POST
- Valores prellenados del modelo
- Título dinámico con nombre de página
- Botón "Actualizar" en lugar de "Crear"
- Validación que excluye el registro actual

@package resources/views/admin/pages
@author Luis Cajigas
@version 1.0
@route /admin/pages/{page}/edit
@middleware auth, admin
@uses admin.pages._form
============================================================================
--}}

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
            {{ __('Editar Página') }}: {{ $page->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-600 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form action="{{ route('admin.pages.update', $page) }}" method="POST">
                        @method('PUT')
                        @include('admin.pages._form', ['page' => $page, 'submitButtonText' => __('buttons.update_page')])
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
