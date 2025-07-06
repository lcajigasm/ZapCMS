<?php

/**
 * Configuración de Cache - CMS-TFG
 * 
 * Este archivo configura el sistema de cache del CMS para mejorar el rendimiento
 * mediante el almacenamiento temporal de datos frecuentemente accedidos.
 * Define diferentes stores de cache, configuraciones de conexión y estrategias
 * de almacenamiento para optimizar la velocidad de respuesta del sistema.
 * 
 * Stores de cache soportados:
 * - Array: Cache en memoria para testing y desarrollo
 * - Database: Cache persistente en base de datos
 * - File: Cache en archivos del sistema de archivos
 * - Memcached: Cache distribuido en memoria
 * - Redis: Cache avanzado con estructuras de datos
 * - DynamoDB: Cache en la nube de Amazon
 * - Octane: Cache optimizado para Laravel Octane
 * 
 * Características técnicas:
 * - Configuración basada en variables de entorno
 * - Soporte para múltiples stores simultáneos
 * - Prefijos de cache para evitar colisiones
 * - Configuración de locks para operaciones atómicas
 * - Serialización configurable para optimización
 * - Conexiones persistentes para mejor rendimiento
 * 
 * Variables de entorno utilizadas:
 * - CACHE_STORE: Store por defecto (database)
 * - DB_CACHE_CONNECTION: Conexión de base de datos para cache
 * - REDIS_CACHE_CONNECTION: Conexión Redis para cache
 * - MEMCACHED_HOST, MEMCACHED_PORT: Configuración Memcached
 * - CACHE_PREFIX: Prefijo para claves de cache
 * 
 * Casos de uso:
 * - Cache de consultas de base de datos frecuentes
 * - Cache de vistas y templates renderizados
 * - Cache de configuraciones del CMS
 * - Cache de resultados de APIs externas
 * - Cache de sesiones de usuario
 * - Cache de contenido estático y dinámico
 * 
 * @package Config
 * @author Luis Cajigas
 * @version 1.0
 */

use Illuminate\Support\Str;

return [

    /*
    |--------------------------------------------------------------------------
    | Almacenamiento de Cache Predeterminado
    |--------------------------------------------------------------------------
    |
    | Esta opción controla el almacenamiento de cache predeterminado que será utilizado por el
    | framework. Esta conexión se utiliza si no se especifica explícitamente otra
    | al ejecutar una operación de cache dentro de la aplicación.
    | 
    | Por defecto se utiliza 'database' para persistencia y simplicidad,
    | pero Redis es recomendado para mejor rendimiento en producción.
    |
    */

    'default' => env('CACHE_STORE', 'database'),

    /*
    |--------------------------------------------------------------------------
    | Almacenamientos de Cache
    |--------------------------------------------------------------------------
    |
    | Aquí puedes definir todos los "almacenamientos" de cache para tu aplicación así
    | como sus controladores. Incluso puedes definir múltiples almacenamientos para el
    | mismo controlador de cache para agrupar tipos de elementos almacenados en tus caches.
    | 
    | Cada store está optimizado para diferentes casos de uso del CMS,
    | desde desarrollo hasta producción de alto rendimiento.
    |
    | Controladores soportados: "array", "database", "file", "memcached",
    |                           "redis", "dynamodb", "octane", "null"
    |
    */

    'stores' => [

        /*
         * Array Cache
         * 
         * Cache en memoria que solo persiste durante la ejecución del request.
         * Ideal para testing y desarrollo donde no se necesita persistencia.
         * Los datos se pierden al finalizar el request.
         */
        'array' => [
            'driver' => 'array',
            'serialize' => false,
        ],

        /*
         * Database Cache
         * 
         * Cache persistente almacenado en base de datos. Confiable y simple
         * de configurar, ideal para aplicaciones pequeñas a medianas.
         * Requiere tabla 'cache' en la base de datos.
         */
        'database' => [
            'driver' => 'database',
            'connection' => env('DB_CACHE_CONNECTION'),
            'table' => env('DB_CACHE_TABLE', 'cache'),
            'lock_connection' => env('DB_CACHE_LOCK_CONNECTION'),
            'lock_table' => env('DB_CACHE_LOCK_TABLE'),
        ],

        /*
         * File Cache
         * 
         * Cache almacenado en archivos del sistema de archivos.
         * Simple y sin dependencias externas, pero puede ser lento
         * con grandes volúmenes de datos. Útil para desarrollo.
         */
        'file' => [
            'driver' => 'file',
            'path' => storage_path('framework/cache/data'),
            'lock_path' => storage_path('framework/cache/data'),
        ],

        /*
         * Memcached Cache
         * 
         * Cache distribuido en memoria de alto rendimiento.
         * Excelente para aplicaciones con múltiples servidores
         * que necesitan compartir cache. Requiere servidor Memcached.
         */
        'memcached' => [
            'driver' => 'memcached',
            'persistent_id' => env('MEMCACHED_PERSISTENT_ID'),
            'sasl' => [
                env('MEMCACHED_USERNAME'),
                env('MEMCACHED_PASSWORD'),
            ],
            'options' => [
                // Memcached::OPT_CONNECT_TIMEOUT => 2000,
            ],
            'servers' => [
                [
                    'host' => env('MEMCACHED_HOST', '127.0.0.1'),
                    'port' => env('MEMCACHED_PORT', 11211),
                    'weight' => 100,
                ],
            ],
        ],

        /*
         * Redis Cache
         * 
         * Cache avanzado con estructuras de datos complejas.
         * Excelente rendimiento, persistencia opcional y características
         * avanzadas como pub/sub. Recomendado para producción.
         */
        'redis' => [
            'driver' => 'redis',
            'connection' => env('REDIS_CACHE_CONNECTION', 'cache'),
            'lock_connection' => env('REDIS_CACHE_LOCK_CONNECTION', 'default'),
        ],

        /*
         * DynamoDB Cache
         * 
         * Cache en la nube de Amazon Web Services.
         * Escalable automáticamente y sin gestión de servidores.
         * Ideal para aplicaciones en AWS que requieren alta disponibilidad.
         */
        'dynamodb' => [
            'driver' => 'dynamodb',
            'key' => env('AWS_ACCESS_KEY_ID'),
            'secret' => env('AWS_SECRET_ACCESS_KEY'),
            'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
            'table' => env('DYNAMODB_CACHE_TABLE', 'cache'),
            'endpoint' => env('DYNAMODB_ENDPOINT'),
        ],

        /*
         * Octane Cache
         * 
         * Cache optimizado para Laravel Octane con persistencia
         * entre requests. Proporciona rendimiento extremo para
         * aplicaciones que utilizan Octane con Swoole o RoadRunner.
         */
        'octane' => [
            'driver' => 'octane',
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Prefijo de Clave de Cache
    |--------------------------------------------------------------------------
    |
    | Al utilizar los almacenamientos de cache APC, base de datos, memcached, Redis y DynamoDB,
    | puede haber otras aplicaciones usando el mismo cache. Por
    | esa razón, puedes prefijar cada clave de cache para evitar colisiones.
    | 
    | El prefijo se genera automáticamente basado en el nombre de la aplicación
    | para asegurar que el cache del CMS no interfiera con otras aplicaciones.
    |
    */

    'prefix' => env('CACHE_PREFIX', Str::slug(env('APP_NAME', 'laravel'), '_').'_cache_'),

];
