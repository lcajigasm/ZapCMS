<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Controlador para la confirmación de contraseña en operaciones sensibles.
 * 
 * Este controlador maneja la funcionalidad de confirmación de contraseña que se requiere
 * para operaciones sensibles en la aplicación. Laravel utiliza este mecanismo para
 * verificar que el usuario actual conoce su contraseña antes de permitir acciones
 * críticas como cambios de configuración, eliminación de cuenta, etc.
 * 
 * Características principales:
 * - Muestra formulario de confirmación de contraseña
 * - Valida la contraseña del usuario autenticado
 * - Establece marca temporal de confirmación en sesión
 * - Redirige a la URL original después de la confirmación
 * 
 * El sistema de confirmación de contraseña es una capa adicional de seguridad
 * que previene acciones no autorizadas en caso de que una sesión sea comprometida
 * temporalmente (por ejemplo, si alguien accede a un dispositivo desbloqueado).
 * 
 * @package App\Http\Controllers\Auth
 * @author Sistema CMS TFG
 * @version 1.0.0
 */
class ConfirmablePasswordController extends Controller
{
    /**
     * Muestra la vista de confirmación de contraseña.
     * 
     * Renderiza el formulario donde el usuario debe ingresar su contraseña actual
     * para confirmar su identidad antes de proceder con una operación sensible.
     * Esta vista típicamente incluye:
     * 
     * - Campo de contraseña
     * - Mensaje explicativo sobre por qué se requiere la confirmación
     * - Botón de envío
     * - Enlace para cancelar la operación
     * 
     * La vista se muestra cuando el usuario intenta acceder a una ruta protegida
     * que requiere confirmación de contraseña y no ha confirmado su contraseña
     * recientemente (según la configuración de timeout).
     *
     * @return View Vista del formulario de confirmación de contraseña
     * 
     * @example
     * // La vista se renderiza automáticamente cuando se accede a:
     * // GET /confirm-password
     * // 
     * // Muestra el formulario auth.confirm-password con campos:
     * // - password (required)
     * // - botón de confirmación
     */
    public function show(): View
    {
        return view('auth.confirm-password');
    }

    /**
     * Confirma la contraseña del usuario y establece la marca temporal de confirmación.
     * 
     * Valida que la contraseña proporcionada coincida con la contraseña actual
     * del usuario autenticado. Si la validación es exitosa, establece una marca
     * temporal en la sesión que indica cuándo se confirmó la contraseña por última vez.
     * 
     * Proceso de confirmación:
     * 1. Obtiene el email del usuario autenticado
     * 2. Valida la contraseña proporcionada contra la almacenada
     * 3. Si es válida, establece timestamp de confirmación en sesión
     * 4. Redirige a la URL original o al dashboard por defecto
     * 5. Si es inválida, lanza excepción de validación
     * 
     * La marca temporal permite que el sistema determine si una confirmación
     * reciente es válida sin requerir confirmación repetida durante un período
     * de tiempo configurado.
     *
     * @param Request $request La solicitud HTTP con la contraseña a confirmar
     * @return RedirectResponse Redirección a la URL original o dashboard
     * 
     * @throws ValidationException Cuando la contraseña no coincide con la del usuario
     * 
     * @example
     * // POST /confirm-password
     * // Body: { "password": "mi_contraseña_actual" }
     * // 
     * // Respuesta exitosa: Redirect a URL original
     * // Respuesta de error: ValidationException con mensaje localizado
     */
    public function store(Request $request): RedirectResponse
    {
        if (! Auth::guard('web')->validate([
            'email' => $request->user()->email,
            'password' => $request->password,
        ])) {
            throw ValidationException::withMessages([
                'password' => __('auth.password'),
            ]);
        }

        $request->session()->put('auth.password_confirmed_at', time());

        return redirect()->intended(route('dashboard', absolute: false));
    }
}
