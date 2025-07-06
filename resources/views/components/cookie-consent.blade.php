{{--
============================================================================
Componente Consentimiento de Cookies - ZapCMS
============================================================================

Este componente implementa un banner de consentimiento de cookies conforme
al RGPD y otras regulaciones de privacidad. Permite a los usuarios gestionar
sus preferencias de cookies con opciones granulares para diferentes tipos
de cookies (necesarias, analíticas, marketing).

Funcionalidades principales:
- Banner de consentimiento RGPD compliant
- Gestión granular de tipos de cookies
- Persistencia de preferencias en cookies
- Configuración detallada opcional
- Botones de aceptar todo/rechazar/configurar
- Exclusión automática del área de administración

Tipos de cookies gestionadas:
- Necesarias: Siempre activas (funcionalidad básica)
- Analíticas: Opcional (Google Analytics, métricas)
- Marketing: Opcional (publicidad, remarketing)

Características técnicas:
- Alpine.js para interactividad
- Renderizado condicional según configuración
- LocalStorage para persistencia
- Responsive design completo
- Soporte para modo oscuro
- Internacionalización completa

Estados del componente:
- Oculto: Si ya se dio consentimiento
- Banner simple: Vista inicial con opciones básicas
- Configuración detallada: Panel expandido con opciones granulares
- Guardado: Después de seleccionar preferencias

Configuración disponible:
- cookie-consent.enabled: Habilitar/deshabilitar el banner
- cookie-consent.cookie_name: Nombre de la cookie de consentimiento
- cookie-consent.cookie_lifetime: Duración de las cookies en días

Funciones JavaScript:
- saveCookieConsent(): Guarda las preferencias seleccionadas
- acceptAll(): Acepta todas las cookies
- acceptNecessary(): Solo acepta cookies necesarias
- showSettings: Toggle para mostrar configuración detallada

Casos de uso:
- Cumplimiento RGPD en sitios web
- Gestión de privacidad de usuarios
- Control de cookies de terceros
- Configuración de herramientas analíticas
- Compliance con regulaciones locales

Integración con el sistema:
- Configuración en config/cookie-consent.php
- Traducciones en lang/*/cookie-consent.php
- Exclusión automática del admin
- Enlace a política de cookies

Responsive design:
- Layout adaptativo móvil/desktop
- Botones optimizados para touch
- Texto legible en pantallas pequeñas
- Panel de configuración responsive

Accesibilidad:
- Role dialog para lectores de pantalla
- Labels descriptivos para checkboxes
- Contraste adecuado en ambos temas
- Navegación por teclado funcional

@package resources/views/components
@author Luis Cajigas
@version 1.0
@framework Alpine.js, Tailwind CSS
@compliance RGPD, CCPA compatible
============================================================================
--}}

@if(config('cookie-consent.enabled', true) && !str_starts_with(request()->path(), 'admin'))
<!-- Cookie Consent Banner - HTML5 Compliant -->
<div
    id="cookie-consent-banner"
    class="fixed bottom-0 left-0 right-0 z-50 py-1.5 sm:py-0 px-4 flex flex-row items-center justify-center bg-white dark:bg-gray-800 shadow-lg w-full m-0 border-t border-gray-200 dark:border-gray-700"
    role="dialog"
    aria-labelledby="cookie-consent-title"
    style="display: none;"
    data-cookie-name="{{ config('cookie-consent.cookie_name', 'laravel_cookie_consent') }}"
    data-max-age="{{ config('cookie-consent.cookie_lifetime', 365 * 20) * 86400 }}"
>
    <div class="container mx-auto flex flex-col sm:flex-row justify-between items-center max-w-4xl gap-2 py-2 px-1">
        <p id="cookie-consent-title" class="text-xs text-gray-700 dark:text-gray-300 m-0 max-w-2xl leading-tight text-center sm:text-left mb-2 sm:mb-0">
            <span class="font-semibold mr-1">{{ __('cookie-consent.alert_title') }}:</span>
            {{ __('cookie-consent.alert_text') }}
            <a href="{{ route('cookies.policy') }}" class="text-indigo-600 dark:text-indigo-400 hover:underline ml-1">{{ __('cookie-consent.alert_info') }}</a>
        </p>
        
        <div class="flex flex-row space-x-3 flex-shrink-0 items-center justify-center w-full sm:w-auto sm:ml-2">
            <!-- Simple Buttons Container -->
            <div id="simple-buttons" class="flex flex-row space-x-3">
                <!-- Botón Rechazar -->
                <button 
                    id="refuse-btn"
                    class="px-2 py-0.5 text-xs font-medium text-gray-800 bg-gray-200 rounded hover:bg-gray-300 focus:outline-none dark:bg-gray-600 dark:text-white dark:hover:bg-gray-500 border border-gray-300 dark:border-gray-500"
                >
                    {{ __('cookie-consent.alert_refuse') }}
                </button>
                
                <!-- Botón Aceptar Todas -->
                <button 
                    id="accept-all-btn"
                    class="px-2 py-0.5 text-xs font-medium text-white bg-indigo-600 rounded hover:bg-indigo-700 focus:outline-none dark:bg-indigo-700 dark:hover:bg-indigo-800"
                >
                    {{ __('cookie-consent.alert_accept') }}
                </button>
                
                <!-- Botón Configuración -->
                <button 
                    id="settings-btn"
                    class="px-2 py-0.5 text-xs font-medium text-gray-600 bg-gray-100 rounded hover:bg-gray-200 focus:outline-none dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600 border border-gray-200 dark:border-gray-600"
                >
                    {{ __('cookie-consent.alert_settings') }}
                </button>
            </div>

            <!-- Settings Panel -->
            <div id="settings-panel" class="bg-white dark:bg-gray-800 p-3 rounded shadow-lg space-y-2 max-w-lg" style="display: none;">
                <h4 class="text-base font-medium text-gray-900 dark:text-white">{{ __('cookie-consent.alert_settings') }}</h4>
                
                <!-- Cookies Options -->
                <div class="space-y-1 text-xs">
                    <div class="flex items-center justify-between py-1 border-b border-gray-100 dark:border-gray-700">
                        <div class="pr-2">
                            <h5 class="font-medium text-gray-900 dark:text-white text-xs">{{ __('cookie-consent.alert_necessary_title') }}</h5>
                            <p class="text-xs text-gray-600 dark:text-gray-400">{{ __('cookie-consent.alert_necessary_text') }}</p>
                        </div>
                        <div class="flex items-center">
                            <input type="checkbox" id="necessary-cookies" disabled checked class="h-3 w-3 text-indigo-600 border-gray-300 rounded">
                        </div>
                    </div>
                
                    <div class="flex items-center justify-between py-1 border-b border-gray-100 dark:border-gray-700">
                        <div class="pr-2">
                            <h5 class="font-medium text-gray-900 dark:text-white text-xs">{{ __('cookie-consent.alert_analytics_title') }}</h5>
                            <p class="text-xs text-gray-600 dark:text-gray-400">{{ __('cookie-consent.alert_analytics_text') }}</p>
                        </div>
                        <div class="flex items-center">
                            <input type="checkbox" id="analytics-cookies" class="h-3 w-3 text-indigo-600 border-gray-300 rounded">
                        </div>
                    </div>
                
                    <div class="flex items-center justify-between py-1">
                        <div class="pr-2">
                            <h5 class="font-medium text-gray-900 dark:text-white text-xs">{{ __('cookie-consent.alert_marketing_title') }}</h5>
                            <p class="text-xs text-gray-600 dark:text-gray-400">{{ __('cookie-consent.alert_marketing_text') }}</p>
                        </div>
                        <div class="flex items-center">
                            <input type="checkbox" id="marketing-cookies" class="h-3 w-3 text-indigo-600 border-gray-300 rounded">
                        </div>
                    </div>
                </div>
                
                <div class="flex justify-end space-x-2">
                    <button 
                        id="close-settings-btn"
                        class="px-3 py-1 text-xs font-semibold text-gray-800 bg-gray-200 rounded hover:bg-gray-300 focus:outline-none dark:bg-gray-600 dark:text-white dark:hover:bg-gray-500 border border-gray-300 dark:border-gray-500"
                    >
                        {{ __('cookie-consent.alert_refuse') }}
                    </button>
                    <button 
                        id="accept-all-settings-btn"
                        class="px-3 py-1 text-xs font-semibold text-white bg-indigo-600 rounded hover:bg-indigo-700 focus:outline-none dark:bg-indigo-700 dark:hover:bg-indigo-800"
                    >
                        {{ __('cookie-consent.alert_accept_all') }}
                    </button>
                    <button 
                        id="save-settings-btn"
                        class="px-3 py-1 text-xs font-semibold text-white bg-indigo-500 rounded hover:bg-indigo-600 focus:outline-none dark:bg-indigo-700 dark:hover:bg-indigo-800"
                    >
                        {{ __('cookie-consent.alert_save') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript for Cookie Consent - HTML5 Compatible -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const banner = document.getElementById('cookie-consent-banner');
    
    // Configuration from data attributes
    const cookieName = banner.dataset.cookieName;
    const maxAge = banner.dataset.maxAge;
    const simpleButtons = document.getElementById('simple-buttons');
    const settingsPanel = document.getElementById('settings-panel');
    const settingsBtn = document.getElementById('settings-btn');
    const closeSettingsBtn = document.getElementById('close-settings-btn');
    const refuseBtn = document.getElementById('refuse-btn');
    const acceptAllBtn = document.getElementById('accept-all-btn');
    const acceptAllSettingsBtn = document.getElementById('accept-all-settings-btn');
    const saveSettingsBtn = document.getElementById('save-settings-btn');
    const analyticsCheckbox = document.getElementById('analytics-cookies');
    const marketingCheckbox = document.getElementById('marketing-cookies');

    // Cookie consent state
    let cookieConsent = {
        necessary: true,
        analytics: false,
        marketing: false
    };

    // Lista de cookies no esenciales
    const nonEssentialCookies = [
        '_ga', '_ga_', '_gid', '_gat', '_gtag', '_gac_', '_gat_gtag_',
        '_fbp', '_fbc', 'fr',
        '__utma', '__utmb', '__utmc', '__utmz', '__utmv',
        '_hjSessionUser_', '_hjSession_', '_hjIncludedInSessionSample_',
        'VISITOR_INFO1_LIVE', 'YSC',
        'IDE', 'DSID', 'NID',
        '_ceg.s', '_ceg.u',
        '__hstc', '__hssc', '__hssrc', 'hubspotutk',
        'intercom-id', 'intercom-session'
    ];

    // Función para verificar si existe una cookie
    function checkCookieExists(name) {
        return document.cookie.split(';').some(cookie => {
            return cookie.trim().startsWith(name + '=');
        });
    }

    // Función para eliminar cookies específicas
    function deleteCookie(name, path = '/', domain = '') {
        let cookieString = name + '=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=' + path + ';';
        if (domain) {
            cookieString += ' domain=' + domain + ';';
        }
        document.cookie = cookieString;
        
        if (domain) {
            document.cookie = name + '=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=' + path + ';';
        }
    }

    // Función para limpiar cookies no esenciales
    function clearNonEssentialCookies() {
        console.log('Eliminando cookies no esenciales...');
        
        const allCookies = document.cookie.split(';');
        
        nonEssentialCookies.forEach(cookieName => {
            deleteCookie(cookieName);
            deleteCookie(cookieName, '/', '.' + window.location.hostname);
        });
        
        allCookies.forEach(cookie => {
            const cookieName = cookie.split('=')[0].trim();
            
            const patterns = [
                /^_ga/, /^_gid/, /^_gat/, /^_gtag/, /^_gac/,
                /^_fbp/, /^_fbc/, /^fr/,
                /^__utm/, /^_dc_gtm/,
                /^_hj/, /^hotjar/,
                /^_ceg/, /^ceg/,
                /^__hs/, /^hubspot/,
                /^intercom/,
                /^_ym/, /^yandex/,
                /^_at/, /^addthis/,
                /^_pinterest/, /^_pin/,
                /^_twitter/, /^_tw/,
                /^linkedin/, /^li_/,
            ];
            
            const isNonEssential = patterns.some(pattern => pattern.test(cookieName)) &&
                                 ![cookieName, 
                                   'cookie_consent_analytics', 'cookie_consent_marketing',
                                   'XSRF-TOKEN', 'laravel_session', 'darkMode'].includes(cookieName);
            
            if (isNonEssential) {
                deleteCookie(cookieName);
                deleteCookie(cookieName, '/', '.' + window.location.hostname);
                console.log('Eliminada cookie no esencial:', cookieName);
            }
        });
        
        console.log('Limpieza de cookies no esenciales completada');
        clearThirdPartyStorage();
    }

    // Función para limpiar localStorage y sessionStorage
    function clearThirdPartyStorage() {
        try {
            const thirdPartyPatterns = [
                /^_ga/, /^_gid/, /^ga:/, /^gat:/, /^gtag:/, /^gtm:/,
                /^_fbp/, /^_fbc/, /^fbm_/,
                /^_hj/, /^hjSession/, /^hjUser/,
                /^_ceg/, /^crazyegg/,
                /^hs-/, /^hubspot/, /^__hs/,
                /^intercom/, /^IC_/,
                /^_ym/, /^yandex/,
                /^_pinterest/, /^pinterest/,
                /^twitter/, /^tw_/,
                /^li_/, /^linkedin/,
                /^__utmt/, /^__utma/, /^__utmb/, /^__utmc/, /^__utmz/, /^__utmv/
            ];
            
            const localStorageKeys = Object.keys(localStorage);
            localStorageKeys.forEach(key => {
                const shouldRemove = thirdPartyPatterns.some(pattern => pattern.test(key)) &&
                                   !['darkMode', 'theme', 'language', 'user-preferences'].includes(key);
                
                if (shouldRemove) {
                    localStorage.removeItem(key);
                    console.log('Eliminado de localStorage:', key);
                }
            });
            
            const sessionStorageKeys = Object.keys(sessionStorage);
            sessionStorageKeys.forEach(key => {
                const shouldRemove = thirdPartyPatterns.some(pattern => pattern.test(key)) &&
                                   !['navigation', 'scroll-position', 'form-data'].includes(key);
                
                if (shouldRemove) {
                    sessionStorage.removeItem(key);
                    console.log('Eliminado de sessionStorage:', key);
                }
            });
            
            console.log('Limpieza de almacenamiento local completada');
        } catch (error) {
            console.log('Error al limpiar almacenamiento local:', error);
        }
    }

    // Función para guardar el consentimiento
    function saveCookieConsent() {
        if (!cookieConsent.analytics || !cookieConsent.marketing) {
            clearNonEssentialCookies();
        }
        
        document.cookie = cookieName + '=1;max-age=' + maxAge + ';path=/;samesite=lax';
        document.cookie = 'cookie_consent_analytics=' + (cookieConsent.analytics ? '1' : '0') + ';max-age=' + maxAge + ';path=/;samesite=lax';
        document.cookie = 'cookie_consent_marketing=' + (cookieConsent.marketing ? '1' : '0') + ';max-age=' + maxAge + ';path=/;samesite=lax';
        
        console.log('Consentimiento guardado:', cookieConsent);
        banner.style.display = 'none';
    }

    // Función para aceptar todas las cookies
    function acceptAll() {
        cookieConsent.necessary = true;
        cookieConsent.analytics = true;
        cookieConsent.marketing = true;
        saveCookieConsent();
    }

    // Función para aceptar solo cookies necesarias
    function acceptNecessary() {
        console.log('Usuario rechazó cookies no esenciales');
        
        cookieConsent.necessary = true;
        cookieConsent.analytics = false;
        cookieConsent.marketing = false;
        
        clearNonEssentialCookies();
        saveCookieConsent();
    }

    // Función para mostrar configuración
    function showSettings() {
        simpleButtons.style.display = 'none';
        settingsPanel.style.display = 'block';
    }

    // Función para ocultar configuración
    function hideSettings() {
        simpleButtons.style.display = 'flex';
        settingsPanel.style.display = 'none';
    }

    // Event listeners
    settingsBtn.addEventListener('click', showSettings);
    closeSettingsBtn.addEventListener('click', hideSettings);
    refuseBtn.addEventListener('click', acceptNecessary);
    acceptAllBtn.addEventListener('click', acceptAll);
    acceptAllSettingsBtn.addEventListener('click', acceptAll);
    
    saveSettingsBtn.addEventListener('click', function() {
        cookieConsent.analytics = analyticsCheckbox.checked;
        cookieConsent.marketing = marketingCheckbox.checked;
        saveCookieConsent();
    });

    // Verificar si ya se dio consentimiento al cargar
    const hasConsent = checkCookieExists(cookieName);
    if (!hasConsent) {
        banner.style.display = 'flex';
    }
    
    console.log('Cookie consent check:', {
        cookies: document.cookie,
        hasConsent: hasConsent,
        shouldShow: !hasConsent
    });
});
</script>
@endif
