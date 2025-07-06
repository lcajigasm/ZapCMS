<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;

/**
 * Controlador VerifyEmailController - Procesamiento de verificación de email
 * 
 * Este controlador maneja el procesamiento de enlaces de verificación de email
 * cuando los usuarios hacen clic en los enlaces enviados a sus direcciones de
 * correo electrónico. Implementa la lógica de verificación segura con validación
 * de tokens y actualización del estado de verificación del usuario.
 * 
 * Funcionalidades principales:
 * - Procesamiento de enlaces de verificación de email con tokens seguros
 * - Validación automática de tokens de verificación y expiración
 * - Marcado de emails como verificados en la base de datos
 * - Prevención de verificaciones duplicadas
 * - Disparo de eventos para logging y notificaciones
 * - Redirección apropiada tras verificación exitosa
 * - Manejo de casos edge (email ya verificado, token inválido)
 * 
 * Características de seguridad:
 * - Utiliza EmailVerificationRequest para validación automática
 * - Verificación de tokens firmados para prevenir manipulación
 * - Validación de expiración de enlaces de verificación
 * - Verificación de que el usuario coincide con el token
 * - Protección contra ataques de replay
 * - Redirección segura usando intended()
 * 
 * Casos de uso:
 * - Usuario hace clic en enlace de verificación desde email
 * - Verificación de email tras registro de nueva cuenta
 * - Re-verificación tras cambio de dirección de email
 * - Verificación obligatoria para acceso a funcionalidades
 * 
 * Flujo de verificación:
 * 1. Usuario recibe email con enlace de verificación
 * 2. Usuario hace clic en el enlace
 * 3. Sistema valida token y expiración automáticamente
 * 4. Se verifica si email ya está verificado
 * 5. Si no está verificado, se marca como verificado
 * 6. Se dispara evento Verified para logging
 * 7. Usuario es redirigido al dashboard con confirmación
 * 
 * Integración con Laravel:
 * - Utiliza EmailVerificationRequest para validación automática
 * - Dispara evento Verified estándar de Laravel
 * - Integración con sistema de notificaciones
 * - Uso de intended() para redirección segura
 * 
 * @package App\Http\Controllers\Auth
 * @author Luis Cajigas
 * @version 1.0
 */
class VerifyEmailController extends Controller
{
    /**
     * Procesa la verificación de email y marca la dirección como verificada.
     * 
     * Maneja el procesamiento completo de verificación de email cuando un usuario
     * accede al enlace de verificación. Incluye validación automática del token,
     * verificación de estado actual, marcado como verificado y disparo de eventos
     * para logging y notificaciones.
     *
     * @param EmailVerificationRequest $request Solicitud pre-validada con token de verificación
     * @return RedirectResponse Redirección al dashboard con parámetro de confirmación
     */
    public function __invoke(EmailVerificationRequest $request): RedirectResponse
    {
        // Verificar si el email ya está verificado para evitar procesamiento innecesario
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->intended(route('dashboard', absolute: false).'?verified=1');
        }

        // Intentar marcar el email como verificado en la base de datos
        if ($request->user()->markEmailAsVerified()) {
            // Disparar evento Verified para logging, notificaciones y hooks personalizados
            event(new Verified($request->user()));
        }

        // Redirigir al dashboard con parámetro de confirmación de verificación exitosa
        return redirect()->intended(route('dashboard', absolute: false).'?verified=1');
    }
}
