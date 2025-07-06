<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Controlador AuthenticatedSessionController - Gestión de sesiones de autenticación
 * 
 * Este controlador maneja el ciclo completo de autenticación de usuarios incluyendo
 * la presentación del formulario de login, procesamiento de credenciales y cierre
 * de sesión seguro. Implementa las mejores prácticas de seguridad para la gestión
 * de sesiones web y protección contra ataques comunes.
 * 
 * Funcionalidades principales:
 * - Presentación del formulario de inicio de sesión
 * - Procesamiento seguro de credenciales de usuario
 * - Regeneración de sesiones para prevenir ataques de fijación
 * - Redirección inteligente a la página solicitada originalmente
 * - Cierre de sesión seguro con limpieza completa
 * - Invalidación de tokens CSRF al cerrar sesión
 * - Integración con sistema de autenticación de dos factores
 * 
 * Características de seguridad:
 * - Regeneración automática de ID de sesión tras login exitoso
 * - Invalidación completa de sesión al hacer logout
 * - Regeneración de token CSRF para prevenir ataques
 * - Redirección segura usando intended() para evitar open redirects
 * - Limpieza completa del guard de autenticación
 * - Protección contra ataques de fijación de sesión
 * 
 * Flujo de autenticación:
 * 1. Usuario accede al formulario de login
 * 2. Envía credenciales que son validadas por LoginRequest
 * 3. Sistema regenera sesión por seguridad
 * 4. Redirección a página solicitada o dashboard por defecto
 * 5. Para logout: invalidación completa y redirección a inicio
 * 
 * @package App\Http\Controllers\Auth
 * @author Luis Cajigas
 * @version 1.0
 */
class AuthenticatedSessionController extends Controller
{
    /**
     * Muestra la vista del formulario de inicio de sesión.
     * 
     * Presenta el formulario de autenticación para que los usuarios puedan
     * ingresar sus credenciales. La vista incluye campos para email/usuario
     * y contraseña, así como opciones adicionales como "recordarme".
     *
     * @return View Vista del formulario de login con campos de autenticación
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Procesa una solicitud de autenticación entrante con validación y seguridad.
     * 
     * Maneja el procesamiento de credenciales de usuario utilizando el LoginRequest
     * personalizado que incluye validación, throttling y verificación de credenciales.
     * Regenera la sesión por seguridad y redirige al destino apropiado.
     *
     * @param LoginRequest $request Solicitud validada con credenciales de usuario
     * @return RedirectResponse Redirección a la página solicitada o dashboard por defecto
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // Autenticar usuario usando el método personalizado del LoginRequest
        // Este método incluye validación de credenciales, throttling y verificación 2FA
        $request->authenticate();

        // Regenerar ID de sesión para prevenir ataques de fijación de sesión
        $request->session()->regenerate();

        // Redirigir a la página originalmente solicitada o al dashboard por defecto
        // intended() proporciona protección contra open redirect attacks
        return redirect()->intended(route('admin.dashboard', absolute: false));
    }

    /**
     * Cierra la sesión autenticada de forma segura con limpieza completa.
     * 
     * Realiza un logout completo del usuario incluyendo la limpieza del guard
     * de autenticación, invalidación de la sesión actual y regeneración del
     * token CSRF para prevenir ataques. Redirige a la página principal.
     *
     * @param Request $request Solicitud HTTP para acceso a la sesión
     * @return RedirectResponse Redirección a la página principal del sitio
     */
    public function destroy(Request $request): RedirectResponse
    {
        // Cerrar sesión del guard web (eliminar autenticación del usuario)
        Auth::guard('web')->logout();

        // Invalidar completamente la sesión actual (eliminar todos los datos)
        $request->session()->invalidate();

        // Regenerar token CSRF para prevenir ataques de reutilización
        $request->session()->regenerateToken();

        // Redirigir a la página principal del sitio
        return redirect('/');
    }
}
