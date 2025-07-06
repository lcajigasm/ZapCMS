<?php

namespace App\Policies;

use App\Models\Page;
use App\Models\User;
use Illuminate\Auth\Access\Response;

/**
 * Policy PagePolicy - Autorización para operaciones en páginas estáticas
 * 
 * Esta clase define las reglas de autorización para todas las operaciones
 * relacionadas con páginas estáticas del CMS. Implementa un sistema de
 * permisos que restringe la mayoría de operaciones a administradores
 * mientras permite visualización pública de páginas publicadas.
 * 
 * Funcionalidades principales:
 * - Autorización de visualización pública de páginas publicadas
 * - Restricción de operaciones CRUD a administradores
 * - Control de publicación y estado de páginas
 * - Gestión de página de inicio del sitio
 * - Operaciones de restauración y eliminación permanente
 * - Verificación de estado de publicación para acceso público
 * 
 * Características técnicas:
 * - Verificación de flag is_admin para operaciones administrativas
 * - Control de visibilidad basado en estado published
 * - Método específico para establecer página de inicio
 * - Soporte para soft deletes y restauración
 * - Políticas restrictivas para proteger contenido crítico
 * 
 * Reglas de autorización implementadas:
 * - viewAny: Todos los usuarios autenticados pueden listar páginas
 * - view: Usuarios pueden ver páginas publicadas, admins ven todas
 * - create: Solo administradores pueden crear páginas
 * - update: Solo administradores pueden editar páginas
 * - delete: Solo administradores pueden eliminar páginas
 * - restore: Solo administradores pueden restaurar páginas
 * - forceDelete: Solo administradores pueden eliminar permanentemente
 * - setAsHomepage: Solo administradores pueden establecer página de inicio
 * 
 * Casos de uso:
 * - Control de acceso en panel de administración de páginas
 * - Autorización en endpoints de API para páginas
 * - Verificación de permisos en formularios web
 * - Protección de páginas críticas del sitio
 * - Gestión de contenido estático del CMS
 * - Configuración de página de inicio
 * 
 * @package App\Policies
 * @author Luis Cajigas
 * @version 1.0
 */
class PagePolicy
{
    /**
     * Determina si el usuario puede ver cualquier página.
     * 
     * Implementa una política permisiva que permite a todos los usuarios
     * autenticados acceder al listado de páginas. Esta política es coherente
     * con el diseño del CMS, donde el filtrado de páginas por estado de
     * publicación se maneja a nivel de controlador para mayor flexibilidad
     * y rendimiento.
     * 
     * @param User $user Usuario autenticado que solicita acceso
     * @return bool True para permitir acceso al listado de páginas
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determina si el usuario puede ver una página específica.
     * 
     * Implementa control de visibilidad basado en el estado de publicación
     * de la página. Los usuarios regulares solo pueden ver páginas publicadas,
     * mientras que los administradores pueden ver todas las páginas
     * independientemente de su estado.
     * 
     * @param User $user Usuario autenticado que solicita acceso
     * @param Page $page Instancia de la página a visualizar
     * @return bool True si la página está publicada o el usuario es admin
     */
    public function view(User $user, Page $page): bool
    {
        // Los usuarios pueden ver páginas publicadas o si son admin
        return $page->published || $user->is_admin;
    }

    /**
     * Determina si el usuario puede crear nuevas páginas.
     * 
     * Permite a todos los usuarios autenticados crear páginas.
     * Los usuarios pueden crear contenido personal mientras que
     * solo los administradores pueden gestionar funciones avanzadas.
     * 
     * @param User $user Usuario autenticado que solicita crear página
     * @return bool True para usuarios autenticados
     */
    public function create(User $user): bool
    {
        // Permitir a todos los usuarios autenticados crear páginas
        return true;
    }

    /**
     * Determina si el usuario puede actualizar una página específica.
     * 
     * Permite a los usuarios editar sus propias páginas o a administradores
     * editar cualquier página. Esto facilita la gestión de contenido personal
     * mientras mantiene control administrativo completo.
     * 
     * @param User $user Usuario autenticado que solicita actualizar
     * @param Page $page Instancia de la página a actualizar
     * @return bool True si es admin o propietario de la página
     */
    public function update(User $user, Page $page): bool
    {
        // Administradores pueden editar cualquier página
        if ($user->is_admin) {
            return true;
        }
        
        // Los usuarios pueden editar sus propias páginas
        return $user->id === $page->user_id;
    }

    /**
     * Determina si el usuario puede eliminar una página específica.
     * 
     * Permite a los usuarios eliminar sus propias páginas o a administradores
     * eliminar cualquier página. La validación adicional para proteger la 
     * página de inicio se implementa a nivel de controlador.
     * 
     * @param User $user Usuario autenticado que solicita eliminar
     * @param Page $page Instancia de la página a eliminar
     * @return bool True si es admin o propietario de la página
     */
    public function delete(User $user, Page $page): bool
    {
        // Administradores pueden eliminar cualquier página
        if ($user->is_admin) {
            return true;
        }
        
        // Los usuarios pueden eliminar sus propias páginas (excepto homepage)
        return $user->id === $page->user_id;
    }

    /**
     * Determina si el usuario puede restaurar una página eliminada.
     * 
     * Restringe la restauración de páginas eliminadas con soft delete
     * exclusivamente a administradores del sistema. Permite recuperar
     * páginas eliminadas por error.
     * 
     * @param User $user Usuario autenticado que solicita restaurar
     * @param Page $page Instancia de la página a restaurar
     * @return bool True si el usuario es administrador
     */
    public function restore(User $user, Page $page): bool
    {
        return $user->is_admin;
    }

    /**
     * Determina si el usuario puede eliminar permanentemente una página.
     * 
     * Restringe la eliminación permanente de páginas exclusivamente a
     * administradores del sistema. Esta operación es irreversible y
     * requiere máximos privilegios.
     * 
     * @param User $user Usuario autenticado que solicita eliminación permanente
     * @param Page $page Instancia de la página a eliminar permanentemente
     * @return bool True si el usuario es administrador
     */
    public function forceDelete(User $user, Page $page): bool
    {
        return $user->is_admin;
    }

    /**
     * Determina si el usuario puede establecer una página como página de inicio.
     * 
     * Restringe la configuración de página de inicio exclusivamente a
     * administradores y requiere que la página esté publicada. Esta
     * operación afecta la navegación principal del sitio.
     * 
     * @param User $user Usuario autenticado que solicita establecer como inicio
     * @param Page $page Instancia de la página a establecer como inicio
     * @return bool True si es admin y la página está publicada
     */
    public function setAsHomepage(User $user, Page $page): bool
    {
        return $user->is_admin && $page->published;
    }
} 