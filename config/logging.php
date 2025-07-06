<?php

/**
 * Configuración de Logging - CMS-TFG
 * 
 * Este archivo configura el sistema de logging del CMS para registrar eventos,
 * errores, debugging y actividad del sistema. Define canales de log, niveles
 * de severidad, formatos de salida y destinos de almacenamiento para
 * facilitar el monitoreo y debugging de la aplicación.
 * 
 * Canales de logging soportados:
 * - Stack: Múltiples canales combinados
 * - Single: Archivo único de log
 * - Daily: Rotación diaria de archivos
 * - Slack: Notificaciones a Slack
 * - Papertrail: Servicio de logging en la nube
 * - Stderr: Salida de error estándar
 * - Syslog: Sistema de logging del servidor
 * - Errorlog: Log de errores de PHP
 * 
 * Características técnicas:
 * - Configuración basada en variables de entorno
 * - Múltiples canales simultáneos con stack
 * - Niveles de log configurables (debug, info, warning, error)
 * - Rotación automática de archivos por fecha
 * - Formateo personalizable de mensajes
 * - Integración con servicios externos de monitoreo
 * 
 * Variables de entorno utilizadas:
 * - LOG_CHANNEL: Canal por defecto (stack)
 * - LOG_LEVEL: Nivel mínimo de logging (debug)
 * - LOG_SLACK_WEBHOOK_URL: Webhook para notificaciones Slack
 * - PAPERTRAIL_URL, PAPERTRAIL_PORT: Configuración Papertrail
 * 
 * Casos de uso en el CMS:
 * - Registro de errores y excepciones del sistema
 * - Debugging de problemas de desarrollo
 * - Auditoría de acciones de usuarios y administradores
 * - Monitoreo de rendimiento y métricas
 * - Alertas automáticas de problemas críticos
 * - Análisis de patrones de uso y comportamiento
 * - Compliance y trazabilidad de operaciones
 * 
 * @package Config
 * @author Luis Cajigas
 * @version 1.0
 */

use Monolog\Handler\NullHandler;
use Monolog\Handler\StreamHandler;
use Monolog\Handler\SyslogUdpHandler;
use Monolog\Processor\PsrLogMessageProcessor;

return [

    /*
    |--------------------------------------------------------------------------
    | Canal de Logging por Defecto
    |--------------------------------------------------------------------------
    |
    | Esta opción define el canal de logging por defecto que será utilizado
    | para escribir mensajes a los logs. El nombre definido en esta opción
    | debe coincidir con uno de los canales definidos en el array "channels"
    | de configuración a continuación.
    | 
    | Por defecto se utiliza 'stack' que combina múltiples canales,
    | proporcionando flexibilidad para diferentes entornos del CMS.
    |
    */

    'default' => env('LOG_CHANNEL', 'stack'),

    /*
    |--------------------------------------------------------------------------
    | Deprecation Log Channel
    |--------------------------------------------------------------------------
    |
    | Esta opción controla el canal de log utilizado para registrar advertencias
    | sobre características obsoletas de PHP y bibliotecas. Esto te permite obtener
    | tu aplicación lista para las próximas versiones principales de dependencias.
    | 
    | Útil para mantener el CMS actualizado y compatible con nuevas versiones.
    |
    */

    'deprecations' => [
        'channel' => env('LOG_DEPRECATIONS_CHANNEL', 'null'),
        'trace' => env('LOG_DEPRECATIONS_TRACE', false),
    ],

    /*
    |--------------------------------------------------------------------------
    | Canales de Logging
    |--------------------------------------------------------------------------
    |
    | Aquí puedes configurar los canales de logging para tu aplicación. Laravel
    | utiliza la biblioteca de logging Monolog PHP, que incluye una variedad
    | de handlers potentes para logging. Puedes configurar tantos como desees.
    | 
    | Cada canal está optimizado para diferentes casos de uso del CMS,
    | desde desarrollo local hasta monitoreo de producción.
    |
    | Drivers disponibles: "single", "daily", "slack", "syslog",
    |                     "errorlog", "monolog", "custom", "stack"
    |
    */

    'channels' => [

        /*
         * Stack Channel
         * 
         * Canal principal que combina múltiples canales de logging.
         * Permite enviar logs a diferentes destinos simultáneamente,
         * ideal para tener logs locales y notificaciones externas.
         */
        'stack' => [
            'driver' => 'stack',
            'channels' => explode(',', env('LOG_STACK', 'single')),
            'ignore_exceptions' => false,
        ],

        /*
         * Single File Channel
         * 
         * Canal simple que escribe todos los logs a un archivo único.
         * Útil para desarrollo y aplicaciones pequeñas donde se
         * prefiere simplicidad sobre organización por fechas.
         */
        'single' => [
            'driver' => 'single',
            'path' => storage_path('logs/laravel.log'),
            'level' => env('LOG_LEVEL', 'debug'),
            'replace_placeholders' => true,
        ],

        /*
         * Daily Rotation Channel
         * 
         * Canal que crea un archivo de log nuevo cada día.
         * Excelente para producción ya que facilita la gestión
         * de logs y evita archivos excesivamente grandes.
         */
        'daily' => [
            'driver' => 'daily',
            'path' => storage_path('logs/laravel.log'),
            'level' => env('LOG_LEVEL', 'debug'),
            'days' => env('LOG_DAILY_DAYS', 14),
            'replace_placeholders' => true,
        ],

        /*
         * Slack Notifications Channel
         * 
         * Canal para enviar notificaciones de errores críticos a Slack.
         * Ideal para alertas en tiempo real del equipo de desarrollo
         * sobre problemas importantes del CMS.
         */
        'slack' => [
            'driver' => 'slack',
            'url' => env('LOG_SLACK_WEBHOOK_URL'),
            'username' => env('LOG_SLACK_USERNAME', 'Laravel Log'),
            'emoji' => env('LOG_SLACK_EMOJI', ':boom:'),
            'level' => env('LOG_LEVEL', 'critical'),
            'replace_placeholders' => true,
        ],

        /*
         * Papertrail Cloud Logging
         * 
         * Canal para enviar logs a Papertrail, un servicio de logging
         * en la nube. Útil para aplicaciones distribuidas que necesitan
         * logging centralizado y búsqueda avanzada.
         */
        'papertrail' => [
            'driver' => 'monolog',
            'level' => env('LOG_LEVEL', 'debug'),
            'handler' => env('LOG_PAPERTRAIL_HANDLER', SyslogUdpHandler::class),
            'handler_with' => [
                'host' => env('PAPERTRAIL_URL'),
                'port' => env('PAPERTRAIL_PORT'),
                'connectionString' => 'tls://'.env('PAPERTRAIL_URL').':'.env('PAPERTRAIL_PORT'),
            ],
            'processors' => [PsrLogMessageProcessor::class],
        ],

        /*
         * Standard Error Channel
         * 
         * Canal que envía logs a la salida de error estándar.
         * Útil para contenedores Docker y entornos donde se
         * prefiere capturar logs a través de stdout/stderr.
         */
        'stderr' => [
            'driver' => 'monolog',
            'level' => env('LOG_LEVEL', 'debug'),
            'handler' => StreamHandler::class,
            'formatter' => env('LOG_STDERR_FORMATTER'),
            'with' => [
                'stream' => 'php://stderr',
            ],
            'processors' => [PsrLogMessageProcessor::class],
        ],

        /*
         * System Log Channel
         * 
         * Canal que utiliza el sistema de logging del servidor.
         * Integra los logs del CMS con el sistema operativo,
         * útil para administración centralizada de logs.
         */
        'syslog' => [
            'driver' => 'syslog',
            'level' => env('LOG_LEVEL', 'debug'),
            'facility' => env('LOG_SYSLOG_FACILITY', LOG_USER),
            'replace_placeholders' => true,
        ],

        /*
         * PHP Error Log Channel
         * 
         * Canal que utiliza el log de errores nativo de PHP.
         * Simple y directo, útil cuando se necesita integración
         * básica con la configuración existente de PHP.
         */
        'errorlog' => [
            'driver' => 'errorlog',
            'level' => env('LOG_LEVEL', 'debug'),
            'replace_placeholders' => true,
        ],

        /*
         * Null Channel
         * 
         * Canal que descarta todos los logs.
         * Útil para testing o para deshabilitar temporalmente
         * el logging sin cambiar la configuración de la aplicación.
         */
        'null' => [
            'driver' => 'monolog',
            'handler' => NullHandler::class,
        ],

        /*
         * Emergency Channel
         * 
         * Canal de emergencia que siempre funciona.
         * Se utiliza como fallback cuando otros canales fallan,
         * asegurando que los errores críticos siempre se registren.
         */
        'emergency' => [
            'path' => storage_path('logs/laravel.log'),
        ],

    ],

];
