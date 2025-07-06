<?php

/**
 * Archivo de Traducciones de Restablecimiento de Contraseñas - Español
 * 
 * Este archivo contiene todas las traducciones en español para el
 * sistema de restablecimiento de contraseñas del CMS ZapCMS. Incluye
 * mensajes de estado, errores y confirmaciones relacionados con el
 * proceso de recuperación y cambio de contraseñas de usuarios.
 * 
 * Funcionalidades cubiertas:
 * - Mensajes de confirmación de restablecimiento
 * - Notificaciones de envío de enlaces por email
 * - Mensajes de error por tokens inválidos
 * - Control de throttling y límites de intentos
 * - Validación de usuarios existentes
 * 
 * Características técnicas:
 * - Integración con Laravel Password Broker
 * - Mensajes contextuales para diferentes estados
 * - Manejo de errores de seguridad
 * - Control de límites de intentos
 * - Validación de tokens de seguridad
 * 
 * Estados cubiertos:
 * - reset: Restablecimiento exitoso
 * - sent: Enlace enviado por email
 * - throttled: Límite de intentos alcanzado
 * - token: Token inválido o expirado
 * - user: Usuario no encontrado
 * 
 * Casos de uso:
 * - Proceso de "Olvidé mi contraseña"
 * - Restablecimiento de contraseñas por administradores
 * - Validación de tokens de seguridad
 * - Control de spam y ataques de fuerza bruta
 * - Notificaciones de estado al usuario
 * 
 * @package Lang\Es
 * @author Luis Cajigas
 * @version 1.0
 */

return [

    /*
    |--------------------------------------------------------------------------
    | Líneas de Idioma de Restablecimiento de Contraseñas
    |--------------------------------------------------------------------------
    |
    | Las siguientes líneas de idioma son las líneas por defecto que coinciden
    | con las razones que son dadas por el broker de contraseñas para un intento
    | de actualización de contraseña como falla debido a una contraseña inválida
    | o token de restablecimiento.
    |
    */

    'reset' => 'Tu contraseña ha sido restablecida.',                           // Confirmación restablecimiento exitoso
    'sent' => 'Hemos enviado por correo electrónico el enlace para restablecer tu contraseña.', // Confirmación envío email
    'throttled' => 'Por favor, espera antes de intentarlo de nuevo.',           // Mensaje límite de intentos
    'token' => 'Este token de restablecimiento de contraseña no es válido.',    // Error token inválido
    'user' => 'No podemos encontrar un usuario con esa dirección de correo electrónico.', // Error usuario no encontrado

];
