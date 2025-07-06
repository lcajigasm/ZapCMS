<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Controlador para el reenvío de notificaciones de verificación de email.
 * 
 * Este controlador maneja el proceso de reenvío de emails de verificación cuando
 * un usuario necesita verificar su dirección de correo electrónico. Es parte del
 * sistema de verificación de email de Laravel que asegura que los usuarios tengan
 * acceso a la dirección de correo que proporcionaron durante el registro.
 * 
 * Características principales:
 * - Verifica si el email ya está verificado antes de enviar
 * - Envía nueva notificación de verificación por email
 * - Redirige apropiadamente según el estado de verificación
 * - Proporciona feedback al usuario sobre el estado del envío
 * 
 * El sistema de verificación de email es crucial para:
 * - Confirmar la validez de las direcciones de correo
 * - Prevenir el uso de emails falsos o no accesibles
 * - Cumplir con requisitos de seguridad y compliance
 * - Habilitar funcionalidades que requieren email verificado
 * 
 * @package App\Http\Controllers\Auth
 * @author Sistema CMS TFG
 * @version 1.0.0
 */
class EmailVerificationNotificationController extends Controller
{
    /**
     * Envía una nueva notificación de verificación de correo electrónico.
     * 
     * Este método maneja el reenvío de emails de verificación para usuarios que
     * aún no han verificado su dirección de correo electrónico. Incluye validaciones
     * para evitar envíos innecesarios y proporciona feedback apropiado al usuario.
     * 
     * Flujo de ejecución:
     * 1. Verifica si el usuario ya tiene el email verificado
     * 2. Si está verificado, redirige al dashboard
     * 3. Si no está verificado, envía nueva notificación
     * 4. Redirige de vuelta con mensaje de confirmación
     * 
     * El sistema previene el spam de emails verificando el estado actual antes
     * del envío y utiliza el sistema de throttling de Laravel para limitar
     * la frecuencia de reenvíos.
     * 
     * La notificación incluye:
     * - Enlace de verificación con token único
     * - Instrucciones para el usuario
     * - Información de expiración del enlace
     * - Datos de contacto para soporte si es necesario
     *
     * @param Request $request La solicitud HTTP del usuario autenticado
     * @return RedirectResponse Redirección con estado de la operación
     * 
     * @example
     * // POST /email/verification-notification
     * // 
     * // Si email ya verificado:
     * // Redirect a dashboard
     * // 
     * // Si email no verificado:
     * // Envía email y redirect con status 'verification-link-sent'
     * // 
     * // El usuario recibe un email con enlace como:
     * // https://app.com/verify-email/1/hash?expires=timestamp&signature=...
     */
    public function store(Request $request): RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->intended(route('dashboard', absolute: false));
        }

        $request->user()->sendEmailVerificationNotification();

        return back()->with('status', 'verification-link-sent');
    }
}
