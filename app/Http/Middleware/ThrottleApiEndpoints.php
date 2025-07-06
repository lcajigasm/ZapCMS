<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Cache\RateLimiting\Limit;

/**
 * Middleware para limitar la velocidad de solicitudes a endpoints de la API.
 * 
 * Este middleware implementa rate limiting personalizado para diferentes tipos de endpoints,
 * aplicando límites específicos según el tipo de ruta y el estado de autenticación del usuario.
 * Utiliza el sistema de rate limiting de Laravel para controlar el número de solicitudes
 * por usuario/IP en un período de tiempo determinado.
 * 
 * Características principales:
 * - Límites diferenciados por tipo de endpoint (auth, API, admin)
 * - Identificación por usuario autenticado o IP
 * - Cabeceras HTTP estándar de rate limiting
 * - Respuestas personalizadas para JSON y web
 * 
 * @package App\Http\Middleware
 * @author Sistema CMS TFG
 * @version 1.0.0
 */
class ThrottleApiEndpoints
{
    /**
     * Gestionar una solicitud entrante aplicando rate limiting.
     * 
     * Este método es el punto de entrada principal del middleware. Verifica si la solicitud
     * excede los límites establecidos y, en caso contrario, permite que continúe mientras
     * registra el intento y añade las cabeceras apropiadas a la respuesta.
     * 
     * Flujo de ejecución:
     * 1. Resuelve la clave única para el rate limiting
     * 2. Obtiene los límites específicos para el endpoint
     * 3. Verifica si se han excedido los límites
     * 4. Registra el intento actual
     * 5. Procesa la solicitud
     * 6. Añade cabeceras de rate limiting a la respuesta
     *
     * @param Request $request La solicitud HTTP entrante
     * @param Closure $next El siguiente middleware en la cadena
     * @return Response La respuesta HTTP, ya sea de error por límite excedido o la respuesta normal con cabeceras
     * 
     * @throws \Illuminate\Http\Exceptions\ThrottleRequestsException Cuando se exceden los límites
     * 
     * @example
     * // El middleware se aplica automáticamente en las rutas configuradas
     * // Ejemplo de respuesta con cabeceras:
     * // X-RateLimit-Limit: 60
     * // X-RateLimit-Remaining: 45
     * // X-RateLimit-Reset: 1640995200
     */
    public function handle(Request $request, Closure $next): Response
    {
        $key = $this->resolveRequestKey($request);
        $maxAttempts = $this->getMaxAttempts($request);
        $decayMinutes = $this->getDecayMinutes($request);
        
        if (RateLimiter::tooManyAttempts($key, $maxAttempts)) {
            return $this->buildResponse($request, $maxAttempts);
        }
        
        RateLimiter::hit($key, $decayMinutes * 60);
        
        $response = $next($request);
        
        return $this->addHeaders(
            $response,
            $maxAttempts,
            RateLimiter::attempts($key),
            RateLimiter::availableIn($key)
        );
    }
    
    /**
     * Resolver la clave única para el rate limiting.
     * 
     * Genera una clave única que identifica de forma unívoca cada combinación de
     * usuario/IP y ruta para el sistema de rate limiting. La clave incluye:
     * - Prefijo 'throttle'
     * - Nombre de la ruta o path
     * - Identificador del usuario (ID) o IP del cliente
     * 
     * Esto permite aplicar límites independientes por usuario y por ruta,
     * evitando que un usuario consuma el límite de otro o que diferentes
     * endpoints compartan el mismo contador.
     *
     * @param Request $request La solicitud HTTP para la cual generar la clave
     * @return string Clave única en formato 'throttle:ruta:tipo:identificador'
     * 
     * @example
     * // Para usuario autenticado:
     * // "throttle:api.users.index:user:123"
     * // Para usuario no autenticado:
     * // "throttle:api.users.index:ip:192.168.1.1"
     */
    protected function resolveRequestKey(Request $request): string
    {
        $user = $request->user();
        $route = $request->route()?->getName() ?: $request->path();
        
        if ($user) {
            return 'throttle:' . $route . ':user:' . $user->id;
        }
        
        return 'throttle:' . $route . ':ip:' . $request->ip();
    }
    
    /**
     * Obtener el número máximo de intentos según el tipo de endpoint.
     * 
     * Define límites específicos para diferentes tipos de endpoints basándose en
     * su criticidad y uso esperado. Los endpoints de autenticación tienen límites
     * más restrictivos para prevenir ataques de fuerza bruta, mientras que los
     * endpoints de API tienen límites más permisivos para usuarios autenticados.
     * 
     * Límites establecidos basados en mejores prácticas de seguridad:
     * - Login: 5 intentos (prevención de fuerza bruta)
     * - Registro: 3 intentos (prevención de spam de cuentas)
     * - Recuperación de contraseña: 3 intentos (prevención de abuso de email)
     * - API autenticada: 60 intentos (uso normal de aplicaciones)
     * - API no autenticada: 30 intentos (acceso limitado público)
     * - Administración: 120 intentos (operaciones intensivas del panel)
     * - Por defecto: 60 intentos (balance entre seguridad y usabilidad)
     *
     * @param Request $request La solicitud HTTP para determinar el tipo de endpoint
     * @return int Número máximo de intentos permitidos en el período de tiempo
     * 
     * @example
     * // Para endpoint de login: 5 intentos
     * // Para API con usuario autenticado: 60 intentos
     * // Para API sin autenticar: 30 intentos
     */
    protected function getMaxAttempts(Request $request): int
    {
        $route = $request->route()?->getName();
        
        // Endpoints de autenticación
        if ($route === 'login' || $request->is('login')) {
            return 5; // Límite estricto para prevenir ataques de fuerza bruta
        }
        
        if ($route === 'register' || $request->is('register')) {
            return 3; // Límite muy estricto para prevenir creación masiva de cuentas
        }
        
        if ($route === 'password.email' || $request->is('forgot-password')) {
            return 3; // Límite estricto para prevenir spam de emails
        }
        
        // Endpoints de API
        if ($request->is('api/*') || $request->is('api/v1/*')) {
            // Si el usuario está autenticado, permitir más solicitudes
            if ($request->user()) {
                return 60; // Límite razonable para uso normal de aplicaciones
            }
            return 30; // Límite más restrictivo para acceso público no autenticado
        }
        
        // Endpoints de administración
        if ($request->is('admin/*')) {
            return 120; // Límite alto para operaciones administrativas complejas
        }
        
        // Límite por defecto para rutas no categorizadas
        return 60;
    }
    
    /**
     * Obtener el tiempo de decaimiento en minutos.
     * 
     * Define el período de tiempo después del cual se restablecen los contadores
     * de rate limiting. Diferentes tipos de endpoints pueden tener diferentes
     * períodos de restablecimiento según su criticidad:
     * 
     * - Endpoints críticos (registro, recuperación): 60 minutos
     * - Endpoints normales: 1 minuto
     * 
     * Un período más largo para endpoints críticos proporciona mayor protección
     * contra ataques sostenidos, mientras que períodos cortos para endpoints
     * normales permiten una experiencia de usuario más fluida.
     * 
     * Valores establecidos:
     * - 60 minutos para registro y recuperación: Disuade intentos repetidos de abuso
     * - 1 minuto para otros endpoints: Permite recuperación rápida de errores legítimos
     *
     * @param Request $request La solicitud HTTP para determinar el período de decaimiento
     * @return int Tiempo en minutos después del cual se restablecen los límites
     * 
     * @example
     * // Para registro: 60 minutos de bloqueo
     * // Para API normal: 1 minuto de bloqueo
     */
    protected function getDecayMinutes(Request $request): int
    {
        $route = $request->route()?->getName();
        
        // Para registro y recuperación de contraseña
        if ($route === 'register' || $route === 'password.email' || 
            $request->is('register') || $request->is('forgot-password')) {
            return 60; // Período largo para disuadir abusos en endpoints críticos
        }
        
        // Período corto por defecto para mantener buena experiencia de usuario
        return 1;
    }
    
    /**
     * Construir la respuesta de error cuando se excede el límite.
     * 
     * Genera una respuesta HTTP 429 (Too Many Requests) cuando un cliente excede
     * los límites de rate limiting. La respuesta incluye información sobre cuándo
     * puede volver a intentar la solicitud y se adapta al tipo de cliente:
     * 
     * - Para solicitudes AJAX/API: Respuesta JSON con mensaje y tiempo de espera
     * - Para solicitudes web: Redirección con errores y datos de entrada preservados
     * 
     * La respuesta incluye mensajes localizados y información precisa sobre el
     * tiempo de espera requerido antes del próximo intento.
     *
     * @param Request $request La solicitud que excedió los límites
     * @param int $maxAttempts El número máximo de intentos permitidos
     * @return Response Respuesta HTTP 429 con información del error y tiempo de espera
     * 
     * @example
     * // Respuesta JSON para API:
     * // {
     * //   "message": "Demasiados intentos. Inténtalo de nuevo en 60 segundos.",
     * //   "retry_after": 60
     * // }
     * 
     * // Para web: redirección con error en sesión
     */
    protected function buildResponse(Request $request, int $maxAttempts): Response
    {
        $key = $this->resolveRequestKey($request);
        $retryAfter = RateLimiter::availableIn($key);
        
        $message = __('auth.throttle', [
            'seconds' => $retryAfter,
            'minutes' => ceil($retryAfter / 60),
        ]);
        
        if ($request->expectsJson()) {
            return response()->json([
                'message' => $message,
                'retry_after' => $retryAfter,
            ], 429);
        }
        
        return back()
            ->withInput()
            ->withErrors(['throttle' => $message])
            ->with('retry_after', $retryAfter);
    }
    
    /**
     * Añadir las cabeceras de rate limit a la respuesta.
     * 
     * Añade cabeceras HTTP estándar de rate limiting a todas las respuestas exitosas
     * para informar a los clientes sobre su estado actual de límites. Las cabeceras
     * incluyen:
     * 
     * - X-RateLimit-Limit: Número máximo de solicitudes permitidas
     * - X-RateLimit-Remaining: Número de solicitudes restantes en el período actual
     * - Retry-After: Segundos hasta que se restablezcan los límites (solo si aplicable)
     * - X-RateLimit-Reset: Timestamp Unix cuando se restablecerán los límites
     * 
     * Estas cabeceras permiten a los clientes implementar lógica de reintento
     * inteligente y mostrar información útil a los usuarios sobre su estado de límites.
     *
     * @param Response $response La respuesta HTTP a la cual añadir las cabeceras
     * @param int $maxAttempts Número máximo de intentos permitidos
     * @param int $remainingAttempts Número de intentos ya realizados
     * @param int|null $retryAfter Segundos hasta el restablecimiento (opcional)
     * @return Response La respuesta con las cabeceras de rate limiting añadidas
     * 
     * @example
     * // Cabeceras añadidas:
     * // X-RateLimit-Limit: 60
     * // X-RateLimit-Remaining: 45
     * // X-RateLimit-Reset: 1640995200
     */
    protected function addHeaders(Response $response, int $maxAttempts, int $remainingAttempts, ?int $retryAfter = null): Response
    {
        $headers = [
            'X-RateLimit-Limit' => $maxAttempts,
            'X-RateLimit-Remaining' => max(0, $maxAttempts - $remainingAttempts),
        ];
        
        if (!is_null($retryAfter)) {
            $headers['Retry-After'] = $retryAfter;
            $headers['X-RateLimit-Reset'] = time() + $retryAfter;
        }
        
        $response->headers->add($headers);
        
        return $response;
    }
} 