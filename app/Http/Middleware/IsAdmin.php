<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware IsAdmin - Verificación de permisos de administrador
 * 
 * Este middleware protege rutas y recursos que requieren permisos de administrador,
 * verificando que el usuario autenticado tenga el flag 'is_admin' activado.
 * Proporciona una capa de seguridad adicional para el panel de administración
 * y funcionalidades críticas del CMS.
 * 
 * Funcionalidades principales:
 * - Verificación de autenticación de usuario activo
 * - Validación de permisos de administrador mediante flag booleano
 * - Bloqueo inmediato de acceso no autorizado con error HTTP 403
 * - Mensaje de error descriptivo para usuarios sin permisos
 * - Integración transparente con el sistema de rutas de Laravel
 * 
 * Características técnicas:
 * - Utiliza Laravel Auth facade para verificación de sesión
 * - Acceso directo a propiedades del modelo User
 * - Respuesta HTTP 403 Forbidden para accesos denegados
 * - Middleware de ejecución rápida sin consultas adicionales
 * - Compatible con autenticación web y API
 * 
 * Casos de uso:
 * - Protección del panel de administración (/admin/*)
 * - Restricción de endpoints de gestión de usuarios
 * - Control de acceso a configuraciones del sistema
 * - Protección de funcionalidades de moderación
 * - Seguridad en operaciones críticas del CMS
 * 
 * Flujo de verificación:
 * 1. Verificar si el usuario está autenticado
 * 2. Comprobar si el usuario tiene flag is_admin = true
 * 3. Permitir acceso si ambas condiciones se cumplen
 * 4. Denegar acceso con error 403 si falla alguna verificación
 * 
 * @package App\Http\Middleware
 * @author Luis Cajigas
 * @version 1.0
 */
class IsAdmin
{
    /**
     * Maneja una solicitud entrante verificando permisos de administrador.
     * 
     * Intercepta la solicitud HTTP para verificar que el usuario esté autenticado
     * y posea permisos de administrador antes de permitir el acceso al recurso
     * solicitado. Si alguna verificación falla, aborta la ejecución con un
     * error HTTP 403 Forbidden.
     * 
     * Proceso de verificación:
     * 1. Verificar autenticación activa del usuario
     * 2. Comprobar flag is_admin en el modelo User
     * 3. Permitir continuación si ambas verificaciones son exitosas
     * 4. Abortar con error 403 si falla alguna verificación
     * 
     * @param Request $request Solicitud HTTP entrante a verificar
     * @param Closure $next Siguiente middleware en la cadena de ejecución
     * @return Response Respuesta HTTP o continuación al siguiente middleware
     * @throws \Symfony\Component\HttpKernel\Exception\HttpException Error 403 si no es admin
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Verificar autenticación y permisos de administrador
        if (!Auth::check() || !Auth::user()->is_admin) {
            // Abortar con error 403 (Prohibido) si no está autenticado o no es admin
            abort(403, 'Acceso denegado. Se requieren permisos de administrador.');
        }
        
        // Continuar con la ejecución si las verificaciones son exitosas
        return $next($request);
    }
}
