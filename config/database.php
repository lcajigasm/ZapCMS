<?php

/**
 * Configuración de Base de Datos - CMS-TFG
 * 
 * Este archivo define todas las conexiones de base de datos disponibles
 * para el CMS, incluyendo configuraciones para diferentes motores de base
 * de datos, Redis para cache y configuración de migraciones.
 * 
 * Conexiones soportadas:
 * - SQLite: Base de datos ligera para desarrollo y testing
 * - MySQL: Base de datos relacional popular para producción
 * - MariaDB: Fork de MySQL con mejoras de rendimiento
 * - PostgreSQL: Base de datos avanzada con características empresariales
 * - SQL Server: Base de datos de Microsoft para entornos Windows
 * - Redis: Almacén de clave-valor para cache y sesiones
 * 
 * Características técnicas:
 * - Configuración basada en variables de entorno
 * - Soporte para múltiples conexiones simultáneas
 * - Configuración de charset y collation para UTF-8
 * - Soporte para SSL en conexiones MySQL
 * - Configuración de Redis con clustering y persistencia
 * - Tabla de migraciones personalizable
 * 
 * Variables de entorno utilizadas:
 * - DB_CONNECTION: Tipo de conexión por defecto (sqlite)
 * - DB_HOST, DB_PORT, DB_DATABASE: Configuración de conexión
 * - DB_USERNAME, DB_PASSWORD: Credenciales de acceso
 * - REDIS_HOST, REDIS_PORT, REDIS_PASSWORD: Configuración Redis
 * 
 * Casos de uso:
 * - Almacenamiento de contenido del CMS (posts, páginas, usuarios)
 * - Cache de consultas y sesiones con Redis
 * - Configuración para diferentes entornos (desarrollo/producción)
 * - Backup y replicación de datos
 * - Optimización de rendimiento con índices y configuraciones
 * 
 * @package Config
 * @author Luis Cajigas
 * @version 1.0
 */

use Illuminate\Support\Str;

return [

    /*
    |--------------------------------------------------------------------------
    | Nombre de Conexión de Base de Datos Predeterminada
    |--------------------------------------------------------------------------
    |
    | Aquí puedes especificar cuál de las conexiones de base de datos siguientes deseas
    | utilizar como tu conexión predeterminada para operaciones de base de datos. Esta es
    | la conexión que se utilizará a menos que otra conexión
    | se especifique explícitamente cuando ejecutes una consulta / sentencia.
    | 
    | Por defecto se utiliza SQLite para facilitar el desarrollo y testing,
    | pero se recomienda MySQL o PostgreSQL para producción.
    |
    */

    'default' => env('DB_CONNECTION', 'sqlite'),

    /*
    |--------------------------------------------------------------------------
    | Conexiones de Base de Datos
    |--------------------------------------------------------------------------
    |
    | A continuación se encuentran todas las conexiones de base de datos definidas para tu aplicación.
    | Se proporciona una configuración de ejemplo para cada sistema de base de datos
    | que es compatible con Laravel. Eres libre de añadir / eliminar conexiones.
    | 
    | Cada conexión está optimizada para el CMS con configuraciones específicas
    | de charset, collation y opciones de rendimiento.
    |
    */

    'connections' => [

        /*
         * Configuración SQLite
         * 
         * Base de datos ligera ideal para desarrollo, testing y aplicaciones
         * pequeñas. No requiere servidor separado y almacena datos en un archivo.
         * Perfecta para prototipos y desarrollo local del CMS.
         */
        'sqlite' => [
            'driver' => 'sqlite',
            'url' => env('DB_URL'),
            'database' => env('DB_DATABASE', database_path('database.sqlite')),
            'prefix' => '',
            'foreign_key_constraints' => env('DB_FOREIGN_KEYS', true),
            'busy_timeout' => null,
            'journal_mode' => null,
            'synchronous' => null,
        ],

        /*
         * Configuración MySQL
         * 
         * Base de datos relacional popular y confiable, ideal para producción.
         * Configurada con UTF-8 completo (utf8mb4) para soporte de emojis
         * y caracteres especiales en el contenido del CMS.
         */
        'mysql' => [
            'driver' => 'mysql',
            'url' => env('DB_URL'),
            'host' => env('DB_HOST', '127.0.0.1'),
            'port' => env('DB_PORT', '3306'),
            'database' => env('DB_DATABASE', 'laravel'),
            'username' => env('DB_USERNAME', 'root'),
            'password' => env('DB_PASSWORD', ''),
            'unix_socket' => env('DB_SOCKET', ''),
            'charset' => env('DB_CHARSET', 'utf8mb4'),
            'collation' => env('DB_COLLATION', 'utf8mb4_unicode_ci'),
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => true,
            'engine' => null,
            'options' => extension_loaded('pdo_mysql') ? array_filter([
                PDO::MYSQL_ATTR_SSL_CA => env('MYSQL_ATTR_SSL_CA'),
            ]) : [],
        ],

        /*
         * Configuración MariaDB
         * 
         * Fork de MySQL con mejoras de rendimiento y características adicionales.
         * Compatible con MySQL pero con optimizaciones específicas.
         * Excelente opción para CMS con alto tráfico.
         */
        'mariadb' => [
            'driver' => 'mariadb',
            'url' => env('DB_URL'),
            'host' => env('DB_HOST', '127.0.0.1'),
            'port' => env('DB_PORT', '3306'),
            'database' => env('DB_DATABASE', 'laravel'),
            'username' => env('DB_USERNAME', 'root'),
            'password' => env('DB_PASSWORD', ''),
            'unix_socket' => env('DB_SOCKET', ''),
            'charset' => env('DB_CHARSET', 'utf8mb4'),
            'collation' => env('DB_COLLATION', 'utf8mb4_unicode_ci'),
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => true,
            'engine' => null,
            'options' => extension_loaded('pdo_mysql') ? array_filter([
                PDO::MYSQL_ATTR_SSL_CA => env('MYSQL_ATTR_SSL_CA'),
            ]) : [],
        ],

        /*
         * Configuración PostgreSQL
         * 
         * Base de datos avanzada con características empresariales como
         * tipos de datos JSON, búsqueda de texto completo y extensiones.
         * Ideal para CMS complejos con requisitos avanzados de consulta.
         */
        'pgsql' => [
            'driver' => 'pgsql',
            'url' => env('DB_URL'),
            'host' => env('DB_HOST', '127.0.0.1'),
            'port' => env('DB_PORT', '5432'),
            'database' => env('DB_DATABASE', 'laravel'),
            'username' => env('DB_USERNAME', 'root'),
            'password' => env('DB_PASSWORD', ''),
            'charset' => env('DB_CHARSET', 'utf8'),
            'prefix' => '',
            'prefix_indexes' => true,
            'search_path' => 'public',
            'sslmode' => 'prefer',
        ],

        /*
         * Configuración SQL Server
         * 
         * Base de datos de Microsoft para entornos Windows Server.
         * Incluye características empresariales y integración con
         * ecosistema Microsoft. Útil para CMS en infraestructura Windows.
         */
        'sqlsrv' => [
            'driver' => 'sqlsrv',
            'url' => env('DB_URL'),
            'host' => env('DB_HOST', 'localhost'),
            'port' => env('DB_PORT', '1433'),
            'database' => env('DB_DATABASE', 'laravel'),
            'username' => env('DB_USERNAME', 'root'),
            'password' => env('DB_PASSWORD', ''),
            'charset' => env('DB_CHARSET', 'utf8'),
            'prefix' => '',
            'prefix_indexes' => true,
            // 'encrypt' => env('DB_ENCRYPT', 'yes'),
            // 'trust_server_certificate' => env('DB_TRUST_SERVER_CERTIFICATE', 'false'),
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Tabla del Repositorio de Migraciones
    |--------------------------------------------------------------------------
    |
    | Esta tabla realiza un seguimiento de todas las migraciones que ya se han ejecutado
    | para tu aplicación. Usando esta información, podemos determinar cuáles de
    | las migraciones en disco no se han ejecutado realmente en la base de datos.
    | 
    | La configuración permite personalizar el nombre de la tabla y el comportamiento
    | de actualización de fechas durante la publicación de migraciones.
    |
    */

    'migrations' => [
        'table' => 'migrations',
        'update_date_on_publish' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Bases de Datos Redis
    |--------------------------------------------------------------------------
    |
    | Redis es un almacén de clave-valor de código abierto, rápido y avanzado que también
    | proporciona un conjunto más rico de comandos que un sistema típico de clave-valor
    | como Memcached. Puedes definir tus ajustes de conexión aquí.
    | 
    | Configurado para cache, sesiones y colas del CMS con conexiones separadas
    | para diferentes propósitos y mejor organización de datos.
    |
    */

    'redis' => [

        'client' => env('REDIS_CLIENT', 'phpredis'),

        'options' => [
            'cluster' => env('REDIS_CLUSTER', 'redis'),
            'prefix' => env('REDIS_PREFIX', Str::slug(env('APP_NAME', 'laravel'), '_').'_database_'),
            'persistent' => env('REDIS_PERSISTENT', false),
        ],

        /*
         * Conexión Redis por defecto
         * 
         * Utilizada para propósitos generales como cache de aplicación,
         * almacenamiento de sesiones y datos temporales del CMS.
         */
        'default' => [
            'url' => env('REDIS_URL'),
            'host' => env('REDIS_HOST', '127.0.0.1'),
            'username' => env('REDIS_USERNAME'),
            'password' => env('REDIS_PASSWORD'),
            'port' => env('REDIS_PORT', '6379'),
            'database' => env('REDIS_DB', '0'),
        ],

        /*
         * Conexión Redis para cache
         * 
         * Conexión dedicada para cache de consultas, vistas y datos
         * del CMS. Utiliza una base de datos separada para mejor organización.
         */
        'cache' => [
            'url' => env('REDIS_URL'),
            'host' => env('REDIS_HOST', '127.0.0.1'),
            'username' => env('REDIS_USERNAME'),
            'password' => env('REDIS_PASSWORD'),
            'port' => env('REDIS_PORT', '6379'),
            'database' => env('REDIS_CACHE_DB', '1'),
        ],

    ],

];
