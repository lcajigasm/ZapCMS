<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

/**
 * Controlador NewPasswordController - Gestión de restablecimiento de contraseñas
 * 
 * Este controlador maneja la segunda parte del proceso de restablecimiento de contraseñas,
 * donde los usuarios que han recibido un enlace de restablecimiento por email pueden
 * establecer una nueva contraseña. Implementa validación robusta, verificación de tokens
 * y actualización segura de credenciales siguiendo las mejores prácticas de seguridad.
 * 
 * Funcionalidades principales:
 * - Presentación del formulario de nueva contraseña con token de verificación
 * - Validación de tokens de restablecimiento y su expiración
 * - Validación robusta de nuevas contraseñas con reglas de complejidad
 * - Actualización segura de contraseñas con hash bcrypt
 * - Invalidación de tokens usados para prevenir reutilización
 * - Regeneración de remember tokens por seguridad
 * - Disparo de eventos para logging y notificaciones
 * - Redirección apropiada tras restablecimiento exitoso
 * 
 * Características de seguridad:
 * - Verificación de validez y expiración de tokens
 * - Hash seguro de contraseñas usando bcrypt
 * - Validación de confirmación de contraseña
 * - Regeneración de remember tokens para invalidar sesiones
 * - Protección contra ataques de replay con tokens únicos
 * - Validación de formato de email para prevenir manipulación
 * - Aplicación de políticas de complejidad de contraseñas
 * 
 * Flujo de restablecimiento:
 * 1. Usuario accede al enlace recibido por email con token
 * 2. Sistema valida token y muestra formulario de nueva contraseña
 * 3. Usuario ingresa nueva contraseña y confirmación
 * 4. Sistema valida datos y verifica token nuevamente
 * 5. Se actualiza contraseña y se invalidan tokens/sesiones
 * 6. Se dispara evento PasswordReset para logging/notificaciones
 * 7. Usuario es redirigido a login para autenticarse con nueva contraseña
 * 
 * Integración con Laravel:
 * - Utiliza Password Broker para validación de tokens
 * - Aplica reglas de contraseña configurables
 * - Dispara eventos estándar de Laravel
 * - Integración con sistema de hashing de Laravel
 * 
 * @package App\Http\Controllers\Auth
 * @author Luis Cajigas
 * @version 1.0
 */
class NewPasswordController extends Controller
{
    /**
     * Muestra la vista del formulario de restablecimiento de contraseña con token.
     * 
     * Presenta el formulario donde los usuarios pueden establecer una nueva contraseña
     * después de haber accedido al enlace de restablecimiento. El formulario incluye
     * campos para la nueva contraseña, confirmación y mantiene el token de verificación.
     *
     * @param Request $request Solicitud HTTP que contiene el token de restablecimiento
     * @return View Vista del formulario de nueva contraseña con datos del request
     */
    public function create(Request $request): View
    {
        return view('auth.reset-password', ['request' => $request]);
    }

    /**
     * Procesa una solicitud entrante de establecimiento de nueva contraseña.
     * 
     * Valida el token de restablecimiento, la nueva contraseña y sus confirmaciones,
     * luego actualiza la contraseña del usuario de forma segura. Incluye regeneración
     * de tokens de sesión y disparo de eventos para auditoría y notificaciones.
     *
     * @param Request $request Solicitud HTTP con token, email y nueva contraseña
     * @return RedirectResponse Redirección a login (éxito) o formulario (error)
     * @throws \Illuminate\Validation\ValidationException Si los datos no son válidos
     */
    public function store(Request $request): RedirectResponse
    {
        // Validar datos de entrada con reglas estrictas de seguridad
        $request->validate([
            'token' => ['required'],                                    // Token de restablecimiento requerido
            'email' => ['required', 'email'],                          // Email válido y requerido
            'password' => ['required', 'confirmed', Rules\Password::defaults()], // Contraseña con confirmación y reglas de complejidad
        ]);

        // Intentar restablecer contraseña usando Password Broker de Laravel
        // Este proceso incluye:
        // - Verificación de validez del token
        // - Verificación de expiración del token
        // - Validación de existencia del usuario
        // - Ejecución del callback de actualización
        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user) use ($request) {
                // Actualizar contraseña y regenerar remember token por seguridad
                $user->forceFill([
                    'password' => Hash::make($request->password),       // Hash seguro de la nueva contraseña
                    'remember_token' => Str::random(60),               // Nuevo remember token para invalidar sesiones
                ])->save();

                // Disparar evento PasswordReset para logging y notificaciones
                event(new PasswordReset($user));
            }
        );

        // Evaluar resultado del restablecimiento y redirigir apropiadamente
        return $status == Password::PASSWORD_RESET
                    ? redirect()->route('login')->with('status', __($status))  // Éxito: redirigir a login con mensaje
                    : back()->withInput($request->only('email'))               // Error: volver al formulario
                        ->withErrors(['email' => __($status)]);                // Mostrar error específico
    }
}
