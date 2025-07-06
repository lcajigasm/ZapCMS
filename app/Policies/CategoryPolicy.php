<?php

namespace App\Policies;

use App\Models\Category;
use App\Models\User;

/**
 * Policy CategoryPolicy - Autorización para operaciones en categorías del blog
 * 
 * Esta clase define las reglas de autorización para todas las operaciones
 * relacionadas con categorías del blog. Implementa un sistema de permisos
 * que permite visualización pública y restringe operaciones de gestión
 * a administradores del sistema.
 * 
 * Funcionalidades principales:
 * - Autorización de visualización pública de categorías
 * - Restricción de creación, edición y eliminación a administradores
 * - Control de estructura jerárquica del blog
 * - Protección de taxonomía crítica del sistema
 * - Integración con sistema de roles del CMS
 * - Soporte para operaciones CRUD administrativas
 * 
 * Características técnicas:
 * - Implementa métodos estándar de Laravel Policy
 * - Utiliza verificación de flag is_admin para operaciones críticas
 * - Compatible con Gates y middleware de autorización
 * - Soporte para API y web routes
 * - Políticas permisivas para visualización
 * - Políticas restrictivas para modificación de estructura
 * 
 * Reglas de autorización implementadas:
 * - viewAny: Todos los usuarios autenticados pueden listar categorías
 * - view: Todos los usuarios autenticados pueden ver categorías individuales
 * - create: Solo administradores pueden crear categorías
 * - update: Solo administradores pueden editar categorías
 * - delete: Solo administradores pueden eliminar categorías
 * 
 * Casos de uso:
 * - Control de acceso en panel de administración de categorías
 * - Autorización en endpoints de API REST para categorías
 * - Verificación de permisos en formularios de gestión
 * - Protección de estructura organizacional del blog
 * - Gestión de taxonomía principal del contenido
 * 
 * @package App\Policies
 * @author Luis Cajigas
 * @version 1.0
 */
class CategoryPolicy
{

    /**
     * Determina si el usuario puede ver cualquier categoría.
     * 
     * Implementa una política permisiva que permite a todos los usuarios
     * autenticados acceder al listado de categorías. Esto facilita la
     * navegación y organización del contenido del blog por categorías.
     * 
     * @param User $user Usuario autenticado que solicita acceso
     * @return bool True para permitir acceso al listado de categorías
     */
    public function viewAny(User $user): bool
    {
        // Permitir a todos los usuarios autenticados ver categorías
        // Las categorías son fundamentales para la navegación del blog
        return true;
    }

    /**
     * Determina si el usuario puede ver una categoría específica.
     * 
     * Implementa una política permisiva que permite a todos los usuarios
     * autenticados ver categorías individuales. Esto facilita el acceso
     * a posts organizados por categoría y la navegación del sitio.
     * 
     * @param User $user Usuario autenticado que solicita acceso
     * @param Category $category Instancia de la categoría a visualizar
     * @return bool True para permitir visualización de la categoría
     */
    public function view(User $user, Category $category): bool
    {
        // Permitir a todos los usuarios autenticados ver categorías individuales
        // Esto facilita la navegación y filtrado de contenido
        return true;
    }

    /**
     * Determina si el usuario puede crear nuevas categorías.
     * 
     * Restringe la creación de categorías exclusivamente a administradores
     * del sistema. Las categorías forman la estructura organizacional
     * principal del blog y requieren gestión cuidadosa para mantener
     * coherencia y evitar fragmentación del contenido.
     * 
     * @param User $user Usuario autenticado que solicita crear categoría
     * @return bool True si el usuario es administrador
     */
    public function create(User $user): bool
    {
        // Solo administradores pueden crear categorías
        // Las categorías definen la estructura organizacional del blog
        return $user->is_admin;
    }

    /**
     * Determina si el usuario puede actualizar una categoría específica.
     * 
     * Restringe la edición de categorías exclusivamente a administradores
     * del sistema. Esto protege la estructura organizacional del blog
     * y previene modificaciones que podrían afectar la navegación
     * y organización del contenido existente.
     * 
     * @param User $user Usuario autenticado que solicita actualizar
     * @param Category $category Instancia de la categoría a actualizar
     * @return bool True si el usuario es administrador
     */
    public function update(User $user, Category $category): bool
    {
        // Solo administradores pueden actualizar categorías
        // Cambios en categorías pueden afectar la organización del sitio
        return $user->is_admin;
    }

    /**
     * Determina si el usuario puede eliminar una categoría específica.
     * 
     * Restringe la eliminación de categorías exclusivamente a administradores
     * del sistema. La eliminación de categorías puede afectar múltiples posts
     * y la estructura de navegación del blog, requiriendo permisos elevados
     * y consideración cuidadosa.
     * 
     * @param User $user Usuario autenticado que solicita eliminar
     * @param Category $category Instancia de la categoría a eliminar
     * @return bool True si el usuario es administrador
     */
    public function delete(User $user, Category $category): bool
    {
        // Solo administradores pueden eliminar categorías
        // La eliminación puede afectar múltiples posts y la navegación
        return $user->is_admin;
    }
}
