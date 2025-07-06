{{--
============================================================================
Vista de Creación de Páginas - ZapCMS
============================================================================

Esta vista proporciona la interfaz para crear nuevas páginas estáticas en el
CMS. Utiliza un formulario compartido (_form.blade.php) que incluye todos
los campos necesarios para la creación de páginas, incluyendo contenido,
SEO y configuración de página de inicio.

Funcionalidades principales:
- Formulario completo de creación de páginas
- Integración con formulario compartido reutilizable
- Validación completa de campos
- Editor TinyMCE para contenido rico
- Campos SEO integrados
- Opción de establecer como página de inicio

Características técnicas:
- Layout de aplicación (x-app-layout)
- Inclusión de formulario parcial (_form)
- Método POST para creación
- Protección CSRF automática
- Soporte completo para modo oscuro
- Responsive design integrado

Formulario incluido:
- Título de la página (requerido)
- Slug personalizable (generado automáticamente)
- Contenido con editor TinyMCE
- Checkbox para página de inicio
- Campos SEO completos (meta title, description, etc.)
- Botones de acción (crear/cancelar)

Casos de uso:
- Creación de páginas estáticas del sitio
- Páginas de información (Acerca de, Contacto, etc.)
- Páginas de políticas y términos
- Landing pages personalizadas
- Configuración de nueva página de inicio

Integración con el sistema:
- Ruta: admin.pages.store
- Formulario compartido: admin.pages._form
- Middleware: auth, admin
- Validación Laravel integrada
- Editor TinyMCE con subida de imágenes

Validación incluida:
- Título requerido y único
- Slug único y formato válido
- Contenido requerido
- Campos SEO opcionales
- Validación de página de inicio única

Responsive design:
- Formulario adaptativo móvil/desktop
- Editor responsive
- Botones optimizados para touch
- Layout flexible para diferentes resoluciones

Seguridad implementada:
- Token CSRF en formulario
- Validación server-side completa
- Sanitización de contenido
- Autorización de acceso
- Protección contra XSS

@package resources/views/admin/pages
@author Luis Cajigas
@version 1.0
@route /admin/pages/create
@middleware auth, admin
@uses admin.pages._form
============================================================================
--}}

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
            {{ __('Crear nueva página') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-600 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form action="{{ route('admin.pages.store') }}" method="POST">
                        @include('admin.pages._form', ['submitButtonText' => __('buttons.create_page')])
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
