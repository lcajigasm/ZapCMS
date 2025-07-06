<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PageVisit;
use App\Models\Post;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Controlador VisitMetricsController - Análisis y métricas de visitas del sitio web
 * 
 * Este controlador proporciona un sistema completo de análisis de tráfico web
 * para el panel de administración. Incluye métricas detalladas de visitas,
 * análisis de comportamiento de usuarios, estadísticas de dispositivos y
 * herramientas de exportación de datos para análisis avanzado.
 * 
 * Funcionalidades principales:
 * - Dashboard principal con métricas generales de visitas
 * - Análisis detallado de páginas individuales con estadísticas específicas
 * - Métricas de posts del blog con datos de engagement
 * - Estadísticas geográficas de visitantes por ubicación
 * - Análisis de dispositivos, navegadores y sistemas operativos
 * - Exportación de datos en formato CSV para análisis externo
 * - Filtrado por rangos de fechas personalizables
 * - Visualización de visitas únicas vs totales
 * - Métricas de duración promedio de sesión
 * 
 * Características de análisis:
 * - Tracking polimórfico de visitas (posts, páginas, URLs genéricas)
 * - Detección automática de dispositivos y navegadores
 * - Análisis de patrones de comportamiento de usuarios
 * - Estadísticas de engagement por contenido
 * - Filtrado inteligente excluyendo tráfico administrativo
 * - Agrupación y agregación de datos para rendimiento
 * - Paginación de resultados para grandes volúmenes de datos
 * 
 * Métricas disponibles:
 * - Visitas totales y únicas por período
 * - Duración promedio de sesión
 * - Distribución por tipo de dispositivo
 * - Top páginas, posts y URLs más visitadas
 * - Análisis geográfico de visitantes
 * - Estadísticas de navegadores y sistemas operativos
 * - Detalles individuales de cada visita
 * 
 * @package App\Http\Controllers\Admin
 * @author Luis Cajigas
 * @version 1.0
 */
class VisitMetricsController extends Controller
{
    /**
     * Muestra el dashboard principal de métricas de visitas con estadísticas generales.
     * 
     * Presenta una vista general completa del tráfico del sitio web incluyendo
     * métricas clave, distribución por dispositivos, páginas más visitadas y
     * análisis de engagement. Permite filtrado por rangos de fechas personalizables.
     *
     * @param Request $request Solicitud HTTP con parámetros de filtrado de fechas
     * @return View Vista del dashboard de métricas con estadísticas compiladas
     */
    public function index(Request $request): View
    {
        // Verificar autorización para ver métricas
        $this->authorize('viewMetrics', PageVisit::class);
        
        // Configurar rango de fechas para análisis (por defecto últimos 30 días)
        $startDate = $request->input('start_date') ? Carbon::parse($request->input('start_date')) : Carbon::now()->subDays(30);
        $endDate = $request->input('end_date') ? Carbon::parse($request->input('end_date')) : Carbon::now();
        
        // Formatear fechas para consultas de base de datos con precisión de tiempo
        $startDateFormatted = $startDate->startOfDay()->format('Y-m-d H:i:s');
        $endDateFormatted = $endDate->endOfDay()->format('Y-m-d H:i:s');
        
        // Calcular métricas generales de visitas para el período seleccionado
        $totalVisits = PageVisit::whereBetween('visited_at', [$startDateFormatted, $endDateFormatted])->count();
        $uniqueVisits = PageVisit::whereBetween('visited_at', [$startDateFormatted, $endDateFormatted])
            ->where('is_unique', true)
            ->count();
        $avgDuration = PageVisit::whereBetween('visited_at', [$startDateFormatted, $endDateFormatted])
            ->where('duration_seconds', '>', 0)                         // Excluir visitas sin duración registrada
            ->avg('duration_seconds');
        
        // Análisis de distribución por tipo de dispositivo
        $deviceStats = PageVisit::whereBetween('visited_at', [$startDateFormatted, $endDateFormatted])
            ->select('device_type', DB::raw('count(*) as total'))
            ->groupBy('device_type')
            ->get()
            ->keyBy('device_type');                                     // Indexar por tipo para acceso directo
        
        // Top 10 páginas estáticas más visitadas con información detallada
        $topPages = PageVisit::whereBetween('visited_at', [$startDateFormatted, $endDateFormatted])
            ->where('visitable_type', Page::class)                      // Solo páginas estáticas
            ->whereNotNull('visitable_id')                              // Con ID válido
            ->select(
                'url', 
                'visitable_id',
                DB::raw('count(*) as visit_count'), 
                DB::raw('avg(duration_seconds) as avg_duration')
            )
            ->groupBy('url', 'visitable_id')
            ->orderByDesc('visit_count')
            ->limit(10)
            ->get()
            ->map(function ($item) {
                // Enriquecer datos con información de la página
                $page = Page::find($item->visitable_id);
                $item->title = $page ? $page->title : 'Página sin título';
                $item->slug = $page ? $page->slug : '';
                return $item;
            });
            
        // Top 10 URLs genéricas más visitadas (excluyendo páginas/posts específicos)
        $topUrls = PageVisit::whereBetween('visited_at', [$startDateFormatted, $endDateFormatted])
            ->where(function($query) {
                $query->whereNull('visitable_type')                     // Sin tipo específico
                      ->orWhereNull('visitable_id');                    // O sin ID específico
            })
            ->where('url', 'not like', '%/admin/%')                    // Excluir rutas administrativas
            ->where('url', 'not like', '%/admin')                      // Excluir URL admin exacta
            ->where('url', 'not like', '%/login%')                     // Excluir URLs de login
            ->select('url', DB::raw('count(*) as visit_count'), DB::raw('avg(duration_seconds) as avg_duration'))
            ->groupBy('url')
            ->orderByDesc('visit_count')
            ->limit(10)
            ->get();
        
        // Top 10 posts del blog más visitados con métricas de engagement
        $topPosts = PageVisit::whereBetween('visited_at', [$startDateFormatted, $endDateFormatted])
            ->where('visitable_type', Post::class)                     // Solo posts del blog
            ->select(
                'visitable_id',
                DB::raw('count(*) as visit_count'),
                DB::raw('avg(duration_seconds) as avg_duration')
            )
            ->groupBy('visitable_id')
            ->orderByDesc('visit_count')
            ->limit(10)
            ->get()
            ->map(function ($item) {
                // Enriquecer datos con información del post
                $post = Post::find($item->visitable_id);
                $item->title = $post ? $post->title : 'Post desconocido';
                $item->slug = $post ? $post->slug : '';
                return $item;
            });

        // Retornar vista del dashboard con todas las métricas compiladas
        return view('admin.metrics.index', compact(
            'totalVisits', 
            'uniqueVisits', 
            'avgDuration', 
            'deviceStats', 
            'topPages', 
            'topPosts',
            'topUrls',
            'startDate',
            'endDate'
        ));
    }
    
    /**
     * Muestra estadísticas detalladas de una página específica identificada por hash.
     * 
     * Proporciona análisis profundo de una página individual incluyendo distribución
     * de navegadores, sistemas operativos, dispositivos y listado detallado de visitas.
     * Utiliza hash MD5 de la URL para identificación segura.
     *
     * @param Request $request Solicitud HTTP con parámetros de filtrado
     * @param string $hash Hash MD5 de la URL de la página a analizar
     * @return View Vista de análisis detallado de la página específica
     */
    public function pageDetails(Request $request, string $hash): View
    {
        // Verificar autorización para ver métricas detalladas
        $this->authorize('viewMetrics', PageVisit::class);
        
        // Buscar visitas que coincidan con el hash MD5 de la URL
        $visits = PageVisit::all()->filter(function ($visit) use ($hash) {
            return md5($visit->url) === $hash;                          // Comparar hash para identificación segura
        });
        
        // Verificar que existen registros para esta página
        if ($visits->isEmpty()) {
            abort(404, 'No se encontraron registros para esta página');
        }
        
        // Obtener URL decodificada del primer registro coincidente
        $decodedUrl = $visits->first()->url;
        
        // Configurar rango de fechas para análisis detallado
        $startDate = $request->input('start_date') ? Carbon::parse($request->input('start_date')) : Carbon::now()->subDays(30);
        $endDate = $request->input('end_date') ? Carbon::parse($request->input('end_date')) : Carbon::now();
        
        // Formatear fechas para consultas precisas
        $startDateFormatted = $startDate->startOfDay()->format('Y-m-d H:i:s');
        $endDateFormatted = $endDate->endOfDay()->format('Y-m-d H:i:s');
        
        // Obtener todas las visitas para esta URL específica con paginación
        $visits = PageVisit::where('url', $decodedUrl)
            ->whereBetween('visited_at', [$startDateFormatted, $endDateFormatted])
            ->orderBy('visited_at', 'desc')                             // Más recientes primero
            ->paginate(20);                                             // 20 visitas por página
        
        // Calcular estadísticas específicas para esta URL
        $totalVisits = PageVisit::where('url', $decodedUrl)
            ->whereBetween('visited_at', [$startDateFormatted, $endDateFormatted])
            ->count();
        
        $uniqueVisits = PageVisit::where('url', $decodedUrl)
            ->whereBetween('visited_at', [$startDateFormatted, $endDateFormatted])
            ->where('is_unique', true)
            ->count();
        
        $avgDuration = PageVisit::where('url', $decodedUrl)
            ->whereBetween('visited_at', [$startDateFormatted, $endDateFormatted])
            ->where('duration_seconds', '>', 0)                        // Solo visitas con duración válida
            ->avg('duration_seconds');
        
        // Análisis de distribución de navegadores para esta página
        $browsers = PageVisit::where('url', $decodedUrl)
            ->whereBetween('visited_at', [$startDateFormatted, $endDateFormatted])
            ->select('browser', DB::raw('count(*) as total'))
            ->groupBy('browser')
            ->orderByDesc('total')
            ->get();
        
        // Análisis de distribución de sistemas operativos
        $operatingSystems = PageVisit::where('url', $decodedUrl)
            ->whereBetween('visited_at', [$startDateFormatted, $endDateFormatted])
            ->select('operating_system', DB::raw('count(*) as total'))
            ->groupBy('operating_system')
            ->orderByDesc('total')
            ->get();
        
        // Análisis de distribución de tipos de dispositivo
        $deviceTypes = PageVisit::where('url', $decodedUrl)
            ->whereBetween('visited_at', [$startDateFormatted, $endDateFormatted])
            ->select('device_type', DB::raw('count(*) as total'))
            ->groupBy('device_type')
            ->orderByDesc('total')
            ->get();
        
        return view('admin.metrics.page_details', compact(
            'visits',
            'decodedUrl',
            'totalVisits',
            'uniqueVisits',
            'avgDuration',
            'browsers',
            'operatingSystems',
            'deviceTypes',
            'startDate',
            'endDate'
        ));
    }
    
    /**
     * Mostrar estadísticas detalladas de un post específico.
     */
    public function postDetails(Request $request, int $post): View
    {
        // Verificar autorización
        $this->authorize('viewMetrics', PageVisit::class);
        
        // Obtener el post
        $post = Post::findOrFail($post);
        
        // Filtrar por rango de fechas
        $startDate = $request->input('start_date') ? Carbon::parse($request->input('start_date')) : Carbon::now()->subDays(30);
        $endDate = $request->input('end_date') ? Carbon::parse($request->input('end_date')) : Carbon::now();
        
        // Asegurar que las fechas están formateadas correctamente para las consultas
        $startDateFormatted = $startDate->startOfDay()->format('Y-m-d H:i:s');
        $endDateFormatted = $endDate->endOfDay()->format('Y-m-d H:i:s');
        
        // Obtener todas las visitas para este post
        $visits = PageVisit::where('visitable_type', Post::class)
            ->where('visitable_id', $post->id)
            ->whereBetween('visited_at', [$startDateFormatted, $endDateFormatted])
            ->orderBy('visited_at', 'desc')
            ->paginate(20);
        
        // Estadísticas generales para este post
        $totalVisits = PageVisit::where('visitable_type', Post::class)
            ->where('visitable_id', $post->id)
            ->whereBetween('visited_at', [$startDateFormatted, $endDateFormatted])
            ->count();
        
        $uniqueVisits = PageVisit::where('visitable_type', Post::class)
            ->where('visitable_id', $post->id)
            ->whereBetween('visited_at', [$startDateFormatted, $endDateFormatted])
            ->where('is_unique', true)
            ->count();
        
        $avgDuration = PageVisit::where('visitable_type', Post::class)
            ->where('visitable_id', $post->id)
            ->whereBetween('visited_at', [$startDateFormatted, $endDateFormatted])
            ->where('duration_seconds', '>', 0)
            ->avg('duration_seconds');
        
        // Distribución de navegadores
        $browsers = PageVisit::where('visitable_type', Post::class)
            ->where('visitable_id', $post->id)
            ->whereBetween('visited_at', [$startDateFormatted, $endDateFormatted])
            ->select('browser', DB::raw('count(*) as total'))
            ->groupBy('browser')
            ->orderByDesc('total')
            ->get();
        
        // Distribución de sistemas operativos
        $operatingSystems = PageVisit::where('visitable_type', Post::class)
            ->where('visitable_id', $post->id)
            ->whereBetween('visited_at', [$startDateFormatted, $endDateFormatted])
            ->select('operating_system', DB::raw('count(*) as total'))
            ->groupBy('operating_system')
            ->orderByDesc('total')
            ->get();
        
        // Distribución de dispositivos
        $deviceTypes = PageVisit::where('visitable_type', Post::class)
            ->where('visitable_id', $post->id)
            ->whereBetween('visited_at', [$startDateFormatted, $endDateFormatted])
            ->select('device_type', DB::raw('count(*) as total'))
            ->groupBy('device_type')
            ->orderByDesc('total')
            ->get();
        
        return view('admin.metrics.post_details', compact(
            'post',
            'visits',
            'totalVisits',
            'uniqueVisits',
            'avgDuration',
            'browsers',
            'operatingSystems',
            'deviceTypes',
            'startDate',
            'endDate'
        ));
    }
    
    /**
     * Mostrar datos de visitas por ubicación.
     */
    public function locationStats(Request $request): View
    {
        // Verificar autorización
        $this->authorize('viewMetrics', PageVisit::class);
        
        // Filtrar por rango de fechas
        $startDate = $request->input('start_date') ? Carbon::parse($request->input('start_date')) : Carbon::now()->subDays(30);
        $endDate = $request->input('end_date') ? Carbon::parse($request->input('end_date')) : Carbon::now();
        
        // Asegurar que las fechas están formateadas correctamente para las consultas
        $startDateFormatted = $startDate->startOfDay()->format('Y-m-d H:i:s');
        $endDateFormatted = $endDate->endOfDay()->format('Y-m-d H:i:s');
        
        // Distribución de países
        $countries = PageVisit::whereBetween('visited_at', [$startDateFormatted, $endDateFormatted])
            ->whereNotNull('country')
            ->select('country', DB::raw('count(*) as total'))
            ->groupBy('country')
            ->orderByDesc('total')
            ->get();
        
        // Distribución de ciudades
        $cities = PageVisit::whereBetween('visited_at', [$startDateFormatted, $endDateFormatted])
            ->whereNotNull('city')
            ->select('city', 'country', DB::raw('count(*) as total'))
            ->groupBy('city', 'country')
            ->orderByDesc('total')
            ->limit(20)
            ->get();
        
        return view('admin.metrics.location_stats', compact(
            'countries',
            'cities',
            'startDate',
            'endDate'
        ));
    }
    
    /**
     * Obtener la vista detallada de una visita.
     */
    public function visitDetails(int $id): View
    {
        $visit = PageVisit::findOrFail($id);
        
        // Verificar autorización
        $this->authorize('view', $visit);
        
        return view('admin.metrics.visit_details', compact('visit'));
    }
    
    /**
     * Exportar datos de métricas a CSV.
     */
    public function export(Request $request): StreamedResponse
    {
        // Verificar autorización
        $this->authorize('export', PageVisit::class);
        
        // Filtrar por rango de fechas
        $startDate = $request->input('start_date') ? Carbon::parse($request->input('start_date')) : Carbon::now()->subDays(30);
        $endDate = $request->input('end_date') ? Carbon::parse($request->input('end_date')) : Carbon::now();
        
        // Asegurar que las fechas están formateadas correctamente para las consultas
        $startDateFormatted = $startDate->startOfDay()->format('Y-m-d H:i:s');
        $endDateFormatted = $endDate->endOfDay()->format('Y-m-d H:i:s');
        
        // Preparar los datos para exportar
        $visits = PageVisit::whereBetween('visited_at', [$startDateFormatted, $endDateFormatted])
            ->orderBy('visited_at', 'desc')
            ->get();
            
        // Generar nombre del archivo
        $filename = 'metricas_visitas_' . $startDate->format('Y-m-d') . '_a_' . $endDate->format('Y-m-d') . '.csv';
        
        // Crear response para streaming de CSV
        $response = new StreamedResponse(function() use ($visits) {
            $handle = fopen('php://output', 'w');
            
            // Cabeceras CSV
            fputcsv($handle, [
                'ID',
                'URL',
                'Tipo',
                'ID Relacionado',
                'Dirección IP',
                'Navegador',
                'Versión Navegador',
                'Sistema Operativo',
                'Tipo de Dispositivo',
                'Duración (seg)',
                'Visita Única',
                'URL de Referencia',
                'Fecha y Hora'
            ]);
            
            // Filas de datos
            foreach ($visits as $visit) {
                fputcsv($handle, [
                    $visit->id,
                    $visit->url,
                    $visit->visitable_type ? class_basename($visit->visitable_type) : 'N/A',
                    $visit->visitable_id ?? 'N/A',
                    $visit->ip_address,
                    $visit->browser,
                    $visit->browser_version,
                    $visit->operating_system,
                    $visit->device_type,
                    $visit->duration_seconds,
                    $visit->is_unique ? 'Sí' : 'No',
                    $visit->referer_url ?? 'Directa',
                    $visit->visited_at->format('Y-m-d H:i:s')
                ]);
            }
            
            fclose($handle);
        });
        
        // Configurar cabeceras para descarga de CSV
        $response->headers->set('Content-Type', 'text/csv; charset=UTF-8');
        $response->headers->set('Content-Disposition', 'attachment; filename=' . $filename);
        
        return $response;
    }
}
