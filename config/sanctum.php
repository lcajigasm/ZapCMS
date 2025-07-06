<?php

/**
 * Configuración de Laravel Sanctum - Autenticación API del CMS-TFG
 * 
 * Este archivo configura Laravel Sanctum para proporcionar autenticación
 * de API tanto para SPAs (Single Page Applications) como para aplicaciones
 * móviles. Sanctum ofrece un sistema ligero de autenticación para APIs
 * sin la complejidad de OAuth.
 * 
 * Funcionalidades configuradas:
 * - Autenticación con estado para SPAs del mismo dominio
 * - Tokens de API para aplicaciones móviles y de terceros
 * - Configuración de dominios con estado para cookies
 * - Configuración de guards de autenticación
 * - Gestión de expiración de tokens
 * - Middleware de seguridad para rutas protegidas
 * 
 * Características técnicas:
 * - Soporte para autenticación basada en cookies (SPAs)
 * - Tokens de API Bearer para aplicaciones móviles
 * - Protección CSRF para aplicaciones del mismo dominio
 * - Configuración flexible de dominios permitidos
 * - Integración con guards de autenticación de Laravel
 * - Middleware personalizable para diferentes tipos de aplicaciones
 * 
 * Variables de entorno utilizadas:
 * - SANCTUM_STATEFUL_DOMAINS: Dominios que recibirán cookies de autenticación
 * - SANCTUM_TOKEN_PREFIX: Prefijo para tokens (seguridad en repositorios)
 * 
 * Casos de uso:
 * - Autenticación de API REST para aplicaciones móviles
 * - Autenticación de SPAs Vue.js/React del mismo dominio
 * - Tokens de acceso personal para integraciones de terceros
 * - Autenticación de aplicaciones de escritorio
 * - APIs públicas con autenticación opcional
 * 
 * @package Config
 * @author Luis Cajigas
 * @version 1.0
 */

use Laravel\Sanctum\Sanctum;

return [

    /*
    |--------------------------------------------------------------------------
    | Dominios con Estado
    |--------------------------------------------------------------------------
    |
    | Las solicitudes de los siguientes dominios / hosts recibirán cookies de
    | autenticación de API con estado. Típicamente, estos deberían incluir tus dominios
    | locales y de producción que acceden a tu API a través de una SPA frontend.
    | 
    | Esto permite que las SPAs del mismo dominio utilicen autenticación basada
    | en cookies en lugar de tokens Bearer, proporcionando mejor seguridad
    | y experiencia de usuario para aplicaciones web.
    |
    */

    'stateful' => explode(',', env('SANCTUM_STATEFUL_DOMAINS', sprintf(
        '%s%s',
        'localhost,localhost:3000,127.0.0.1,127.0.0.1:8000,::1',
        Sanctum::currentApplicationUrlWithPort(),
        // Sanctum::currentRequestHost(),
    ))),

    /*
    |--------------------------------------------------------------------------
    | Guards de Sanctum
    |--------------------------------------------------------------------------
    |
    | Este array contiene los guards de autenticación que se comprobarán cuando
    | Sanctum esté intentando autenticar una solicitud. Si ninguno de estos guards
    | puede autenticar la solicitud, Sanctum utilizará el token bearer
    | que esté presente en una solicitud entrante para la autenticación.
    | 
    | El guard 'web' permite autenticación basada en sesión para SPAs,
    | mientras que los tokens Bearer se utilizan para aplicaciones móviles.
    |
    */

    'guard' => ['web'],

    /*
    |--------------------------------------------------------------------------
    | Minutos de Expiración
    |--------------------------------------------------------------------------
    |
    | Este valor controla el número de minutos hasta que un token emitido se
    | considerará expirado. Esto anulará cualquier valor establecido en el atributo
    | "expires_at" del token, pero las sesiones de primera parte no se ven afectadas.
    | 
    | Establecer en null significa que los tokens no expiran automáticamente,
    | lo cual es útil para tokens de acceso personal de larga duración.
    |
    */

    'expiration' => null,

    /*
    |--------------------------------------------------------------------------
    | Prefijo de Token
    |--------------------------------------------------------------------------
    |
    | Sanctum puede prefijar nuevos tokens para aprovechar numerosas
    | iniciativas de escaneo de seguridad mantenidas por plataformas de código abierto
    | que notifican a los desarrolladores si envían tokens a los repositorios.
    | 
    | Esto ayuda a prevenir la exposición accidental de tokens en repositorios
    | públicos mediante herramientas de escaneo automático de GitHub y similares.
    |
    | Ver: https://docs.github.com/es/code-security/secret-scanning/about-secret-scanning
    |
    */

    'token_prefix' => env('SANCTUM_TOKEN_PREFIX', ''),

    /*
    |--------------------------------------------------------------------------
    | Middleware de Sanctum
    |--------------------------------------------------------------------------
    |
    | Configuración del middleware que se aplicará a las rutas protegidas
    | por Sanctum. Incluye autenticación de sesión, cifrado de cookies
    | y validación de tokens CSRF para aplicaciones SPA.
    | 
    | Este middleware asegura que las SPAs tengan la misma protección
    | de seguridad que las aplicaciones web tradicionales de Laravel.
    |
    */

    'middleware' => [
        'authenticate_session' => Laravel\Sanctum\Http\Middleware\AuthenticateSession::class,
        'encrypt_cookies' => Illuminate\Cookie\Middleware\EncryptCookies::class,
        'validate_csrf_token' => Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class,
    ],

];
