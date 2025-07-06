{{--
============================================================================
Vista de Edición de Comentarios - ZapCMS
============================================================================

Esta vista proporciona una interfaz completa para editar comentarios existentes
con un formulario detallado y acciones de moderación integradas. Combina la
información contextual del comentario con un formulario de edición funcional
y herramientas de moderación directas para una gestión eficiente.

Funcionalidades principales:
- Formulario completo de edición de comentarios
- Información contextual del comentario en panel lateral
- Acciones de moderación directas desde la vista
- Validación completa de campos editables
- Navegación contextual y breadcrumb
- Metadatos técnicos para auditoría
- JavaScript para acciones automáticas desde URL

Características técnicas:
- Layout de aplicación (x-app-layout)
- Diseño responsive de dos columnas
- Formulario con método PATCH
- Componentes Blade reutilizables
- JavaScript para automatización de acciones
- Protección CSRF integrada
- Soporte completo para modo oscuro

Campos editables:
- Estado del comentario (selector desplegable)
- Nombre del comentarista
- Email del comentarista
- Contenido completo del comentario
- Validación Laravel en todos los campos

Información contextual:
- Avatar Gravatar del autor (10x10px)
- Información del comentarista actual
- Estado actual con colores semánticos
- Post relacionado con enlace directo
- Fecha de creación y moderación
- Información técnica (IP, User Agent)
- Historial de aprobación/rechazo

Acciones de moderación:
- Aprobar: Solo si no está aprobado
- Rechazar: Solo si no está rechazado
- Marcar spam: Solo si no está marcado como spam
- Eliminar: Con confirmación obligatoria
- Botones con colores semánticos distintivos

JavaScript funcionalidades:
- Detección de parámetros de acción en URL
- Ejecución automática de acciones de moderación
- Limpieza de parámetros URL después de acción
- Mapeo de acciones a formularios correspondientes
- Prevención de ejecución múltiple

Casos de uso:
- Edición de contenido inapropiado
- Corrección de información del autor
- Cambio de estado de moderación
- Moderación rápida desde enlaces directos
- Gestión de comentarios reportados
- Actualización de metadatos

Validación incluida:
- Estado requerido y válido
- Nombre requerido del comentarista
- Email válido y requerido
- Contenido requerido del comentario
- Mensajes de error específicos por campo

Responsive design:
- Layout de dos columnas en desktop
- Apilado vertical en móviles
- Formulario adaptado para touch
- Botones optimizados para dispositivos móviles
- Información técnica legible en móviles

Integración con el sistema:
- Ruta: admin.comments.update
- Modelos: Comment con relaciones Post, User
- Enums: CommentStatus para estados
- Middleware: auth, admin
- Validación Laravel integrada

Navegación:
- Botón "Volver al listado" en header
- Enlaces directos al post público
- Navegación contextual desde acciones
- Breadcrumb para orientación

Seguridad implementada:
- Token CSRF en formulario principal
- Método PATCH para actualización
- Validación server-side completa
- Confirmación antes de eliminación
- Autorización de acceso controlada

Estados de comentario:
- Pendiente: Esperando moderación
- Aprobado: Visible en el blog público
- Rechazado: No visible, marcado como inapropiado
- Spam: Marcado como contenido spam

Automatización de acciones:
- Parámetro ?action=approve para aprobación automática
- Parámetro ?action=reject para rechazo automático
- Parámetro ?action=spam para marcado como spam
- Limpieza automática de URL después de acción

@package resources/views/admin/comments
@author Luis Cajigas
@version 1.0
@route /admin/comments/{comment}/edit
@middleware auth, admin
@framework JavaScript, Tailwind CSS
============================================================================
--}}

<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('comments.edit_comment') }}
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
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <div class="flex flex-col md:flex-row">
                        <!-- Info del comentario -->
                        <div class="w-full md:w-1/3 mb-4 md:mb-0 md:pr-4">
                            <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                                <h3 class="font-semibold text-lg text-gray-800 dark:text-gray-200 mb-4">{{ __('comments.comment_information') }}</h3>
                                
                                <div class="mb-4">
                                    <div class="flex items-center mb-2">
                                        <img src="{{ $comment->gravatar_url }}" alt="Avatar" class="h-10 w-10 rounded-full">
                                        <div class="ml-3">
                                            <div class="font-medium text-gray-900 dark:text-gray-100">{{ $comment->commenter_name }}</div>
                                            <div class="text-sm text-gray-600 dark:text-gray-400">{{ $comment->email }}</div>
                                        </div>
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
                                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">{{ __('comments.post') }}:</p>
                                    <p class="mt-1 text-gray-900 dark:text-gray-100">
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
                                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">{{ __('comments.approved_at') }}:</p>
                                    <p class="mt-1 text-gray-900 dark:text-gray-100">{{ $comment->approved_at->format('d/m/Y H:i') }}</p>
                                </div>
                                
                                <div class="mb-4">
                                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">{{ __('comments.approved_by') }}:</p>
                                    <p class="mt-1 text-gray-900 dark:text-gray-100">{{ $comment->approver->name ?? 'N/A' }}</p>
                                </div>
                                @endif
                                
                                <div class="mb-4">
                                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">{{ __('comments.ip_address') }}:</p>
                                    <p class="mt-1 text-gray-900 dark:text-gray-100">{{ $comment->ip_address ?? 'N/A' }}</p>
                                </div>
                                
                                <div>
                                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">{{ __('comments.user_agent') }}:</p>
                                    <p class="mt-1 text-gray-500 dark:text-gray-400 text-xs break-all">{{ $comment->user_agent ?? 'N/A' }}</p>
                                </div>
                                
                                <!-- Acciones de moderación -->
                                @if(Auth::user()->is_admin)
                                    <div class="mt-8 border-t border-gray-200 dark:border-gray-600 pt-6">
                                        <h4 class="font-medium text-gray-900 dark:text-gray-100 mb-4">{{ __('comments.moderation_actions') }}</h4>
                                        <div class="grid grid-cols-1 gap-3">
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
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.85-1.133 3.116-2.621.272-1.521-.82-2.955-2.346-3.077l-.82-.077a1.944 1.944 0 01-1.81-1.947V8c0-3.314-2.686-6-6-6s-6 2.686-6 6v1.278a1.944 1.944 0 01-1.81 1.947l-.82.077c-1.526.122-2.618 1.556-2.346 3.077C3.062 15.867 4.372 17 5.912 17z"></path>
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
                                    </div>
                                @endif
                            </div>
                        </div>
                        
                        <!-- Formulario de edición -->
                        <div class="w-full md:w-2/3">
                            <form action="{{ route('admin.comments.update', $comment) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                
                                <div class="mb-6">
                                    <x-input-label for="status" :value="__('comments.status')" />
                                    <select id="status" name="status" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 shadow-sm">
                                        @foreach($statuses as $status)
                                            <option value="{{ $status->value }}" {{ $comment->status->value === $status->value ? 'selected' : '' }}>
                                                {{ __('comments.' . strtolower($status->value)) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <x-input-error :messages="$errors->get('status')" class="mt-2" />
                                </div>
                                
                                <div class="mb-6">
                                    <x-input-label for="name" :value="__('comments.name')" />
                                    <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $comment->commenter_name)" required />
                                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                                </div>
                                
                                <div class="mb-6">
                                    <x-input-label for="email" :value="__('comments.email')" />
                                    <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $comment->commenter_email)" required />
                                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                                </div>
                                
                                <div class="mb-6">
                                    <x-input-label for="content" :value="__('comments.content')" />
                                    <textarea id="content" name="content" rows="8" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 shadow-sm" required>{{ old('content', $comment->content) }}</textarea>
                                    <x-input-error :messages="$errors->get('content')" class="mt-2" />
                                </div>
                                
                                <div class="flex justify-end">
                                    <x-primary-button>
                                        {{ __('comments.update_comment') }}
                                    </x-primary-button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Script para manejar el parámetro de acción en la URL -->
    @if(Auth::user()->is_admin)
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Si hay un parámetro de acción en la URL, ejecutamos la acción correspondiente
                const urlParams = new URLSearchParams(window.location.search);
                const action = urlParams.get('action');
                
                if (action) {
                    const approveRoute = @json(route('admin.comments.approve', $comment));
                    const rejectRoute = @json(route('admin.comments.reject', $comment));
                    const spamRoute = @json(route('admin.comments.spam', $comment));
                    
                    const formMap = {
                        approve: document.querySelector('form[action="' + approveRoute + '"]'),
                        reject: document.querySelector('form[action="' + rejectRoute + '"]'),
                        spam: document.querySelector('form[action="' + spamRoute + '"]')
                    };
                    
                    const form = formMap[action];
                    if (form) {
                        form.submit();
                    }
                    
                    // Limpiamos el parámetro de la URL
                    const editRoute = @json(route('admin.comments.edit', $comment));
                    window.history.replaceState({}, document.title, editRoute);
                }
            });
        </script>
    @endif
</x-app-layout>
