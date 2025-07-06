<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\App;
use Illuminate\View\View;

/**
 * Controlador ProfileController - Gestión del perfil de usuario
 * 
 * Este controlador maneja todas las operaciones relacionadas con la gestión
 * del perfil de usuario en el panel de administración. Incluye funcionalidades
 * de visualización, actualización y eliminación de cuentas de usuario con
 * soporte multiidioma y validaciones de seguridad.
 * 
 * Funcionalidades principales:
 * - Visualización del formulario de edición de perfil
 * - Actualización de información personal con validación robusta
 * - Gestión de preferencias de idioma con aplicación inmediata
 * - Invalidación de verificación de email al cambiar dirección
 * - Eliminación segura de cuentas con confirmación de contraseña
 * - Limpieza completa de sesión al eliminar cuenta
 * - Redirecciones apropiadas con mensajes de estado
 * - Integración con sistema de localización multiidioma
 * 
 * Seguridad implementada:
 * - Validación de contraseña actual para eliminación de cuenta
 * - Invalidación y regeneración de tokens de sesión
 * - Logout automático al eliminar cuenta
 * - Validación de datos mediante Form Request personalizado
 * 
 * @package App\Http\Controllers
 * @author Luis Cajigas
 * @version 1.0
 */
class ProfileController extends Controller
{
    /**
     * Muestra el formulario de edición del perfil del usuario autenticado.
     * 
     * Renderiza la vista del formulario de edición de perfil con los datos
     * actuales del usuario. Permite la modificación de información personal,
     * preferencias de idioma y otros datos del perfil.
     *
     * @param Request $request Solicitud HTTP con información del usuario autenticado
     * @return View Vista del formulario de edición de perfil
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),  // Usuario autenticado con todos sus datos
        ]);
    }

    /**
     * Actualiza la información del perfil del usuario con validaciones de seguridad.
     * 
     * Procesa la actualización de los datos del perfil aplicando validaciones
     * robustas, gestionando cambios de email con invalidación de verificación
     * y aplicando inmediatamente las preferencias de idioma actualizadas.
     *
     * @param ProfileUpdateRequest $request Solicitud validada con datos del perfil
     * @return RedirectResponse Redirección con mensaje de estado de la operación
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        
        // Aplicar los datos validados al modelo de usuario
        $user->fill($request->validated());

        // Si el email ha cambiado, invalidar la verificación para requerir nueva verificación
        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        // Guardar los cambios en la base de datos
        $user->save();

        // Aplicar inmediatamente el cambio de idioma si se ha actualizado
        if ($user->preferred_locale && in_array($user->preferred_locale, array_keys(config('app.available_locales', [])))) {
            App::setLocale($user->preferred_locale);
        }

        // Redireccionar con mensaje de éxito
        return Redirect::route('admin.profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Elimina la cuenta del usuario con confirmación de contraseña y limpieza de sesión.
     * 
     * Procesa la eliminación permanente de la cuenta del usuario requiriendo
     * confirmación mediante contraseña actual. Realiza logout automático,
     * limpieza completa de sesión y redirección a la página principal.
     *
     * @param Request $request Solicitud HTTP con datos de confirmación
     * @return RedirectResponse Redirección a la página principal tras eliminación
     */
    public function destroy(Request $request): RedirectResponse
    {
        // Validar contraseña actual para confirmar la eliminación de cuenta
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        // Realizar logout antes de eliminar la cuenta
        Auth::logout();

        // Eliminar permanentemente la cuenta del usuario
        $user->delete();

        // Invalidar la sesión actual para seguridad
        $request->session()->invalidate();
        
        // Regenerar token CSRF para prevenir ataques
        $request->session()->regenerateToken();

        // Redireccionar a la página principal
        return Redirect::to('/');
    }
}
