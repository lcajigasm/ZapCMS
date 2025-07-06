<?php

/**
 * Configuración de Sistemas de Archivos - CMS-TFG
 * 
 * Este archivo configura los sistemas de almacenamiento de archivos del CMS,
 * incluyendo discos locales, servicios en la nube y configuraciones de acceso.
 * Define dónde y cómo se almacenan los archivos del sistema, uploads de usuarios,
 * media, backups y otros recursos del CMS.
 * 
 * Discos de almacenamiento soportados:
 * - Local: Almacenamiento en el servidor local
 * - Public: Almacenamiento público accesible vía web
 * - S3: Amazon S3 para almacenamiento en la nube
 * - FTP/SFTP: Servidores de archivos remotos
 * 
 * Características técnicas:
 * - Configuración basada en variables de entorno
 * - Soporte para múltiples discos simultáneos
 * - URLs públicas automáticas para archivos
 * - Configuración de visibilidad y permisos
 * - Integración con CDNs y servicios en la nube
 * - Configuración de links simbólicos para acceso público
 * 
 * Variables de entorno utilizadas:
 * - FILESYSTEM_DISK: Disco por defecto (local)
 * - AWS_ACCESS_KEY_ID, AWS_SECRET_ACCESS_KEY: Credenciales AWS S3
 * - AWS_DEFAULT_REGION, AWS_BUCKET: Configuración S3
 * - AWS_USE_PATH_STYLE_ENDPOINT: Estilo de endpoint S3
 * 
 * Casos de uso en el CMS:
 * - Almacenamiento de uploads de usuarios (imágenes, documentos)
 * - Gestión de media del CMS (avatares, attachments)
 * - Almacenamiento de archivos temporales y cache
 * - Backup automático de contenido y configuraciones
 * - Distribución de contenido estático via CDN
 * - Almacenamiento de logs y archivos del sistema
 * - Gestión de archivos privados y públicos
 * 
 * @package Config
 * @author Luis Cajigas
 * @version 1.0
 */

return [

    /*
    |--------------------------------------------------------------------------
    | Disco de Sistema de Archivos por Defecto
    |--------------------------------------------------------------------------
    |
    | Aquí puedes especificar el disco de sistema de archivos por defecto que debe
    | ser utilizado por el framework. El disco "local" y el disco "public" son
    | ejemplos de los discos locales disponibles para tu aplicación. Sin embargo,
    | puedes usar cualquier disco que hayas definido a continuación.
    | 
    | Por defecto se utiliza 'local' para archivos privados del sistema,
    | mientras que 'public' se usa para archivos accesibles públicamente.
    |
    */

    'default' => env('FILESYSTEM_DISK', 'local'),

    /*
    |--------------------------------------------------------------------------
    | Discos de Sistema de Archivos
    |--------------------------------------------------------------------------
    |
    | Aquí puedes configurar tantos discos de sistema de archivos como desees, e incluso
    | puedes configurar múltiples discos del mismo driver. Los valores por defecto han
    | sido configurados para cada driver como ejemplo de los valores requeridos.
    | 
    | Cada disco está optimizado para diferentes casos de uso del CMS,
    | desde almacenamiento local hasta servicios en la nube escalables.
    |
    | Drivers soportados: "local", "ftp", "sftp", "s3"
    |
    */

    'disks' => [

        /*
         * Disco Local
         * 
         * Almacenamiento local privado en el servidor.
         * Ideal para archivos del sistema, configuraciones,
         * logs y datos que no necesitan acceso público directo.
         */
        'local' => [
            'driver' => 'local',
            'root' => storage_path('app'),
            'throw' => false,
        ],

        /*
         * Disco Público
         * 
         * Almacenamiento local accesible públicamente vía web.
         * Perfecto para uploads de usuarios, imágenes del CMS,
         * avatares y cualquier contenido que necesite URLs públicas.
         */
        'public' => [
            'driver' => 'local',
            'root' => storage_path('app/public'),
            'url' => env('APP_URL').'/storage',
            'visibility' => 'public',
            'throw' => false,
        ],

        /*
         * Amazon S3
         * 
         * Almacenamiento en la nube de Amazon Web Services.
         * Escalable, confiable y con CDN integrado. Ideal para
         * aplicaciones con alto volumen de archivos o múltiples servidores.
         */
        's3' => [
            'driver' => 's3',
            'key' => env('AWS_ACCESS_KEY_ID'),
            'secret' => env('AWS_SECRET_ACCESS_KEY'),
            'region' => env('AWS_DEFAULT_REGION'),
            'bucket' => env('AWS_BUCKET'),
            'url' => env('AWS_URL'),
            'endpoint' => env('AWS_ENDPOINT'),
            'use_path_style_endpoint' => env('AWS_USE_PATH_STYLE_ENDPOINT', false),
            'throw' => false,
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Enlaces Simbólicos
    |--------------------------------------------------------------------------
    |
    | Aquí puedes configurar los enlaces simbólicos que serán creados cuando el
    | comando Artisan "storage:link" sea ejecutado. Las claves del array deben ser
    | las ubicaciones de los enlaces y los valores deben ser sus objetivos.
    | 
    | El enlace por defecto conecta el directorio 'public/storage' con
    | 'storage/app/public' para hacer accesibles los archivos públicos del CMS.
    |
    */

    'links' => [
        public_path('storage') => storage_path('app/public'),
    ],

];
