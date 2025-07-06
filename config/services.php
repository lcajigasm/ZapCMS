<?php

/**
 * Configuración de Servicios de Terceros - CMS-TFG
 * 
 * Este archivo almacena las credenciales y configuraciones para servicios
 * de terceros utilizados por el CMS, como proveedores de email, servicios
 * de almacenamiento en la nube, APIs externas y sistemas de notificaciones.
 * 
 * Servicios configurados:
 * - Postmark: Servicio de email transaccional
 * - Amazon SES: Servicio de email de Amazon Web Services
 * - Resend: Servicio moderno de email para desarrolladores
 * - Slack: Integración para notificaciones del equipo
 * 
 * Características técnicas:
 * - Configuración basada en variables de entorno para seguridad
 * - Soporte para múltiples proveedores de email
 * - Integración con servicios de notificaciones
 * - Configuración flexible para diferentes entornos
 * - Credenciales protegidas mediante variables de entorno
 * 
 * Variables de entorno utilizadas:
 * - POSTMARK_TOKEN: Token de autenticación para Postmark
 * - AWS_ACCESS_KEY_ID: Clave de acceso de AWS
 * - AWS_SECRET_ACCESS_KEY: Clave secreta de AWS
 * - AWS_DEFAULT_REGION: Región por defecto de AWS
 * - RESEND_KEY: Clave de API de Resend
 * - SLACK_BOT_USER_OAUTH_TOKEN: Token OAuth del bot de Slack
 * - SLACK_BOT_USER_DEFAULT_CHANNEL: Canal por defecto de Slack
 * 
 * Casos de uso:
 * - Envío de emails transaccionales (registro, recuperación de contraseña)
 * - Notificaciones del sistema a través de Slack
 * - Integración con servicios de almacenamiento en la nube
 * - Configuración de APIs externas para funcionalidades del CMS
 * - Gestión de credenciales de servicios de terceros
 * 
 * @package Config
 * @author Luis Cajigas
 * @version 1.0
 */

return [

    /*
    |--------------------------------------------------------------------------
    | Servicios de Terceros
    |--------------------------------------------------------------------------
    |
    | Este archivo es para almacenar las credenciales de servicios de terceros
    | como Mailgun, Postmark, AWS y más. Este archivo proporciona la ubicación
    | de facto para este tipo de información, permitiendo a los paquetes tener
    | un archivo convencional para localizar las diversas credenciales de servicios.
    |
    */

    /*
     * Configuración de Postmark
     * 
     * Postmark es un servicio de email transaccional que proporciona
     * entrega rápida y confiable de emails. Ideal para emails de
     * notificación, confirmación y recuperación de contraseña.
     */
    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    /*
     * Configuración de Amazon SES (Simple Email Service)
     * 
     * Amazon SES es un servicio de email escalable y rentable de AWS.
     * Requiere credenciales de AWS y configuración de región para
     * el envío de emails a gran escala.
     */
    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    /*
     * Configuración de Resend
     * 
     * Resend es un servicio moderno de email para desarrolladores
     * que ofrece APIs simples y herramientas avanzadas para el
     * envío y seguimiento de emails transaccionales.
     */
    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    /*
     * Configuración de Slack
     * 
     * Integración con Slack para envío de notificaciones del sistema,
     * alertas de errores y comunicación del equipo. Utiliza un bot
     * con token OAuth para enviar mensajes a canales específicos.
     */
    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

];
