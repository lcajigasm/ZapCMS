<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

/**
 * Componente BlogLayout - Layout especializado para el blog del CMS
 * 
 * Este componente proporciona la estructura específica para las páginas del blog,
 * incluyendo elementos especializados como sidebar de categorías, navegación
 * de posts, widgets de contenido relacionado y optimizaciones SEO específicas
 * para contenido de blog.
 * 
 * Funcionalidades principales:
 * - Layout optimizado para contenido de blog y artículos
 * - Sidebar configurable con widgets y navegación
 * - Estructura SEO optimizada para posts y páginas
 * - Soporte para metadatos específicos de blog
 * - Integración con sistema de comentarios
 * - Navegación contextual entre posts
 * 
 * Características técnicas:
 * - Extiende Component de Laravel para reutilización
 * - Slots configurables para máxima flexibilidad
 * - Compatible con Blade components y directivas
 * - Optimizado para rendimiento y SEO
 * - Responsive design para todos los dispositivos
 * - Integración con sistema de cache de vistas
 * 
 * Slots disponibles:
 * - sidebar: Contenido de la barra lateral (widgets, categorías, tags)
 * - header: Encabezado personalizado del blog
 * - title: Título principal de la página o post
 * - description: Descripción o extracto del contenido
 * - breadcrumbs: Navegación de migas de pan
 * - meta: Metadatos adicionales (autor, fecha, categorías)
 * - content: Contenido principal del post o página
 * - comments: Sección de comentarios
 * - related: Posts relacionados o sugeridos
 * 
 * Casos de uso:
 * - Páginas de posts individuales del blog
 * - Listados de posts por categoría o tag
 * - Páginas de archivo temporal (por mes/año)
 * - Páginas de resultados de búsqueda
 * - Páginas de autor y biografía
 * - Landing pages de contenido especializado
 * 
 * @package App\View\Components
 * @author Luis Cajigas
 * @version 1.0
 */
class BlogLayout extends Component
{
    /**
     * Renderiza la vista del layout del blog.
     * 
     * Retorna la vista específica para el layout del blog que incluye
     * la estructura optimizada para contenido de blog, sidebar, navegación
     * y elementos específicos para la presentación de posts y artículos.
     * 
     * La vista incluye:
     * - Estructura HTML semántica para SEO
     * - Sidebar con widgets configurables
     * - Área de contenido principal optimizada
     * - Navegación contextual del blog
     * - Integración con sistema de comentarios
     * - Metadatos estructurados para motores de búsqueda
     * 
     * @return View Vista del layout del blog (layouts.blog)
     */
    public function render(): View
    {
        // Renderizar la vista específica del layout del blog
        // Incluye estructura optimizada para contenido y SEO
        return view('layouts.blog');
    }
}
