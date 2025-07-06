<?php

/**
 * Configuración de Colas - CMS-TFG
 * 
 * Este archivo configura el sistema de colas del CMS para el procesamiento
 * asíncrono de tareas pesadas y trabajos en segundo plano. Las colas permiten
 * diferir el procesamiento de tareas que consumen tiempo, mejorando la
 * experiencia del usuario y el rendimiento de la aplicación.
 * 
 * Conexiones de cola soportadas:
 * - Sync: Procesamiento síncrono para desarrollo y testing
 * - Database: Cola persistente en base de datos
 * - Beanstalkd: Servidor de colas especializado
 * - Amazon SQS: Servicio de colas en la nube de AWS
 * - Redis: Cola de alto rendimiento con Redis
 * 
 * Características técnicas:
 * - Configuración basada en variables de entorno
 * - Soporte para múltiples conexiones de cola
 * - Gestión de trabajos fallidos con retry automático
 * - Batching de trabajos para procesamiento eficiente
 * - Timeouts configurables para trabajos de larga duración
 * - Logging detallado de trabajos fallidos
 * 
 * Variables de entorno utilizadas:
 * - QUEUE_CONNECTION: Conexión por defecto (database)
 * - DB_QUEUE_CONNECTION: Conexión de BD para colas
 * - REDIS_QUEUE_CONNECTION: Conexión Redis para colas
 * - AWS_ACCESS_KEY_ID, AWS_SECRET_ACCESS_KEY: Credenciales AWS SQS
 * - QUEUE_FAILED_DRIVER: Driver para trabajos fallidos
 * 
 * Casos de uso en el CMS:
 * - Envío de emails en segundo plano
 * - Procesamiento de imágenes y media
 * - Generación de reportes y estadísticas
 * - Indexación de contenido para búsqueda
 * - Limpieza y mantenimiento de datos
 * - Notificaciones push y webhooks
 * - Backup automático de contenido
 * 
 * @package Config
 * @author Luis Cajigas
 * @version 1.0
 */

return [

    /*
    |--------------------------------------------------------------------------
    | Nombre de Conexión de Cola por Defecto
    |--------------------------------------------------------------------------
    |
    | Las colas de Laravel soportan una variedad de backends a través de una API
    | única y unificada, dándote acceso conveniente a cada backend usando sintaxis
    | idéntica para cada uno. La conexión de cola por defecto se define a continuación.
    | 
    | Por defecto se utiliza 'database' para simplicidad y persistencia,
    | pero Redis es recomendado para mejor rendimiento en producción.
    |
    */

    'default' => env('QUEUE_CONNECTION', 'database'),

    /*
    |--------------------------------------------------------------------------
    | Conexiones de Cola
    |--------------------------------------------------------------------------
    |
    | Aquí puedes configurar las opciones de conexión para cada backend de cola
    | utilizado por tu aplicación. Se proporciona una configuración de ejemplo
    | para cada backend soportado por Laravel. También eres libre de agregar más.
    | 
    | Cada conexión está optimizada para diferentes casos de uso del CMS,
    | desde desarrollo hasta producción de alto volumen.
    |
    | Drivers: "sync", "database", "beanstalkd", "sqs", "redis", "null"
    |
    */

    'connections' => [

        /*
         * Sync (Síncrono)
         * 
         * Procesa trabajos inmediatamente de forma síncrona.
         * Ideal para desarrollo y testing donde se necesita
         * ejecución inmediata para debugging y verificación.
         */
        'sync' => [
            'driver' => 'sync',
        ],

        /*
         * Database
         * 
         * Cola persistente almacenada en base de datos.
         * Confiable y simple de configurar, ideal para aplicaciones
         * pequeñas a medianas. Requiere tabla 'jobs' en la BD.
         */
        'database' => [
            'driver' => 'database',
            'connection' => env('DB_QUEUE_CONNECTION'),
            'table' => env('DB_QUEUE_TABLE', 'jobs'),
            'queue' => env('DB_QUEUE', 'default'),
            'retry_after' => (int) env('DB_QUEUE_RETRY_AFTER', 90),
            'after_commit' => false,
        ],

        /*
         * Beanstalkd
         * 
         * Servidor de colas especializado y ligero.
         * Excelente rendimiento y características avanzadas
         * como prioridades y delays. Ideal para aplicaciones
         * con alto volumen de trabajos.
         */
        'beanstalkd' => [
            'driver' => 'beanstalkd',
            'host' => env('BEANSTALKD_QUEUE_HOST', 'localhost'),
            'queue' => env('BEANSTALKD_QUEUE', 'default'),
            'retry_after' => (int) env('BEANSTALKD_QUEUE_RETRY_AFTER', 90),
            'block_for' => 0,
            'after_commit' => false,
        ],

        /*
         * Amazon SQS
         * 
         * Servicio de colas completamente gestionado de AWS.
         * Escalable automáticamente y sin gestión de servidores.
         * Ideal para aplicaciones en la nube que requieren
         * alta disponibilidad y escalabilidad.
         */
        'sqs' => [
            'driver' => 'sqs',
            'key' => env('AWS_ACCESS_KEY_ID'),
            'secret' => env('AWS_SECRET_ACCESS_KEY'),
            'prefix' => env('SQS_PREFIX', 'https://sqs.us-east-1.amazonaws.com/your-account-id'),
            'queue' => env('SQS_QUEUE', 'default'),
            'suffix' => env('SQS_SUFFIX'),
            'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
            'after_commit' => false,
        ],

        /*
         * Redis
         * 
         * Cola de alto rendimiento utilizando Redis.
         * Excelente para aplicaciones que requieren procesamiento
         * rápido de trabajos y ya utilizan Redis para cache.
         * Soporta características avanzadas como delays y prioridades.
         */
        'redis' => [
            'driver' => 'redis',
            'connection' => env('REDIS_QUEUE_CONNECTION', 'default'),
            'queue' => env('REDIS_QUEUE', 'default'),
            'retry_after' => (int) env('REDIS_QUEUE_RETRY_AFTER', 90),
            'block_for' => null,
            'after_commit' => false,
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Batching de Trabajos
    |--------------------------------------------------------------------------
    |
    | Las siguientes opciones configuran la base de datos y tabla que almacenan
    | información de batching de trabajos. Estas opciones pueden actualizarse
    | a cualquier conexión de base de datos y tabla definida por tu aplicación.
    | 
    | El batching permite agrupar trabajos relacionados y ejecutarlos
    | como una unidad, útil para operaciones masivas del CMS.
    |
    */

    'batching' => [
        'database' => env('DB_CONNECTION', 'sqlite'),
        'table' => 'job_batches',
    ],

    /*
    |--------------------------------------------------------------------------
    | Trabajos de Cola Fallidos
    |--------------------------------------------------------------------------
    |
    | Estas opciones configuran el comportamiento del logging de trabajos de cola
    | fallidos para que puedas controlar cómo y dónde se almacenan los trabajos
    | fallidos. Laravel incluye soporte para almacenar trabajos fallidos en un
    | archivo simple o en una base de datos.
    | 
    | Los trabajos fallidos se pueden reintentar manualmente o automáticamente
    | después de investigar y corregir la causa del fallo.
    |
    | Drivers soportados: "database-uuids", "dynamodb", "file", "null"
    |
    */

    'failed' => [
        'driver' => env('QUEUE_FAILED_DRIVER', 'database-uuids'),
        'database' => env('DB_CONNECTION', 'sqlite'),
        'table' => 'failed_jobs',
    ],

];
