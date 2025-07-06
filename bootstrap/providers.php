<?php

/**
 * Configuración de Service Providers del CMS-TFG
 * 
 * Este archivo define la lista de service providers personalizados que deben
 * ser registrados en la aplicación Laravel. Los providers son responsables
 * de registrar servicios, configuraciones y funcionalidades específicas
 * del CMS en el contenedor de servicios de Laravel.
 * 
 * Providers incluidos:
 * - AppServiceProvider: Configuraciones generales de la aplicación
 * - CookieConsentServiceProvider: Gestión de consentimiento de cookies
 * 
 * Funcionalidades proporcionadas:
 * - Configuración de servicios base de la aplicación
 * - Registro de bindings y singletons personalizados
 * - Configuración de políticas de privacidad y cookies
 * - Inicialización de servicios específicos del CMS
 * - Configuración de macros y extensiones de Laravel
 * 
 * Características técnicas:
 * - Carga automática durante el bootstrap de Laravel
 * - Integración con el ciclo de vida de la aplicación
 * - Soporte para configuración condicional de servicios
 * - Compatible con cache de configuración de Laravel
 * - Optimizado para rendimiento en producción
 * 
 * Casos de uso:
 * - Registro de servicios personalizados del CMS
 * - Configuración de funcionalidades específicas
 * - Inicialización de componentes del sistema
 * - Configuración de políticas de privacidad
 * - Extensión de funcionalidades base de Laravel
 * 
 * @package CMS-TFG
 * @author Luis Cajigas
 * @version 1.0
 */

return [
    /**
     * AppServiceProvider - Provider principal de la aplicación
     * 
     * Maneja la configuración general de la aplicación, registro de servicios
     * base, configuración de vistas, macros personalizadas y otras
     * funcionalidades fundamentales del CMS.
     */
    App\Providers\AppServiceProvider::class,
    
    /**
     * CookieConsentServiceProvider - Gestión de consentimiento de cookies
     * 
     * Proporciona funcionalidades para el manejo de consentimiento de cookies
     * según regulaciones GDPR/LOPD, incluyendo configuración de banners,
     * gestión de preferencias y cumplimiento legal.
     */
    App\Providers\CookieConsentServiceProvider::class,
];
