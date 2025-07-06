<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware Require2FA - Verificación obligatoria de autenticación de dos factores
 * 
 * Este middleware intercepta solicitudes de usuarios que tienen habilitada la
 * autenticación de dos factores (2FA) y verifica que hayan completado el
 * proceso de verificación en la sesión actual. Proporciona una capa adicional
 * de seguridad para proteger cuentas sensibles del CMS.
 * 
 * Funcionalidades principales:
 * - Verificación automática de estado 2FA del usuario autenticado
 * - Validación de verificación 2FA completada en la sesión actual
 * - Redirección automática a página de verificación cuando es necesario
 * - Preservación de URL de destino para redirección post-verificación
 * - Exclusión de rutas relacionadas con 2FA para evitar bucles
 * - Logging de eventos de seguridad para auditoría
 * - Bypass automático para usuarios sin 2FA habilitado
 * 
 * Características técnicas:
 * - Utiliza sesión para tracking de estado de verificación
 * - Integración con Google Authenticator TOTP
 * - Verificación basada en flag google2fa_enabled del usuario
 * - Gestión de URLs de intención para UX fluida
 * - Logging detallado para monitoreo de seguridad
 * - Compatibilidad con rutas nombradas de Laravel
 * 
 * Flujo de verificación:
 * 1. Verificar si el usuario tiene 2FA habilitado
 * 2. Comprobar si ya está verificado en la sesión actual
 * 3. Permitir acceso a rutas de verificación 2FA
 * 4. Guardar URL de destino para redirección posterior
 * 5. Redirigir a página de verificación 2FA
 * 6. Tras verificación exitosa, redirigir a URL original
 * 
 * Casos de uso:
 * - Protección de panel de administración con 2FA
 * - Seguridad adicional para operaciones críticas
 * - Verificación periódica de identidad en sesiones largas
 * - Cumplimiento de políticas de seguridad empresarial
 * - Protección contra acceso no autorizado a cuentas
 * 
 * @package App\Http\Middleware
 * @author Luis Cajigas
 * @version 1.0
 */
class Require2FA
{
    /**
     * Maneja una solicitud entrante verificando el estado de autenticación 2FA.
     * 
     * Intercepta solicitudes HTTP para verificar que usuarios con 2FA habilitado
     * hayan completado la verificación en la sesión actual. Si no han verificado,
     * los redirige a la página de verificación preservando su URL de destino
     * original para una experiencia de usuario fluida.
     * 
     * Proceso de verificación:
     * 1. Obtener usuario autenticado actual
     * 2. Verificar si tiene 2FA habilitado (google2fa_enabled)
     * 3. Comprobar si ya está verificado en esta sesión (2fa_verified)
     * 4. Permitir acceso a rutas de verificación 2FA para evitar bucles
     * 5. Guardar URL de destino para redirección post-verificación
     * 6. Registrar evento en logs para auditoría
     * 7. Redirigir a página de verificación 2FA
     * 
     * Estados de bypass:
     * - Usuario no autenticado (manejado por auth middleware)
     * - Usuario sin 2FA habilitado (acceso directo)
     * - Usuario ya verificado en sesión actual (acceso directo)
     * - Rutas de verificación 2FA (evitar bucles infinitos)
     * 
     * @param Request $request Solicitud HTTP entrante a verificar
     * @param Closure $next Siguiente middleware en la cadena de ejecución
     * @return Response Respuesta HTTP o redirección a verificación 2FA
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Obtener usuario autenticado actual
        $user = Auth::user();

        // Bypass: Si el usuario no existe o no tiene 2FA activado, permitir acceso
        if (!$user || !$user->google2fa_enabled) {
            return $next($request);
        }

        // Bypass: Si ya está verificado en esta sesión, permitir acceso
        if ($request->session()->get('2fa_verified')) {
            return $next($request);
        }

        // Bypass: Si ya está en rutas de verificación 2FA, permitir acceso para evitar bucles
        if ($request->routeIs('2fa.*')) {
            return $next($request);
        }

        // Guardar la URL de destino original para redirección post-verificación
        Session::put('2fa_intended_url', $request->fullUrl());
        
        // Registrar evento de redirección 2FA en logs para auditoría de seguridad
        Log::info('Redirigiendo a verificación 2FA', [
            'user_id' => $user->id,
            'email' => $user->email,
            'intended_url' => $request->fullUrl(),
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'timestamp' => now()->toISOString(),
        ]);

        // Redirigir a la página de verificación 2FA
        return redirect()->route('2fa.verify');
    }
} 