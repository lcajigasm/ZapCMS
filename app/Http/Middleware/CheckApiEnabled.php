<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Setting;

/**
 * Middleware CheckApiEnabled - Verificación de estado de la API
 * 
 * Este middleware verifica si la API REST del CMS está habilitada antes
 * de procesar cualquier solicitud a endpoints de la API. Proporciona un
 * mecanismo centralizado para habilitar/deshabilitar toda la API desde
 * el panel de administración sin necesidad de cambios en el código.
 * 
 * Funcionalidades principales:
 * - Verificación dinámica del estado de la API desde base de datos
 * - Bloqueo completo de acceso cuando la API está deshabilitada
 * - Respuesta HTTP 503 (Service Unavailable) para APIs deshabilitadas
 * - Configuración centralizada mediante tabla de settings
 * - Aplicación transparente a todas las rutas de API
 * 
 * Características técnicas:
 * - Consulta a tabla 'settings' con clave 'api_enabled'
 * - Política por defecto: API deshabilitada (seguridad first)
 * - Uso de abort() para terminación inmediata de solicitudes
 * - Respuesta estándar HTTP 503 para servicios no disponibles
 * - Ejecución antes de cualquier lógica de controlador
 * 
 * Configuración:
 * - Setting key: 'api_enabled'
 * - Valores: true (habilitada) / false (deshabilitada)
 * - Por defecto: false (deshabilitada por seguridad)
 * 
 * Casos de uso:
 * - Mantenimiento programado de la API
 * - Deshabilitación temporal por problemas de seguridad
 * - Control de acceso durante actualizaciones
 * - Gestión de carga del servidor
 * - Configuración de entornos de desarrollo/producción
 * 
 * @package App\Http\Middleware
 * @author Luis Cajigas
 * @version 1.0
 */
class CheckApiEnabled
{
    /**
     * Gestiona una petición entrante verificando si la API está habilitada.
     * 
     * Consulta la configuración de la aplicación para determinar si la API
     * está habilitada. Si está deshabilitada, termina inmediatamente la
     * solicitud con un error HTTP 503. Si está habilitada, permite que
     * la solicitud continúe al siguiente middleware o controlador.
     * 
     * Proceso de verificación:
     * 1. Consultar setting 'api_enabled' en base de datos
     * 2. Aplicar política por defecto (false) si no existe configuración
     * 3. Si API deshabilitada: abort con HTTP 503
     * 4. Si API habilitada: continuar con la solicitud
     * 
     * Respuesta para API deshabilitada:
     * - Código HTTP: 503 Service Unavailable
     * - Mensaje: "API is currently disabled."
     * - Terminación inmediata sin procesamiento adicional
     *
     * @param Request $request Solicitud HTTP entrante a la API
     * @param Closure $next Siguiente middleware en la cadena de ejecución
     * @return Response Respuesta HTTP o continuación al siguiente middleware
     * @throws \Symfony\Component\HttpKernel\Exception\HttpException Si API deshabilitada
     */
    public function handle(Request $request, Closure $next): Response
    {
        $apiEnabledSetting = Setting::where('key', 'api_enabled')->first();
        $apiEnabled = $apiEnabledSetting ? (bool) $apiEnabledSetting->value : false; 

        if (! $apiEnabled) {
            abort(Response::HTTP_SERVICE_UNAVAILABLE, 'API is currently disabled.');
        }

        return $next($request);
    }
}
