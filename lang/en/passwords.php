<?php

/**
 * Archivo de Traducciones de Restablecimiento de Contraseñas - Inglés
 * 
 * Este archivo contiene todas las traducciones en inglés para el sistema
 * de restablecimiento de contraseñas del ZapCMS. Incluye mensajes para el
 * proceso de recuperación de contraseñas, errores de validación,
 * confirmaciones de éxito y todos los textos relacionados con la gestión
 * de credenciales.
 * 
 * Funcionalidades cubiertas:
 * - Proceso de solicitud de restablecimiento de contraseña
 * - Confirmaciones de envío de email
 * - Validación de tokens y errores
 * - Mensajes de identificación de usuario
 * - Controles de throttling y seguridad
 * - Feedback de éxito y error
 * 
 * Características técnicas:
 * - Compatibilidad con password broker Laravel
 * - Mensajes de error contextuales
 * - Mensajería enfocada en seguridad
 * - Explicaciones amigables para el usuario
 * - Convenciones estándar de Laravel
 * 
 * Casos de uso:
 * - Recuperación de contraseña olvidada
 * - Proceso de email de restablecimiento
 * - Validación de tokens y seguridad
 * - Recuperación de cuenta de usuario
 * - Manejo de errores de seguridad
 * 
 * @package Lang\En
 * @author Luis Cajigas
 * @version 1.0
 */

return [

    /*
    |--------------------------------------------------------------------------
    | Password Reset Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines are the default lines which match reasons
    | that are given by the password broker for a password update attempt
    | outcome such as failure due to an invalid password / reset token.
    |
    */

    'reset' => 'Your password has been reset.',                                 // Mensaje contraseña restablecida exitosamente
    'sent' => 'We have emailed your password reset link.',                      // Confirmación email restablecimiento enviado
    'throttled' => 'Please wait before retrying.',                              // Mensaje limitación de velocidad
    'token' => 'This password reset token is invalid.',                         // Error token inválido
    'user' => "We can't find a user with that email address.",                  // Error usuario no encontrado

];
