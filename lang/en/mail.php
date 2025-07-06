<?php

/**
 * Archivo de Traducciones de Correos Electrónicos - Inglés
 * 
 * Este archivo contiene todas las traducciones en inglés para los correos
 * electrónicos del ZapCMS. Incluye plantillas de email para notificaciones
 * del sistema, restablecimiento de contraseñas, bienvenida de usuarios y
 * alertas de seguridad.
 * 
 * Funcionalidades cubiertas:
 * - Correos de restablecimiento de contraseña
 * - Emails de bienvenida y configuración inicial
 * - Notificaciones de inicio de sesión y seguridad
 * - Plantillas estructuradas con saludo y despedida
 * - Información detallada de dispositivos y ubicación
 * - Enlaces de acción y configuración de seguridad
 * 
 * Características técnicas:
 * - Estructura anidada por tipo de correo
 * - Plantillas con variables dinámicas (:name, :count, :app)
 * - Soporte para HTML en saludos y despedidas
 * - Información técnica de sesiones (IP, dispositivo, navegador)
 * - Mensajes de seguridad y recomendaciones
 * - Textos adaptativos según contexto
 * 
 * Tipos de correo incluidos:
 * - reset_password: Restablecimiento de contraseña
 * - welcome_set_password: Bienvenida y configuración inicial
 * - login_notification: Notificación de nuevo inicio de sesión
 * 
 * Elementos comunes:
 * - subject: Asunto del correo
 * - greeting: Saludo personalizado
 * - line1, line2, etc.: Líneas de contenido
 * - action: Botón de acción principal
 * - salutation: Despedida formal
 * 
 * Casos de uso:
 * - Recuperación de contraseñas olvidadas
 * - Onboarding de nuevos usuarios
 * - Alertas de seguridad y actividad sospechosa
 * - Notificaciones automáticas del sistema
 * - Comunicación formal con usuarios
 * 
 * @package Lang\En
 * @author Luis Cajigas
 * @version 1.0
 */

return [
    // Correo restablecimiento de contraseña
    'reset_password' => [
        'subject' => 'Password Reset Notification',                             // Asunto email restablecimiento
        'greeting' => 'Hello!',                                                 // Saludo genérico usuario
        'line1' => 'You are receiving this email because we received a password reset request for your account.', // Explicación solicitud
        'action' => 'Reset Password',                                           // Texto botón acción
        'line2' => 'This password reset link will expire in :count minutes.',  // Información expiración
        'line3' => 'If you did not request a password reset, no further action is required.', // Instrucción seguridad
        'salutation' => 'Regards,<br>The :app Team',                           // Despedida formal equipo
    ],
    'welcome_set_password' => [
        'subject' => 'Welcome to the System - Set Your Password',
        'greeting' => 'Hello :name!',
        'line1' => 'Your account has been created on our system.',
        'line2' => 'Please click the button below to set your password and access the platform.',
        'action' => 'Set Your Password',
        'line3' => 'This link will expire in :count hours, so please set your password soon.',
        'line4' => 'If you did not expect this invitation, please contact the administrator.',
        'salutation' => 'Best regards,<br>The :app Team',
    ],
    'login_notification' => [
        'subject' => 'New Login to Your Account',
        'greeting' => 'Hello :name!',
        'message' => 'We have detected a new login to your account. If this was you, you can ignore this message. Otherwise, we recommend changing your password immediately.',
        'details' => 'Login details:',
        'timestamp' => 'Date and time',
        'ip_address' => 'IP Address',
        'device' => 'Device',
        'browser' => 'Browser',
        'location' => 'Location',
        'unknown' => 'Unknown',
        'local_environment' => 'Local Environment',
        'security_notice' => 'If you do not recognize this activity, we recommend changing your password immediately and contacting our support team.',
        'security_settings' => 'Review Security Settings',
        'thanks' => 'Thank you for using our platform',
        'mobile' => 'Mobile',
        'tablet' => 'Tablet',
        'desktop' => 'Desktop',
    ],
];
