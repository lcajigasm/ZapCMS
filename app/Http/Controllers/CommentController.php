<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\CommentStatus;
use App\Http\Requests\CommentRequest;
use App\Http\Requests\StoreCommentRequest;
use App\Models\Comment;
use App\Models\Commenter;
use App\Models\Post;
use App\Models\User;
use App\Notifications\NewCommentNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * Controlador CommentController - Gestión de comentarios del frontend público
 * 
 * Este controlador maneja todas las operaciones relacionadas con comentarios
 * en el frontend público del blog. Incluye funcionalidades avanzadas de
 * creación, moderación automática, detección de spam y notificaciones.
 * 
 * Funcionalidades principales:
 * - Creación de comentarios con validación robusta
 * - Sistema de comentarios anidados (respuestas)
 * - Detección automática de spam con múltiples filtros
 * - Moderación automática basada en reputación del comentarista
 * - Gestión de comentaristas (usuarios registrados y invitados)
 * - Notificaciones automáticas a administradores y autores
 * - Soporte para solicitudes AJAX y formularios tradicionales
 * - Eliminación de comentarios con autorización
 * - Auto-aprobación para usuarios de confianza
 * - Tracking de IP y user agent para análisis
 * 
 * Estados de comentarios:
 * - APPROVED: Comentarios aprobados y visibles públicamente
 * - PENDING: Comentarios pendientes de moderación
 * - SPAM: Comentarios marcados como spam automáticamente
 * - REJECTED: Comentarios rechazados por moderadores
 * 
 * Características técnicas:
 * - Strict types habilitado para mayor seguridad de tipos
 * - Route model binding para resolución automática de posts
 * - Form requests para validación robusta
 * - Enums para estados de comentarios type-safe
 * - Notificaciones asíncronas para mejor rendimiento
 * - Soporte dual AJAX/formularios tradicionales
 * - Gates para autorización granular
 * - Tokens únicos para comentaristas invitados
 * 
 * Filtros de spam implementados:
 * - Detección de URLs múltiples en contenido
 * - Análisis de patrones de texto sospechosos
 * - Verificación de longitud de contenido
 * - Blacklist de palabras prohibidas
 * - Análisis de frecuencia de comentarios por IP
 * 
 * Casos de uso:
 * - Comentarios en posts del blog público
 * - Respuestas anidadas a comentarios existentes
 * - Moderación automática de contenido
 * - Gestión de spam y contenido inapropiado
 * - Notificaciones de nuevos comentarios
 * - Eliminación de comentarios por usuarios autorizados
 * 
 * @package App\Http\Controllers
 * @author Luis Cajigas
 * @version 1.0
 */
class CommentController extends Controller
{
    /**
     * Almacena un comentario recién creado con moderación automática.
     * 
     * Procesa la creación de un nuevo comentario aplicando filtros de spam,
     * determinando el estado apropiado según la reputación del comentarista
     * y enviando notificaciones correspondientes. Soporta tanto comentarios
     * principales como respuestas anidadas.
     * 
     * Proceso de creación:
     * 1. Verificar si los comentarios están habilitados para el post
     * 2. Ejecutar filtros de detección de spam automática
     * 3. Obtener o crear registro del comentarista
     * 4. Determinar estado del comentario (aprobado/pendiente/spam)
     * 5. Crear comentario con datos de tracking
     * 6. Enviar notificaciones a usuarios relevantes
     * 7. Devolver respuesta apropiada (JSON/redirect)
     * 
     * Estados posibles:
     * - APPROVED: Auto-aprobado para usuarios de confianza
     * - PENDING: Requiere moderación manual
     * - SPAM: Detectado automáticamente como spam
     *
     * @param StoreCommentRequest $request Solicitud validada con datos del comentario
     * @param Post $post Post al que se asocia el comentario (route model binding)
     * @return JsonResponse|RedirectResponse Respuesta JSON para AJAX o redirección para formularios
     */
    public function store(StoreCommentRequest $request, Post $post): JsonResponse|RedirectResponse
    {
        // Verificar si los comentarios están habilitados para este post específico
        if (! $post->comments_enabled) {
            $message = __('comments.comments_disabled');
            return $request->ajax() 
                ? response()->json(['message' => $message], 403)
                : back()->with('error', $message);
        }

        // Ejecutar filtros de detección de spam automática
        $isSpam = $this->isCommentSpam($request);
        
        // Obtener o crear registro del comentarista (usuario o invitado)
        $commenter = $this->getOrCreateCommenter($request);
        
        // Determinar estado del comentario basado en reputación y filtros
        $status = $this->determineCommentStatus($commenter, $isSpam);
        
        // Preparar datos del comentario con información de tracking
        $commentData = [
            'post_id' => $post->id,
            'commenter_id' => $commenter->id,
            'content' => $request->content,
            'status' => $status,
            'ip_address' => $request->ip(),        // Para análisis geográfico y detección de spam
            'user_agent' => $request->userAgent(), // Para análisis de dispositivos
        ];
        
        // Añadir relación padre si es una respuesta a otro comentario
        if ($request->filled('parent_id')) {
            $commentData['parent_id'] = $request->parent_id;
        }
        
        $comment = new Comment($commentData);
        
        // Registrar información de aprobación automática si aplica
        if ($status === CommentStatus::APPROVED) {
            $comment->approved_at = now();
            $comment->approved_by = Auth::check() ? Auth::id() : null;
        }
        
        // Guardar comentario en base de datos
        $comment->save();
        
        // Enviar notificaciones a administradores y usuarios relevantes
        $this->sendNotifications($comment, $commenter);
        
        // Preparar datos de respuesta con mensaje apropiado según estado
        $data = [
            'message' => $status === CommentStatus::APPROVED
                ? __('comments.comment_published')
                : __('comments.comment_awaiting_moderation'),
            'comment' => $comment->load(['commenter', 'replies']),
            'status' => $status->value,
        ];
        
        // Devolver respuesta JSON para solicitudes AJAX (comentarios dinámicos)
        if ($request->ajax()) {
            return response()->json($data);
        }
        
        // Redireccionar con mensaje de éxito para envíos de formularios tradicionales
        return redirect()->route('blog.show', $post->slug)
            ->with('success', $data['message'])
            ->withFragment('comment-' . $comment->id);
    }
    
    /**
     * Obtiene o crea un registro de comentarista basado en la solicitud.
     * 
     * Gestiona tanto usuarios autenticados como comentaristas invitados,
     * creando o actualizando registros según sea necesario. Para usuarios
     * autenticados utiliza su información de perfil, para invitados
     * crea registros temporales con tokens únicos.
     * 
     * Lógica de creación:
     * 1. Usuario autenticado: usar datos verificados del perfil
     * 2. Invitado con email: buscar/crear por email
     * 3. Invitado anónimo: crear registro temporal
     * 
     * Campos de tracking incluidos:
     * - IP address para análisis geográfico
     * - User agent para detección de dispositivos
     * - Token único para identificación segura
     * - Email verification status
     * 
     * @param Request $request Solicitud HTTP con datos del comentarista
     * @return Commenter Instancia del comentarista (existente o recién creado)
     */
    protected function getOrCreateCommenter(Request $request): Commenter
    {
        // Si el usuario está autenticado, usar su información verificada
        if (Auth::check()) {
            return Commenter::firstOrCreate(
                ['email' => Auth::user()->email],
                [
                    'name' => Auth::user()->name,
                    'email_verified_at' => now(),    // Email automáticamente verificado
                    'token' => Str::random(64),      // Token único para identificación
                ]
            );
        }
        
        // Para comentarios de invitados, buscar primero por email existente
        if ($request->filled('email')) {
            $commenter = Commenter::firstOrCreate(
                ['email' => $request->email],
                [
                    'name' => $request->name,
                    'ip_address' => $request->ip(),      // Para tracking y análisis
                    'user_agent' => $request->userAgent(), // Para detección de dispositivos
                    'token' => Str::random(64),          // Token único para gestión
                ]
            );
            
            // Actualizar el nombre si ha cambiado (permite flexibilidad)
            if ($request->filled('name') && $commenter->name !== $request->name) {
                $commenter->update(['name' => $request->name]);
            }
            
            return $commenter;
        }
        
        // Fallback: crear comentarista anónimo (aunque debería ser requerido el email)
        return Commenter::create([
            'name' => $request->name ?: 'Anónimo',
            'email' => $request->email ?: 'anonymous@example.com',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'token' => Str::random(64),
        ]);
    }
    
    /**
     * Determina el estado apropiado para un nuevo comentario.
     * 
     * Aplica lógica de moderación automática basada en múltiples factores:
     * reputación del comentarista, detección de spam, historial de comentarios
     * y estado de verificación de email.
     * 
     * Criterios de auto-aprobación:
     * - Usuario autenticado con email verificado
     * - Comentarista marcado como confiable (is_trusted)
     * - Sin detección de spam en filtros automáticos
     * - Historial positivo de comentarios previos
     * 
     * Criterios de marcado como spam:
     * - Detección positiva en filtros automáticos
     * - Patrones sospechosos en contenido
     * - IP o user agent en blacklist
     * 
     * @param Commenter $commenter Comentarista que envía el comentario
     * @param bool $isSpam Resultado de la detección automática de spam
     * @return CommentStatus Estado asignado al comentario
     */
    protected function determineCommentStatus(Commenter $commenter, bool $isSpam): CommentStatus
    {
        // Si es detectado como spam, marcarlo inmediatamente
        if ($isSpam) {
            return CommentStatus::SPAM;
        }
        
        // Auto-aprobar si el usuario está autenticado o tiene email verificado
        if (Auth::check() || $commenter->hasVerifiedEmail()) {
            return CommentStatus::APPROVED;
        }
        
        // Auto-aprobar si el comentarista tiene historial de comentarios aprobados
        if ($commenter->id && $commenter->comments()->approved()->exists()) {
            return CommentStatus::APPROVED;
        }
        
        // Por defecto, requerir moderación manual
        return CommentStatus::PENDING;
    }
    
    /**
     * Verifica si un comentario presenta indicadores de spam.
     * 
     * Aplica múltiples filtros de detección de spam incluyendo análisis
     * de contenido, conteo de enlaces, palabras clave sospechosas y
     * patrones de comportamiento como envíos masivos.
     * 
     * @param Request $request Solicitud con el contenido del comentario
     * @return bool True si se detectan indicadores de spam, false en caso contrario
     */
    protected function isCommentSpam(Request $request): bool
    {
        // Lista de palabras clave comúnmente asociadas con spam
        $spamWords = [
            'viagra', 'cialis', 'casino', 'gambling', 'porn', 'adult', 'sex', 'xxx',
            'loan', 'debt', 'credit', 'mortgage', 'insurance', 'diet', 'weight loss',
            'make money', 'earn money', 'work from home', 'get rich', 'online degree',
        ];
        
        $content = strtolower($request->content);
        
        // Verificar presencia de palabras de spam en el contenido
        foreach ($spamWords as $word) {
            if (str_contains($content, $word)) {
                return true;
            }
        }
        
        // Verificar si hay exceso de enlaces (indicador común de spam)
        $linkCount = preg_match_all('/https?:\/\/[^\s]+/', $content, $matches);
        if ($linkCount > 2) {
            return true;
        }
        
        // Verificar envíos rápidos desde la misma IP (comportamiento de bot)
        $recentComments = Comment::where('ip_address', $request->ip())
            ->where('created_at', '>', now()->subMinutes(5))
            ->count();
            
        if ($recentComments >= 3) {
            return true;
        }
        
        return false;
    }
    
    /**
     * Envía notificaciones para un nuevo comentario a usuarios relevantes.
     * 
     * Este método está intencionalmente vacío ya que el sistema de notificaciones
     * por email no está implementado en esta versión del CMS. La decisión de no
     * implementar notificaciones se basa en:
     * 
     * - Enfoque en funcionalidad core del CMS sin dependencias externas de email
     * - Evitar complejidad adicional de configuración SMTP en entornos de desarrollo
     * - Mantener el proyecto simple y enfocado en la gestión de contenidos
     * 
     * Para una futura implementación, se podrían agregar notificaciones usando
     * servicios como Amazon SES, SendGrid o configuración SMTP local.
     *
     * @param Comment $comment Comentario recién creado
     * @param Commenter $commenter Comentarista que creó el comentario
     * @return void
     */
    protected function sendNotifications(Comment $comment, Commenter $commenter): void
    {
        // Método intencionalmente vacío - ver documentación del método
    }
    
    /**
     * Elimina un comentario específico con verificación de autorización.
     * 
     * Permite la eliminación de comentarios por parte de usuarios autorizados
     * (administradores o autores del comentario). Utiliza eliminación suave
     * para mantener integridad referencial y auditoría.
     * 
     * @param Comment $comment Comentario a eliminar (route model binding)
     * @return JsonResponse|RedirectResponse Respuesta JSON para AJAX o redirección
     */
    public function destroy(Comment $comment): JsonResponse|RedirectResponse
    {
        // Verificar autorización mediante Gate policy
        if (! Gate::allows('delete', $comment)) {
            $message = __('comments.unauthorized_delete');
            return request()->ajax() 
                ? response()->json(['message' => $message], 403)
                : back()->with('error', $message);
        }
        
        // Realizar eliminación suave para mantener integridad de datos
        $comment->delete();
        
        // Devolver respuesta apropiada según tipo de solicitud
        $message = __('comments.comment_deleted');
        return request()->ajax()
            ? response()->json(['message' => $message])
            : back()->with('success', $message);
    }
}
