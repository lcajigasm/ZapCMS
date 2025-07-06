<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Post;
use App\Models\Category;
use App\Models\Tag;
use Carbon\Carbon;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\File;

/**
 * Comando Artisan GenerateSitemap - Generación automática de sitemap XML
 * 
 * Este comando genera automáticamente un sitemap.xml completo para el CMS,
 * incluyendo todas las URLs públicas del sitio con metadatos SEO apropiados.
 * Procesa posts, categorías, etiquetas y páginas estáticas, aplicando
 * prioridades y frecuencias de cambio optimizadas para SEO.
 * 
 * Funcionalidades principales:
 * - Generación automática de sitemap.xml conforme a estándares
 * - Inclusión de todas las URLs públicas del sitio
 * - Metadatos SEO optimizados (prioridad, frecuencia de cambio)
 * - Fechas de última modificación precisas
 * - Procesamiento de contenido dinámico (posts, categorías, tags)
 * - Inclusión de páginas estáticas publicadas
 * - Salida informativa del progreso de generación
 * 
 * Características técnicas:
 * - Extiende Illuminate\Console\Command
 * - Genera XML conforme a protocolo Sitemaps 0.9
 * - Utiliza Carbon para formateo de fechas ISO 8601
 * - Verifica existencia de modelos dinámicamente
 * - Guarda archivo directamente en directorio público
 * - Manejo de URLs con helper route() de Laravel
 * 
 * Contenido del sitemap:
 * - Página de inicio (prioridad 1.0, cambio diario)
 * - Página principal del blog (prioridad 0.9, cambio diario)
 * - Posts publicados (prioridad 0.8, cambio semanal)
 * - Categorías (prioridad 0.7, cambio semanal)
 * - Etiquetas (prioridad 0.6, cambio semanal)
 * - Páginas estáticas (prioridad 0.5, cambio mensual)
 * 
 * Casos de uso:
 * - Ejecución manual para actualizar sitemap
 * - Automatización con cron jobs
 * - Integración en procesos de despliegue
 * - Actualización tras cambios de contenido
 * - Optimización SEO automática
 * 
 * @package App\Console\Commands
 * @author Luis Cajigas
 * @version 1.0
 */
class GenerateSitemap extends Command
{
    /**
     * Nombre y firma del comando de consola.
     * 
     * Define la sintaxis del comando Artisan que se ejecutará desde
     * la línea de comandos. El comando 'sitemap:generate' no requiere
     * parámetros adicionales y puede ejecutarse directamente.
     *
     * @var string
     */
    protected $signature = 'sitemap:generate';

    /**
     * Descripción del comando de consola.
     * 
     * Descripción que aparece en la lista de comandos Artisan disponibles
     * cuando se ejecuta 'php artisan list' o 'php artisan help'.
     *
     * @var string
     */
    protected $description = 'Genera automáticamente el sitemap.xml con todas las URLs públicas del sitio';

    /**
     * Ejecuta el comando de consola.
     * 
     * Método principal que coordina la generación completa del sitemap.xml,
     * procesando todos los tipos de contenido del CMS y generando un archivo
     * XML conforme a los estándares de sitemaps para motores de búsqueda.
     * 
     * Proceso de generación:
     * 1. Inicializar estructura XML del sitemap
     * 2. Añadir páginas principales (inicio, blog)
     * 3. Procesar posts publicados con fechas de modificación
     * 4. Incluir categorías y etiquetas
     * 5. Añadir páginas estáticas si existen
     * 6. Guardar archivo en directorio público
     * 
     * @return void
     */
    public function handle()
    {
        $this->info('Iniciando generación del sitemap.xml...');

        $sitemap = '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL;
        $sitemap .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . PHP_EOL;
        
        // Añadir la página de inicio
        $sitemap .= $this->addUrl(
            route('homepage'),
            Carbon::now()->toAtomString(),
            'daily',
            '1.0'
        );
        
        // Añadir página principal del blog
        $sitemap .= $this->addUrl(
            route('blog.index'),
            Carbon::now()->toAtomString(),
            'daily',
            '0.9'
        );
        
        // Añadir posts publicados
        $posts = Post::where('is_published', true)->get();
        $this->info('Procesando ' . $posts->count() . ' posts...');
        
        foreach ($posts as $post) {
            $sitemap .= $this->addUrl(
                route('blog.show', $post),
                $post->updated_at->toAtomString(),
                'weekly',
                '0.8'
            );
        }
        
        // Añadir categorías
        $categories = Category::all();
        $this->info('Procesando ' . $categories->count() . ' categorías...');
        
        foreach ($categories as $category) {
            $sitemap .= $this->addUrl(
                route('blog.category', $category),
                Carbon::now()->toAtomString(),
                'weekly',
                '0.7'
            );
        }
        
        // Añadir etiquetas
        $tags = Tag::all();
        $this->info('Procesando ' . $tags->count() . ' etiquetas...');
        
        foreach ($tags as $tag) {
            $sitemap .= $this->addUrl(
                route('blog.tag', $tag),
                Carbon::now()->toAtomString(),
                'weekly',
                '0.6'
            );
        }
        
        // Añadir páginas estáticas
        if (class_exists('App\Models\Page')) {
            $pages = app('App\Models\Page')::where('published', true)->get();
            $this->info('Procesando ' . $pages->count() . ' páginas estáticas...');
            
            foreach ($pages as $page) {
                $sitemap .= $this->addUrl(
                    route('page.show', $page),
                    $page->updated_at->toAtomString(),
                    'monthly',
                    '0.5'
                );
            }
        }
        
        // Cerrar el documento XML
        $sitemap .= '</urlset>';
        
        // Guardar el sitemap.xml en el directorio público
        File::put(public_path('sitemap.xml'), $sitemap);
        
        $this->info('Sitemap generado correctamente en ' . public_path('sitemap.xml'));
    }
    
    /**
     * Genera la estructura XML para una URL en el sitemap.
     * 
     * Crea un elemento <url> completo conforme al protocolo Sitemaps 0.9,
     * incluyendo todos los metadatos necesarios para optimización SEO.
     * Cada URL incluye ubicación, fecha de modificación, frecuencia de
     * cambio y prioridad relativa.
     * 
     * Elementos XML generados:
     * - <loc>: URL completa de la página
     * - <lastmod>: Fecha de última modificación (ISO 8601)
     * - <changefreq>: Frecuencia estimada de cambios
     * - <priority>: Prioridad relativa (0.0 a 1.0)
     *
     * @param string $loc URL completa de la página
     * @param string $lastmod Fecha de última modificación en formato ISO 8601
     * @param string $changefreq Frecuencia de cambio (always, hourly, daily, weekly, monthly, yearly, never)
     * @param string $priority Prioridad relativa de 0.0 a 1.0
     * @return string Elemento XML <url> completo formateado
     */
    protected function addUrl($loc, $lastmod, $changefreq, $priority)
    {
        $url = '  <url>' . PHP_EOL;
        $url .= '    <loc>' . $loc . '</loc>' . PHP_EOL;                    // URL de la página
        $url .= '    <lastmod>' . $lastmod . '</lastmod>' . PHP_EOL;        // Fecha de última modificación
        $url .= '    <changefreq>' . $changefreq . '</changefreq>' . PHP_EOL; // Frecuencia de cambio
        $url .= '    <priority>' . $priority . '</priority>' . PHP_EOL;     // Prioridad relativa
        $url .= '  </url>' . PHP_EOL;
        
        return $url;
    }
}
