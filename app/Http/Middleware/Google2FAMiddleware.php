<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;

/**
 * Middleware para verificación de autenticación de dos factores (2FA) con Google Authenticator.
 * 
 * Este middleware implementa una capa adicional de seguridad que requiere verificación
 * de código 2FA para usuarios que tienen habilitada la autenticación de dos factores.
 * Utiliza Google Authenticator (TOTP) para generar códigos temporales que deben ser
 * verificados antes de permitir el acceso a rutas protegidas.
 * 
 * Características principales:
 * - Verificación obligatoria para usuarios con 2FA habilitado
 * - Bypass automático para usuarios sin 2FA configurado
 * - Gestión de sesión para evitar verificaciones repetidas
 * - Preservación de URL de destino durante el proceso
 * - Logging de eventos de seguridad para auditoría
 * 
 * Flujo de seguridad:
 * 1. Verifica si el usuario tiene 2FA habilitado
 * 2. Comprueba si ya se verificó en la sesión actual
 * 3. Permite acceso a rutas de verificación 2FA
 * 4. Redirige a verificación si es necesario
 * 5. Preserva URL original para redirección posterior
 * 
 * El middleware es esencial para proteger cuentas de alto valor y cumplir
 * con estándares de seguridad empresariales y regulatorios.
 * 
 * @package App\Http\Middleware
 * @author Sistema CMS TFG
 * @version 1.0.0
 */
class Google2FAMiddleware
{
    /**
     * Manejar una solicitud entrante verificando el estado de 2FA.
     * 
     * Este método es el núcleo del middleware de 2FA. Evalúa si el usuario actual
     * requiere verificación de dos factores y maneja todo el flujo de redirección
     * y verificación de estado. Incluye múltiples puntos de control para asegurar
     * que solo usuarios verificados accedan a contenido protegido.
     * 
     * Lógica de verificación:
     * 1. Obtiene usuario autenticado actual
     * 2. Verifica si tiene 2FA habilitado en su perfil
     * 3. Comprueba estado de verificación en sesión
     * 4. Permite acceso a rutas específicas de 2FA
     * 5. Preserva URL de destino para redirección posterior
     * 6. Registra evento de redirección para auditoría
     * 7. Redirige a página de verificación 2FA
     * 
     * El sistema de sesión evita verificaciones repetidas durante la misma
     * sesión del navegador, mejorando la experiencia de usuario sin comprometer
     * la seguridad. La preservación de URL permite continuar el flujo original
     * después de la verificación exitosa.
     *
     * @param Request $request La solicitud HTTP entrante
     * @param Closure $next El siguiente middleware en la cadena
     * @return Response Respuesta HTTP o redirección a verificación 2FA
     * 
     * @example
     * // Para usuario sin 2FA:
     * // Continúa al siguiente middleware sin verificación
     * // 
     * // Para usuario con 2FA no verificado:
     * // 1. Guarda URL destino en sesión: 'https://app.com/admin/users'
     * // 2. Registra en log: 'Redirigiendo a verificación 2FA: user@example.com'
     * // 3. Redirige a: route('2fa.verify')
     * // 
     * // Para usuario con 2FA ya verificado:
     * // Continúa al siguiente middleware
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        // Si el usuario no tiene 2FA activado, continuar
        if (!$user || !$user->google2fa_enabled) {
            return $next($request);
        }

        // Si ya ha verificado el 2FA en esta sesión, continuar
        if (Session::get('2fa_verified')) {
            return $next($request);
        }
        
        // Si ya está en la ruta de verificación o similares, permite el acceso
        if ($request->routeIs('2fa.*')) {
            return $next($request);
        }

        // Guarda la URL a la que intentaba acceder
        Session::put('2fa_intended_url', $request->fullUrl());
        
        Log::info('Redirigiendo a verificación 2FA: ' . $user->email);

        // Redirige a la página para ingresar el código 2FA
        return redirect()->route('2fa.verify');
    }
}
