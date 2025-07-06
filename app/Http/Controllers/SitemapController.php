<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Page;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Http\Response;

/**
 * Controlador SitemapController - Generación de sitemap XML dinámico para SEO
 * 
 * Este controlador genera automáticamente un sitemap XML válido que incluye
 * todas las URLs públicas del sitio web. El sitemap es fundamental para la
 * optimización en motores de búsqueda (SEO) ya que ayuda a los crawlers
 * a descubrir e indexar el contenido del sitio de manera eficiente.
 * 
 * Funcionalidades principales:
 * - Generación dinámica de sitemap XML conforme al estándar sitemaps.org
 * - Inclusión automática de posts publicados y páginas públicas
 * - Filtrado de contenido con directivas noindex en meta_robots
 * - Configuración de prioridades y frecuencias de cambio optimizadas
 * - Inclusión de categorías y etiquetas para mejor indexación
 * - Timestamps de última modificación para contenido actualizado
 * - Prevención de URLs duplicadas (ej: página de inicio)
 * - Headers HTTP apropiados para content-type XML
 * 
 * Estructura del sitemap:
 * - Página de inicio: Prioridad 1.0, cambio diario
 * - Índice del blog: Prioridad 0.9, cambio diario
 * - Posts individuales: Prioridad 0.8, cambio semanal
 * - Páginas estáticas: Prioridad 0.7, cambio mensual
 * - Categorías: Prioridad 0.6, cambio semanal
 * - Etiquetas: Prioridad 0.5, cambio semanal
 * 
 * @package App\Http\Controllers
 * @author Luis Cajigas
 * @version 1.0
 */
class SitemapController extends Controller
{
    /**
     * Genera el sitemap XML dinámicamente con todas las URLs públicas del sitio.
     * 
     * Construye un sitemap XML válido según el estándar sitemaps.org que incluye
     * todos los contenidos públicos del sitio con sus respectivas prioridades,
     * frecuencias de cambio y timestamps de última modificación. Filtra
     * automáticamente el contenido marcado como noindex.
     *
     * @return Response Respuesta HTTP con contenido XML del sitemap
     */
    public function index(): Response
    {
        // Obtener posts publicados excluyendo los marcados como noindex
        $posts = Post::where('is_published', true)
                     ->whereNull('meta_robots')                    // Sin directivas meta_robots
                     ->orWhere('meta_robots', 'not like', '%noindex%') // O sin directiva noindex
                     ->latest('published_at')                     // Ordenar por fecha de publicación
                     ->get();
                     
        // Obtener páginas publicadas excluyendo las marcadas como noindex
        $pages = Page::where('published', true)
                     ->whereNull('meta_robots')                    // Sin directivas meta_robots
                     ->orWhere('meta_robots', 'not like', '%noindex%') // O sin directiva noindex
                     ->get();
                     
        // Obtener todas las categorías y etiquetas para navegación
        $categories = Category::all();
        $tags = Tag::all();
        
        // Construir el XML del sitemap con declaración y namespace apropiados
        $xml = '<?xml version="1.0" encoding="UTF-8"?>';
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
                         xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
                         xsi:schemaLocation="http://www.sitemaps.org/schemas/sitemap/0.9
                         http://www.sitemaps.org/schemas/sitemap/0.9/sitemap.xsd">';
        
        // Página de inicio - máxima prioridad y frecuencia de cambio diaria
        $xml .= '<url>';
        $xml .= '<loc>' . route('homepage') . '</loc>';
        $xml .= '<changefreq>daily</changefreq>';
        $xml .= '<priority>1.0</priority>';
        $xml .= '</url>';
        
        // Índice del blog - alta prioridad con cambios diarios por nuevos posts
        $xml .= '<url>';
        $xml .= '<loc>' . route('blog.index') . '</loc>';
        $xml .= '<changefreq>daily</changefreq>';
        $xml .= '<priority>0.9</priority>';
        $xml .= '</url>';
        
        // Posts individuales - contenido principal con timestamps de modificación
        foreach ($posts as $post) {
            $xml .= '<url>';
            $xml .= '<loc>' . route('blog.show', $post->slug) . '</loc>';
            $xml .= '<lastmod>' . $post->updated_at->toIso8601String() . '</lastmod>'; // Fecha de última modificación
            $xml .= '<changefreq>weekly</changefreq>';  // Cambios semanales por comentarios/ediciones
            $xml .= '<priority>0.8</priority>';         // Alta prioridad para contenido principal
            $xml .= '</url>';
        }
        
        // Páginas estáticas - contenido institucional con menor frecuencia de cambio
        foreach ($pages as $page) {
            // Evitar duplicados con la página de inicio ya incluida
            if ($page->is_homepage) {
                continue;
            }
            
            $xml .= '<url>';
            $xml .= '<loc>' . route('pages.show', $page->slug) . '</loc>';
            $xml .= '<lastmod>' . $page->updated_at->toIso8601String() . '</lastmod>'; // Fecha de última modificación
            $xml .= '<changefreq>monthly</changefreq>'; // Cambios mensuales para contenido estático
            $xml .= '<priority>0.7</priority>';         // Prioridad media-alta
            $xml .= '</url>';
        }
        
        // Categorías - páginas de archivo para organización de contenido
        foreach ($categories as $category) {
            $xml .= '<url>';
            $xml .= '<loc>' . route('blog.category', $category->slug) . '</loc>';
            $xml .= '<changefreq>weekly</changefreq>';  // Cambios semanales por nuevos posts
            $xml .= '<priority>0.6</priority>';         // Prioridad media para navegación
            $xml .= '</url>';
        }
        
        // Etiquetas - páginas de archivo para clasificación detallada
        foreach ($tags as $tag) {
            $xml .= '<url>';
            $xml .= '<loc>' . route('blog.tag', $tag->slug) . '</loc>';
            $xml .= '<changefreq>weekly</changefreq>';  // Cambios semanales por nuevos posts
            $xml .= '<priority>0.5</priority>';         // Prioridad media-baja para etiquetas
            $xml .= '</url>';
        }
        
        // Cerrar el elemento urlset del XML
        $xml .= '</urlset>';
        
        // Retornar respuesta con content-type XML apropiado para crawlers
        return response($xml, 200)
            ->header('Content-Type', 'text/xml');
    }
}
