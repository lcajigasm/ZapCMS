<?php

/**
 * Archivo de Traducciones de Correo Electrónico - Español
 * 
 * Este archivo contiene todas las traducciones en español para las
 * plantillas de correo electrónico del CMS ZapCMS. Incluye textos
 * para notificaciones, restablecimiento de contraseñas, bienvenida
 * y todas las comunicaciones por email del sistema.
 * 
 * Funcionalidades cubiertas:
 * - Notificaciones de restablecimiento de contraseña
 * - Emails de bienvenida y configuración inicial
 * - Notificaciones de seguridad y nuevos accesos
 * - Alertas de actividad sospechosa
 * - Comunicaciones administrativas
 * - Confirmaciones de acciones importantes
 * 
 * Características técnicas:
 * - Plantillas responsivas y profesionales
 * - Soporte para variables dinámicas (:name, :app, :count)
 * - Textos contextuales para diferentes tipos de notificación
 * - Información de seguridad detallada (IP, dispositivo, navegador)
 * - Mensajes de saludo y despedida personalizados
 * - Instrucciones claras para el usuario
 * 
 * Secciones principales:
 * - reset_password: Restablecimiento de contraseñas
 * - welcome_set_password: Bienvenida y configuración inicial
 * - login_notification: Notificaciones de nuevos accesos
 * 
 * Casos de uso:
 * - Proceso de recuperación de contraseña
 * - Onboarding de nuevos usuarios
 * - Alertas de seguridad y monitoreo
 * - Comunicaciones automáticas del sistema
 * - Notificaciones de actividad de cuenta
 * 
 * @package Lang\Es
 * @author Luis Cajigas
 * @version 1.0
 */

return [
    // Notificaciones de restablecimiento de contraseña
    'reset_password' => [
        'subject' => 'Notificación de restablecimiento de contraseña',           // Asunto del email
        'greeting' => '¡Hola!',                                                  // Saludo inicial
        'line1' => 'Estás recibiendo este correo electrónico porque recibimos una solicitud de restablecimiento de contraseña para tu cuenta.', // Explicación solicitud
        'action' => 'Restablecer contraseña',                                   // Texto del botón de acción
        'line2' => 'Este enlace de restablecimiento de contraseña caducará en :count minutos.', // Información de expiración
        'line3' => 'Si no solicitaste un restablecimiento de contraseña, no es necesario realizar ninguna otra acción.', // Instrucciones si no fue solicitado
        'salutation' => 'Saludos,<br>El equipo de :app',                        // Despedida personalizada
    ],
    
    // Emails de bienvenida y configuración inicial de cuenta
    'welcome_set_password' => [
        'subject' => 'Bienvenido al Sistema - Establece tu contraseña',         // Asunto email bienvenida
        'greeting' => '¡Hola :name!',                                           // Saludo personalizado con nombre
        'line1' => 'Tu cuenta ha sido creada en nuestro sistema.',              // Confirmación creación cuenta
        'line2' => 'Por favor, haz clic en el botón de abajo para establecer tu contraseña y acceder a la plataforma.', // Instrucciones configuración
        'action' => 'Establecer contraseña',                                    // Texto botón configuración
        'line3' => 'Este enlace caducará en :count horas, así que por favor establece tu contraseña pronto.', // Urgencia y expiración
        'line4' => 'Si no esperabas esta invitación, por favor contacta con el administrador.', // Instrucciones si no esperaba invitación
        'salutation' => 'Saludos cordiales,<br>El equipo de :app',              // Despedida formal
    ],
    
    // Notificaciones de seguridad y nuevos accesos al sistema
    'login_notification' => [
        'subject' => 'Nueva sesión iniciada en tu cuenta',                      // Asunto notificación acceso
        'greeting' => '¡Hola :name!',                                           // Saludo personalizado
        'message' => 'Hemos detectado un nuevo inicio de sesión en tu cuenta. Si has sido tú, puedes ignorar este mensaje. En caso contrario, te recomendamos cambiar tu contraseña inmediatamente.', // Mensaje principal de seguridad
        'details' => 'Detalles del inicio de sesión:',                          // Encabezado detalles técnicos
        'timestamp' => 'Fecha y hora',                                          // Etiqueta timestamp
        'ip_address' => 'Dirección IP',                                         // Etiqueta dirección IP
        'device' => 'Dispositivo',                                              // Etiqueta tipo dispositivo
        'browser' => 'Navegador',                                               // Etiqueta navegador web
        'location' => 'Ubicación',                                              // Etiqueta ubicación geográfica
        'unknown' => 'Desconocido',                                             // Valor cuando no se puede determinar
        'local_environment' => 'Entorno local',                                 // Indicador entorno desarrollo
        'security_notice' => 'Si no reconoces esta actividad, te recomendamos cambiar tu contraseña inmediatamente y contactar con nuestro equipo de soporte.', // Aviso de seguridad
        'security_settings' => 'Revisar configuración de seguridad',           // Enlace configuración seguridad
        'thanks' => 'Gracias por utilizar nuestra plataforma',                  // Agradecimiento final
        'mobile' => 'Móvil',                                                    // Tipo dispositivo móvil
        'tablet' => 'Tablet',                                                   // Tipo dispositivo tablet
        'desktop' => 'Escritorio',                                              // Tipo dispositivo escritorio
    ],
];
