<?php

namespace App\Policies;

use App\Models\PageVisit;
use App\Models\User;

/**
 * Policy PageVisitPolicy - Autorización para operaciones en visitas de páginas
 * 
 * Esta clase define las reglas de autorización para todas las operaciones
 * relacionadas con el tracking de visitas a páginas del sistema. Implementa
 * un sistema de permisos restrictivo que protege datos de analytics y
 * permite acceso solo a administradores para análisis y métricas.
 * 
 * Funcionalidades principales:
 * - Restricción de visualización a administradores únicamente
 * - Protección de datos de analytics y comportamiento de usuarios
 * - Prevención de modificación de datos de tracking (inmutabilidad)
 * - Control de acceso a métricas y análisis de tráfico
 * - Gestión de exportación de datos para análisis
 * - Políticas de retención con eliminación controlada de datos antiguos
 * 
 * Características técnicas:
 * - Políticas restrictivas para proteger privacidad de usuarios
 * - Datos inmutables para integridad de analytics
 * - Eliminación controlada de datos antiguos (6+ meses)
 * - Soporte para exportación y análisis de métricas
 * - Compatible con sistemas de analytics y reporting
 * - Protección de información de comportamiento de usuarios
 * 
 * Reglas de autorización implementadas:
 * - viewAny: Solo administradores pueden listar todas las visitas
 * - view: Solo administradores pueden ver detalles de visitas
 * - create: Prohibido (visitas se registran automáticamente)
 * - update: Prohibido (datos de tracking son inmutables)
 * - delete: Solo administradores pueden eliminar datos antiguos (6+ meses)
 * - restore: Prohibido (no aplicable para datos de tracking)
 * - forceDelete: Prohibido (usar delete con restricción temporal)
 * - viewMetrics: Solo administradores pueden ver métricas agregadas
 * - export: Solo administradores pueden exportar datos
 * 
 * Casos de uso:
 * - Análisis de tráfico web y métricas de contenido
 * - Estudios de comportamiento de usuarios
 * - Optimización de contenido basada en analytics
 * - Reportes de audiencia y engagement
 * - Compliance con políticas de retención de datos
 * - Limpieza periódica de datos antiguos
 * 
 * @package App\Policies
 * @author Luis Cajigas
 * @version 1.0
 */
class PageVisitPolicy
{
    /**
     * Determina si el usuario puede ver cualquier visita de página.
     * 
     * Restringe el acceso al listado completo de visitas exclusivamente
     * a administradores del sistema. Los datos de visitas contienen
     * información sensible sobre comportamiento de usuarios que requiere
     * permisos elevados para su visualización y análisis.
     * 
     * @param User $user Usuario autenticado que solicita acceso
     * @return bool True si el usuario es administrador
     */
    public function viewAny(User $user): bool
    {
        // Solo administradores pueden ver datos de tracking de visitas
        // Estos datos contienen información sensible de comportamiento de usuarios
        return $user->is_admin;
    }

    /**
     * Determina si el usuario puede ver una visita de página específica.
     * 
     * Restringe el acceso a visitas específicas exclusivamente a
     * administradores del sistema. Los datos individuales de visitas
     * pueden contener información personal y de comportamiento que
     * requiere protección especial.
     * 
     * @param User $user Usuario autenticado que solicita acceso
     * @param PageVisit $pageVisit Instancia de la visita a visualizar
     * @return bool True si el usuario es administrador
     */
    public function view(User $user, PageVisit $pageVisit): bool
    {
        // Solo administradores pueden ver detalles de visitas individuales
        // Proteger información de comportamiento y datos personales
        return $user->is_admin;
    }

    /**
     * Determina si el usuario puede crear visitas de página.
     * 
     * Prohíbe la creación manual de registros de visitas. Las visitas
     * se registran automáticamente por el sistema durante la navegación,
     * asegurando la precisión y integridad de los datos de analytics.
     * 
     * @param User $user Usuario autenticado que solicita crear visita
     * @return bool False - las visitas se registran automáticamente
     */
    public function create(User $user): bool
    {
        // Las visitas se registran automáticamente por el sistema
        // No se permite creación manual para mantener integridad de datos
        return false;
    }

    /**
     * Determina si el usuario puede actualizar una visita de página.
     * 
     * Prohíbe la modificación de datos de visitas para mantener la
     * integridad de los analytics. Los datos de tracking son inmutables
     * una vez registrados para asegurar la confiabilidad de las métricas.
     * 
     * @param User $user Usuario autenticado que solicita actualizar
     * @param PageVisit $pageVisit Instancia de la visita a actualizar
     * @return bool False - los datos de tracking son inmutables
     */
    public function update(User $user, PageVisit $pageVisit): bool
    {
        // Las visitas son datos de solo lectura para mantener integridad de analytics
        // No se permite modificación una vez registradas
        return false;
    }

    /**
     * Determina si el usuario puede eliminar una visita de página.
     * 
     * Permite la eliminación de datos de visitas solo a administradores
     * y únicamente para datos antiguos (más de 6 meses). Esto facilita
     * la limpieza periódica de datos mientras preserva información
     * reciente para análisis.
     * 
     * @param User $user Usuario autenticado que solicita eliminar
     * @param PageVisit $pageVisit Instancia de la visita a eliminar
     * @return bool True si es admin y la visita tiene más de 6 meses
     */
    public function delete(User $user, PageVisit $pageVisit): bool
    {
        // Solo permitir eliminar datos antiguos para limpieza periódica
        // Preservar datos recientes para análisis y métricas
        return $user->is_admin && $pageVisit->visited_at->lt(now()->subMonths(6));
    }

    /**
     * Determina si el usuario puede restaurar una visita de página.
     * 
     * No aplicable para datos de visitas ya que no se utiliza soft delete.
     * Los datos de tracking se mantienen o se eliminan permanentemente
     * según las políticas de retención.
     * 
     * @param User $user Usuario autenticado que solicita restaurar
     * @param PageVisit $pageVisit Instancia de la visita a restaurar
     * @return bool False - no aplicable para datos de tracking
     */
    public function restore(User $user, PageVisit $pageVisit): bool
    {
        // No aplicable - los datos de tracking no usan soft delete
        return false;
    }

    /**
     * Determina si el usuario puede eliminar permanentemente una visita.
     * 
     * No se permite eliminación forzada independiente. La eliminación
     * de datos de visitas se maneja a través del método delete() con
     * restricciones temporales para asegurar políticas de retención.
     * 
     * @param User $user Usuario autenticado que solicita eliminación permanente
     * @param PageVisit $pageVisit Instancia de la visita a eliminar permanentemente
     * @return bool False - usar delete() con restricciones temporales
     */
    public function forceDelete(User $user, PageVisit $pageVisit): bool
    {
        // No permitir eliminación forzada - usar delete() con restricciones temporales
        return false;
    }

    /**
     * Determina si el usuario puede ver métricas agregadas.
     * 
     * Permite el acceso a métricas y análisis agregados exclusivamente
     * a administradores del sistema. Las métricas proporcionan insights
     * valiosos sobre el rendimiento del sitio y comportamiento de usuarios.
     * 
     * @param User $user Usuario autenticado que solicita ver métricas
     * @return bool True si el usuario es administrador
     */
    public function viewMetrics(User $user): bool
    {
        // Solo administradores pueden acceder a métricas y analytics
        return $user->is_admin;
    }

    /**
     * Determina si el usuario puede exportar datos de visitas.
     * 
     * Permite la exportación de datos de visitas exclusivamente a
     * administradores del sistema. La exportación es útil para análisis
     * externos, reportes detallados y compliance con políticas de datos.
     * 
     * @param User $user Usuario autenticado que solicita exportar
     * @return bool True si el usuario es administrador
     */
    public function export(User $user): bool
    {
        // Solo administradores pueden exportar datos para análisis y reportes
        return $user->is_admin;
    }
} 