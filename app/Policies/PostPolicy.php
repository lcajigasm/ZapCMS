<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;

/**
 * Policy PostPolicy - Autorización para operaciones en posts del blog
 * 
 * Esta clase define las reglas de autorización para todas las operaciones
 * relacionadas con posts del blog. Implementa un sistema de permisos que
 * permite operaciones de lectura públicas y restringe operaciones de
 * escritura al autor del post o administradores del sistema.
 * 
 * Funcionalidades principales:
 * - Autorización de visualización pública de posts
 * - Permisos de creación para usuarios autenticados
 * - Restricción de edición al autor o administradores
 * - Control de eliminación con verificación de propiedad
 * - Integración con sistema de roles del CMS
 * - Soporte para operaciones CRUD completas
 * 
 * Características técnicas:
 * - Implementa métodos estándar de Laravel Policy
 * - Utiliza verificación de propiedad mediante user_id
 * - Integra flag is_admin para permisos elevados
 * - Compatible con Gates y middleware de autorización
 * - Soporte para API y web routes
 * - Verificaciones eficientes sin consultas adicionales
 * 
 * Reglas de autorización implementadas:
 * - viewAny: Todos los usuarios autenticados pueden listar posts
 * - view: Todos los usuarios autenticados pueden ver posts individuales
 * - create: Todos los usuarios autenticados pueden crear posts
 * - update: Solo el autor del post o administradores pueden editar
 * - delete: Solo el autor del post o administradores pueden eliminar
 * 
 * Casos de uso:
 * - Control de acceso en panel de administración
 * - Autorización en endpoints de API REST
 * - Verificación de permisos en formularios web
 * - Protección de operaciones críticas del blog
 * - Implementación de roles de autor y administrador
 * 
 * @package App\Policies
 * @author Luis Cajigas
 * @version 1.0
 */
class PostPolicy
{

    /**
     * Determina si el usuario puede ver cualquier modelo de post.
     * 
     * Implementa una política permisiva que permite a todos los usuarios
     * autenticados acceder al listado de posts. Esta política facilita
     * el acceso público al contenido del blog mientras mantiene la
     * autenticación como requisito básico.
     * 
     * @param User $user Usuario autenticado que solicita acceso
     * @return bool True para permitir acceso al listado de posts
     */
    public function viewAny(User $user): bool
    {
        // Permitir a todos los usuarios autenticados ver la lista de posts
        return true;
    }

    /**
     * Determina si el usuario puede ver un post específico.
     * 
     * Implementa una política permisiva que permite a todos los usuarios
     * autenticados ver posts individuales. Esto facilita el acceso público
     * al contenido del blog sin restricciones adicionales por post.
     * 
     * @param User $user Usuario autenticado que solicita acceso
     * @param Post $post Instancia del post a visualizar
     * @return bool True para permitir visualización del post
     */
    public function view(User $user, Post $post): bool
    {
        // Permitir a todos los usuarios autenticados ver posts individuales
        return true;
    }

    /**
     * Determina si el usuario puede crear nuevos posts.
     * 
     * Implementa una política permisiva que permite a todos los usuarios
     * autenticados crear posts. Esta política puede ser refinada en el
     * futuro para incluir verificaciones de roles específicos o
     * restricciones basadas en el estado de la cuenta.
     * 
     * @param User $user Usuario autenticado que solicita crear un post
     * @return bool True para permitir creación de posts
     */
    public function create(User $user): bool
    {
        // Permitir a todos los usuarios autenticados crear posts
        // TODO: Considerar implementar verificaciones adicionales como:
        // - Roles específicos (autor, editor)
        // - Estado de la cuenta (verificada, activa)
        // - Límites de posts por usuario
        return true;
    }

    /**
     * Determina si el usuario puede actualizar un post específico.
     * 
     * Implementa verificación de propiedad que permite actualizar posts
     * solo al autor original o a administradores del sistema. Esta política
     * protege el contenido de modificaciones no autorizadas mientras
     * permite gestión administrativa.
     * 
     * @param User $user Usuario autenticado que solicita actualizar
     * @param Post $post Instancia del post a actualizar
     * @return bool True si es admin o autor del post
     */
    public function update(User $user, Post $post): bool
    {
        // Permitir actualización solo al administrador o al autor del post
        return $user->is_admin || $user->id === $post->user_id;
    }

    /**
     * Determina si el usuario puede eliminar un post específico.
     * 
     * Implementa verificación de propiedad que permite eliminar posts
     * solo al autor original o a administradores del sistema. Esta política
     * protege el contenido de eliminaciones no autorizadas mientras
     * permite gestión administrativa y control del autor.
     * 
     * @param User $user Usuario autenticado que solicita eliminar
     * @param Post $post Instancia del post a eliminar
     * @return bool True si es admin o autor del post
     */
    public function delete(User $user, Post $post): bool
    {
        // Permitir eliminación solo al administrador o al autor del post
        return $user->is_admin || $user->id === $post->user_id;
    }
}
