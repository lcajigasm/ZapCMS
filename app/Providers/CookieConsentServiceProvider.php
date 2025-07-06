<?php

declare(strict_types=1);

namespace App\Providers;

use App\Services\CookieConsentService;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

/**
 * Proveedor de servicios de consentimiento de cookies CookieConsentServiceProvider
 * 
 * Este proveedor configura todo el sistema de gestión de consentimiento de cookies
 * para cumplimiento GDPR. Registra el servicio de consentimiento, configura
 * directivas Blade personalizadas para control condicional de scripts y
 * gestiona la publicación de archivos de configuración.
 * 
 * Funcionalidades principales:
 * - Registro del servicio CookieConsentService como singleton
 * - Configuración de directivas Blade para scripts condicionales
 * - Carga automática de configuración de cookie-consent
 * - Publicación de archivos de configuración para personalización
 * - Control granular de scripts de analytics y marketing
 * 
 * Características técnicas:
 * - Strict types habilitado para mayor seguridad
 * - Singleton pattern para el servicio de consentimiento
 * - Directivas Blade personalizadas para control de scripts
 * - Configuración mergeable desde archivo externo
 * - Publicación condicional solo en consola
 * 
 * Directivas Blade registradas:
 * - @analyticsScript / @endAnalyticsScript: Control de Google Analytics
 * - @marketingScript / @endMarketingScript: Control de scripts de marketing
 * - @cookieConsentStatus: Inyección del estado de consentimiento
 * 
 * Casos de uso:
 * - Cumplimiento legal GDPR en sitios web europeos
 * - Control granular de scripts de terceros
 * - Gestión de preferencias de privacidad del usuario
 * - Integración con Google Analytics y herramientas de marketing
 * - Personalización de políticas de cookies
 * 
 * @package App\Providers
 * @author Luis Cajigas
 * @version 1.0
 */
class CookieConsentServiceProvider extends ServiceProvider
{
    /**
     * Registra servicios en el contenedor de dependencias.
     * 
     * Configura el servicio CookieConsentService como singleton para garantizar
     * una única instancia en toda la aplicación y carga la configuración
     * específica de cookie-consent desde archivo externo.
     * 
     * Servicios registrados:
     * - CookieConsentService: Singleton para gestión de consentimiento
     * - Configuración: Merge de config/cookie-consent.php
     * 
     * @return void
     */
    public function register(): void
    {
        // Registrar CookieConsentService como singleton para garantizar una única instancia
        $this->app->singleton(CookieConsentService::class, function () {
            return new CookieConsentService();
        });

        // Cargar configuración específica de cookie-consent desde archivo externo
        $this->mergeConfigFrom(
            __DIR__ . '/../../config/cookie-consent.php', 'cookie-consent'
        );
    }

    /**
     * Inicializa servicios y configura directivas Blade personalizadas.
     * 
     * Registra directivas Blade para control condicional de scripts basado
     * en el consentimiento del usuario y configura la publicación de archivos
     * de configuración para personalización.
     * 
     * Directivas configuradas:
     * - @analyticsScript: Inicia bloque condicional para analytics
     * - @endAnalyticsScript: Cierra bloque condicional para analytics
     * - @marketingScript: Inicia bloque condicional para marketing
     * - @endMarketingScript: Cierra bloque condicional para marketing
     * - @cookieConsentStatus: Inyecta estado actual de consentimiento
     * 
     * @return void
     */
    public function boot(): void
    {
        // Registro de directivas Blade para scripts condicionales de analytics
        Blade::directive('analyticsScript', function ($expression) {
            return "<?php if (app(\\App\\Services\\CookieConsentService::class)->allowsAnalytics()): ?>";
        });

        Blade::directive('endAnalyticsScript', function () {
            return "<?php endif; ?>";
        });

        // Registro de directivas Blade para scripts condicionales de marketing
        Blade::directive('marketingScript', function ($expression) {
            return "<?php if (app(\\App\\Services\\CookieConsentService::class)->allowsMarketing()): ?>";
        });

        Blade::directive('endMarketingScript', function () {
            return "<?php endif; ?>";
        });

        // Registra directiva para inyectar estado de consentimiento en JavaScript
        Blade::directive('cookieConsentStatus', function () {
            return "<?php echo app(\\App\\Services\\CookieConsentService::class)->getConsentScript(); ?>";
        });

        // Publica configuración para personalización (solo en modo consola)
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../../config/cookie-consent.php' => config_path('cookie-consent.php'),
            ], 'cookie-consent-config');
        }
    }
}
