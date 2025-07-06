<?php

/**
 * Configuración Cookie Consent - Gestión de consentimiento de cookies
 * 
 * Este archivo configura el sistema de consentimiento de cookies del CMS
 * para cumplir con regulaciones como GDPR y CCPA. Define parámetros para
 * el diálogo de consentimiento, almacenamiento de preferencias y duración
 * de las cookies de consentimiento.
 * 
 * Funcionalidades configuradas:
 * - Habilitación/deshabilitación del diálogo de consentimiento
 * - Nombre de cookie para almacenar el consentimiento del usuario
 * - Duración de la cookie de consentimiento (20 años por defecto)
 * - Integración con variables de entorno para flexibilidad
 * 
 * Características técnicas:
 * - Configuración basada en variables de entorno
 * - Cookie de larga duración para evitar molestias al usuario
 * - Nombre de cookie específico para evitar conflictos
 * - Compatibilidad con regulaciones de privacidad internacionales
 * 
 * Variables de entorno relacionadas:
 * - COOKIE_CONSENT_ENABLED: Habilita/deshabilita el sistema
 * 
 * Casos de uso:
 * - Cumplimiento con GDPR (Reglamento General de Protección de Datos)
 * - Cumplimiento con CCPA (California Consumer Privacy Act)
 * - Gestión de consentimiento para cookies de tracking
 * - Configuración de políticas de privacidad
 * 
 * @package Config
 * @author Luis Cajigas
 * @version 1.0
 */
return [

    /*
     * Habilitar el diálogo de consentimiento de cookies.
     * 
     * Controla si se muestra el banner de consentimiento de cookies
     * a los usuarios. Puede ser deshabilitado en entornos de desarrollo
     * o para sitios que no requieren tracking.
     */
    'enabled' => env('COOKIE_CONSENT_ENABLED', true),

    /*
     * Nombre de la cookie de consentimiento.
     * 
     * Define el nombre de la cookie que almacena si el usuario
     * ha aceptado las condiciones de uso de cookies. Este nombre
     * debe ser único para evitar conflictos con otras aplicaciones.
     */
    'cookie_name' => 'laravel_cookie_consent',

    /*
     * Duración de la cookie de consentimiento en días.
     * 
     * Establece por cuánto tiempo se recordará el consentimiento
     * del usuario. Por defecto son 20 años (365 * 20) para evitar
     * mostrar el banner repetidamente al mismo usuario.
     */
    'cookie_lifetime' => 365 * 20,
];
