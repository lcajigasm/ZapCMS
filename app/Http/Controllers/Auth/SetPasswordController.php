<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

/**
 * Controlador SetPasswordController - Gestión de establecimiento inicial de contraseñas
 * 
 * Este controlador maneja el proceso de establecimiento inicial de contraseñas
 * para usuarios recién creados por administradores. Utiliza un sistema de tokens
 * temporales con expiración para garantizar seguridad en el proceso de activación
 * de cuentas de usuario. Es parte del flujo de onboarding de usuarios del CMS.
 * 
 * Funcionalidades principales:
 * - Visualización de formulario de establecimiento de contraseña con token
 * - Validación de tokens temporales con verificación de expiración
 * - Establecimiento seguro de contraseña con hash bcrypt
 * - Limpieza automática de tokens después del uso
 * - Inicio de sesión automático tras establecer contraseña
 * - Logging detallado de eventos de seguridad
 * - Manejo robusto de errores con mensajes localizados
 * - Redirección automática al dashboard tras éxito
 * 
 * Características técnicas:
 * - Utiliza tokens únicos con timestamp de expiración
 * - Validación robusta con Laravel Validation Rules
 * - Hash seguro de contraseñas con bcrypt
 * - Regeneración de remember_token para seguridad
 * - Logging de eventos de seguridad para auditoría
 * - Manejo de excepciones con rollback automático
 * - Localización de mensajes de error y éxito
 * - Limpieza de datos sensibles tras procesamiento
 * 
 * Flujo de seguridad:
 * 1. Administrador crea usuario sin contraseña
 * 2. Sistema genera token temporal con expiración
 * 3. Usuario recibe enlace con token por email
 * 4. Usuario accede al formulario con token válido
 * 5. Usuario establece contraseña cumpliendo políticas
 * 6. Sistema valida token y actualiza contraseña
 * 7. Token se invalida automáticamente
 * 8. Usuario inicia sesión automáticamente
 * 
 * Casos de uso:
 * - Onboarding de nuevos usuarios creados por admin
 * - Activación de cuentas de empleados o colaboradores
 * - Proceso de invitación a usuarios del CMS
 * - Establecimiento inicial de credenciales seguras
 * 
 * @package App\Http\Controllers\Auth
 * @author Luis Cajigas
 * @version 1.0
 */
class SetPasswordController extends Controller
{
    /**
     * Muestra el formulario para establecer la contraseña inicial del usuario.
     * 
     * Presenta el formulario de establecimiento de contraseña utilizando el token
     * temporal proporcionado en la URL. El token debe ser válido y no expirado
     * para que el usuario pueda acceder al formulario. Incluye el email del
     * usuario para facilitar el proceso de validación.
     * 
     * Características del formulario:
     * - Campo de email pre-rellenado y readonly
     * - Campo de contraseña con validación en tiempo real
     * - Campo de confirmación de contraseña
     * - Token oculto para validación de seguridad
     * - Indicadores de fortaleza de contraseña
     * - Mensajes de error localizados
     * 
     * @param Request $request Solicitud HTTP con parámetros de consulta
     * @param string $token Token temporal único para validación de seguridad
     * @return View Vista del formulario de establecimiento de contraseña
     */
    public function create(Request $request, string $token): View
    {
        // Retornar vista del formulario con token y email para validación
        return view('auth.set-password', [
            'token' => $token,                    // Token temporal para validación
            'email' => $request->email           // Email del usuario para pre-rellenar formulario
        ]);
    }

    /**
     * Procesa el establecimiento de la nueva contraseña del usuario.
     * 
     * Valida el token temporal, verifica su expiración y establece la nueva
     * contraseña del usuario de forma segura. Incluye validación robusta de
     * datos, logging de eventos de seguridad y manejo de errores. Tras el
     * éxito, inicia sesión automáticamente al usuario y lo redirige al dashboard.
     * 
     * Proceso de validación:
     * 1. Validación de campos requeridos y formato
     * 2. Verificación de token temporal y expiración
     * 3. Búsqueda de usuario por email y token
     * 4. Establecimiento de contraseña con hash seguro
     * 5. Limpieza de tokens temporales
     * 6. Regeneración de remember_token
     * 7. Logging de evento de seguridad
     * 8. Inicio de sesión automático
     * 
     * Características de seguridad:
     * - Validación de token con timestamp de expiración
     * - Hash bcrypt para almacenamiento seguro de contraseña
     * - Limpieza inmediata de tokens tras uso
     * - Logging detallado para auditoría de seguridad
     * - Manejo de excepciones con rollback automático
     * - Regeneración de tokens de sesión
     * 
     * @param Request $request Solicitud HTTP con datos del formulario validados
     * @return RedirectResponse Redirección al dashboard o formulario con errores
     */
    public function store(Request $request): RedirectResponse
    {
        // Validar datos del formulario con reglas robustas y mensajes localizados
        $request->validate([
            'token' => ['required'],                                    // Token temporal requerido
            'email' => ['required', 'email'],                         // Email válido requerido
            'password' => ['required', 'confirmed', Rules\Password::defaults()], // Contraseña con confirmación
        ], [
            'password.required' => __('validation.required', ['attribute' => __('auth.password')]),
            'password.confirmed' => __('validation.confirmed', ['attribute' => __('auth.password')]),
        ]);

        try {
            // Buscar usuario por email y token válido no expirado
            $user = User::where('email', $request->email)
                ->where('password_set_token', $request->token)
                ->where('password_set_token_expires_at', '>', now())
                ->first();

            // Verificar si el token es válido y no ha expirado
            if (!$user) {
                // Logging de intento fallido para auditoría de seguridad
                Log::warning('Intento fallido de establecer contraseña: Token inválido o expirado', [
                    'email' => $request->email,
                    'ip' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                    'timestamp' => now()->toISOString(),
                ]);
                
                // Retornar al formulario con error de token inválido
                return back()
                    ->withInput($request->only('email'))
                    ->withErrors(['email' => __('auth.token_invalid')]);
            }

            // Actualizar contraseña y limpiar tokens temporales de forma atómica
            $user->forceFill([
                'password' => Hash::make($request->password),           // Hash seguro de la nueva contraseña
                'password_set_token' => null,                          // Limpiar token temporal
                'password_set_token_expires_at' => null,               // Limpiar expiración de token
                'remember_token' => Str::random(60),                   // Regenerar token de sesión
            ])->save();

            // Logging de establecimiento exitoso para auditoría
            Log::info('Usuario estableció su contraseña exitosamente', [
                'user_id' => $user->id,
                'email' => $user->email,
                'ip' => $request->ip(),
                'timestamp' => now()->toISOString(),
            ]);

            // Disparar evento de restablecimiento de contraseña para listeners
            event(new PasswordReset($user));

            // Iniciar sesión automáticamente tras establecer contraseña
            Auth::login($user);

            // Redirigir al dashboard con mensaje de éxito
            return redirect()->route('dashboard')
                ->with('status', __('auth.password_set_success'));

        } catch (\Exception $e) {
            // Logging detallado de errores para debugging y monitoreo
            Log::error('Error al establecer contraseña de usuario: ' . $e->getMessage(), [
                'email' => $request->email,
                'exception' => get_class($e),
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'ip' => $request->ip(),
                'timestamp' => now()->toISOString(),
            ]);
            
            // Retornar al formulario con error genérico para evitar información sensible
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => __('auth.password_set_error')]);
        }
    }
}
