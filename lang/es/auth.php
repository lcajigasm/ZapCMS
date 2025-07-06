<?php

/**
 * Archivo de Traducciones de Autenticación - Español
 * 
 * Este archivo contiene todas las traducciones en español para el sistema
 * de autenticación del CMS ZapCMS. Incluye mensajes de error, validación,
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
 * - Textos de ayuda para usuarios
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
 * @package Lang\Es
 * @author Luis Cajigas
 * @version 1.0
 */

return [

    /*
    |--------------------------------------------------------------------------
    | Líneas de Idioma para Autenticación
    |--------------------------------------------------------------------------
    |
    | Las siguientes líneas de idioma se utilizan durante la autenticación
    | para varios mensajes que necesitamos mostrar al usuario. Puedes
    | modificar estas líneas según los requisitos de tu aplicación.
    |
    */

    'failed' => 'Las credenciales introducidas no coinciden con nuestros registros.', // Error credenciales incorrectas
    'password' => 'La contraseña proporcionada es incorrecta.',                // Error contraseña incorrecta
    'throttle' => 'Demasiados intentos de acceso. Por favor, inténtelo de nuevo en :seconds segundos.', // Throttling de intentos
    
    // Mensajes para establecimiento de contraseña inicial
    'set_password' => 'Establecer contraseña',                                 // Título establecer contraseña
    'set_password_info' => 'Por favor, crea una contraseña para tu cuenta para continuar.', // Instrucciones contraseña
    'password_set_success' => 'Tu contraseña ha sido establecida correctamente.', // Éxito establecer contraseña
    'password_set_error' => 'Ha ocurrido un error al establecer tu contraseña. Por favor, inténtalo de nuevo o contacta con soporte.', // Error establecer contraseña
    'token_invalid' => 'Este token de configuración de contraseña no es válido o ha expirado.', // Token inválido
    'password_setup_title' => 'Establecer contraseña inicial',                // Título configuración inicial
    'password_requirements' => 'La contraseña debe tener al menos 8 caracteres y contener letras y números.', // Requisitos contraseña
    'back_to_login' => 'Volver a la página de inicio de sesión',              // Enlace volver al login
    'user' => 'Usuario',                                                       // Etiqueta para campo de usuario
    'select_user' => 'Selecciona un usuario',                                 // Opción predeterminada del select de usuario

];
