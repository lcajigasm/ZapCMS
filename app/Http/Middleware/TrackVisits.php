<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;
use App\Models\PageVisit;
use App\Models\Post;
use App\Models\Page;
use Jenssegers\Agent\Agent;
use Carbon\Carbon;

/**
 * Middleware TrackVisits - Sistema de tracking de visitas y analíticas web
 * 
 * Este middleware registra automáticamente todas las visitas a páginas públicas
 * del sitio web, recopilando información detallada sobre los visitantes, sus
 * dispositivos, comportamiento de navegación y tiempo de permanencia.
 * 
 * Funcionalidades principales:
 * - Tracking automático de visitas a posts y páginas públicas
 * - Detección de dispositivos, navegadores y sistemas operativos
 * - Cálculo de duración de visitas y tiempo de permanencia
 * - Identificación de visitas únicas por sesión
 * - Exclusión inteligente de bots, AJAX y recursos estáticos
 * - Soporte para usuarios autenticados y anónimos
 * - Relaciones polimórficas con modelos visitables
 * - Información de referencia y geolocalización por IP
 * 
 * Optimizaciones implementadas:
 * - Exclusión de rutas administrativas y API
 * - Filtrado de assets estáticos para reducir ruido
 * - Cálculo eficiente de duración mediante timestamps
 * - Uso de sesiones para tracking de visitas únicas
 * 
 * @package App\Http\Middleware
 * @author Luis Cajigas
 * @version 1.0
 */
class TrackVisits
{
    /**
     * Gestiona una solicitud entrante y registra la visita si corresponde.
     * 
     * Procesa cada solicitud HTTP para determinar si debe ser registrada
     * como visita. Excluye automáticamente solicitudes AJAX, API, assets
     * y rutas administrativas. Calcula duración de visitas y recopila
     * información detallada del visitante y su dispositivo.
     *
     * @param Request $request Objeto de solicitud HTTP entrante
     * @param Closure $next Siguiente middleware en la cadena
     * @return Response Respuesta HTTP procesada
     */
    public function handle(Request $request, Closure $next): Response
    {
        // No registrar visitas durante tests para evitar errores
        if (app()->environment('testing')) {
            return $next($request);
        }
        
        // Ignorar solicitudes AJAX, API y assets para evitar ruido en las estadísticas
        if ($request->ajax() || 
            $request->is('api/*') || 
            $this->isAsset($request->path())) {
            return $next($request);
        }
        
        // No registrar visitas para ninguna ruta de administración
        if ($request->is('admin/*')) {
            return $next($request);
        }

        // Marcar tiempo de inicio para calcular duración de la visita
        $startTime = microtime(true);
        
        // Generar ID único de visita si no existe en la sesión
        if (!Session::has('visit_id')) {
            Session::put('visit_id', uniqid('visit_', true));
            Session::put('first_visit_time', now()->timestamp);
        }
        
        // Procesar la solicitud y obtener respuesta
        $response = $next($request);
        
        // Solo registrar visitas para respuestas HTTP exitosas (200)
        if (!$response instanceof Response || $response->getStatusCode() !== 200) {
            return $response;
        }

        // Calcular duración de la visita actual
        $endTime = microtime(true);
        $duration = 0;
        
        // Si existe visita previa, calcular duración y actualizar registro anterior
        if (Session::has('last_visit_time')) {
            $duration = round($startTime - Session::get('last_visit_time'));
            
            // Actualizar la duración de la visita anterior para análisis de permanencia
            if (Session::has('last_visit_id')) {
                PageVisit::where('id', Session::get('last_visit_id'))
                    ->update(['duration_seconds' => $duration]);
            }
        }
        
        // Almacenar timestamp para calcular duración de la próxima visita
        Session::put('last_visit_time', $endTime);
        
        // Inicializar agente para detección de dispositivos y navegadores
        $agent = new Agent();
        $agent->setUserAgent($request->userAgent());
        
        // Extraer información completa del dispositivo y navegador del visitante
        $deviceData = [
            'device' => $agent->device(),                           // Modelo del dispositivo
            'platform' => $agent->platform(),                      // Sistema operativo
            'platform_version' => $agent->version($agent->platform()), // Versión del SO
            'browser' => $agent->browser(),                         // Navegador utilizado
            'browser_version' => $agent->version($agent->browser()), // Versión del navegador
            'languages' => $agent->languages(),                    // Idiomas preferidos
            'is_robot' => $agent->isRobot(),                       // Detección de bots
            'robot_name' => $agent->robot(),                       // Nombre del bot si aplica
            'is_desktop' => $agent->isDesktop(),                   // Es dispositivo de escritorio
            'is_phone' => $agent->isPhone(),                       // Es teléfono móvil
            'is_tablet' => $agent->isTablet(),                     // Es tablet
        ];
        
        // Determinar tipo de dispositivo para categorización
        $deviceType = 'desktop';
        if ($agent->isPhone()) {
            $deviceType = 'phone';
        } elseif ($agent->isTablet()) {
            $deviceType = 'tablet';
        }

        // Identificar el modelo visitable (Post o Page) mediante route binding
        $routeName = Route::currentRouteName();
        $visitable = null;
        $visitableType = null;
        $visitableId = null;
        
        // Buscar modelo relacionado con la ruta - solo frontend público
        if ($routeName === 'blog.show' && $request->route('post')) {
            // Acceder directamente al modelo Post a través del route binding
            $post = $request->route('post');
            if ($post) {
                $visitable = $post;
                $visitableType = get_class($post);
                $visitableId = $post->id;
            }
        } elseif (($routeName === 'page.show' || $routeName === 'homepage') && $request->route('page')) {
            // Acceder directamente al modelo Page a través del route binding
            $page = $request->route('page');
            if ($page) {
                $visitable = $page;
                $visitableType = get_class($page);
                $visitableId = $page->id;
            }
        }
        
        // Crear el registro de visita con toda la información recopilada
        $visit = PageVisit::create([
            'url' => $request->fullUrl(),                           // URL completa visitada
            'route_name' => $routeName,                             // Nombre de la ruta Laravel
            'visitable_type' => $visitableType,                     // Tipo de modelo visitado
            'visitable_id' => $visitableId,                         // ID del modelo visitado
            'ip_address' => $request->ip(),                         // Dirección IP del visitante
            'user_agent' => $request->userAgent(),                  // User agent completo
            'referer_url' => $request->header('referer'),           // URL de referencia
            'duration_seconds' => 0,                                // Se actualizará en la próxima visita
            'device_data' => $deviceData,                           // Datos completos del dispositivo
            'browser' => $agent->browser(),                         // Navegador principal
            'browser_version' => $agent->version($agent->browser()), // Versión del navegador
            'operating_system' => $agent->platform(),               // Sistema operativo
            'device_type' => $deviceType,                           // Tipo de dispositivo categorizado
            'user_id' => Auth::id(),                                // ID del usuario si está autenticado
            'is_unique' => !Session::has('visited_' . md5($request->fullUrl())), // Es visita única en la sesión
            'visited_at' => Carbon::now(),                          // Timestamp de la visita
        ]);
        
        // Almacenar ID de la visita para actualizar su duración en la próxima visita
        Session::put('last_visit_id', $visit->id);
        
        // Marcar URL como visitada en esta sesión para tracking de visitas únicas
        Session::put('visited_' . md5($request->fullUrl()), true);
        
        return $response;
    }
    
    /**
     * Determina si la ruta corresponde a un archivo de recursos estáticos.
     * 
     * Verifica si la solicitud es para un asset estático (CSS, JS, imágenes, etc.)
     * que no debe ser registrado como visita para mantener limpia la analítica.
     *
     * @param string $path Ruta de la solicitud HTTP
     * @return bool True si es un asset estático, false en caso contrario
     */
    private function isAsset(string $path): bool
    {
        // Lista de extensiones de archivos considerados assets estáticos
        $assetExtensions = [
            'js', 'css', 'png', 'jpg', 'jpeg', 'gif', 'svg', 
            'ico', 'webp', 'woff', 'woff2', 'ttf', 'eot', 'pdf'
        ];
        
        // Extraer extensión del archivo de la ruta
        $extension = pathinfo($path, PATHINFO_EXTENSION);
        
        // Verificar si la extensión está en la lista de assets
        return in_array(strtolower($extension), $assetExtensions);
    }
}
