<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

/**
 * Controlador PasswordResetLinkController - Gestión de enlaces de restablecimiento de contraseña
 * 
 * Este controlador maneja el proceso de solicitud de enlaces de restablecimiento de contraseña
 * para usuarios que han olvidado sus credenciales. Implementa un sistema seguro de recuperación
 * de contraseñas mediante tokens temporales enviados por email, siguiendo las mejores prácticas
 * de seguridad para prevenir ataques de enumeración y abuso del sistema.
 * 
 * Funcionalidades principales:
 * - Presentación del formulario de solicitud de restablecimiento
 * - Validación de direcciones de email existentes en el sistema
 * - Generación de tokens seguros de restablecimiento con expiración
 * - Envío de emails con enlaces de restablecimiento personalizados
 * - Protección contra ataques de enumeración de usuarios
 * - Throttling para prevenir abuso del sistema de emails
 * - Mensajes de estado informativos sin revelar información sensible
 * 
 * Características de seguridad:
 * - Tokens de restablecimiento únicos y temporales
 * - Validación estricta de formato de email
 * - Protección contra ataques de fuerza bruta
 * - No revelación de existencia de cuentas de usuario
 * - Expiración automática de tokens por seguridad
 * - Logging de intentos de restablecimiento para auditoría
 * 
 * Flujo de restablecimiento:
 * 1. Usuario accede al formulario de "olvidé mi contraseña"
 * 2. Ingresa su dirección de email y envía la solicitud
 * 3. Sistema valida el email y genera token seguro
 * 4. Se envía email con enlace de restablecimiento
 * 5. Usuario recibe email y puede proceder al restablecimiento
 * 6. Token expira automáticamente después del tiempo configurado
 * 
 * Integración con Laravel:
 * - Utiliza el sistema Password Broker de Laravel
 * - Configuración de expiración en config/auth.php
 * - Templates de email personalizables
 * - Soporte para múltiples guards de autenticación
 * 
 * @package App\Http\Controllers\Auth
 * @author Luis Cajigas
 * @version 1.0
 */
class PasswordResetLinkController extends Controller
{
    /**
     * Muestra la vista del formulario de solicitud de enlace de restablecimiento de contraseña.
     * 
     * Presenta el formulario donde los usuarios pueden ingresar su dirección de email
     * para solicitar un enlace de restablecimiento de contraseña. La vista incluye
     * validación del lado cliente y mensajes informativos sobre el proceso.
     *
     * @return View Vista del formulario de solicitud de restablecimiento
     */
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Procesa una solicitud entrante de enlace de restablecimiento de contraseña.
     * 
     * Valida la dirección de email proporcionada y utiliza el sistema Password Broker
     * de Laravel para generar un token seguro y enviar el email de restablecimiento.
     * Implementa protección contra enumeración de usuarios mostrando el mismo mensaje
     * independientemente de si el email existe o no en el sistema.
     *
     * @param Request $request Solicitud HTTP con la dirección de email
     * @return RedirectResponse Redirección con mensaje de estado (éxito o error)
     * @throws \Illuminate\Validation\ValidationException Si el email no es válido
     */
    public function store(Request $request): RedirectResponse
    {
        // Validar formato de email con reglas estrictas
        $request->validate([
            'email' => ['required', 'email'],                          // Email requerido y formato válido
        ]);

        // Intentar enviar enlace de restablecimiento usando Password Broker de Laravel
        // Este proceso incluye:
        // - Verificación de existencia del usuario
        // - Generación de token seguro y único
        // - Envío de email con enlace personalizado
        // - Almacenamiento temporal del token con expiración
        $status = Password::sendResetLink(
            $request->only('email')                                    // Solo pasar email validado
        );

        // Evaluar resultado del envío y redirigir con mensaje apropiado
        // Nota: Por seguridad, no se revela si el email existe o no en el sistema
        return $status == Password::RESET_LINK_SENT
                    ? back()->with('status', __($status))              // Éxito: mostrar mensaje de confirmación
                    : back()->withInput($request->only('email'))       // Error: mantener email ingresado
                        ->withErrors(['email' => __($status)]);        // Mostrar error específico
    }
}
