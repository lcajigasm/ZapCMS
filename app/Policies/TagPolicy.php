<?php

namespace App\Policies;

use App\Models\Tag;
use App\Models\User;

/**
 * Policy TagPolicy - Autorización para operaciones en etiquetas del blog
 * 
 * Esta clase define las reglas de autorización para todas las operaciones
 * relacionadas con etiquetas del blog. Implementa un sistema de permisos
 * que permite operaciones de lectura públicas y restringe operaciones de
 * escritura a administradores del sistema.
 * 
 * Funcionalidades principales:
 * - Autorización de visualización pública de etiquetas
 * - Permisos de creación para usuarios autenticados
 * - Restricción de edición y eliminación a administradores
 * - Control de taxonomía del blog mediante etiquetas
 * - Integración con sistema de roles del CMS
 * - Soporte para operaciones CRUD básicas
 * 
 * Características técnicas:
 * - Implementa métodos estándar de Laravel Policy
 * - Utiliza verificación de flag is_admin para operaciones críticas
 * - Compatible con Gates y middleware de autorización
 * - Soporte para API y web routes
 * - Políticas permisivas para lectura y creación
 * - Políticas restrictivas para modificación y eliminación
 * 
 * Reglas de autorización implementadas:
 * - viewAny: Todos los usuarios autenticados pueden listar etiquetas
 * - view: Todos los usuarios autenticados pueden ver etiquetas individuales
 * - create: Todos los usuarios autenticados pueden crear etiquetas
 * - update: Solo administradores pueden editar etiquetas
 * - delete: Solo administradores pueden eliminar etiquetas
 * 
 * Casos de uso:
 * - Control de acceso en panel de administración de etiquetas
 * - Autorización en endpoints de API REST para etiquetas
 * - Verificación de permisos en formularios de creación de posts
 * - Gestión de taxonomía y organización de contenido
 * - Protección de etiquetas críticas del sistema
 * 
 * @package App\Policies
 * @author Luis Cajigas
 * @version 1.0
 */
class TagPolicy
{

    /**
     * Determina si el usuario puede ver cualquier etiqueta.
     * 
     * Implementa una política permisiva que permite a todos los usuarios
     * autenticados acceder al listado de etiquetas. Esto facilita la
     * navegación y filtrado de contenido por etiquetas en el blog.
     * 
     * @param User $user Usuario autenticado que solicita acceso
     * @return bool True para permitir acceso al listado de etiquetas
     */
    public function viewAny(User $user): bool
    {
        // Permitir a todos los usuarios autenticados ver la lista de etiquetas
        return true;
    }

    /**
     * Determina si el usuario puede ver una etiqueta específica.
     * 
     * Implementa una política permisiva que permite a todos los usuarios
     * autenticados ver etiquetas individuales. Esto facilita el acceso
     * a información de etiquetas y posts relacionados.
     * 
     * @param User $user Usuario autenticado que solicita acceso
     * @param Tag $tag Instancia de la etiqueta a visualizar
     * @return bool True para permitir visualización de la etiqueta
     */
    public function view(User $user, Tag $tag): bool
    {
        // Permitir a todos los usuarios autenticados ver etiquetas individuales
        return true;
    }

    /**
     * Determina si el usuario puede crear nuevas etiquetas.
     * 
     * Implementa una política permisiva que permite a todos los usuarios
     * autenticados crear etiquetas. Esto facilita la organización orgánica
     * del contenido y permite que los autores creen etiquetas según necesiten.
     * 
     * @param User $user Usuario autenticado que solicita crear etiqueta
     * @return bool True para permitir creación de etiquetas
     */
    public function create(User $user): bool
    {
        // Permitir a todos los usuarios autenticados crear etiquetas
        // Esto facilita la organización orgánica del contenido
        return true;
    }

    /**
     * Determina si el usuario puede actualizar una etiqueta específica.
     * 
     * Restringe la edición de etiquetas exclusivamente a administradores
     * del sistema. Esto protege la integridad de la taxonomía y previene
     * modificaciones no autorizadas que podrían afectar la organización
     * del contenido existente.
     * 
     * @param User $user Usuario autenticado que solicita actualizar
     * @param Tag $tag Instancia de la etiqueta a actualizar
     * @return bool True si el usuario es administrador
     */
    public function update(User $user, Tag $tag): bool
    {
        // Solo permitir actualizar etiquetas a los administradores
        // Esto protege la integridad de la taxonomía del blog
        return $user->is_admin;
    }

    /**
     * Determina si el usuario puede eliminar una etiqueta específica.
     * 
     * Restringe la eliminación de etiquetas exclusivamente a administradores
     * del sistema. Esto protege la taxonomía del blog y previene la pérdida
     * accidental de organización de contenido. La eliminación de etiquetas
     * puede afectar múltiples posts asociados.
     * 
     * @param User $user Usuario autenticado que solicita eliminar
     * @param Tag $tag Instancia de la etiqueta a eliminar
     * @return bool True si el usuario es administrador
     */
    public function delete(User $user, Tag $tag): bool
    {
        // Solo permitir eliminar etiquetas a los administradores
        // La eliminación de etiquetas puede afectar múltiples posts
        return $user->is_admin;
    }
}
