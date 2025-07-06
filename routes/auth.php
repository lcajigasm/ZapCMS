<?php

/**
 * Archivo de Rutas de Autenticación - Sistema completo de autenticación Laravel
 * 
 * Este archivo define todas las rutas relacionadas con el sistema de autenticación
 * del CMS, incluyendo registro, login, verificación de email, restablecimiento
 * de contraseñas y gestión de sesiones. Implementa las mejores prácticas de
 * seguridad con throttling, verificación de email y confirmación de contraseña.
 * 
 * Funcionalidades implementadas:
 * - Registro de nuevos usuarios con verificación de email
 * - Inicio y cierre de sesión seguro
 * - Restablecimiento de contraseñas olvidadas
 * - Establecimiento de contraseñas para usuarios nuevos
 * - Verificación de email obligatoria
 * - Confirmación de contraseña para acciones sensibles
 * - Throttling para prevenir ataques de fuerza bruta
 * 
 * Características de seguridad:
 * - Middleware 'guest' para rutas públicas
 * - Middleware 'auth' para rutas autenticadas
 * - Throttling en todas las rutas sensibles
 * - Tokens firmados para verificación de email
 * - Protección CSRF automática
 * - Rate limiting personalizado
 * 
 * Middleware aplicados:
 * - guest: Solo usuarios no autenticados
 * - auth: Solo usuarios autenticados
 * - throttle.api: Limitación de intentos
 * - signed: Verificación de firma en URLs
 * 
 * Casos de uso:
 * - Onboarding de nuevos usuarios
 * - Autenticación diaria de usuarios
 * - Recuperación de acceso a cuentas
 * - Verificación de identidad para acciones críticas
 * - Gestión de sesiones de usuario
 * 
 * @package Routes
 * @author Luis Cajigas
 * @version 1.0
 */

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\SetPasswordController;
use App\Http\Controllers\Auth\VerifyEmailController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rutas para Usuarios No Autenticados (Guest)
|--------------------------------------------------------------------------
| Rutas accesibles solo para visitantes no autenticados. Incluye registro,
| login y recuperación de contraseñas. Todas incluyen throttling para
| prevenir ataques de fuerza bruta y abuso del sistema.
*/

Route::middleware('guest')->group(function () {
    
    /*
    |--------------------------------------------------------------------------
    | Registro de Usuarios
    |--------------------------------------------------------------------------
    */
    
    // Mostrar formulario de registro
    Route::get('register', [RegisteredUserController::class, 'create'])
        ->name('register');

    // Procesar registro de nuevo usuario con throttling
    Route::post('register', [RegisteredUserController::class, 'store'])
        ->middleware('throttle.api');

    /*
    |--------------------------------------------------------------------------
    | Inicio de Sesión
    |--------------------------------------------------------------------------
    */

    // Mostrar formulario de login
    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    // Procesar inicio de sesión con throttling anti-brute force
    Route::post('login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle.api');

    /*
    |--------------------------------------------------------------------------
    | Restablecimiento de Contraseñas
    |--------------------------------------------------------------------------
    */

    // Mostrar formulario para solicitar restablecimiento
    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');

    // Enviar enlace de restablecimiento por email
    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
        ->middleware('throttle.api')
        ->name('password.email');

    // Mostrar formulario de nueva contraseña con token
    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');

    // Procesar nueva contraseña con token de verificación
    Route::post('reset-password', [NewPasswordController::class, 'store'])
        ->middleware('throttle.api')
        ->name('password.store');
        
    /*
    |--------------------------------------------------------------------------
    | Establecimiento de Contraseña (Usuarios Nuevos)
    |--------------------------------------------------------------------------
    | Sistema especial para usuarios creados por administradores que necesitan
    | establecer su contraseña inicial mediante token seguro.
    */
        
    // Mostrar formulario para establecer contraseña inicial
    Route::get('set-password/{token}', [SetPasswordController::class, 'create'])
        ->middleware('throttle.api')
        ->name('password.set');
        
    // Procesar establecimiento de contraseña inicial
    Route::post('set-password', [SetPasswordController::class, 'store'])
        ->middleware('throttle.api')
        ->name('password.set.store');
});

/*
|--------------------------------------------------------------------------
| Rutas para Usuarios Autenticados
|--------------------------------------------------------------------------
| Rutas que requieren autenticación previa. Incluye verificación de email,
| gestión de contraseñas y cierre de sesión. Mantienen la sesión activa
| y proporcionan funcionalidades de gestión de cuenta.
*/

Route::middleware('auth')->group(function () {
    
    /*
    |--------------------------------------------------------------------------
    | Verificación de Email
    |--------------------------------------------------------------------------
    */
    
    // Mostrar aviso de verificación de email pendiente
    Route::get('verify-email', EmailVerificationPromptController::class)
        ->name('verification.notice');

    // Procesar verificación de email con enlace firmado
    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle.api'])
        ->name('verification.verify');

    // Reenviar notificación de verificación de email
    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware('throttle.api')
        ->name('verification.send');

    /*
    |--------------------------------------------------------------------------
    | Confirmación de Contraseña
    |--------------------------------------------------------------------------
    | Para acciones sensibles que requieren confirmación adicional de identidad.
    */

    // Mostrar formulario de confirmación de contraseña
    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
        ->name('password.confirm');

    // Procesar confirmación de contraseña
    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);

    /*
    |--------------------------------------------------------------------------
    | Gestión de Contraseña
    |--------------------------------------------------------------------------
    */

    // Actualizar contraseña del usuario autenticado
    Route::put('password', [PasswordController::class, 'update'])->name('password.update');

    /*
    |--------------------------------------------------------------------------
    | Cierre de Sesión
    |--------------------------------------------------------------------------
    */

    // Cerrar sesión y limpiar autenticación
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});
