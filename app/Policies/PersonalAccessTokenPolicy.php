<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use Laravel\Sanctum\PersonalAccessToken;

/**
 * Policy PersonalAccessTokenPolicy - Autorización para operaciones en tokens de acceso personal
 * 
 * Esta clase define las reglas de autorización para todas las operaciones
 * relacionadas con tokens de acceso personal de la API. Implementa un sistema
 * de permisos que permite a los usuarios gestionar sus propios tokens mientras
 * otorga control administrativo completo a los administradores del sistema.
 * 
 * Funcionalidades principales:
 * - Gestión de tokens personales por parte de usuarios propietarios
 * - Control administrativo completo para administradores
 * - Restricción de creación de tokens a administradores
 * - Verificación de propiedad para operaciones de usuarios
 * - Integración con sistema de roles Laravel Sanctum
 * - Soporte para revocación de tokens por seguridad
 * 
 * Características técnicas:
 * - Strict types habilitado para mayor seguridad
 * - Trait HandlesAuthorization para funcionalidades base
 * - Verificación de propiedad mediante tokenable_id
 * - Integración con Laravel Sanctum PersonalAccessToken
 * - Soporte para roles granulares (hasRole method)
 * - Políticas diferenciadas para propietarios vs administradores
 * 
 * Reglas de autorización implementadas:
 * - viewAny: Solo administradores pueden listar todos los tokens
 * - view: Propietarios pueden ver sus tokens, administradores ven todos
 * - create: Solo administradores pueden crear tokens para usuarios
 * - update: Solo administradores pueden actualizar tokens
 * - delete: Propietarios pueden revocar sus tokens, administradores todos
 * 
 * Casos de uso:
 * - Gestión de tokens de API en panel de usuario
 * - Administración de accesos a la API del sistema
 * - Revocación de tokens comprometidos o no utilizados
 * - Control de acceso granular a endpoints de API
 * - Auditoría de tokens activos por usuario
 * - Gestión de seguridad de accesos programáticos
 * 
 * @package App\Policies
 * @author Luis Cajigas
 * @version 1.0
 */
class PersonalAccessTokenPolicy
{
    use HandlesAuthorization;

    /**
     * Determina si el usuario puede ver cualquier token de acceso.
     * 
     * Restringe el acceso al listado completo de tokens exclusivamente
     * a administradores del sistema. Los tokens contienen información
     * sensible sobre accesos a la API que requiere permisos elevados
     * para su visualización y gestión.
     * 
     * @param User $user Usuario autenticado que solicita acceso
     * @return bool True si el usuario tiene rol de administrador
     */
    public function viewAny(User $user): bool
    {
        // Solo administradores pueden gestionar la API y ver todos los tokens
        // Los tokens contienen información sensible de acceso
        return $user->hasRole('admin');
    }

    /**
     * Determina si el usuario puede ver un token específico.
     * 
     * Permite acceso a tokens específicos al propietario del token o a
     * administradores del sistema. Esto facilita que los usuarios puedan
     * gestionar sus propios tokens de API mientras permite supervisión
     * administrativa completa.
     * 
     * @param User $user Usuario autenticado que solicita acceso
     * @param PersonalAccessToken $personalAccessToken Instancia del token a visualizar
     * @return bool True si es propietario del token o administrador
     */
    public function view(User $user, PersonalAccessToken $personalAccessToken): bool
    {
        // Un usuario puede ver sus propios tokens o todos si es administrador
        // Esto permite gestión personal y supervisión administrativa
        return $user->id === $personalAccessToken->tokenable_id || 
               $user->hasRole('admin');
    }

    /**
     * Determina si el usuario puede crear tokens de acceso.
     * 
     * Restringe la creación de tokens exclusivamente a administradores
     * del sistema. Los administradores pueden crear tokens para cualquier
     * usuario, facilitando la gestión centralizada de accesos a la API.
     * 
     * @param User $user Usuario autenticado que solicita crear token
     * @return bool True si el usuario tiene rol de administrador
     */
    public function create(User $user): bool
    {
        // Los administradores pueden crear tokens para cualquier usuario
        // Esto facilita la gestión centralizada de accesos a la API
        return $user->hasRole('admin');
    }

    /**
     * Determina si el usuario puede actualizar un token específico.
     * 
     * Restringe la actualización de tokens exclusivamente a administradores
     * del sistema. Esto protege la integridad de los tokens y previene
     * modificaciones no autorizadas que podrían comprometer la seguridad.
     * 
     * @param User $user Usuario autenticado que solicita actualizar
     * @param PersonalAccessToken $personalAccessToken Instancia del token a actualizar
     * @return bool True si el usuario tiene rol de administrador
     */
    public function update(User $user, PersonalAccessToken $personalAccessToken): bool
    {
        // Solo administradores pueden actualizar tokens
        // Esto protege la integridad y seguridad de los tokens
        return $user->hasRole('admin');
    }

    /**
     * Determina si el usuario puede eliminar (revocar) un token.
     * 
     * Permite la revocación de tokens al propietario del token o a
     * administradores del sistema. Esto facilita que los usuarios puedan
     * revocar sus propios tokens por seguridad mientras permite gestión
     * administrativa para casos de emergencia o auditoría.
     * 
     * @param User $user Usuario autenticado que solicita eliminar
     * @param PersonalAccessToken $personalAccessToken Instancia del token a eliminar
     * @return bool True si es propietario del token o administrador
     */
    public function delete(User $user, PersonalAccessToken $personalAccessToken): bool
    {
        // Un usuario puede revocar sus propios tokens o todos si es administrador
        // Esto permite gestión de seguridad personal y administrativa
        return $user->id === $personalAccessToken->tokenable_id || 
               $user->hasRole('admin');
    }
}
