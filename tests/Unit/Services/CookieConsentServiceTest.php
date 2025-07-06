<?php

/*
============================================================================
Tests Unitarios del Servicio de Consentimiento de Cookies - ZapCMS
============================================================================

Este archivo contiene tests unitarios exhaustivos para el servicio de
consentimiento de cookies, verificando todas las funcionalidades de
detección, validación y generación de scripts de consentimiento según
las regulaciones GDPR y normativas de privacidad.

Funcionalidades principales:
- Tests de detección de consentimiento general de cookies
- Verificación de consentimientos específicos (analytics, marketing)
- Tests de generación de scripts JavaScript de consentimiento
- Validación de estados de cookies múltiples
- Tests de lógica de negocio sin dependencias externas

Características técnicas:
- Tests unitarios puros sin dependencias de Laravel
- Manipulación directa de $_COOKIE para testing
- Verificación de lógica de negocio aislada
- Tests de configuración dinámica
- Validación de salida de scripts JavaScript

Tests de consentimiento incluidos:
- hasConsent(): Detección de consentimiento general
- allowsAnalytics(): Verificación de consentimiento para analytics
- allowsMarketing(): Verificación de consentimiento para marketing
- getConsentScript(): Generación de scripts JavaScript

Tests de estados de cookies:
- Sin cookies establecidas (estado inicial)
- Consentimiento general sin específicos
- Consentimientos específicos sin general
- Combinaciones de consentimientos múltiples
- Estados de rechazo explícito

Casos de uso:
- Cumplimiento de GDPR en la aplicación
- Gestión de cookies de terceros
- Control de scripts de analytics
- Gestión de cookies de marketing
- Generación dinámica de configuración JavaScript

Configuración de testing:
- Limpieza de $_COOKIE entre tests
- Instancia fresca del servicio por test
- Configuración de cookies de prueba
- Validación de salida exacta

Integración con el sistema:
- Servicio: CookieConsentService
- Configuración: cookie-consent.cookie_name
- Cookies: laravel_cookie_consent, cookie_consent_analytics, cookie_consent_marketing
- JavaScript: window.hasCookieConsent

@package Tests\Unit\Services
@author Luis Cajigas
@version 1.0
@framework PHPUnit
@group unit
@group cookies
@group gdpr
============================================================================
*/

declare(strict_types=1);

namespace Tests\Unit\Services;

use App\Services\CookieConsentService;
use Tests\TestCase;

/**
 * Tests unitarios del servicio de consentimiento de cookies
 * 
 * Verifica toda la lógica de negocio del servicio de consentimiento
 * de cookies, incluyendo detección de consentimientos y generación
 * de scripts JavaScript para el frontend.
 */
class CookieConsentServiceTest extends TestCase
{
    /**
     * Instancia del servicio de consentimiento de cookies
     * 
     * @var CookieConsentService
     */
    protected CookieConsentService $cookieService;

    /**
     * Configuración inicial para cada test
     * 
     * Crea una instancia fresca del servicio y limpia las cookies
     * globales para asegurar un estado limpio en cada test.
     * 
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $this->cookieService = new CookieConsentService();
        
        // Limpiar las cookies globales antes de cada test
        $_COOKIE = [];
    }

    /**
     * Test que verifica que hasConsent retorna false cuando no hay cookie establecida
     * 
     * Verifica el comportamiento por defecto cuando no existe ninguna
     * cookie de consentimiento establecida.
     * 
     * @test
     * @group unit
     * @group cookies
     * @return void
     */
    public function test_has_consent_returns_false_when_cookie_not_set(): void
    {
        // Verificar que sin cookies no hay consentimiento
        $this->assertFalse($this->cookieService->hasConsent());
    }

    /**
     * Test que verifica que hasConsent retorna false cuando la cookie no está aceptada
     * 
     * Verifica que el servicio detecta correctamente cuando el usuario
     * ha rechazado explícitamente el consentimiento.
     * 
     * @test
     * @group unit
     * @group cookies
     * @return void
     */
    public function test_has_consent_returns_false_when_cookie_not_accepted(): void
    {
        // Establecer cookie de rechazo
        $_COOKIE[config('cookie-consent.cookie_name', 'laravel_cookie_consent')] = '0';
        
        // Verificar que se detecta el rechazo
        $this->assertFalse($this->cookieService->hasConsent());
    }

    /**
     * Test que verifica que hasConsent retorna true cuando la cookie está aceptada
     * 
     * Verifica que el servicio detecta correctamente cuando el usuario
     * ha dado su consentimiento para el uso de cookies.
     * 
     * @test
     * @group unit
     * @group cookies
     * @return void
     */
    public function test_has_consent_returns_true_when_cookie_accepted(): void
    {
        // Establecer cookie de aceptación
        $_COOKIE[config('cookie-consent.cookie_name', 'laravel_cookie_consent')] = '1';
        
        // Verificar que se detecta la aceptación
        $this->assertTrue($this->cookieService->hasConsent());
    }

    /**
     * Test que verifica que allowsAnalytics retorna false sin consentimiento general
     * 
     * Verifica que aunque haya consentimiento específico para analytics,
     * se requiere también el consentimiento general.
     * 
     * @test
     * @group unit
     * @group cookies
     * @group analytics
     * @return void
     */
    public function test_allows_analytics_returns_false_when_general_consent_not_given(): void
    {
        // Establecer solo consentimiento específico sin general
        $_COOKIE['cookie_consent_analytics'] = '1';
        
        // Verificar que se requiere consentimiento general
        $this->assertFalse($this->cookieService->allowsAnalytics());
    }

    /**
     * Test que verifica que allowsAnalytics retorna false sin consentimiento específico
     * 
     * Verifica que se requiere consentimiento específico para analytics
     * además del consentimiento general.
     * 
     * @test
     * @group unit
     * @group cookies
     * @group analytics
     * @return void
     */
    public function test_allows_analytics_returns_false_when_analytics_consent_not_given(): void
    {
        // Establecer solo consentimiento general
        $_COOKIE[config('cookie-consent.cookie_name', 'laravel_cookie_consent')] = '1';
        
        // Verificar que se requiere consentimiento específico
        $this->assertFalse($this->cookieService->allowsAnalytics());
    }

    /**
     * Test que verifica que allowsAnalytics retorna true con ambos consentimientos
     * 
     * Verifica que se permite analytics cuando se tienen tanto el
     * consentimiento general como el específico para analytics.
     * 
     * @test
     * @group unit
     * @group cookies
     * @group analytics
     * @return void
     */
    public function test_allows_analytics_returns_true_when_both_consents_given(): void
    {
        // Establecer ambos consentimientos
        $_COOKIE[config('cookie-consent.cookie_name', 'laravel_cookie_consent')] = '1';
        $_COOKIE['cookie_consent_analytics'] = '1';
        
        // Verificar que se permite analytics
        $this->assertTrue($this->cookieService->allowsAnalytics());
    }

    /**
     * Test que verifica que allowsMarketing retorna false sin consentimiento general
     * 
     * Verifica que aunque haya consentimiento específico para marketing,
     * se requiere también el consentimiento general.
     * 
     * @test
     * @group unit
     * @group cookies
     * @group marketing
     * @return void
     */
    public function test_allows_marketing_returns_false_when_general_consent_not_given(): void
    {
        // Establecer solo consentimiento específico sin general
        $_COOKIE['cookie_consent_marketing'] = '1';
        
        // Verificar que se requiere consentimiento general
        $this->assertFalse($this->cookieService->allowsMarketing());
    }

    /**
     * Test que verifica que allowsMarketing retorna false sin consentimiento específico
     * 
     * Verifica que se requiere consentimiento específico para marketing
     * además del consentimiento general.
     * 
     * @test
     * @group unit
     * @group cookies
     * @group marketing
     * @return void
     */
    public function test_allows_marketing_returns_false_when_marketing_consent_not_given(): void
    {
        // Establecer solo consentimiento general
        $_COOKIE[config('cookie-consent.cookie_name', 'laravel_cookie_consent')] = '1';
        
        // Verificar que se requiere consentimiento específico
        $this->assertFalse($this->cookieService->allowsMarketing());
    }

    /**
     * Test que verifica que allowsMarketing retorna true con ambos consentimientos
     * 
     * Verifica que se permite marketing cuando se tienen tanto el
     * consentimiento general como el específico para marketing.
     * 
     * @test
     * @group unit
     * @group cookies
     * @group marketing
     * @return void
     */
    public function test_allows_marketing_returns_true_when_both_consents_given(): void
    {
        // Establecer ambos consentimientos
        $_COOKIE[config('cookie-consent.cookie_name', 'laravel_cookie_consent')] = '1';
        $_COOKIE['cookie_consent_marketing'] = '1';
        
        // Verificar que se permite marketing
        $this->assertTrue($this->cookieService->allowsMarketing());
    }

    /**
     * Test que verifica que getConsentScript retorna el script correcto sin consentimiento
     * 
     * Verifica que se genera el script JavaScript correcto cuando no
     * hay consentimientos establecidos (solo cookies necesarias).
     * 
     * @test
     * @group unit
     * @group cookies
     * @group javascript
     * @return void
     */
    public function test_get_consent_script_returns_correct_script_with_no_consent(): void
    {
        // Script esperado sin consentimientos
        $expected = "<script>\nwindow.hasCookieConsent = {\n    necessary: true,\n    analytics: false,\n    marketing: false\n};\n</script>";
        
        // Verificar que se genera el script correcto
        $this->assertEquals($expected, $this->cookieService->getConsentScript());
    }

    /**
     * Test que verifica que getConsentScript retorna el script correcto con consentimiento analytics
     * 
     * Verifica que se genera el script JavaScript correcto cuando se
     * ha dado consentimiento para analytics.
     * 
     * @test
     * @group unit
     * @group cookies
     * @group javascript
     * @group analytics
     * @return void
     */
    public function test_get_consent_script_returns_correct_script_with_analytics_consent(): void
    {
        // Establecer consentimientos para analytics
        $_COOKIE[config('cookie-consent.cookie_name', 'laravel_cookie_consent')] = '1';
        $_COOKIE['cookie_consent_analytics'] = '1';
        
        // Script esperado con analytics habilitado
        $expected = "<script>\nwindow.hasCookieConsent = {\n    necessary: true,\n    analytics: true,\n    marketing: false\n};\n</script>";
        
        // Verificar que se genera el script correcto
        $this->assertEquals($expected, $this->cookieService->getConsentScript());
    }

    /**
     * Test que verifica que getConsentScript retorna el script correcto con consentimiento marketing
     * 
     * Verifica que se genera el script JavaScript correcto cuando se
     * ha dado consentimiento para marketing.
     * 
     * @test
     * @group unit
     * @group cookies
     * @group javascript
     * @group marketing
     * @return void
     */
    public function test_get_consent_script_returns_correct_script_with_marketing_consent(): void
    {
        // Establecer consentimientos para marketing
        $_COOKIE[config('cookie-consent.cookie_name', 'laravel_cookie_consent')] = '1';
        $_COOKIE['cookie_consent_marketing'] = '1';
        
        // Script esperado con marketing habilitado
        $expected = "<script>\nwindow.hasCookieConsent = {\n    necessary: true,\n    analytics: false,\n    marketing: true\n};\n</script>";
        
        // Verificar que se genera el script correcto
        $this->assertEquals($expected, $this->cookieService->getConsentScript());
    }

    /**
     * Test que verifica que getConsentScript retorna el script correcto con todos los consentimientos
     * 
     * Verifica que se genera el script JavaScript correcto cuando se
     * han dado todos los consentimientos posibles.
     * 
     * @test
     * @group unit
     * @group cookies
     * @group javascript
     * @return void
     */
    public function test_get_consent_script_returns_correct_script_with_all_consents(): void
    {
        // Establecer todos los consentimientos
        $_COOKIE[config('cookie-consent.cookie_name', 'laravel_cookie_consent')] = '1';
        $_COOKIE['cookie_consent_analytics'] = '1';
        $_COOKIE['cookie_consent_marketing'] = '1';
        
        // Script esperado con todos los consentimientos
        $expected = "<script>\nwindow.hasCookieConsent = {\n    necessary: true,\n    analytics: true,\n    marketing: true\n};\n</script>";
        
        // Verificar que se genera el script correcto
        $this->assertEquals($expected, $this->cookieService->getConsentScript());
    }

    /**
     * Test que simula el rechazo de cookies y verifica que no se establecen cookies no esenciales
     * 
     * Este test simula el comportamiento cuando un usuario rechaza las cookies
     * no esenciales y verifica que el sistema no permite el uso de cookies
     * de analytics o marketing.
     * 
     * @test
     * @group unit
     * @group cookies
     * @group rejection
     * @return void
     */
    public function test_cookie_rejection_prevents_non_essential_cookies(): void
    {
        // Simular rechazo: solo consentimiento general, pero no analytics ni marketing
        $_COOKIE[config('cookie-consent.cookie_name', 'laravel_cookie_consent')] = '1';
        $_COOKIE['cookie_consent_analytics'] = '0';
        $_COOKIE['cookie_consent_marketing'] = '0';
        
        // Verificar que se tiene consentimiento general
        $this->assertTrue($this->cookieService->hasConsent());
        
        // Verificar que no se permiten cookies no esenciales
        $this->assertFalse($this->cookieService->allowsAnalytics());
        $this->assertFalse($this->cookieService->allowsMarketing());
        
        // Verificar que el script JavaScript refleja el rechazo
        $script = $this->cookieService->getConsentScript();
        $this->assertStringContainsString('analytics: false', $script);
        $this->assertStringContainsString('marketing: false', $script);
        $this->assertStringContainsString('necessary: true', $script);
    }

    /**
     * Test que verifica el comportamiento cuando no hay ningún consentimiento
     * 
     * Simula el estado inicial antes de que el usuario haya tomado cualquier
     * decisión sobre cookies, verificando que no se permiten cookies
     * no esenciales por defecto.
     * 
     * @test
     * @group unit
     * @group cookies
     * @group default_state
     * @return void
     */
    public function test_no_consent_given_blocks_all_non_essential_cookies(): void
    {
        // No establecer ninguna cookie de consentimiento
        // (simula estado inicial)
        
        // Verificar que no hay consentimiento general
        $this->assertFalse($this->cookieService->hasConsent());
        
        // Verificar que no se permiten cookies no esenciales
        $this->assertFalse($this->cookieService->allowsAnalytics());
        $this->assertFalse($this->cookieService->allowsMarketing());
        
        // Verificar que el script JavaScript refleja la falta de consentimiento
        $script = $this->cookieService->getConsentScript();
        $this->assertStringContainsString('analytics: false', $script);
        $this->assertStringContainsString('marketing: false', $script);
        $this->assertStringContainsString('necessary: true', $script);
    }

    /**
     * Test que verifica el consentimiento granular - solo analytics
     * 
     * Simula el caso donde el usuario acepta solo cookies de analytics
     * pero rechaza las de marketing.
     * 
     * @test
     * @group unit
     * @group cookies
     * @group granular_consent
     * @return void
     */
    public function test_granular_consent_analytics_only(): void
    {
        // Establecer consentimientos granulares
        $_COOKIE[config('cookie-consent.cookie_name', 'laravel_cookie_consent')] = '1';
        $_COOKIE['cookie_consent_analytics'] = '1';
        $_COOKIE['cookie_consent_marketing'] = '0';
        
        // Verificar consentimiento general
        $this->assertTrue($this->cookieService->hasConsent());
        
        // Verificar consentimiento granular
        $this->assertTrue($this->cookieService->allowsAnalytics());
        $this->assertFalse($this->cookieService->allowsMarketing());
        
        // Verificar script JavaScript
        $script = $this->cookieService->getConsentScript();
        $this->assertStringContainsString('analytics: true', $script);
        $this->assertStringContainsString('marketing: false', $script);
        $this->assertStringContainsString('necessary: true', $script);
    }

    /**
     * Test que verifica el consentimiento granular - solo marketing
     * 
     * Simula el caso donde el usuario acepta solo cookies de marketing
     * pero rechaza las de analytics.
     * 
     * @test
     * @group unit
     * @group cookies
     * @group granular_consent
     * @return void
     */
    public function test_granular_consent_marketing_only(): void
    {
        // Establecer consentimientos granulares
        $_COOKIE[config('cookie-consent.cookie_name', 'laravel_cookie_consent')] = '1';
        $_COOKIE['cookie_consent_analytics'] = '0';
        $_COOKIE['cookie_consent_marketing'] = '1';
        
        // Verificar consentimiento general
        $this->assertTrue($this->cookieService->hasConsent());
        
        // Verificar consentimiento granular
        $this->assertFalse($this->cookieService->allowsAnalytics());
        $this->assertTrue($this->cookieService->allowsMarketing());
        
        // Verificar script JavaScript
        $script = $this->cookieService->getConsentScript();
        $this->assertStringContainsString('analytics: false', $script);
        $this->assertStringContainsString('marketing: true', $script);
        $this->assertStringContainsString('necessary: true', $script);
    }
}
