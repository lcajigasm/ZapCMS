{{--
============================================================================
Vista de Detalle de Comentarios - ZapCMS
============================================================================

Esta vista proporciona una interfaz detallada para visualizar comentarios
individuales con toda su información completa, metadatos, historial de
moderación y respuestas anidadas. Incluye acciones de moderación directas
y navegación contextual para una gestión eficiente.

Funcionalidades principales:
- Visualización completa del comentario con todos los metadatos
- Información detallada del autor con avatar Gravatar
- Historial completo de moderación y aprobación
- Visualización de respuestas anidadas al comentario
- Acciones de moderación directas desde la vista
- Navegación contextual al post relacionado
- Información técnica (IP, User Agent) para auditoría

Características técnicas:
- Layout de aplicación (x-app-layout)
- Diseño responsive de dos columnas
- Componentes Blade reutilizables
- Enlaces externos con target="_blank"
- Formateo de fechas localizado
- Soporte completo para modo oscuro
- Navegación breadcrumb integrada

Información del comentario:
- Avatar Gravatar del autor (16x16px)
- Nombre completo del comentarista
- Email del autor del comentario
- Estado actual con colores semánticos
- Post relacionado con enlace directo
- Fecha de creación formateada
- Fecha de aprobación/rechazo si aplica
- Usuario que realizó la moderación

Metadatos técnicos:
- Dirección IP del comentarista
- User Agent completo del navegador
- Información de auditoría y seguimiento
- Datos para investigación de spam
- Historial de cambios de estado

Acciones de moderación:
- Editar: Acceso al formulario de edición
- Aprobar: Solo si no está aprobado
- Rechazar: Solo si no está rechazado
- Marcar spam: Solo si no está marcado como spam
- Eliminar: Con confirmación obligatoria

Respuestas anidadas:
- Listado de todas las respuestas al comentario
- Avatar y nombre del autor de cada respuesta
- Fecha relativa de cada respuesta
- Estado de moderación de cada respuesta
- Enlace directo para editar respuestas

Casos de uso:
- Revisión detallada antes de moderación
- Investigación de comentarios reportados
- Análisis de patrones de spam
- Gestión de conversaciones complejas
- Auditoría de actividad de comentarios
- Moderación contextual con información completa

Responsive design:
- Layout de dos columnas en desktop
- Apilado vertical en móviles
- Información técnica adaptada para móviles
- Botones de acción optimizados para touch
- Texto legible en todas las resoluciones

Integración con el sistema:
- Rutas: admin.comments.show
- Modelos: Comment con relaciones Post, User, replies
- Enums: CommentStatus para estados
- Middleware: auth, admin
- Gravatar API para avatares

Navegación:
- Botón "Volver al listado" en header
- Enlaces directos al post público
- Navegación a edición de respuestas
- Breadcrumb contextual

Seguridad implementada:
- Validación de permisos de administrador
- Confirmación antes de eliminación
- Protección CSRF en formularios
- Sanitización de datos mostrados
- Acceso controlado a información sensible

Estados visuales:
- Colores semánticos para estados de comentario
- Badges distintivos para cada estado
- Iconos intuitivos para acciones
- Hover effects para mejor UX
- Indicadores de respuestas anidadas

@package resources/views/admin/comments
@author Luis Cajigas
@version 1.0
@route /admin/comments/{comment}
@middleware auth, admin
@framework Tailwind CSS, Gravatar API
============================================================================
--}}

<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('comments.view_comment') }}
            </h2>
            <div>
                <a href="{{ route('admin.comments.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 dark:bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-white dark:text-gray-800 uppercase tracking-widest hover:bg-gray-700 dark:hover:bg-white focus:bg-gray-700 dark:focus:bg-white active:bg-gray-900 dark:active:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                    {{ __('comments.back_to_list') }}
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-8">
                <div class="p-6">
                    <div class="flex flex-col md:flex-row">
                        <!-- Información del comentario -->
                        <div class="w-full md:w-1/3 mb-6 md:mb-0 md:pr-6">
                            <div class="bg-gray-50 dark:bg-gray-700 p-5 rounded-lg">
                                <div class="flex items-center mb-4">
                                    <img src="{{ $comment->gravatar_url }}" alt="Avatar" class="h-16 w-16 rounded-full">
                                    <div class="ml-4">
                                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">{{ $comment->commenter_name }}</h3>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">{{ $comment->email }}</p>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">{{ __('comments.status') }}:</p>
                                    <p class="mt-1">
                                        <span class="{{ $comment->status->getCssClass() }}">
                                            {{ $comment->status->getLabel() }}
                                        </span>
                                    </p>
                                </div>

                                <div class="mb-4">
                                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">{{ __('comments.posted_on') }}:</p>
                                    <p class="mt-1">
                                        <a href="{{ route('blog.show', $comment->post->slug) }}" class="text-indigo-600 dark:text-indigo-400 hover:underline" target="_blank">
                                            {{ $comment->post->title }}
                                        </a>
                                    </p>
                                </div>
                                
                                <div class="mb-4">
                                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">{{ __('comments.created_at') }}:</p>
                                    <p class="mt-1 text-gray-900 dark:text-gray-100">{{ $comment->created_at->format('d/m/Y H:i') }}</p>
                                </div>
                                
                                @if($comment->approved_at)
                                    <div class="mb-4">
                                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">
                                            @if($comment->status->value === \App\Enums\CommentStatus::APPROVED->value)
                                                {{ __('comments.approved_at') }}:
                                            @elseif($comment->status->value === \App\Enums\CommentStatus::REJECTED->value)
                                                {{ __('comments.rejected_at') }}:
                                            @endif
                                        </p>
                                        <p class="mt-1 text-gray-900 dark:text-gray-100">{{ $comment->approved_at->format('d/m/Y H:i') }}</p>
                                    </div>
                                    
                                    <div class="mb-4">
                                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">
                                            @if($comment->status->value === \App\Enums\CommentStatus::APPROVED->value)
                                                {{ __('comments.approved_by') }}:
                                            @elseif($comment->status->value === \App\Enums\CommentStatus::REJECTED->value)
                                                {{ __('comments.rejected_by') }}:
                                            @endif
                                        </p>
                                        <p class="mt-1 text-gray-900 dark:text-gray-100">{{ $comment->approver->name ?? 'N/A' }}</p>
                                    </div>
                                @endif
                                
                                <div class="mb-4">
                                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">{{ __('comments.ip_address') }}:</p>
                                    <p class="mt-1 text-gray-900 dark:text-gray-100">{{ $comment->ip_address ?? 'N/A' }}</p>
                                </div>
                                
                                <div class="mb-4">
                                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">{{ __('comments.user_agent') }}:</p>
                                    <p class="mt-1 text-gray-500 dark:text-gray-400 text-xs break-all">{{ $comment->user_agent ?? 'N/A' }}</p>
                                </div>
                                
                                <!-- Acciones de moderación -->
                                <div class="mt-8 border-t border-gray-200 dark:border-gray-600 pt-6">
                                    <h4 class="font-medium text-gray-900 dark:text-gray-100 mb-4">{{ __('comments.actions') }}</h4>
                                    
                                    @if(Auth::user()->is_admin)
                                        <!-- Botón Editar (solo admin) -->
                                        <div class="mb-4">
                                            <a href="{{ route('admin.comments.edit', $comment) }}" class="w-full inline-flex items-center justify-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                </svg>
                                                {{ __('comments.edit_comment') }}
                                            </a>
                                        </div>

                                        <!-- Botones de Moderación -->
                                        <div class="space-y-3">
                                            @if($comment->status->value !== \App\Enums\CommentStatus::APPROVED->value)
                                                <form action="{{ route('admin.comments.approve', $comment) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="w-full inline-flex items-center justify-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:bg-green-700 active:bg-green-800 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                        </svg>
                                                        {{ __('comments.approve') }}
                                                    </button>
                                                </form>
                                            @endif
                                            
                                            @if($comment->status->value !== \App\Enums\CommentStatus::REJECTED->value)
                                                <form action="{{ route('admin.comments.reject', $comment) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="w-full inline-flex items-center justify-center px-4 py-2 bg-yellow-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-yellow-700 focus:bg-yellow-700 active:bg-yellow-800 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                        </svg>
                                                        {{ __('comments.reject') }}
                                                    </button>
                                                </form>
                                            @endif
                                            
                                            @if($comment->status->value !== \App\Enums\CommentStatus::SPAM->value)
                                                <form action="{{ route('admin.comments.spam', $comment) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="w-full inline-flex items-center justify-center px-4 py-2 bg-orange-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-orange-700 focus:bg-orange-700 active:bg-orange-800 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.85-1.133 3.116-2.621.272-1.521-.82-2.955-2.346-3.077l-.82-.077a1.944 1.944 0 01-1.81-1.947V8c0-3.314-2.686-6-6s-6 2.686-6 6v1.278a1.944 1.944 0 01-1.81 1.947l-.82.077c-1.526.122-2.618 1.556-2.346 3.077C3.062 15.867 4.372 17 5.912 17z"></path>
                                                        </svg>
                                                        {{ __('comments.mark_as_spam') }}
                                                    </button>
                                                </form>
                                            @endif
                                            
                                            <form action="{{ route('admin.comments.destroy', $comment) }}" method="POST" onsubmit="return confirm('{{ __('comments.delete_comment_confirm') }}')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="w-full inline-flex items-center justify-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:bg-red-700 active:bg-red-800 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                    </svg>
                                                    {{ __('comments.delete') }}
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <div class="text-gray-400 dark:text-gray-500 text-sm">
                                            {{ __('comments.no_actions_available') }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        
                        <!-- Contenido del comentario y respuestas -->
                        <div class="w-full md:w-2/3">
                            <div class="mb-8">
                                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4">{{ __('comments.comment_content') }}</h3>
                                <div class="bg-white dark:bg-gray-900 rounded-lg shadow p-5 border border-gray-200 dark:border-gray-700">
                                    <p class="text-gray-700 dark:text-gray-300 whitespace-pre-line">{{ $comment->content }}</p>
                                </div>
                            </div>
                            
                            @if($comment->replies->isNotEmpty())
                                <div>
                                    <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4">{{ __('comments.replies') }} ({{ $comment->replies->count() }})</h3>
                                    <div class="space-y-4">
                                        @foreach($comment->replies as $reply)
                                            <div class="bg-white dark:bg-gray-900 rounded-lg shadow p-5 border border-gray-200 dark:border-gray-700">
                                                <div class="flex items-center mb-3">
                                                    <img src="{{ $reply->gravatar_url }}" alt="Avatar" class="h-8 w-8 rounded-full">
                                                    <div class="ml-3">
                                                        <span class="font-medium text-gray-900 dark:text-gray-100">{{ $reply->commenter_name }}</span>
                                                        <span class="text-sm text-gray-500 dark:text-gray-400 ml-2">{{ $reply->created_at->diffForHumans() }}</span>
                                                    </div>
                                                    <span class="ml-auto {{ $reply->status->getCssClass() }} text-xs">
                                                        {{ $reply->status->getLabel() }}
                                                    </span>
                                                </div>
                                                <p class="text-gray-700 dark:text-gray-300 whitespace-pre-line">{{ $reply->content }}</p>
                                                @if(Auth::user()->is_admin)
                                                    <div class="mt-3 flex justify-end">
                                                        <a href="{{ route('admin.comments.edit', $reply) }}" class="text-blue-600 dark:text-blue-400 hover:underline text-sm">
                                                            {{ __('comments.edit_reply') }}
                                                        </a>
                                                    </div>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
