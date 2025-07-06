<?php

namespace App\Policies;

use App\Models\ApiLog;
use App\Models\User;

/**
 * Policy ApiLogPolicy - Autorización para operaciones en logs de API
 * 
 * Esta clase define las reglas de autorización para todas las operaciones
 * relacionadas con logs de acceso a la API del sistema. Implementa un
 * sistema de permisos restrictivo que protege información sensible de
 * auditoría y permite acceso solo a administradores y usuarios propietarios.
 * 
 * Funcionalidades principales:
 * - Restricción de visualización a administradores y propietarios
 * - Protección de datos de auditoría y trazabilidad
 * - Prevención de modificación de logs (inmutabilidad)
 * - Control de acceso a métricas y análisis de API
 * - Gestión de exportación de datos para compliance
 * - Políticas de retención y limpieza de logs
 * 
 * Características técnicas:
 * - Verificación de propiedad mediante user_id
 * - Políticas inmutables para integridad de auditoría
 * - Restricción de eliminación para preservar historial
 * - Soporte para exportación administrativa
 * - Compatible con sistemas de compliance y auditoría
 * - Protección de información sensible de acceso
 * 
 * Reglas de autorización implementadas:
 * - viewAny: Solo administradores pueden listar todos los logs
 * - view: Administradores o propietario del log pueden ver detalles
 * - create: Prohibido (logs se crean automáticamente por el sistema)
 * - update: Prohibido (logs son inmutables para integridad)
 * - delete: Prohibido (preservar historial de auditoría)
 * - restore: Prohibido (no aplicable para logs)
 * - forceDelete: Prohibido (preservar integridad de auditoría)
 * - export: Solo administradores pueden exportar logs
 * 
 * Casos de uso:
 * - Auditoría de accesos a la API del sistema
 * - Análisis de uso y patrones de tráfico
 * - Investigación de incidentes de seguridad
 * - Compliance con regulaciones de protección de datos
 * - Monitoreo de rendimiento de la API
 * - Detección de uso anómalo o abusivo
 * 
 * @package App\Policies
 * @author Luis Cajigas
 * @version 1.0
 */
class ApiLogPolicy
{
    /**
     * Determina si el usuario puede ver cualquier log de API.
     * 
     * Restringe el acceso al listado completo de logs exclusivamente
     * a administradores del sistema. Los logs contienen información
     * sensible de auditoría que requiere permisos elevados para
     * su visualización y análisis.
     * 
     * @param User $user Usuario autenticado que solicita acceso
     * @return bool True si el usuario es administrador
     */
    public function viewAny(User $user): bool
    {
        // Solo administradores pueden ver todos los logs de API
        // Los logs contienen información sensible de auditoría
        return $user->is_admin;
    }

    /**
     * Determina si el usuario puede ver un log de API específico.
     * 
     * Permite acceso a logs específicos solo a administradores o al
     * usuario que generó el log. Esto facilita que los usuarios puedan
     * revisar su propio historial de acceso mientras protege la
     * información de otros usuarios.
     * 
     * @param User $user Usuario autenticado que solicita acceso
     * @param ApiLog $apiLog Instancia del log a visualizar
     * @return bool True si es admin o propietario del log
     */
    public function view(User $user, ApiLog $apiLog): bool
    {
        // Solo administradores o el usuario que generó el log pueden verlo
        // Esto permite a los usuarios revisar su propio historial de acceso
        return $user->is_admin || $user->id === $apiLog->user_id;
    }

    /**
     * Determina si el usuario puede crear logs de API.
     * 
     * Prohíbe la creación manual de logs de API. Los logs se generan
     * automáticamente por el sistema durante las peticiones a la API,
     * asegurando la integridad y precisión de la información de auditoría.
     * 
     * @param User $user Usuario autenticado que solicita crear log
     * @return bool False - los logs se crean automáticamente
     */
    public function create(User $user): bool
    {
        // Los logs se crean automáticamente por el sistema
        // No se permite creación manual para mantener integridad
        return false;
    }

    /**
     * Determina si el usuario puede actualizar un log de API.
     * 
     * Prohíbe la modificación de logs de API para mantener la integridad
     * de la auditoría. Los logs son inmutables una vez creados para
     * asegurar la confiabilidad de la información de trazabilidad.
     * 
     * @param User $user Usuario autenticado que solicita actualizar
     * @param ApiLog $apiLog Instancia del log a actualizar
     * @return bool False - los logs son inmutables
     */
    public function update(User $user, ApiLog $apiLog): bool
    {
        // Los logs son inmutables para mantener integridad de auditoría
        // No se permite modificación una vez creados
        return false;
    }

    /**
     * Determina si el usuario puede eliminar un log de API.
     * 
     * Prohíbe la eliminación de logs de API para preservar el historial
     * completo de auditoría. Los logs son críticos para investigaciones
     * de seguridad y compliance con regulaciones.
     * 
     * @param User $user Usuario autenticado que solicita eliminar
     * @param ApiLog $apiLog Instancia del log a eliminar
     * @return bool False - preservar historial de auditoría
     */
    public function delete(User $user, ApiLog $apiLog): bool
    {
        // No permitir eliminación de logs para preservar historial de auditoría
        // Los logs son críticos para investigaciones de seguridad
        return false;
    }

    /**
     * Determina si el usuario puede restaurar un log de API.
     * 
     * No aplicable para logs de API ya que no se permite su eliminación.
     * Los logs mantienen su estado original permanentemente para
     * asegurar la integridad de la auditoría.
     * 
     * @param User $user Usuario autenticado que solicita restaurar
     * @param ApiLog $apiLog Instancia del log a restaurar
     * @return bool False - no aplicable para logs
     */
    public function restore(User $user, ApiLog $apiLog): bool
    {
        // No aplicable - los logs no se eliminan
        return false;
    }

    /**
     * Determina si el usuario puede eliminar permanentemente un log de API.
     * 
     * Prohíbe la eliminación permanente de logs de API para mantener
     * la integridad completa del sistema de auditoría. Los logs son
     * fundamentales para compliance y investigaciones de seguridad.
     * 
     * @param User $user Usuario autenticado que solicita eliminación permanente
     * @param ApiLog $apiLog Instancia del log a eliminar permanentemente
     * @return bool False - preservar integridad de auditoría
     */
    public function forceDelete(User $user, ApiLog $apiLog): bool
    {
        // No permitir eliminación permanente para mantener integridad de auditoría
        // Los logs son fundamentales para compliance y seguridad
        return false;
    }

    /**
     * Determina si el usuario puede exportar logs de API.
     * 
     * Permite la exportación de logs exclusivamente a administradores
     * del sistema. La exportación es útil para análisis externos,
     * compliance con regulaciones y generación de reportes de auditoría.
     * 
     * @param User $user Usuario autenticado que solicita exportar
     * @return bool True si el usuario es administrador
     */
    public function export(User $user): bool
    {
        // Solo administradores pueden exportar logs para análisis y compliance
        return $user->is_admin;
    }
} 