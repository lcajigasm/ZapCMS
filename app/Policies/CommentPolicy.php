<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Comment;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Auth\Access\Response;

/**
 * Policy CommentPolicy - Autorización para operaciones en comentarios del blog
 * 
 * Esta clase define las reglas de autorización para todas las operaciones
 * relacionadas con comentarios del blog. Implementa un sistema de permisos
 * granular que incluye moderación, aprobación y gestión de spam.
 * 
 * Funcionalidades principales:
 * - Autorización de visualización de comentarios
 * - Permisos de creación para usuarios autenticados
 * - Sistema de moderación con aprobación/rechazo
 * - Gestión de spam y contenido inapropiado
 * - Operaciones de restauración y eliminación permanente
 * - Privilegios administrativos con bypass automático
 * - Integración con sistema de permisos granular
 * 
 * Características técnicas:
 * - Strict types habilitado para mayor seguridad
 * - Trait HandlesAuthorization para funcionalidades base
 * - Método before() para bypass administrativo
 * - Integración con sistema de permisos Laravel
 * - Soporte para soft deletes y restauración
 * - Métodos específicos para moderación de comentarios
 * 
 * Permisos específicos implementados:
 * - view_any_comment: Listar todos los comentarios
 * - view_comment: Ver comentarios individuales
 * - create_comment: Crear nuevos comentarios
 * - update_comment: Editar comentarios existentes
 * - delete_comment: Eliminar comentarios (soft delete)
 * - restore_comment: Restaurar comentarios eliminados
 * - force_delete_comment: Eliminación permanente
 * - approve_comment: Aprobar comentarios pendientes
 * - reject_comment: Rechazar comentarios
 * - mark_comment_as_spam: Marcar como spam
 * - manage_comments: Gestión general de comentarios
 * 
 * Casos de uso:
 * - Moderación de comentarios en panel administrativo
 * - Control de acceso en endpoints de API
 * - Verificación de permisos en formularios web
 * - Workflow de aprobación de comentarios
 * - Gestión de spam y contenido inapropiado
 * - Operaciones de auditoría y restauración
 * 
 * @package App\Policies
 * @author Luis Cajigas
 * @version 1.0
 */
class CommentPolicy
{
    use HandlesAuthorization;
    
    /**
     * Realiza verificaciones de autorización previas a métodos específicos.
     * 
     * Este método se ejecuta antes que cualquier otro método de la policy,
     * permitiendo bypass automático para administradores. Si retorna un
     * valor booleano, se omiten las verificaciones posteriores.
     * 
     * @param User $user Usuario que solicita autorización
     * @param string $ability Nombre del método/habilidad a verificar
     * @return bool|null True para bypass admin, null para continuar verificaciones
     */
    public function before(User $user, string $ability): ?bool
    {
        // Los administradores pueden realizar cualquier acción sin restricciones
        if ($user->is_admin) {
            return true;
        }
        
        return null; // Continúa con el chequeo de políticas normales
    }

    /**
     * Determina si el usuario puede ver cualquier modelo de comentario.
     * 
     * Permite a todos los usuarios autenticados ver comentarios.
     * Los administradores tienen acceso automático vía método before().
     * 
     * @param User $user Usuario autenticado que solicita acceso
     * @return bool True para usuarios autenticados
     */
    public function viewAny(User $user): bool
    {
        // Permitir a todos los usuarios autenticados ver comentarios
        return true;
    }

    /**
     * Determina si el usuario puede ver un comentario específico.
     * 
     * Permite a todos los usuarios autenticados ver comentarios individuales.
     * Los administradores tienen acceso automático vía método before().
     * 
     * @param User $user Usuario autenticado que solicita acceso
     * @param Comment $comment Instancia del comentario a visualizar
     * @return bool True para usuarios autenticados
     */
    public function view(User $user, Comment $comment): bool
    {
        // Permitir a todos los usuarios autenticados ver comentarios
        return true;
    }

    /**
     * Determina si el usuario puede crear nuevos comentarios.
     * 
     * Permite a todos los usuarios autenticados crear comentarios.
     * Los administradores tienen acceso automático vía método before().
     * 
     * @param User $user Usuario autenticado que solicita crear comentario
     * @return bool True para usuarios autenticados
     */
    public function create(User $user): bool
    {
        // Permitir a todos los usuarios autenticados crear comentarios
        return true;
    }

    /**
     * Determina si el usuario puede actualizar un comentario.
     * 
     * Controla la edición de comentarios existentes. Típicamente
     * restringido a moderadores o al autor original del comentario.
     * 
     * @param User $user Usuario autenticado que solicita actualizar
     * @param Comment $comment Instancia del comentario a actualizar
     * @return bool True si tiene permiso update_comment
     */
    public function update(User $user, Comment $comment): bool
    {
        // Los administradores siempre pueden actualizar (ya cubierto por before(), pero es más explícito)
        if ($user->is_admin) {
            return true;
        }
        
        // Permitir actualizaciones si el usuario es el autor del comentario
        // Verificar directamente si el email del comentario coincide con el email del usuario
        if ($comment->getCommenterEmailAttribute() === $user->email) {
            return true;
        }
        
        // Si hay una relación explícita entre el comentario y un usuario, verificarla
        if ($comment->commenter_id && $comment->commenter) {
            if ($comment->commenter->email === $user->email) {
                return true;
            }
        }
        
        // En otro caso, verificar el permiso explícito
        return $user->can('update_comment');
    }

    /**
     * Determina si el usuario puede eliminar un comentario.
     * 
     * Controla la eliminación suave de comentarios. Los comentarios
     * eliminados pueden ser restaurados posteriormente por usuarios
     * con permisos apropiados.
     * 
     * @param User $user Usuario autenticado que solicita eliminar
     * @param Comment $comment Instancia del comentario a eliminar
     * @return bool True si tiene permiso delete_comment
     */
    public function delete(User $user, Comment $comment): bool
    {
        // Los administradores siempre pueden eliminar (ya cubierto por before(), pero es más explícito)
        if ($user->is_admin) {
            return true;
        }
        
        // Permitir eliminación si el usuario es el autor del comentario
        // Verificar directamente si el email del comentario coincide con el email del usuario
        if ($comment->getCommenterEmailAttribute() === $user->email) {
            return true;
        }
        
        // Si hay una relación explícita entre el comentario y un usuario, verificarla
        if ($comment->commenter_id && $comment->commenter) {
            if ($comment->commenter->email === $user->email) {
                return true;
            }
        }
        
        // En otro caso, verificar el permiso explícito
        return $user->can('delete_comment');
    }

    /**
     * Determina si el usuario puede restaurar un comentario eliminado.
     * 
     * Restringe la restauración de comentarios a administradores únicamente.
     * Esta es una operación administrativa que requiere permisos elevados.
     * 
     * @param User $user Usuario autenticado que solicita restaurar
     * @param Comment $comment Instancia del comentario a restaurar
     * @return bool True solo para administradores
     */
    public function restore(User $user, Comment $comment): bool
    {
        // Solo administradores pueden restaurar comentarios eliminados
        return $user->is_admin;
    }

    /**
     * Determina si el usuario puede eliminar permanentemente un comentario.
     * 
     * Restringe la eliminación permanente a administradores únicamente.
     * Esta operación es irreversible y requiere máximos privilegios.
     * 
     * @param User $user Usuario autenticado que solicita eliminación permanente
     * @param Comment $comment Instancia del comentario a eliminar permanentemente
     * @return bool True solo para administradores
     */
    public function forceDelete(User $user, Comment $comment): bool
    {
        // Solo administradores pueden eliminar permanentemente comentarios
        return $user->is_admin;
    }

    /**
     * Determina si el usuario puede aprobar comentarios pendientes.
     * 
     * Restringe la aprobación de comentarios a administradores únicamente.
     * Esta es una función de moderación que requiere permisos elevados.
     * 
     * @param User $user Usuario autenticado que solicita aprobar
     * @param Comment $comment Instancia del comentario a aprobar
     * @return bool True solo para administradores
     */
    public function approve(User $user, Comment $comment): bool
    {
        // Solo administradores pueden aprobar comentarios
        return $user->is_admin;
    }

    /**
     * Determina si el usuario puede rechazar comentarios.
     * 
     * Restringe el rechazo de comentarios a administradores únicamente.
     * Esta es una función de moderación que requiere permisos elevados.
     * 
     * @param User $user Usuario autenticado que solicita rechazar
     * @param Comment $comment Instancia del comentario a rechazar
     * @return bool True solo para administradores
     */
    public function reject(User $user, Comment $comment): bool
    {
        // Solo administradores pueden rechazar comentarios
        return $user->is_admin;
    }

    /**
     * Determina si el usuario puede marcar comentarios como spam.
     * 
     * Restringe marcar como spam a administradores únicamente.
     * Esta es una función de moderación que requiere permisos elevados.
     * 
     * @param User $user Usuario autenticado que solicita marcar como spam
     * @param Comment $comment Instancia del comentario a marcar como spam
     * @return bool True solo para administradores
     */
    public function markAsSpam(User $user, Comment $comment): bool
    {
        // Solo administradores pueden marcar comentarios como spam
        return $user->is_admin;
    }

    /**
     * Determina si el usuario puede gestionar comentarios en general.
     * 
     * Permite a todos los usuarios autenticados acceder a gestión básica,
     * pero las funciones de moderación están restringidas por otros métodos.
     * 
     * @param User $user Usuario autenticado que solicita gestionar comentarios
     * @return bool True para usuarios autenticados
     */
    public function manage(User $user): bool
    {
        // Permitir acceso básico a gestión, moderación controlada por otros métodos
        return true;
    }
}
