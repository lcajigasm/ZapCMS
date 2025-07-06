<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\RobotsController;
use App\Models\Post;
use App\Services\SeoAnalyzer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;

/**
 * Controlador SeoController - Gestión y análisis SEO del sitio web
 * 
 * Este controlador proporciona herramientas completas de análisis y optimización SEO
 * para el panel de administración. Incluye análisis de contenido, gestión de metadatos,
 * verificación de enlaces rotos, generación de sitemaps y herramientas de diagnóstico
 * para mejorar el posicionamiento en motores de búsqueda.
 * 
 * Funcionalidades principales:
 * - Panel de control SEO con estadísticas globales del sitio
 * - Análisis detallado de posts individuales con sugerencias de mejora
 * - Gestión de metadatos (meta title, meta description, canonical URL)
 * - Generación y visualización de sitemap.xml dinámico
 * - Visualización de robots.txt con configuración por entorno
 * - Verificación de enlaces rotos en todo el sitio
 * - Vista previa de SERP (Search Engine Results Page)
 * - Análisis de palabras clave basado en etiquetas
 * - Detección automática de problemas SEO comunes
 * 
 * Características de análisis:
 * - Validación de longitud de títulos y descripciones
 * - Análisis de densidad de palabras clave
 * - Verificación de estructura de contenido
 * - Sugerencias de optimización automáticas
 * - Historial de slugs anteriores para redirecciones
 * - Análisis de URLs canónicas
 * 
 * Herramientas de diagnóstico:
 * - Verificación de enlaces internos y externos
 * - Análisis de tiempo de respuesta de URLs
 * - Detección de errores HTTP (404, 500, etc.)
 * - Estadísticas de posts con problemas SEO
 * - Recomendaciones de mejora específicas
 * 
 * @package App\Http\Controllers\Admin
 * @author Luis Cajigas
 * @version 1.0
 */
class SeoController extends Controller
{
    /**
     * Instancia del servicio de análisis SEO
     * @var SeoAnalyzer
     */
    protected $seoAnalyzer;
    
    /**
     * Constructor del controlador - Inyecta el servicio de análisis SEO.
     * 
     * @param SeoAnalyzer $seoAnalyzer Servicio de análisis SEO para evaluación de contenido
     */
    public function __construct(SeoAnalyzer $seoAnalyzer)
    {
        $this->seoAnalyzer = $seoAnalyzer;
    }

    /**
     * Muestra el panel de control SEO con análisis global y herramientas.
     * 
     * Presenta una vista general del estado SEO del sitio incluyendo estadísticas
     * de posts, detección de problemas comunes y lista de posts que requieren
     * optimización. Proporciona métricas clave para el análisis SEO global.
     *
     * @return \Illuminate\View\View Vista del panel SEO con estadísticas y problemas detectados
     */
    public function index()
    {
        // Obtener estadísticas generales del sitio
        $totalPosts = Post::count();                                    // Total de posts en el sistema
        $publishedPosts = Post::where('is_published', true)->count();   // Posts publicados y visibles
        
        // Detectar posts con problemas SEO comunes
        $postsWithIssues = Post::where(function($query) {
            $query->whereNull('meta_description')                       // Sin meta description
                  ->orWhereRaw('LENGTH(meta_description) < 120')        // Meta description muy corta
                  ->orWhereRaw('LENGTH(meta_title) < 30')               // Título muy corto
                  ->orWhereRaw('LENGTH(meta_title) > 70');              // Título muy largo
        })->get();
        
        // Generar lista detallada de problemas SEO para cada post
        $postSeoIssues = [];
        foreach ($postsWithIssues as $post) {
            $title = $post->meta_title ?? $post->title;                 // Usar meta_title o título por defecto
            $description = $post->meta_description;
            
            $issues = [];
            
            // Verificar problemas con meta description
            if (empty($description)) {
                $issues[] = __('admin.seo.messages.no_meta_description');
            } elseif (strlen($description) < 120) {
                $issues[] = __('admin.seo.messages.meta_description_too_short', ['count' => strlen($description)]);
            }
            
            // Verificar problemas con título
            if (strlen($title) < 30) {
                $issues[] = __('admin.seo.messages.title_too_short', ['count' => strlen($title)]);
            } elseif (strlen($title) > 70) {
                $issues[] = __('admin.seo.messages.title_too_long', ['count' => strlen($title)]);
            }
            
            // Almacenar post con sus problemas específicos
            $postSeoIssues[$post->id] = [
                'post' => $post,
                'issues' => $issues
            ];
        }
        
        return view('admin.seo.index', [
            'totalPosts' => $totalPosts,
            'publishedPosts' => $publishedPosts,
            'postsWithIssues' => $postsWithIssues->count(),
            'postSeoIssues' => $postSeoIssues
        ]);
    }
    
    /**
     * Analiza un post específico y muestra detalles SEO completos.
     * 
     * Realiza un análisis profundo de un post individual incluyendo análisis
     * de contenido, palabras clave, metadatos y genera una vista previa de
     * cómo aparecería en los resultados de búsqueda (SERP).
     *
     * @param Post $post Post a analizar (inyección de dependencia via route model binding)
     * @return \Illuminate\View\View Vista de análisis detallado con sugerencias y vista previa SERP
     */
    public function analyze(Post $post)
    {
        // Obtener palabras clave desde las etiquetas del post
        $keywords = $post->tags->pluck('name')->toArray();
        
        // Realizar análisis completo del contenido usando el servicio SEO
        $seoSuggestions = $this->seoAnalyzer->analyzeContent(
            $post->content,                                             // Contenido del post
            $post->meta_title ?? $post->title,                         // Título para análisis
            $post->meta_description ?? $post->generateMetaDescription(), // Descripción para análisis
            $keywords                                                   // Palabras clave del post
        );
        
        // Generar vista previa de cómo aparecería en resultados de búsqueda
        $serpPreview = $this->seoAnalyzer->generateSerpPreview(
            $post->meta_title ?? $post->title,                         // Título en SERP
            route('blog.show', $post->slug),                           // URL del post
            $post->meta_description ?? $post->generateMetaDescription() // Descripción en SERP
        );
        
        return view('admin.seo.analyze', [
            'post' => $post,
            'seoSuggestions' => $seoSuggestions,                       // Sugerencias de optimización
            'serpPreview' => $serpPreview,                             // Vista previa de SERP
            'previousSlugs' => !empty($post->previous_slugs) ? json_decode($post->previous_slugs) : [] // Slugs anteriores para redirecciones
        ]);
    }
    
    /**
     * Actualiza los metadatos SEO de un post específico.
     * 
     * Procesa la actualización de metadatos SEO incluyendo meta title,
     * meta description y URL canónica con validación apropiada para
     * optimización en motores de búsqueda.
     *
     * @param Request $request Solicitud HTTP con datos de metadatos SEO
     * @param Post $post Post a actualizar (inyección de dependencia)
     * @return \Illuminate\Http\RedirectResponse Redirección con mensaje de confirmación
     */
    public function update(Request $request, Post $post)
    {
        // Validar datos de metadatos SEO con límites apropiados
        $validated = $request->validate([
            'meta_title' => 'nullable|string|max:100',          // Título SEO (máximo 100 caracteres)
            'meta_description' => 'nullable|string|max:255',    // Descripción SEO (máximo 255 caracteres)
            'canonical_url' => 'nullable|url|max:255',          // URL canónica válida
        ]);
        
        // Actualizar post con metadatos validados
        $post->update($validated);
        
        return redirect()->route('admin.seo.analyze', $post)
            ->with('status', __('admin.seo.messages.seo_updated'));
    }
    
    /**
     * Genera el sitemap.xml de forma manual usando comando Artisan.
     * 
     * Ejecuta el comando de generación de sitemap para actualizar el archivo
     * sitemap.xml con las URLs más recientes del sitio. Útil después de
     * cambios importantes en el contenido.
     *
     * @return \Illuminate\Http\RedirectResponse Redirección con mensaje de confirmación y URL del sitemap
     */
    public function generateSitemap()
    {
        // Ejecutar comando Artisan para generar sitemap actualizado
        Artisan::call('sitemap:generate');
        
        return redirect()->route('admin.seo.index')
            ->with('status', __('admin.seo.messages.sitemap_generated') . ' ' . url('sitemap.xml'));
    }
    
    /**
     * Visualiza el contenido del sitemap.xml actual.
     * 
     * Muestra el archivo sitemap.xml generado con las cabeceras HTTP apropiadas
     * para visualización en el navegador. Verifica la existencia del archivo
     * antes de intentar mostrarlo.
     *
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse Archivo XML o redirección con error
     */
    public function viewSitemap()
    {
        $path = public_path('sitemap.xml');
        
        // Verificar que el archivo sitemap existe
        if (!file_exists($path)) {
            return redirect()->route('admin.seo.index')
                ->with('error', __('admin.seo.messages.sitemap_not_exists'));
        }
        
        // Devolver archivo XML con cabeceras apropiadas para visualización
        return response()->file($path, [
            'Content-Type' => 'application/xml'
        ]);
    }
    
    /**
     * Visualiza el contenido del robots.txt actual.
     * 
     * Genera y muestra el contenido del archivo robots.txt utilizando el
     * controlador especializado. El contenido se genera dinámicamente
     * según el entorno y configuración actual.
     *
     * @return \Illuminate\Http\Response Contenido robots.txt con cabeceras apropiadas
     */
    public function viewRobots()
    {
        // Utilizar el controlador RobotsController para generar contenido dinámico
        $robotsController = new RobotsController();
        $response = $robotsController->index();
        
        // Devolver respuesta directamente con formato text/plain
        return $response;
    }
    
    /**
     * Verifica enlaces rotos en todo el sitio web.
     * 
     * Realiza una verificación completa de enlaces internos y externos
     * del sitio para detectar URLs que devuelven errores HTTP. Útil
     * para mantenimiento y mejora de la experiencia de usuario.
     *
     * @return \Illuminate\View\View Vista con resultados de verificación de enlaces
     */
    public function checkBrokenLinks()
    {
        // Obtener todas las URLs del sitio para verificación
        $urls = $this->getAllSiteUrls();
        
        // Inicializar arrays para resultados de verificación
        $brokenLinks = [];
        $checkedCount = 0;
        
        // Verificar cada URL individualmente
        foreach ($urls as $url) {
            try {
                // Realizar petición HEAD para verificar estado sin descargar contenido
                $response = Http::timeout(5)->head($url);
                if ($response->status() >= 400) {
                    $brokenLinks[] = [
                        'url' => $url,
                        'status' => $response->status(),
                        'message' => 'Error HTTP ' . $response->status()
                    ];
                }
            } catch (\Exception $e) {
                $brokenLinks[] = [
                    'url' => $url,
                    'status' => 0,
                    'message' => $e->getMessage()
                ];
            }
            
            $checkedCount++;
            
            // Limitar a 50 URLs para evitar tiempos de espera prolongados
            if ($checkedCount >= 50) {
                break;
            }
        }
        
        return view('admin.seo.broken-links', [
            'brokenLinks' => $brokenLinks,
            'checkedCount' => $checkedCount,
            'totalUrls' => count($urls)
        ]);
    }
    
    /**
     * Obtener todas las URLs del sitio.
     *
     * @return array
     */
    private function getAllSiteUrls()
    {
        $urls = [];
        
        // URL principal
        $urls[] = url('/');
        
        // URLs de los posts
        $posts = Post::where('is_published', true)->get();
        foreach ($posts as $post) {
            $urls[] = route('blog.show', $post);
        }
        
        return $urls;
    }
} 