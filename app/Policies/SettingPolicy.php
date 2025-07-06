<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * Policy SettingPolicy - Autorización para operaciones en configuraciones del sistema
 * 
 * Esta clase define las reglas de autorización para todas las operaciones
 * relacionadas con configuraciones del sistema CMS. Implementa un sistema
 * de permisos restrictivo que protege configuraciones críticas y permite
 * acceso solo a administradores del sistema.
 * 
 * Funcionalidades principales:
 * - Restricción de todas las operaciones a administradores únicamente
 * - Protección especial para configuraciones críticas del sistema
 * - Prevención de eliminación de configuraciones esenciales
 * - Control granular de actualizaciones masivas vs individuales
 * - Soporte para restauración de configuraciones
 * - Gestión de configuraciones sensibles y de seguridad
 * 
 * Características técnicas:
 * - Strict types habilitado para mayor seguridad
 * - Trait HandlesAuthorization para funcionalidades base
 * - Verificación especial para configuraciones críticas
 * - Políticas diferenciadas para actualizaciones masivas
 * - Protección contra eliminación accidental de configuraciones
 * - Soporte para futuras expansiones de roles granulares
 * 
 * Configuraciones críticas protegidas:
 * - api_enabled: Control de acceso a la API
 * - maintenance_mode: Modo de mantenimiento del sitio
 * - site_url: URL principal del sitio
 * 
 * Reglas de autorización implementadas:
 * - viewAny: Solo administradores pueden listar configuraciones
 * - view: Solo administradores pueden ver configuraciones individuales
 * - create: Solo administradores pueden crear configuraciones
 * - updateAny: Solo administradores pueden hacer actualizaciones masivas
 * - update: Solo administradores pueden actualizar configuraciones individuales
 * - delete: Prohibido (configuraciones no deben eliminarse)
 * - restore: Solo administradores pueden restaurar configuraciones
 * - forceDelete: Prohibido (preservar configuraciones del sistema)
 * 
 * Casos de uso:
 * - Gestión de configuraciones del panel de administración
 * - Configuración de parámetros del sistema
 * - Personalización de comportamiento del CMS
 * - Configuración de integraciones y APIs
 * - Gestión de configuraciones de seguridad
 * - Backup y restauración de configuraciones
 * 
 * @package App\Policies
 * @author Luis Cajigas
 * @version 1.0
 */
class SettingPolicy
{
    use HandlesAuthorization;

    /**
     * Determina si el usuario puede ver cualquier configuración.
     * 
     * Restringe el acceso al listado completo de configuraciones
     * exclusivamente a administradores del sistema. Las configuraciones
     * contienen información sensible sobre el funcionamiento del sistema
     * que requiere permisos elevados.
     * 
     * @param User $user Usuario autenticado que solicita acceso
     * @return bool True si el usuario es administrador
     */
    public function viewAny(User $user): bool
    {
        // Solo administradores pueden ver configuraciones del sistema
        // Las configuraciones pueden contener información sensible
        return $user->is_admin;
    }

    /**
     * Determina si el usuario puede ver una configuración específica.
     * 
     * Restringe el acceso a configuraciones individuales exclusivamente
     * a administradores del sistema. Esto protege configuraciones sensibles
     * como claves de API, configuraciones de seguridad y parámetros críticos.
     * 
     * @param User $user Usuario autenticado que solicita acceso
     * @param Setting $setting Instancia de la configuración a visualizar
     * @return bool True si el usuario es administrador
     */
    public function view(User $user, Setting $setting): bool
    {
        // Solo administradores pueden ver configuraciones individuales
        // Proteger configuraciones sensibles y de seguridad
        return $user->is_admin;
    }

    /**
     * Determina si el usuario puede crear nuevas configuraciones.
     * 
     * Restringe la creación de configuraciones exclusivamente a
     * administradores del sistema. Las nuevas configuraciones pueden
     * afectar el comportamiento del sistema y requieren permisos elevados.
     * 
     * @param User $user Usuario autenticado que solicita crear configuración
     * @return bool True si el usuario es administrador
     */
    public function create(User $user): bool
    {
        // Solo administradores pueden crear nuevas configuraciones
        // Las configuraciones afectan el comportamiento del sistema
        return $user->is_admin;
    }
    
    /**
     * Determina si el usuario puede realizar actualizaciones masivas.
     * 
     * Controla la autorización para actualizaciones masivas de configuraciones
     * cuando no hay una instancia específica. Esto es útil para operaciones
     * de configuración en lote o cuando se actualizan múltiples configuraciones
     * simultáneamente.
     * 
     * @param User $user Usuario autenticado que solicita actualización masiva
     * @return bool True si el usuario es administrador
     */
    public function updateAny(User $user): bool
    {
        // Solo administradores pueden realizar actualizaciones masivas
        // Operaciones en lote requieren máximos privilegios
        return $user->is_admin;
    }

    /**
     * Determina si el usuario puede actualizar una configuración específica.
     * 
     * Controla la actualización de configuraciones individuales con verificación
     * especial para configuraciones críticas del sistema. Algunas configuraciones
     * como api_enabled, maintenance_mode y site_url requieren consideración
     * especial debido a su impacto en el funcionamiento del sistema.
     * 
     * @param User $user Usuario autenticado que solicita actualizar
     * @param Setting $setting Instancia de la configuración a actualizar
     * @return bool True si el usuario es administrador
     */
    public function update(User $user, Setting $setting): bool
    {
        // Verificar si es una configuración crítica que requiere permisos especiales
        $criticalSettings = ['api_enabled', 'maintenance_mode', 'site_url'];
        
        if (in_array($setting->key, $criticalSettings)) {
            // En el futuro, verificar rol de super admin para configuraciones críticas
            // Por ahora, solo administradores pueden modificar configuraciones críticas
            return $user->is_admin;
        }
        
        // Para configuraciones no críticas, también requerir permisos de administrador
        return $user->is_admin;
    }

    /**
     * Determina si el usuario puede eliminar una configuración.
     * 
     * Prohíbe la eliminación de configuraciones del sistema para preservar
     * la integridad del funcionamiento del CMS. Las configuraciones son
     * fundamentales para el sistema y no deben eliminarse.
     * 
     * @param User $user Usuario autenticado que solicita eliminar
     * @param Setting $setting Instancia de la configuración a eliminar
     * @return bool False - las configuraciones no deben eliminarse
     */
    public function delete(User $user, Setting $setting): bool
    {
        // Las configuraciones del sistema no deberían eliminarse
        // Esto preserva la integridad del funcionamiento del CMS
        return false;
    }

    /**
     * Determina si el usuario puede restaurar una configuración.
     * 
     * Permite la restauración de configuraciones eliminadas accidentalmente
     * exclusivamente a administradores del sistema. Esto es útil para
     * recuperar configuraciones en caso de errores o problemas.
     * 
     * @param User $user Usuario autenticado que solicita restaurar
     * @param Setting $setting Instancia de la configuración a restaurar
     * @return bool True si el usuario es administrador
     */
    public function restore(User $user, Setting $setting): bool
    {
        // Solo administradores pueden restaurar configuraciones
        // Útil para recuperar configuraciones eliminadas accidentalmente
        return $user->is_admin;
    }

    /**
     * Determina si el usuario puede eliminar permanentemente una configuración.
     * 
     * Prohíbe la eliminación permanente de configuraciones para preservar
     * la integridad del sistema. Las configuraciones son críticas para
     * el funcionamiento del CMS y deben mantenerse permanentemente.
     * 
     * @param User $user Usuario autenticado que solicita eliminación permanente
     * @param Setting $setting Instancia de la configuración a eliminar permanentemente
     * @return bool False - preservar configuraciones del sistema
     */
    public function forceDelete(User $user, Setting $setting): bool
    {
        // No permitir eliminación permanente de configuraciones del sistema
        // Las configuraciones son críticas para el funcionamiento del CMS
        return false;
    }
}
