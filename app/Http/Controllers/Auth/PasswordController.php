<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

/**
 * Controlador PasswordController - Gestión de actualización de contraseñas de usuarios autenticados
 * 
 * Este controlador maneja la actualización de contraseñas para usuarios que ya están
 * autenticados en el sistema y desean cambiar su contraseña actual. Implementa
 * validación robusta incluyendo verificación de la contraseña actual para garantizar
 * que solo el propietario legítimo de la cuenta pueda realizar cambios.
 * 
 * Funcionalidades principales:
 * - Actualización segura de contraseñas para usuarios autenticados
 * - Verificación obligatoria de la contraseña actual antes del cambio
 * - Validación de nueva contraseña con reglas de complejidad configurables
 * - Confirmación de nueva contraseña para prevenir errores de tipeo
 * - Hash seguro de contraseñas usando bcrypt
 * - Manejo de errores con bags de validación específicos
 * - Respuesta con estado de éxito para feedback al usuario
 * 
 * Características de seguridad:
 * - Verificación obligatoria de contraseña actual (regla 'current_password')
 * - Aplicación de políticas de complejidad de contraseñas
 * - Hash seguro usando el sistema de Laravel (bcrypt por defecto)
 * - Validación de confirmación para prevenir errores
 * - Uso de validation bags para separar errores por contexto
 * - Protección contra ataques de cambio no autorizado
 * 
 * Casos de uso:
 * - Cambio de contraseña desde el perfil de usuario
 * - Actualización de contraseña por políticas de seguridad
 * - Cambio preventivo tras sospecha de compromiso
 * - Cumplimiento de políticas de rotación de contraseñas
 * 
 * Flujo de actualización:
 * 1. Usuario accede a formulario de cambio de contraseña
 * 2. Ingresa contraseña actual para verificación
 * 3. Ingresa nueva contraseña y confirmación
 * 4. Sistema valida contraseña actual y nueva
 * 5. Se actualiza contraseña con hash seguro
 * 6. Usuario recibe confirmación de cambio exitoso
 * 
 * Integración con Laravel:
 * - Utiliza reglas de validación estándar de Laravel
 * - Aplica políticas de contraseña configurables
 * - Usa sistema de hashing integrado de Laravel
 * - Manejo de errores con validation bags
 * 
 * @package App\Http\Controllers\Auth
 * @author Luis Cajigas
 * @version 1.0
 */
class PasswordController extends Controller
{
    /**
     * Actualiza la contraseña del usuario autenticado con validación de seguridad.
     * 
     * Procesa la actualización de contraseña para el usuario actualmente autenticado,
     * verificando primero la contraseña actual para confirmar la identidad del usuario
     * y luego aplicando las nuevas credenciales con hash seguro. Utiliza validation
     * bags para separar errores de contraseña de otros errores del formulario.
     *
     * @param Request $request Solicitud HTTP con contraseña actual y nueva contraseña
     * @return RedirectResponse Redirección con estado de éxito o errores de validación
     */
    public function update(Request $request): RedirectResponse
    {
        // Validar datos usando bag específico para separar errores de contraseña
        $validated = $request->validateWithBag('updatePassword', [
            'current_password' => ['required', 'current_password'],    // Verificar contraseña actual obligatoriamente
            'password' => ['required', Password::defaults(), 'confirmed'], // Nueva contraseña con reglas de complejidad y confirmación
        ]);

        // Actualizar contraseña del usuario autenticado con hash seguro
        $request->user()->update([
            'password' => Hash::make($validated['password']),          // Hash bcrypt de la nueva contraseña
        ]);

        // Redirigir con estado de éxito para mostrar mensaje de confirmación
        return back()->with('status', 'password-updated');
    }
}
