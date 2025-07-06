<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware SetLocale - Configuración automática de idioma de la aplicación
 * 
 * Este middleware establece automáticamente el idioma (locale) de la aplicación
 * basándose en las preferencias del usuario autenticado, la sesión activa o
 * la configuración por defecto. Proporciona soporte multiidioma transparente
 * para toda la aplicación del CMS.
 * 
 * Funcionalidades principales:
 * - Configuración automática de locale basada en preferencias de usuario
 * - Fallback a configuración de sesión para usuarios no autenticados
 * - Uso de locale por defecto cuando no hay preferencias específicas
 * - Aplicación transparente en todas las solicitudes HTTP
 * - Soporte para cambio dinámico de idioma durante la sesión
 * - Integración con sistema de localización de Laravel
 * 
 * Características técnicas:
 * - Utiliza Laravel App facade para configuración de locale
 * - Acceso a preferencias de usuario mediante Auth facade
 * - Gestión de sesión para usuarios no autenticados
 * - Configuración jerárquica con múltiples fallbacks
 * - Ejecución en cada solicitud para consistencia
 * - Compatible con todos los helpers de localización de Laravel
 * 
 * Jerarquía de preferencias:
 * 1. Preferencia guardada del usuario autenticado (preferred_locale)
 * 2. Configuración temporal de sesión (locale)
 * 3. Configuración por defecto de la aplicación (config/app.php)
 * 
 * Casos de uso:
 * - Personalización de idioma por usuario registrado
 * - Cambio temporal de idioma para visitantes
 * - Soporte multiidioma en panel de administración
 * - Localización de contenido del blog
 * - Internacionalización de mensajes del sistema
 * 
 * @package App\Http\Middleware
 * @author Luis Cajigas
 * @version 1.0
 */
class SetLocale
{
    /**
     * Maneja una solicitud entrante configurando el idioma de la aplicación.
     * 
     * Establece automáticamente el locale de Laravel siguiendo una jerarquía
     * de preferencias: usuario autenticado, sesión temporal y configuración
     * por defecto. Esto garantiza que toda la aplicación use el idioma
     * apropiado para cada usuario o visitante.
     * 
     * Proceso de configuración:
     * 1. Verificar si hay usuario autenticado con preferencia de idioma
     * 2. Si no, verificar configuración temporal en sesión
     * 3. Como último recurso, usar configuración por defecto de la app
     * 4. Aplicar el locale seleccionado a toda la aplicación
     * 
     * Efectos del locale configurado:
     * - Traducciones automáticas con __() y trans()
     * - Formato de fechas y números localizado
     * - Mensajes de validación en idioma apropiado
     * - Contenido del CMS en idioma seleccionado
     * 
     * @param Request $request Solicitud HTTP entrante
     * @param Closure $next Siguiente middleware en la cadena de ejecución
     * @return Response Respuesta HTTP con locale configurado
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Prioridad 1: Preferencia guardada del usuario autenticado
        if (Auth::check() && Auth::user()->preferred_locale) {
            App::setLocale(Auth::user()->preferred_locale);
        } 
        // Prioridad 2: Configuración temporal en sesión (para visitantes)
        elseif (Session::has('locale')) {
            App::setLocale(Session::get('locale'));
        } 
        // Prioridad 3: Configuración por defecto de la aplicación
        else {
            // Si no hay preferencia ni sesión, usar locale por defecto de config/app.php
            App::setLocale(config('app.locale'));
        }

        // Continuar con la ejecución con el locale configurado
        return $next($request);
    }
}
