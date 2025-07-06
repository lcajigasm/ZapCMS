<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\CommentStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCommentRequest;
use App\Http\Requests\UpdateCommentRequest;
use App\Models\Comment;
use App\Models\Commenter;
use App\Models\Post;
use App\Models\User;
use App\Notifications\NewCommentNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Notification;
use Illuminate\View\View;

/**
 * Controlador CommentController - Gestiona los comentarios desde el panel de administración
 * 
 * Este controlador maneja todas las operaciones de moderación y gestión de comentarios
 * desde el panel de administración. Incluye funcionalidades avanzadas de moderación,
 * filtrado, búsqueda y operaciones en lote para una gestión eficiente.
 * 
 * Funcionalidades principales:
 * - Listado paginado de comentarios con filtros avanzados por estado
 * - Búsqueda en contenido, autor y posts relacionados
 * - Moderación individual: aprobar, rechazar, marcar como spam
 * - Operaciones en lote para gestión masiva de comentarios
 * - Creación manual de comentarios desde el panel
 * - Edición completa de comentarios y datos del comentarista
 * - Eliminación con autorización granular
 * - Notificaciones automáticas a comentaristas
 * - Transacciones de base de datos para integridad
 * - Control de autorización mediante Gates
 * 
 * @package App\Http\Controllers\Admin
 * @author Luis Cajigas
 * @version 1.0
 */
class CommentController extends Controller
{
    /**
     * Muestra una lista paginada de comentarios con filtros y búsqueda avanzada.
     * 
     * Presenta todos los comentarios del sistema con capacidades de filtrado
     * por estado (pendiente, aprobado, spam, rechazado) y búsqueda en múltiples
     * campos. Incluye relaciones eager loading para optimizar rendimiento.
     * 
     * @param Request $request Objeto de solicitud HTTP con parámetros de filtro y búsqueda
     * @return View Vista del listado de comentarios con resultados paginados
     */
    public function index(Request $request): View
    {
        // Verificar autorización para ver comentarios
        $this->authorize('viewAny', Comment::class);

        // Construir consulta base con relaciones para optimizar consultas
        $query = Comment::with(['post', 'commenter', 'approver'])
            ->latest();

        // Aplicar filtro por estado si se especifica y es válido
        if ($request->has('status') && in_array($request->status, CommentStatus::values())) {
            $query->where('status', $request->status);
        }

        // Aplicar búsqueda avanzada en múltiples campos
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('content', 'like', "%{$search}%")           // Buscar en contenido del comentario
                  ->orWhere('name', 'like', "%{$search}%")            // Buscar en nombre del comentarista
                  ->orWhere('email', 'like', "%{$search}%")           // Buscar en email del comentarista
                  ->orWhereHas('post', function($q) use ($search) {   // Buscar en título del post relacionado
                      $q->where('title', 'like', "%{$search}%");
                  });
            });
        }

        // Ejecutar consulta con paginación y mantener parámetros de búsqueda
        $comments = $query->paginate(20)
            ->withQueryString();

        return view('admin.comments.index', [
            'comments' => $comments,
            'statuses' => CommentStatus::cases(),
        ]);
    }

    /**
     * Muestra el formulario para crear un nuevo comentario manualmente.
     * 
     * Presenta el formulario de creación de comentarios para administradores.
     * Útil para crear comentarios de prueba o respuestas oficiales.
     * 
     * @return View Vista del formulario de creación de comentario
     */
    public function create(): View
    {
        // Verificar autorización para crear comentarios
        if (Gate::denies('create', Comment::class)) {
            abort(403);
        }

        return view('admin.comments.create', [
            'posts' => Post::published()->pluck('title', 'id'),
        ]);
    }

    /**
     * Almacena un nuevo comentario creado manualmente desde el panel.
     * 
     * Procesa la creación de un comentario con estado aprobado automáticamente
     * ya que es creado por un administrador. Registra la información de
     * aprobación para auditoría.
     * 
     * @param StoreCommentRequest $request Solicitud validada con datos del comentario
     * @return RedirectResponse Redirección al listado con mensaje de éxito
     */
    public function store(StoreCommentRequest $request): RedirectResponse
    {
        // Verificar autorización para crear comentarios
        if (Gate::denies('create', Comment::class)) {
            abort(403);
        }

        // Crear comentario con estado aprobado automáticamente
        $comment = new Comment($request->validated());
        $comment->status = CommentStatus::APPROVED;
        $comment->approved_at = now();
        $comment->approved_by = Auth::id();
        $comment->save();

        return redirect()
            ->route('admin.comments.index')
            ->with('success', __('Comment created successfully.'));
    }

    /**
     * Muestra los detalles de un comentario específico.
     * 
     * Presenta la vista detallada de un comentario incluyendo todas sus
     * relaciones (post, comentarista, aprobador, respuestas) para
     * revisión completa por parte del moderador.
     * 
     * @param Comment $comment Instancia del comentario a mostrar
     * @return View Vista de detalle del comentario
     */
    public function show(Comment $comment): View
    {
        // Verificar autorización para ver este comentario específico
        if (Gate::denies('view', $comment)) {
            abort(403);
        }

        return view('admin.comments.show', [
            'comment' => $comment->load(['post', 'commenter', 'approver', 'replies']),
        ]);
    }

    /**
     * Muestra el formulario para editar un comentario específico.
     * 
     * Presenta el formulario de edición con los datos actuales del comentario,
     * incluyendo opciones para cambiar estado y modificar contenido.
     * 
     * @param Comment $comment Instancia del comentario a editar
     * @return View Vista del formulario de edición
     */
    public function edit(Comment $comment): View
    {
        // Verificar autorización para editar este comentario específico
        if (Gate::denies('update', $comment)) {
            abort(403);
        }

        return view('admin.comments.edit', [
            'comment' => $comment,
            'posts' => Post::published()->pluck('title', 'id'),
            'statuses' => CommentStatus::cases(),
        ]);
    }

    /**
     * Actualiza un comentario específico en el sistema.
     * 
     * Procesa la actualización del comentario y la información del comentarista
     * de manera atómica. Incluye validación y manejo de errores robusto.
     * 
     * @param UpdateCommentRequest $request Solicitud validada con datos actualizados
     * @param Comment $comment Instancia del comentario a actualizar
     * @return RedirectResponse Redirección al listado con mensaje de estado
     */
    public function update(UpdateCommentRequest $request, Comment $comment): RedirectResponse
    {
        // Verificar autorización para actualizar este comentario específico
        if (Gate::denies('update', $comment)) {
            abort(403);
        }
        
        // Iniciar transacción para asegurar integridad de datos
        DB::beginTransaction();
        
        try {
            // Actualizar información del comentarista si existe y ha cambiado
            $commenter = $comment->commenter;
            if ($commenter) {
                // Actualizar solo si el email o nombre han cambiado para evitar consultas innecesarias
                if ($commenter->name !== $request->name || $commenter->email !== $request->email) {
                    $commenter->update([
                        'name' => $request->name,
                        'email' => $request->email
                    ]);
                }
            }
            
            // Actualizar el comentario con nuevos datos
            $comment->update([
                'status' => $request->status,
                'content' => $request->content
            ]);
            
            // Confirmar transacción si todo salió bien
            DB::commit();
            
            return redirect()
                ->route('admin.comments.index')
                ->with('success', __('comments.comment_updated'));
        } catch (\Exception $e) {
            // Revertir transacción en caso de error
            DB::rollback();
            return redirect()
                ->back()
                ->withInput()
                ->with('error', __('comments.comment_update_error') . ': ' . $e->getMessage());
        }
    }

    /**
     * Elimina un comentario específico del sistema.
     * 
     * Elimina permanentemente un comentario después de verificar autorización.
     * Las respuestas anidadas se manejan según la configuración del modelo.
     * 
     * @param Comment $comment Instancia del comentario a eliminar
     * @return RedirectResponse Redirección al listado con mensaje de éxito
     */
    public function destroy(Comment $comment): RedirectResponse
    {
        // Verificar autorización para eliminar este comentario específico
        if (Gate::denies('delete', $comment)) {
            abort(403);
        }

        // Eliminar comentario (las relaciones se manejan según configuración del modelo)
        $comment->delete();

        return redirect()
            ->route('admin.comments.index')
            ->with('success', __('Comment deleted successfully.'));
    }

    /**
     * Aprueba un comentario específico y notifica al comentarista.
     * 
     * Cambia el estado del comentario a aprobado, registra quién lo aprobó
     * y cuándo, y envía una notificación por email al comentarista si
     * proporcionó una dirección de correo.
     * 
     * @param Comment $comment Instancia del comentario a aprobar
     * @return RedirectResponse Redirección con mensaje de éxito
     */
    public function approve(Comment $comment): RedirectResponse
    {
        // Verificar autorización para aprobar este comentario específico
        if (Gate::denies('approve', $comment)) {
            abort(403);
        }

        // Aprobar comentario registrando quién y cuándo lo aprobó
        $comment->approve(Auth::id());

        // Notificar al comentarista si proporcionó email
        if ($comment->email) {
            Notification::route('mail', $comment->email)
                ->notify(new NewCommentNotification($comment, false));
        }

        return back()->with('success', __('Comment approved successfully.'));
    }

    /**
     * Rechaza un comentario específico.
     * 
     * Cambia el estado del comentario a rechazado y registra la información
     * de moderación para auditoría. El comentario no será visible públicamente.
     * 
     * @param Comment $comment Instancia del comentario a rechazar
     * @return RedirectResponse Redirección con mensaje de éxito
     */
    public function reject(Comment $comment): RedirectResponse
    {
        // Verificar autorización para rechazar este comentario específico
        if (Gate::denies('reject', $comment)) {
            abort(403);
        }

        // Rechazar comentario registrando quién y cuándo lo rechazó
        $comment->reject(Auth::id());

        return back()->with('success', __('Comment rejected successfully.'));
    }

    /**
     * Marca un comentario específico como spam.
     * 
     * Cambia el estado del comentario a spam para análisis posterior
     * y mejora de los filtros automáticos de detección de spam.
     * 
     * @param Comment $comment Instancia del comentario a marcar como spam
     * @return RedirectResponse Redirección con mensaje de éxito
     */
    public function markAsSpam(Comment $comment): RedirectResponse
    {
        // Verificar autorización para marcar este comentario como spam
        if (Gate::denies('markAsSpam', $comment)) {
            abort(403);
        }

        // Marcar comentario como spam
        $comment->markAsSpam();

        return back()->with('success', __('Comment marked as spam.'));
    }

    /**
     * Realiza operaciones en lote sobre múltiples comentarios seleccionados.
     * 
     * Permite a los moderadores realizar acciones masivas (aprobar, rechazar,
     * marcar como spam, eliminar) sobre múltiples comentarios simultáneamente
     * para una gestión eficiente de la moderación.
     * 
     * @param Request $request Solicitud con acción y comentarios seleccionados
     * @return RedirectResponse Redirección con mensaje de resultado
     */
    public function bulkUpdate(Request $request): RedirectResponse
    {
        // Verificar autorización para gestionar comentarios en lote
        if (Gate::denies('manage', Comment::class)) {
            abort(403);
        }

        // Validar datos de entrada para operación en lote
        $request->validate([
            'action' => 'required|in:approve,reject,spam,delete',
            'selected' => 'required|array',
            'selected.*' => 'exists:comments,id',
        ]);

        // Obtener comentarios seleccionados y procesar cada uno
        $comments = Comment::whereIn('id', $request->selected)->get();
        $count = 0;

        foreach ($comments as $comment) {
            switch ($request->action) {
                case 'approve':
                    if (Gate::denies('approve', $comment)) {
                        abort(403);
                    }
                    $comment->approve(Auth::id());
                    $count++;
                    break;
                case 'reject':
                    if (Gate::denies('reject', $comment)) {
                        abort(403);
                    }
                    $comment->reject(Auth::id());
                    $count++;
                    break;
                case 'spam':
                    if (Gate::denies('markAsSpam', $comment)) {
                        abort(403);
                    }
                    $comment->markAsSpam();
                    $count++;
                    break;
                case 'delete':
                    if (Gate::denies('delete', $comment)) {
                        abort(403);
                    }
                    $comment->delete();
                    $count++;
                    break;
            }
        }

        // Generar mensaje de resultado basado en la acción realizada
        $message = match($request->action) {
            'approve' => ":count comment(s) approved successfully.",
            'reject' => ":count comment(s) rejected successfully.",
            'spam' => ":count comment(s) marked as spam.",
            'delete' => ":count comment(s) deleted successfully.",
        };

        return back()->with('success', __($message, ['count' => $count]));
    }
}
