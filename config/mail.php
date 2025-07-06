<?php

/**
 * Configuración de Email - CMS-TFG
 * 
 * Este archivo configura el sistema de envío de emails del CMS, incluyendo
 * diferentes mailers, configuraciones SMTP, servicios de terceros y
 * configuraciones globales para el envío de correos electrónicos.
 * 
 * Mailers soportados:
 * - SMTP: Servidor SMTP personalizado
 * - Amazon SES: Servicio de email de AWS
 * - Postmark: Servicio de email transaccional
 * - Resend: Servicio moderno de email
 * - Sendmail: Comando sendmail del sistema
 * - Log: Logging para desarrollo y testing
 * - Array: Almacenamiento en memoria para testing
 * - Failover: Respaldo automático entre mailers
 * - Roundrobin: Distribución de carga entre mailers
 * 
 * Características técnicas:
 * - Configuración basada en variables de entorno
 * - Soporte para múltiples proveedores simultáneos
 * - Configuración de failover para alta disponibilidad
 * - Timeouts y configuraciones de conexión personalizables
 * - Soporte para autenticación y encriptación
 * - Configuración global de remitente
 * 
 * Variables de entorno utilizadas:
 * - MAIL_MAILER: Mailer por defecto (log para desarrollo)
 * - MAIL_HOST, MAIL_PORT: Configuración SMTP
 * - MAIL_USERNAME, MAIL_PASSWORD: Credenciales SMTP
 * - MAIL_FROM_ADDRESS, MAIL_FROM_NAME: Remitente global
 * - MAIL_SCHEME: Esquema de conexión (tls/ssl)
 * 
 * Casos de uso:
 * - Emails de registro y verificación de usuarios
 * - Notificaciones de comentarios y moderación
 * - Recuperación de contraseñas
 * - Newsletters y comunicaciones masivas
 * - Notificaciones administrativas del CMS
 * - Emails transaccionales del sistema
 * 
 * @package Config
 * @author Luis Cajigas
 * @version 1.0
 */

return [

    /*
    |--------------------------------------------------------------------------
    | Mailer por Defecto
    |--------------------------------------------------------------------------
    |
    | Esta opción controla el mailer por defecto que se utiliza para enviar todos
    | los mensajes de email a menos que se especifique explícitamente otro mailer
    | al enviar el mensaje. Todos los mailers adicionales pueden configurarse
    | dentro del array "mailers". Se proporcionan ejemplos de cada tipo.
    | 
    | Por defecto se utiliza 'log' para desarrollo, cambia a 'smtp' o servicios
    | de terceros para producción.
    |
    */

    'default' => env('MAIL_MAILER', 'log'),

    /*
    |--------------------------------------------------------------------------
    | Configuraciones de Mailers
    |--------------------------------------------------------------------------
    |
    | Aquí puedes configurar todos los mailers utilizados por tu aplicación junto
    | con sus respectivas configuraciones. Se han configurado varios ejemplos
    | y eres libre de agregar los tuyos propios según requiera tu aplicación.
    |
    | Laravel soporta una variedad de drivers de "transporte" de mail que pueden
    | utilizarse al entregar un email. Puedes especificar cuál estás usando
    | para tus mailers a continuación. También puedes agregar mailers adicionales.
    |
    | Soportados: "smtp", "sendmail", "mailgun", "ses", "ses-v2",
    |            "postmark", "resend", "log", "array",
    |            "failover", "roundrobin"
    |
    */

    'mailers' => [

        /*
         * Configuración SMTP
         * 
         * Configuración para servidor SMTP personalizado. Ideal para
         * servidores de email propios o proveedores que ofrecen acceso SMTP.
         * Soporta autenticación, encriptación TLS/SSL y configuración de timeouts.
         */
        'smtp' => [
            'transport' => 'smtp',
            'scheme' => env('MAIL_SCHEME'),
            'url' => env('MAIL_URL'),
            'host' => env('MAIL_HOST', '127.0.0.1'),
            'port' => env('MAIL_PORT', 2525),
            'username' => env('MAIL_USERNAME'),
            'password' => env('MAIL_PASSWORD'),
            'timeout' => null,
            'local_domain' => env('MAIL_EHLO_DOMAIN', parse_url(env('APP_URL', 'http://localhost'), PHP_URL_HOST)),
        ],

        /*
         * Amazon SES
         * 
         * Servicio de email escalable de Amazon Web Services.
         * Requiere configuración de credenciales AWS en services.php.
         * Ideal para envío masivo con alta deliverability.
         */
        'ses' => [
            'transport' => 'ses',
        ],

        /*
         * Postmark
         * 
         * Servicio de email transaccional con excelente deliverability.
         * Especializado en emails de aplicación como confirmaciones,
         * notificaciones y recuperación de contraseñas.
         */
        'postmark' => [
            'transport' => 'postmark',
            // 'message_stream_id' => env('POSTMARK_MESSAGE_STREAM_ID'),
            // 'client' => [
            //     'timeout' => 5,
            // ],
        ],

        /*
         * Resend
         * 
         * Servicio moderno de email para desarrolladores con APIs simples
         * y herramientas avanzadas. Excelente para aplicaciones modernas
         * que requieren flexibilidad y facilidad de integración.
         */
        'resend' => [
            'transport' => 'resend',
        ],

        /*
         * Sendmail
         * 
         * Utiliza el comando sendmail del sistema operativo.
         * Útil para servidores que tienen sendmail configurado localmente.
         * Requiere configuración adecuada del servidor de mail.
         */
        'sendmail' => [
            'transport' => 'sendmail',
            'path' => env('MAIL_SENDMAIL_PATH', '/usr/sbin/sendmail -bs -i'),
        ],

        /*
         * Log
         * 
         * Registra emails en los logs en lugar de enviarlos.
         * Perfecto para desarrollo y testing donde no se desea
         * enviar emails reales. Los emails se guardan en storage/logs.
         */
        'log' => [
            'transport' => 'log',
            'channel' => env('MAIL_LOG_CHANNEL'),
        ],

        /*
         * Array
         * 
         * Almacena emails en memoria para testing.
         * Utilizado principalmente en tests automatizados
         * para verificar que se envían emails sin enviarlos realmente.
         */
        'array' => [
            'transport' => 'array',
        ],

        /*
         * Failover
         * 
         * Configuración de respaldo que intenta múltiples mailers
         * en orden hasta que uno funcione. Proporciona alta disponibilidad
         * para el envío de emails críticos del CMS.
         */
        'failover' => [
            'transport' => 'failover',
            'mailers' => [
                'smtp',
                'log',
            ],
        ],

        /*
         * Round Robin
         * 
         * Distribuye la carga de emails entre múltiples mailers
         * de forma rotativa. Útil para distribuir el volumen
         * entre diferentes proveedores y evitar límites de rate.
         */
        'roundrobin' => [
            'transport' => 'roundrobin',
            'mailers' => [
                'ses',
                'postmark',
            ],
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Dirección "From" Global
    |--------------------------------------------------------------------------
    |
    | Puedes desear que todos los emails enviados por tu aplicación sean enviados
    | desde la misma dirección. Aquí puedes especificar un nombre y dirección
    | que se utiliza globalmente para todos los emails enviados por la aplicación.
    | 
    | Esta configuración se utiliza como remitente por defecto para todos
    | los emails del CMS, incluyendo notificaciones y emails transaccionales.
    |
    */

    'from' => [
        'address' => env('MAIL_FROM_ADDRESS', 'hello@example.com'),
        'name' => env('MAIL_FROM_NAME', 'Example'),
    ],

];
