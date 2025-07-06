<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

/**
 * Controlador RegisteredUserController - Gestión de registro de usuarios
 * 
 * Este controlador maneja las solicitudes de registro de nuevos usuarios en el sistema.
 * Por razones de seguridad y control de acceso, el registro público está deshabilitado
 * y solo los administradores pueden crear nuevas cuentas de usuario a través del
 * panel de administración.
 * 
 * Funcionalidades principales:
 * - Bloqueo del registro público por seguridad
 * - Redirección informativa a la página de login
 * - Mensajes explicativos sobre el proceso de registro
 * - Protección contra registro automatizado no autorizado
 * - Mantenimiento de la estructura estándar de Laravel Auth
 * 
 * Características de seguridad:
 * - Registro público completamente deshabilitado
 * - Prevención de creación de cuentas no autorizadas
 * - Redirección segura a página de login
 * - Mensajes informativos sin revelar información sensible
 * - Control centralizado de creación de usuarios
 * 
 * Política de registro:
 * - Solo administradores pueden crear usuarios
 * - Registro se realiza desde el panel de administración
 * - Usuarios reciben invitaciones por email para establecer contraseña
 * - Control granular sobre permisos y roles de nuevos usuarios
 * 
 * Flujo alternativo:
 * 1. Usuario intenta acceder al registro público
 * 2. Sistema redirige a login con mensaje informativo
 * 3. Usuario debe contactar administrador para obtener acceso
 * 4. Administrador crea cuenta desde panel admin
 * 5. Usuario recibe email para establecer contraseña
 * 
 * @package App\Http\Controllers\Auth
 * @author Luis Cajigas
 * @version 1.0
 */
class RegisteredUserController extends Controller
{
    /**
     * Bloquea el acceso al formulario de registro público y redirige a login.
     * 
     * En lugar de mostrar un formulario de registro, este método redirige
     * a la página de login con un mensaje informativo explicando que el
     * registro público está deshabilitado por políticas de seguridad.
     * Los usuarios deben contactar a un administrador para obtener acceso.
     *
     * @return RedirectResponse Redirección a login con mensaje informativo
     */
    public function create(): RedirectResponse
    {
        return redirect()->route('login')
            ->with('info', 'El registro público está deshabilitado. Contacte con un administrador.');
    }

    /**
     * Bloquea el procesamiento de solicitudes de registro público.
     * 
     * Este método intercepta cualquier intento de envío de formulario de
     * registro y redirige a la página de login con un mensaje informativo.
     * Previene la creación no autorizada de cuentas de usuario manteniendo
     * la seguridad del sistema.
     *
     * @param Request $request Solicitud HTTP con datos de registro (ignorados)
     * @return RedirectResponse Redirección a login con mensaje informativo
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        return redirect()->route('login')
            ->with('info', 'El registro público está deshabilitado. Contacte con un administrador.');
    }
}
