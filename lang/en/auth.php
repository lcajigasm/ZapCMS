<?php

/**
 * Archivo de Traducciones de Autenticación - Inglés
 * 
 * Este archivo contiene todas las traducciones en inglés para el sistema
 * de autenticación del ZapCMS. Incluye mensajes de error, validación,
 * configuración de contraseñas y todos los textos relacionados con el
 * proceso de login, registro y gestión de credenciales.
 * 
 * Funcionalidades cubiertas:
 * - Mensajes de error de autenticación
 * - Validación de credenciales
 * - Configuración inicial de contraseñas
 * - Mensajes de throttling y límites
 * - Textos de formularios de login
 * - Mensajes de éxito y error
 * - Navegación entre páginas de auth
 * 
 * Características técnicas:
 * - Mensajes de error contextuales y claros
 * - Soporte para variables dinámicas (:seconds)
 * - Textos de ayuda al usuario
 * - Mensajes de validación específicos
 * - Compatibilidad con Laravel Auth
 * 
 * Casos de uso:
 * - Proceso de login y autenticación
 * - Configuración inicial de cuentas
 * - Mensajes de error comprensibles
 * - Validación de formularios
 * - Protección contra ataques de fuerza bruta
 * 
 * @package Lang\En
 * @author Luis Cajigas
 * @version 1.0
 */

return [

    /*
    |--------------------------------------------------------------------------
    | Authentication Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines are used during authentication for various
    | messages that we need to display to the user. You are free to modify
    | these language lines according to your application's requirements.
    |
    */

    'failed' => 'These credentials do not match our records.',                  // Error de credenciales incorrectas
    'password' => 'The provided password is incorrect.',                        // Error de contraseña incorrecta
    'throttle' => 'Too many login attempts. Please try again in :seconds seconds.', // Throttling de intentos
    
    // Password setup messages
    'set_password' => 'Set Password',                                           // Título establecer contraseña
    'set_password_info' => 'Please create a password for your account to continue.', // Instrucciones de contraseña
    'password_set_success' => 'Your password has been set successfully.',      // Éxito establecer contraseña
    'password_set_error' => 'An error occurred while setting your password. Please try again or contact support.', // Error establecer contraseña
    'token_invalid' => 'This password setup token is invalid or has expired.', // Token inválido
    'password_setup_title' => 'Set Initial Password',                          // Título configuración inicial
    'password_requirements' => 'Password must be at least 8 characters and contain letters and numbers.', // Requisitos de contraseña
    'back_to_login' => 'Back to login page',                                   // Enlace volver al login
    'user' => 'User',                                                          // Label for user field
    'select_user' => 'Select a user',                                          // Default option for user select

];
