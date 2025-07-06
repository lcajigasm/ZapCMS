<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controlador EmailVerificationPromptController - Gestión de prompt de verificación de email
 * 
 * Este controlador maneja la presentación del prompt de verificación de email para usuarios
 * que han iniciado sesión pero aún no han verificado su dirección de correo electrónico.
 * Implementa un sistema de verificación obligatoria que bloquea el acceso a ciertas
 * funcionalidades hasta que el usuario confirme su email.
 * 
 * Funcionalidades principales:
 * - Verificación del estado de verificación de email del usuario
 * - Redirección automática si el email ya está verificado
 * - Presentación del prompt de verificación para emails no verificados
 * - Integración con el sistema de verificación de email de Laravel
 * - Redirección inteligente a la página solicitada originalmente
 * - Bloqueo de acceso hasta completar verificación
 * 
 * Características de seguridad:
 * - Verificación obligatoria de email antes de acceso completo
 * - Prevención de acceso no autorizado con emails no verificados
 * - Redirección segura usando intended() para evitar open redirects
 * - Integración con middleware de verificación de email
 * - Control de acceso basado en estado de verificación
 * 
 * Casos de uso:
 * - Usuario recién registrado que necesita verificar email
 * - Usuario que cambió su email y necesita re-verificación
 * - Cumplimiento de políticas de verificación obligatoria
 * - Prevención de cuentas con emails falsos o inválidos
 * 
 * Flujo de verificación:
 * 1. Usuario intenta acceder a área protegida
 * 2. Middleware verifica estado de email
 * 3. Si no está verificado, redirige a este controlador
 * 4. Controlador verifica estado nuevamente
 * 5. Si verificado: redirige a destino original
 * 6. Si no verificado: muestra prompt de verificación
 * 
 * Integración con Laravel:
 * - Utiliza trait MustVerifyEmail en modelo User
 * - Integración con middleware 'verified'
 * - Uso de intended() para redirección segura
 * - Compatibilidad con sistema de notificaciones de Laravel
 * 
 * @package App\Http\Controllers\Auth
 * @author Luis Cajigas
 * @version 1.0
 */
class EmailVerificationPromptController extends Controller
{
    /**
     * Muestra el prompt de verificación de email o redirige si ya está verificado.
     * 
     * Verifica el estado de verificación del email del usuario autenticado y decide
     * si mostrar el prompt de verificación o redirigir al destino solicitado. Este
     * método actúa como un punto de control para garantizar que solo usuarios con
     * emails verificados puedan acceder a funcionalidades protegidas.
     *
     * @param Request $request Solicitud HTTP del usuario autenticado
     * @return RedirectResponse|View Redirección al dashboard si verificado, o vista de prompt si no verificado
     */
    public function __invoke(Request $request): RedirectResponse|View
    {
        // Verificar si el usuario ya tiene su email verificado
        return $request->user()->hasVerifiedEmail()
                    ? redirect()->intended(route('dashboard', absolute: false))  // Email verificado: redirigir a destino original o dashboard
                    : view('auth.verify-email');                                 // Email no verificado: mostrar prompt de verificación
    }
}
