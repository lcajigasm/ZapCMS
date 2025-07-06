<?php

declare(strict_types=1);

namespace App\Services;

/**
 * Servicio CookieConsentService - Gestión de consentimiento de cookies GDPR
 * 
 * Este servicio maneja la verificación y gestión del consentimiento de cookies
 * según las regulaciones GDPR. Proporciona métodos para verificar diferentes
 * tipos de consentimiento y generar scripts JavaScript para control de
 * terceros basado en las preferencias del usuario.
 * 
 * Funcionalidades principales:
 * - Verificación de consentimiento general de cookies
 * - Control granular de cookies de analytics y marketing
 * - Generación de scripts JavaScript para control de terceros
 * - Cumplimiento con regulaciones GDPR y CCPA
 * - Integración con configuración de cookie-consent
 * - Verificación segura de cookies del navegador
 * 
 * Características técnicas:
 * - Strict types habilitado para mayor seguridad
 * - Verificación directa de $_COOKIE para mejor rendimiento
 * - Configuración flexible mediante config('cookie-consent')
 * - Generación de JavaScript seguro sin XSS
 * - Valores booleanos explícitos para control de terceros
 * 
 * Tipos de cookies gestionadas:
 * - Necesarias: Siempre permitidas (funcionalidad básica)
 * - Analytics: Requieren consentimiento específico
 * - Marketing: Requieren consentimiento específico
 * 
 * Casos de uso:
 * - Verificación antes de cargar Google Analytics
 * - Control de scripts de marketing y publicidad
 * - Cumplimiento legal en sitios web europeos
 * - Gestión de preferencias de privacidad del usuario
 * - Integración con banners de consentimiento
 * 
 * @package App\Services
 * @author Luis Cajigas
 * @version 1.0
 */
class CookieConsentService
{
    /**
     * Verifica si el usuario ha dado consentimiento general para cookies.
     * 
     * Comprueba la existencia y valor de la cookie principal de consentimiento
     * configurada en el sistema. Esta verificación es la base para todos los
     * demás tipos de consentimiento específicos.
     * 
     * @return bool True si el usuario ha dado consentimiento general
     */
    public function hasConsent(): bool
    {
        return isset($_COOKIE[config('cookie-consent.cookie_name', 'laravel_cookie_consent')]) &&
               $_COOKIE[config('cookie-consent.cookie_name', 'laravel_cookie_consent')] === '1';
    }

    /**
     * Verifica si el usuario permite cookies de analytics.
     * 
     * Comprueba tanto el consentimiento general como el consentimiento específico
     * para cookies de analytics. Esto permite cargar scripts como Google Analytics
     * solo cuando el usuario ha dado permiso explícito.
     * 
     * @return bool True si se permiten cookies de analytics
     */
    public function allowsAnalytics(): bool
    {
        // Solo permitir analytics si hay consentimiento general y específico para analytics
        return $this->hasConsent() && 
               isset($_COOKIE['cookie_consent_analytics']) && 
               $_COOKIE['cookie_consent_analytics'] === '1';
    }

    /**
     * Verifica si el usuario permite cookies de marketing.
     * 
     * Comprueba tanto el consentimiento general como el consentimiento específico
     * para cookies de marketing. Esto permite cargar scripts de publicidad y
     * remarketing solo cuando el usuario ha dado permiso explícito.
     * 
     * @return bool True si se permiten cookies de marketing
     */
    public function allowsMarketing(): bool
    {
        // Solo permitir marketing si hay consentimiento general y específico para marketing
        return $this->hasConsent() && 
               isset($_COOKIE['cookie_consent_marketing']) && 
               $_COOKIE['cookie_consent_marketing'] === '1';
    }

    /**
     * Genera código JavaScript para controlar scripts de terceros basado en consentimiento.
     * 
     * Crea un script JavaScript que define un objeto global con el estado actual
     * del consentimiento. Este objeto puede ser usado por otros scripts para
     * determinar si deben ejecutarse o no, proporcionando control granular
     * sobre la carga de recursos de terceros.
     * 
     * El objeto generado incluye:
     * - necessary: Siempre true (cookies esenciales)
     * - analytics: Basado en consentimiento específico
     * - marketing: Basado en consentimiento específico
     * 
     * @return string Código JavaScript seguro para insertar en el HTML
     */
    public function getConsentScript(): string
    {
        // Valores seguros para el script
        $allowsAnalytics = $this->allowsAnalytics();
        $allowsMarketing = $this->allowsMarketing();
        
        // Construir el script con variables simples
        return "<script>\n" .
               "window.hasCookieConsent = {\n" .
               "    necessary: true,\n" .
               "    analytics: " . ($allowsAnalytics ? "true" : "false") . ",\n" .
               "    marketing: " . ($allowsMarketing ? "true" : "false") . "\n" .
               "};\n" .
               "</script>";
    }
}
