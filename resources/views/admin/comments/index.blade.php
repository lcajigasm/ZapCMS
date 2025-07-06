{{--
============================================================================
Vista Principal de Administración de Comentarios - ZapCMS
============================================================================

Esta vista proporciona una interfaz completa para la gestión de comentarios
del blog. Incluye funcionalidades avanzadas de filtrado, búsqueda, acciones
en lote, moderación individual y paginación, permitiendo a los administradores
gestionar eficientemente todos los comentarios con herramientas profesionales.

Funcionalidades principales:
- Listado paginado de todos los comentarios del sistema
- Filtrado avanzado por estado (pendiente, aprobado, rechazado, spam)
- Búsqueda en tiempo real por contenido, autor o email
- Acciones en lote para múltiples comentarios simultáneamente
- Moderación individual con iconos intuitivos y colores semánticos
- Información completa del autor con avatar Gravatar
- Enlaces directos al post relacionado para contexto
- Indicadores visuales de estado con colores distintivos

Características técnicas:
- Layout de aplicación (x-app-layout)
- Tabla responsive con scroll horizontal
- JavaScript vanilla para selección múltiple
- Formularios con protección CSRF
- Componentes Blade reutilizables
- Iconos SVG para acciones
- Confirmación de eliminación con JavaScript
- Soporte completo para modo oscuro

Filtros disponibles:
- Estado: Todos, Pendiente, Aprobado, Rechazado, Spam
- Búsqueda: Por contenido, nombre del autor o email
- Botón de limpiar filtros cuando están activos
- Persistencia de filtros en URL para navegación

Acciones en lote:
- Aprobar comentarios seleccionados
- Rechazar comentarios seleccionados
- Marcar como spam comentarios seleccionados
- Eliminar comentarios seleccionados (con confirmación)
- Habilitación dinámica del botón según selección

Información mostrada:
- Avatar Gravatar del autor del comentario
- Nombre y email del comentarista
- Contenido del comentario (limitado a 100 caracteres)
- Indicador de respuesta a otro comentario
- Título del post relacionado con enlace
- Estado actual con colores semánticos
- Fecha de creación formateada

Acciones individuales:
- Ver: Acceso a vista detallada del comentario
- Editar: Formulario de edición completo
- Aprobar: Solo si no está aprobado
- Rechazar: Solo si no está rechazado
- Marcar spam: Solo si no está marcado como spam
- Eliminar: Con confirmación obligatoria

JavaScript funcionalidades:
- Seleccionar/deseleccionar todos los comentarios
- Actualización dinámica del botón de aplicar acciones
- Confirmación específica para eliminación masiva
- Manejo de eventos de checkbox
- Validación antes de envío de formularios

Casos de uso:
- Moderación diaria de comentarios del blog
- Gestión de spam y contenido inapropiado
- Búsqueda de comentarios específicos por autor
- Acciones masivas en múltiples comentarios
- Supervisión de actividad de comentarios
- Auditoría de moderación

Responsive design:
- Tabla con scroll horizontal en móviles
- Filtros adaptados para dispositivos pequeños
- Botones optimizados para touch
- Espaciado adecuado en todas las resoluciones

Integración con el sistema:
- Rutas: admin.comments.*
- Modelos: Comment con relaciones Post y User
- Enums: CommentStatus para estados
- Middleware: auth, admin
- Paginación Laravel integrada

Seguridad implementada:
- Protección CSRF en todos los formularios
- Confirmación antes de eliminaciones
- Validación de permisos de administrador
- Sanitización de datos mostrados
- Autorización de acceso controlada

Estados de comentario:
- Pendiente: Esperando moderación
- Aprobado: Visible en el blog público
- Rechazado: No visible, marcado como inapropiado
- Spam: Marcado como contenido spam

@package resources/views/admin/comments
@author Luis Cajigas
@version 1.0
@route /admin/comments
@middleware auth, admin
@framework JavaScript, Tailwind CSS
============================================================================
--}}
<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('comments.comment_management') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-8">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <!-- Filtros -->
                    <div class="mb-6">
                        <form action="{{ route('admin.comments.index') }}" method="GET" class="flex flex-wrap items-center gap-4">
                            <div class="flex items-center">
                                <label for="status" class="mr-2 text-sm font-medium">{{ __('comments.status_label') }}</label>
                                <select name="status" id="status" class="rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-800 text-gray-900 dark:text-gray-100 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                    <option value="">{{ __('comments.all') }}</option>
                                    @foreach($statuses as $status)
                                        <option value="{{ $status->value }}" {{ request('status') == $status->value ? 'selected' : '' }}>
                                            {{ ucfirst($status->name) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="flex items-center flex-grow">
                                <label for="search" class="mr-2 text-sm font-medium">{{ __('comments.search_label') }}</label>
                                <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="{{ __('comments.search_comments') }}" class="rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-800 text-gray-900 dark:text-gray-100 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 flex-grow">
                            </div>
                            <x-primary-button type="submit">
                                {{ __('comments.filter') }}
                            </x-primary-button>
                            @if(request('status') || request('search'))
                                <a href="{{ route('admin.comments.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 dark:bg-gray-700 border border-transparent rounded-md font-semibold text-xs text-gray-800 dark:text-gray-300 uppercase tracking-widest hover:bg-gray-200 dark:hover:bg-gray-600 focus:bg-gray-200 dark:focus:bg-gray-600 active:bg-gray-300 dark:active:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                                    {{ __('comments.clear') }}
                                </a>
                            @endif
                        </form>
                    </div>

                    <!-- Bulk Actions - Solo para administradores -->
                    @if(Auth::user()->is_admin)
                        <div class="mb-6">
                            <form action="{{ route('admin.comments.bulk-update') }}" method="POST" id="bulk-form">
                                @csrf
                                <div class="flex items-center gap-2">
                                    <select name="action" id="bulk-action" class="rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-800 text-gray-900 dark:text-gray-100 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                        <option value="">{{ __('comments.bulk_actions') }}</option>
                                        <option value="approve">{{ __('comments.approve') }}</option>
                                        <option value="reject">{{ __('comments.reject') }}</option>
                                        <option value="spam">{{ __('comments.mark_as_spam') }}</option>
                                        <option value="delete">{{ __('comments.delete') }}</option>
                                    </select>
                                    <x-primary-button type="submit" id="apply-bulk" disabled>
                                        {{ __('comments.apply') }}
                                    </x-primary-button>
                                </div>
                            </form>
                        </div>
                    @endif

                    <!-- Tabla de comentarios -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-600">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    @if(Auth::user()->is_admin)
                                        <th class="px-4 py-3 text-left">
                                            <input type="checkbox" id="select-all" class="rounded border-gray-300 dark:border-gray-700 text-indigo-600 focus:ring-indigo-500">
                                        </th>
                                    @endif
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        {{ __('comments.author') }}
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        {{ __('comments.comment') }}
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        {{ __('comments.post') }}
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider w-28">
                                        {{ __('comments.status') }}
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        {{ __('comments.date') }}
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        {{ __('comments.actions') }}
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-600">
                                @forelse($comments as $comment)
                                    <tr>
                                        @if(Auth::user()->is_admin)
                                            <td class="px-4 py-4 whitespace-nowrap">
                                                <input type="checkbox" name="selected[]" form="bulk-form" value="{{ $comment->id }}" class="comment-checkbox rounded border-gray-300 dark:border-gray-700 text-indigo-600 focus:ring-indigo-500">
                                            </td>
                                        @endif
                                        <td class="px-4 py-4">
                                            <div class="flex items-center">
                                                <img src="{{ $comment->gravatar_url }}" alt="Avatar" class="h-8 w-8 rounded-full">
                                                <div class="ml-3">
                                                    <div class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                                        {{ $comment->commenter_name }}
                                                    </div>
                                                    <div class="text-sm text-gray-500 dark:text-gray-400">
                                                        {{ $comment->email }}
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-4 py-4">
                                            <div class="text-sm text-gray-900 dark:text-gray-100 line-clamp-2">
                                                {{ \Illuminate\Support\Str::limit($comment->content, 100) }}
                                            </div>
                                            @if($comment->isReply())
                                                <div class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                                    {{ __('comments.reply_to_another_comment') }}
                                                </div>
                                            @endif
                                        </td>
                                        <td class="px-4 py-4">
                                            <div class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                                <a href="{{ route('blog.show', $comment->post->slug) }}" class="hover:underline text-indigo-600 dark:text-indigo-400" target="_blank">
                                                    {{ \Illuminate\Support\Str::limit($comment->post->title, 30) }}
                                                </a>
                                            </div>
                                        </td>
                                        <td class="px-4 py-4 min-w-[120px]">
                                            <span class="{{ $comment->status->getCssClass() }} whitespace-nowrap">
                                                {{ $comment->status->getLabel() }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-4 text-sm text-gray-500 dark:text-gray-400">
                                            {{ $comment->created_at->format('d/m/Y H:i') }}
                                        </td>
                                        <td class="px-4 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            @if(Auth::user()->is_admin)
                                                <div class="flex space-x-2">
                                                    <!-- Ver - Solo administradores -->
                                                    <a href="{{ route('admin.comments.show', $comment) }}" class="text-indigo-600 dark:text-indigo-400 hover:text-indigo-900 dark:hover:text-indigo-300">
                                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                        </svg>
                                                    </a>
                                                    <!-- Editar - Solo administradores -->
                                                    <a href="{{ route('admin.comments.edit', $comment) }}" class="text-blue-600 dark:text-blue-400 hover:text-blue-900 dark:hover:text-blue-300">
                                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                        </svg>
                                                    </a>
                                                    
                                                    <!-- Acciones de moderación -->
                                                    @if($comment->status->value !== \App\Enums\CommentStatus::APPROVED->value)
                                                        <form action="{{ route('admin.comments.approve', $comment) }}" method="POST" class="inline">
                                                            @csrf
                                                            <button type="submit" class="text-green-600 dark:text-green-400 hover:text-green-900 dark:hover:text-green-300">
                                                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                                                </svg>
                                                            </button>
                                                        </form>
                                                    @endif
                                                    @if($comment->status->value !== \App\Enums\CommentStatus::REJECTED->value)
                                                        <form action="{{ route('admin.comments.reject', $comment) }}" method="POST" class="inline">
                                                            @csrf
                                                            <button type="submit" class="text-yellow-600 dark:text-yellow-400 hover:text-yellow-900 dark:hover:text-yellow-300">
                                                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                                </svg>
                                                            </button>
                                                        </form>
                                                    @endif
                                                    @if($comment->status->value !== \App\Enums\CommentStatus::SPAM->value)
                                                        <form action="{{ route('admin.comments.spam', $comment) }}" method="POST" class="inline">
                                                            @csrf
                                                            <button type="submit" class="text-orange-600 dark:text-orange-400 hover:text-orange-900 dark:hover:text-orange-300">
                                                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                                                </svg>
                                                            </button>
                                                        </form>
                                                    @endif
                                                    <form action="{{ route('admin.comments.destroy', $comment) }}" method="POST" class="inline" onsubmit="return confirm('¿Estás seguro de que quieres eliminar este comentario?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-red-600 dark:text-red-400 hover:text-red-900 dark:hover:text-red-300">
                                                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                            </svg>
                                                        </button>
                                                    </form>
                                                </div>
                                            @else
                                                <div class="text-gray-400 dark:text-gray-500 text-sm">
                                                    {{ __('comments.no_actions_available') }}
                                                </div>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ Auth::user()->is_admin ? '7' : '6' }}" class="px-4 py-4 text-center text-gray-500 dark:text-gray-400">
                                            {{ __('comments.no_comments_found') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Paginación -->
                    <div class="mt-4">
                        {{ $comments->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(Auth::user()->is_admin)
        <script>
            // Script para manejar las casillas de verificación y acciones masivas - Solo para administradores
            document.addEventListener('DOMContentLoaded', function() {
                const selectAllCheckbox = document.getElementById('select-all');
                const commentCheckboxes = document.querySelectorAll('.comment-checkbox');
                const bulkActionSelect = document.getElementById('bulk-action');
                const applyBulkButton = document.getElementById('apply-bulk');
                const bulkForm = document.getElementById('bulk-form');

                // Solo ejecutar si los elementos existen (solo para administradores)
                if (selectAllCheckbox && bulkActionSelect && applyBulkButton && bulkForm) {
                    // Seleccionar/deseleccionar todos
                    selectAllCheckbox.addEventListener('change', function() {
                        commentCheckboxes.forEach(checkbox => {
                            checkbox.checked = this.checked;
                        });
                        updateApplyButton();
                    });

                    // Actualizar estado del botón "Apply"
                    commentCheckboxes.forEach(checkbox => {
                        checkbox.addEventListener('change', updateApplyButton);
                    });

                    bulkActionSelect.addEventListener('change', updateApplyButton);

                    function updateApplyButton() {
                        const anyChecked = Array.from(commentCheckboxes).some(checkbox => checkbox.checked);
                        const actionSelected = bulkActionSelect.value !== '';
                        
                        applyBulkButton.disabled = !(anyChecked && actionSelected);
                    }

                    // Confirmar antes de enviar acciones masivas
                    bulkForm.addEventListener('submit', function(e) {
                        const action = bulkActionSelect.value;
                        const checkedCount = Array.from(commentCheckboxes).filter(checkbox => checkbox.checked).length;
                        
                        if (action === 'delete') {
                            if (!confirm('¿Estás seguro de que quieres eliminar ' + checkedCount + ' comentarios?')) {
                                e.preventDefault();
                            }
                        }
                    });
                }
            });
        </script>
    @endif
</x-app-layout>
