<?php

/**
 * Configuración Principal de la Aplicación CMS-TFG
 * 
 * Este archivo contiene la configuración fundamental de la aplicación Laravel
 * que define el comportamiento básico del CMS. Incluye configuraciones de
 * nombre, entorno, debug, URL, zona horaria, idiomas y encriptación.
 * 
 * Configuraciones principales:
 * - Información básica de la aplicación (nombre, entorno, debug)
 * - Configuración de URL y zona horaria
 * - Configuración de idiomas y localización
 * - Configuración de encriptación y seguridad
 * - Configuración de modo de mantenimiento
 * 
 * Características específicas del CMS:
 * - Zona horaria configurada para España (Europe/Madrid)
 * - Idioma por defecto en español con soporte multiidioma
 * - Locales disponibles: español e inglés
 * - Faker configurado para datos en español
 * - Encriptación AES-256-CBC para máxima seguridad
 * 
 * Variables de entorno utilizadas:
 * - APP_NAME: Nombre de la aplicación (zapCMS por defecto)
 * - APP_ENV: Entorno de ejecución (production por defecto)
 * - APP_DEBUG: Modo debug (false por defecto)
 * - APP_URL: URL base de la aplicación
 * - APP_KEY: Clave de encriptación de la aplicación
 * - APP_LOCALE: Idioma principal (es por defecto)
 * - APP_FALLBACK_LOCALE: Idioma de respaldo (en por defecto)
 * 
 * Casos de uso:
 * - Configuración inicial del CMS
 * - Personalización de idiomas y localización
 * - Configuración de entornos de desarrollo/producción
 * - Configuración de seguridad y encriptación
 * - Gestión de modo de mantenimiento
 * 
 * @package Config
 * @author Luis Cajigas
 * @version 1.0
 */

return [

    /*
    |--------------------------------------------------------------------------
    | Nombre de la Aplicación
    |--------------------------------------------------------------------------
    |
    | Este valor es el nombre de tu aplicación, que se utilizará cuando el
    | framework necesite colocar el nombre de la aplicación en una notificación
    | u otros elementos de la interfaz donde se necesite mostrar el nombre.
    | Por defecto se establece como "zapCMS" para este sistema de gestión.
    |
    */

    'name' => env('APP_NAME', 'zapCMS'),

    /*
    |--------------------------------------------------------------------------
    | Entorno de la Aplicación
    |--------------------------------------------------------------------------
    |
    | Este valor determina el "entorno" en el que tu aplicación se está ejecutando
    | actualmente. Esto puede determinar cómo prefieres configurar varios servicios
    | que utiliza la aplicación. Establece esto en tu archivo ".env".
    | Valores típicos: local, staging, production
    |
    */

    'env' => env('APP_ENV', 'production'),

    /*
    |--------------------------------------------------------------------------
    | Modo Debug de la Aplicación
    |--------------------------------------------------------------------------
    |
    | Cuando tu aplicación está en modo debug, se mostrarán mensajes de error
    | detallados con stack traces en cada error que ocurra dentro de tu aplicación.
    | Si está deshabilitado, se muestra una página de error genérica simple.
    | IMPORTANTE: Nunca habilitar en producción por seguridad.
    |
    */

    'debug' => (bool) env('APP_DEBUG', false),

    /*
    |--------------------------------------------------------------------------
    | URL de la Aplicación
    |--------------------------------------------------------------------------
    |
    | Esta URL es utilizada por la consola para generar URLs correctamente cuando
    | se usa la herramienta de línea de comandos Artisan. Debes establecer esto
    | a la raíz de la aplicación para que esté disponible dentro de los comandos
    | Artisan y para la generación de URLs absolutas.
    |
    */

    'url' => env('APP_URL', 'http://localhost'),

    /*
    |--------------------------------------------------------------------------
    | Zona Horaria de la Aplicación
    |--------------------------------------------------------------------------
    |
    | Aquí puedes especificar la zona horaria por defecto para tu aplicación,
    | que será utilizada por las funciones de fecha y fecha-hora de PHP.
    | Configurada para España (Europe/Madrid) para este CMS.
    |
    */

    'timezone' => 'Europe/Madrid',

    /*
    |--------------------------------------------------------------------------
    | Configuración de Idioma de la Aplicación
    |--------------------------------------------------------------------------
    |
    | El idioma de la aplicación determina el idioma por defecto que será utilizado
    | por los métodos de traducción/localización de Laravel. Esta opción puede
    | establecerse a cualquier idioma para el cual planees tener cadenas de traducción.
    | Configurado en español por defecto para este CMS.
    |
    */

    'locale' => env('APP_LOCALE', 'es'),

    'fallback_locale' => env('APP_FALLBACK_LOCALE', 'en'),

    'faker_locale' => env('APP_FAKER_LOCALE', 'es_ES'),

    /*
    |--------------------------------------------------------------------------
    | Idiomas Disponibles
    |--------------------------------------------------------------------------
    |
    | Define los idiomas que son soportados por la aplicación.
    | Utilizado en selectores de idioma, middleware, etc.
    | El CMS soporta español e inglés por defecto.
    |
    */
    'available_locales' => [
        'en' => 'English',
        'es' => 'Spanish',
    ],

    /*
    |--------------------------------------------------------------------------
    | Clave de Encriptación
    |--------------------------------------------------------------------------
    |
    | Esta clave es utilizada por los servicios de encriptación de Laravel y debe
    | establecerse a una cadena aleatoria de 32 caracteres para asegurar que todos
    | los valores encriptados sean seguros. Debes hacer esto antes de desplegar
    | la aplicación. Utiliza AES-256-CBC para máxima seguridad.
    |
    */

    'cipher' => 'AES-256-CBC',

    'key' => env('APP_KEY'),

    'previous_keys' => [
        ...array_filter(
            explode(',', env('APP_PREVIOUS_KEYS', ''))
        ),
    ],

    /*
    |--------------------------------------------------------------------------
    | Driver de Modo de Mantenimiento
    |--------------------------------------------------------------------------
    |
    | Estas opciones de configuración determinan el driver utilizado para determinar
    | y gestionar el estado de "modo de mantenimiento" de Laravel. El driver "cache"
    | permitirá que el modo de mantenimiento sea controlado a través de múltiples máquinas.
    |
    | Drivers soportados: "file", "cache"
    |
    */

    'maintenance' => [
        'driver' => env('APP_MAINTENANCE_DRIVER', 'file'),
        'store' => env('APP_MAINTENANCE_STORE', 'database'),
    ],

    /*
    |--------------------------------------------------------------------------
    | 2FA Configuration
    |--------------------------------------------------------------------------
    |
    | These values control the behavior of two-factor authentication in
    | different environments. Be careful with production settings.
    |
    */

    '2fa_emergency_enabled' => env('2FA_EMERGENCY_CODE_ENABLED', false),
    '2fa_debug_enabled' => env('2FA_DEBUG_ENABLED', false),

];
