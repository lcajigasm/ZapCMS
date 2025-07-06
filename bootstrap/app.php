<?php

/**
 * Configuración Principal de la Aplicación CMS-TFG
 * 
 * Este archivo contiene la configuración central de la aplicación Laravel que define
 * el comportamiento fundamental del CMS. Incluye configuración de rutas, middleware,
 * providers, rate limiting y manejo de excepciones específicos para el sistema.
 * 
 * Configuraciones principales:
 * - Definición de rutas web, API, consola y canales
 * - Configuración de middleware personalizado para el CMS
 * - Rate limiting específico para API y endpoints
 * - Providers adicionales para funcionalidades extendidas
 * - Configuración de prefijos y health checks
 * - Redirección de usuarios autenticados
 * 
 * Middleware personalizado configurado:
 * - IsAdmin: Control de acceso administrativo
 * - Require2FA: Autenticación de dos factores
 * - CheckApiEnabled: Verificación de estado de API
 * - ThrottleApiEndpoints: Limitación de velocidad de API
 * - SetLocale: Configuración de idioma
 * - TrackVisits: Seguimiento de visitas
 * - LogApiRequests: Registro de peticiones API
 * 
 * Características técnicas:
 * - Configuración basada en Laravel 11
 * - Rate limiting personalizado por usuario/IP
 * - Middleware en capas para seguridad API
 * - Integración con Laravel Sanctum
 * - Soporte para Laravel Pulse monitoring
 * - Health check endpoint configurado
 * 
 * Casos de uso:
 * - Inicialización de la aplicación CMS
 * - Configuración de seguridad y middleware
 * - Definición de comportamiento de rutas
 * - Configuración de monitoreo y logging
 * - Establecimiento de políticas de rate limiting
 * 
 * @package CMS-TFG
 * @author Luis Cajigas
 * @version 1.0
 */

use App\Http\Middleware\FixViteTrailingSlashes;
use App\Http\Middleware\FixCsrfAutocomplete;
use App\Http\Middleware\IsAdmin;
use App\Http\Middleware\SetLocale;
use App\Http\Middleware\Require2FA;
use App\Http\Middleware\LogApiRequests;
use App\Http\Middleware\CheckApiEnabled;
use App\Http\Middleware\TrackVisits;
use App\Http\Middleware\ThrottleApiEndpoints;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Auth\Middleware\RedirectIfAuthenticated;
use Laravel\Pulse\PulseServiceProvider;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

/**
 * Configuración y creación de la instancia principal de la aplicación.
 * 
 * Esta configuración establece todos los aspectos fundamentales del CMS:
 * rutas, middleware, providers y manejo de excepciones.
 */
return Application::configure(basePath: dirname(__DIR__))
    /**
     * Configuración de rutas del sistema.
     * 
     * Define los archivos de rutas para diferentes tipos de endpoints:
     * - web: Rutas web principales del CMS
     * - api: Endpoints de API REST con prefijo v1
     * - commands: Comandos de consola Artisan
     * - channels: Canales de broadcasting
     * - health: Endpoint de verificación de salud del sistema
     * 
     * También configura rate limiting personalizado para la API.
     */
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
        apiPrefix: 'api/v1'
    )
    /**
     * Configuración de providers adicionales.
     * 
     * Registra providers específicos para funcionalidades extendidas:
     * - PulseServiceProvider: Monitoreo y métricas de rendimiento
     */
    ->withProviders([
        PulseServiceProvider::class,
    ])
    /**
     * Configuración de middleware del sistema.
     * 
     * Define aliases para middleware personalizado y configura
     * el stack de middleware para diferentes grupos de rutas.
     */
    ->withMiddleware(function (Middleware $middleware) {
        // Definir aliases para middleware personalizado del CMS
        $middleware->alias([
            'admin' => IsAdmin::class,              // Control de acceso administrativo
            '2fa' => Require2FA::class,             // Autenticación de dos factores
            'api.enabled' => CheckApiEnabled::class, // Verificación de estado de API
            'throttle.api' => ThrottleApiEndpoints::class, // Limitación de velocidad API
        ]);

        // Middleware para rutas web (aplicado a todas las rutas web)
        $middleware->web(append: [
            SetLocale::class,           // Configuración automática de idioma
            TrackVisits::class,         // Seguimiento de visitas para analytics
            FixViteTrailingSlashes::class, // Corrige trailing slashes de elementos void generados por Vite
            FixCsrfAutocomplete::class, // Corrige autocomplete="off" en tokens CSRF hidden (VERSION MEJORADA)
        ]);

        // Middleware específico para grupo API (orden importante para seguridad)
        $middleware->appendToGroup('api', [
            // 1. Verificar estado de API antes que nada
            CheckApiEnabled::class, 
            // 2. Aplicar limitación de velocidad personalizada
            ThrottleApiEndpoints::class,
            // 3. Registrar peticiones después de verificaciones
            LogApiRequests::class,
            // 4. Middleware estándar de Laravel para API
            \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
        ]);

        // Redirección por defecto para usuarios autenticados
        $middleware->redirectUsersTo('/admin');
    })
    /**
     * Configuración de manejo de excepciones.
     * 
     * Define cómo la aplicación debe manejar excepciones y errores.
     * Actualmente utiliza la configuración por defecto de Laravel.
     */
    ->withExceptions(function (Exceptions $exceptions) {
        // Configuración de manejo de excepciones personalizada
        // Actualmente utiliza configuración por defecto
    })->create();
