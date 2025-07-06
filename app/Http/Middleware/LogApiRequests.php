<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\ApiLog;
use Illuminate\Support\Facades\Log;
use App\Models\Setting;
use Laravel\Sanctum\PersonalAccessToken;

/**
 * Middleware LogApiRequests - Registro y auditoría de solicitudes a la API
 * 
 * Este middleware registra automáticamente todas las solicitudes realizadas
 * a los endpoints de la API REST del CMS, proporcionando auditoría completa,
 * análisis de uso y seguimiento de tokens de autenticación. Implementa
 * logging asíncrono para no afectar el rendimiento de las respuestas.
 * 
 * Funcionalidades principales:
 * - Registro automático de todas las solicitudes a la API
 * - Tracking de tokens de autenticación Sanctum
 * - Auditoría de usuarios y direcciones IP
 * - Logging de códigos de estado HTTP
 * - Verificación de estado de API habilitada/deshabilitada
 * - Manejo robusto de errores con logging detallado
 * - Procesamiento asíncrono mediante método terminate()
 * 
 * Características técnicas:
 * - Utiliza método terminate() para logging post-respuesta
 * - Integración completa con Laravel Sanctum
 * - Manejo de excepciones con logging detallado
 * - Verificación de rutas API mediante patrones
 * - Almacenamiento en tabla api_logs para análisis
 * - Logging de depuración para troubleshooting
 * 
 * Información registrada:
 * - Método HTTP (GET, POST, PUT, DELETE, etc.)
 * - Endpoint completo de la API
 * - Dirección IP del cliente
 * - Código de estado de respuesta HTTP
 * - ID del token de autenticación Sanctum
 * - ID del usuario autenticado
 * - Timestamp de la solicitud
 * 
 * Casos de uso:
 * - Auditoría de seguridad de la API
 * - Análisis de uso y patrones de acceso
 * - Debugging de problemas de autenticación
 * - Monitoreo de rendimiento de endpoints
 * - Compliance y trazabilidad de accesos
 * - Detección de uso anómalo o abusivo
 * 
 * @package App\Http\Middleware
 * @author Luis Cajigas
 * @version 1.0
 */
class LogApiRequests
{
    /**
     * Gestiona una petición entrante verificando el estado de la API.
     * 
     * Verifica si la API está globalmente habilitada antes de procesar
     * la solicitud. Si está deshabilitada, registra el intento de acceso
     * para auditoría y retorna error 503. Si está habilitada, permite
     * que la solicitud continúe normalmente.
     * 
     * Nota: El logging principal se realiza en el método terminate()
     * para no afectar el tiempo de respuesta al cliente.
     *
     * @param Request $request Solicitud HTTP entrante a la API
     * @param Closure $next Siguiente middleware en la cadena de ejecución
     * @return Response Respuesta HTTP o continuación al siguiente middleware
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Comprobar si la API está habilitada globalmente
        $apiEnabledSetting = Setting::where('key', 'api_enabled')->first();
        // Por defecto la API está habilitada si no se especifica lo contrario
        $apiEnabled = $apiEnabledSetting ? (bool) $apiEnabledSetting->value : true; 

        if (! $apiEnabled) {
            // Registrar intento de acceso a API deshabilitada para auditoría
            Log::warning('Intento de acceso a API deshabilitada', [
                'ip' => $request->ip(),
                'endpoint' => $request->path(),
                'method' => $request->method()
            ]);
            
            return response()->json(['message' => 'API is currently disabled.'], Response::HTTP_SERVICE_UNAVAILABLE);
        }

        // Continuar con la petición si la API está habilitada
        return $next($request);
    }

    /**
     * Gestiona tareas después de que la respuesta haya sido enviada al navegador.
     * 
     * Este método se ejecuta de forma asíncrona después de que la respuesta
     * HTTP ha sido enviada al cliente, permitiendo realizar el logging sin
     * afectar el tiempo de respuesta. Registra información completa de la
     * solicitud incluyendo autenticación, tokens y códigos de estado.
     * 
     * Proceso de logging:
     * 1. Verificar si la solicitud es a un endpoint de API
     * 2. Extraer información del token de autenticación Sanctum
     * 3. Obtener ID del usuario asociado al token
     * 4. Crear registro en tabla api_logs con toda la información
     * 5. Manejar errores con logging detallado para debugging
     * 
     * Información registrada:
     * - Método HTTP y endpoint completo
     * - Dirección IP del cliente
     * - Código de estado de la respuesta
     * - Token ID y User ID para trazabilidad
     * - Timestamp preciso de la solicitud
     *
     * @param Request $request Solicitud HTTP original
     * @param Response $response Respuesta HTTP generada
     * @return void
     */
    public function terminate(Request $request, Response $response): void
    {
        Log::debug('Petición API detectada', ['path' => $request->path()]);
        
        // Verificar si la petición es a un endpoint de la API
        if ($request->is('api/*') || $request->is('api/v1/*')) {
            try {
                // Registro de depuración para confirmar la ejecución del middleware
                Log::info('Iniciando registro de petición API', [
                    'path' => $request->path(),
                    'method' => $request->method()
                ]);
                
                // Obtener información del token y usuario autenticado
                $tokenId = $request->user('sanctum')?->currentAccessToken()?->id;
                $userId = null;
                
                // Si tenemos el ID del token, obtenemos el ID del usuario asociado
                if ($tokenId) {
                    $token = PersonalAccessToken::find($tokenId);
                    if ($token) {
                        $userId = $token->tokenable_id;
                    }
                }
                
                // Crear registro de la petición API en la base de datos
                ApiLog::create([
                    'method' => $request->method(),
                    'endpoint' => $request->path(),
                    'ip_address' => $request->ip(),
                    'status_code' => $response->getStatusCode(),
                    'token_id' => $tokenId,
                    'user_id' => $userId,
                    'requested_at' => now(),
                ]);
                
                // Registrar información de depuración sobre el token
                Log::debug('Petición API registrada correctamente', [
                    'token_id' => $tokenId,
                    'user_id' => $userId,
                    'token_details' => $tokenId ? 'Token encontrado' : 'Token no encontrado'
                ]);
            } catch (\Throwable $e) {
                Log::error('Error al crear entrada de registro API: ' . $e->getMessage(), [
                    'exception' => $e,
                    'request_details' => [
                        'method' => $request->method(),
                        'endpoint' => $request->path(),
                        'full_url' => $request->fullUrl(),
                        'ip' => $request->ip(),
                        'status' => $response->getStatusCode(),
                    ]
                ]);
                
                // Reporte detallado de errores de base de datos
                if ($e instanceof \Illuminate\Database\QueryException) {
                    Log::error('Error de base de datos en registro API: ' . $e->getMessage(), [
                        'sql' => $e->getSql() ?? 'SQL desconocido',
                        'bindings' => $e->getBindings() ?? []
                    ]);
                }
            }
        }
    }
}
