<?php

namespace App\Http\Controllers\Blog;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;

/**
 * Controlador TagController - Visualización de posts por etiqueta
 * 
 * Este controlador maneja la visualización de posts filtrados por una etiqueta
 * específica en el blog público. Proporciona funcionalidades de búsqueda dentro
 * de posts etiquetados, paginación y elementos complementarios para navegación.
 * 
 * Funcionalidades principales:
 * - Listado paginado de posts con una etiqueta específica
 * - Búsqueda dentro de posts con la etiqueta seleccionada
 * - Filtrado automático de posts publicados únicamente
 * - Sidebar con categorías y estadísticas completas
 * - Nube de etiquetas para navegación cruzada
 * - Optimización de consultas con eager loading
 * - Preservación de parámetros de búsqueda en paginación
 * - Indicador visual de etiqueta actualmente seleccionada
 * 
 * Características técnicas:
 * - Route model binding para resolución automática de etiquetas
 * - Reutilización de vista del índice principal con datos contextuales
 * - Relación many-to-many con posts a través de tabla pivot
 * - Consultas optimizadas con withCount() para estadísticas
 * - Paginación con preservación de query string
 * - Eager loading para prevenir problema N+1
 * 
 * Diferencias con CategoryController:
 * - Utiliza relación many-to-many en lugar de one-to-many
 * - Un post puede tener múltiples etiquetas
 * - Navegación más granular y específica por temas
 * - URLs amigables con slugs de etiquetas
 * 
 * Casos de uso:
 * - Navegación por etiquetas en el blog público
 * - Búsqueda específica dentro de una etiqueta
 * - Exploración de contenido relacionado por temas específicos
 * - SEO con URLs amigables por etiqueta
 * - Descubrimiento de contenido relacionado
 * 
 * @package App\Http\Controllers\Blog
 * @author Luis Cajigas
 * @version 1.0
 */
class TagController extends Controller
{
    /**
     * Maneja la solicitud para mostrar posts con una etiqueta específica.
     * 
     * Procesa la visualización de posts filtrados por etiqueta con funcionalidades
     * de búsqueda dentro de posts etiquetados. Reutiliza la vista del índice principal
     * pero con datos filtrados y contexto de etiqueta actual.
     * 
     * Proceso de filtrado:
     * 1. Obtener posts con la etiqueta específica (solo publicados)
     * 2. Aplicar filtro de búsqueda si existe término
     * 3. Cargar relaciones necesarias con eager loading
     * 4. Paginar resultados preservando parámetros
     * 5. Obtener datos complementarios para sidebar
     * 6. Retornar vista con contexto de etiqueta
     * 
     * Nota: Las etiquetas tienen relación many-to-many con posts,
     * permitiendo clasificación más granular que las categorías.
     * 
     * @param Request $request Objeto de solicitud HTTP con parámetros opcionales de búsqueda
     * @param Tag $tag Instancia de la etiqueta a filtrar (route model binding)
     * @return \Illuminate\View\View Vista del blog filtrada por etiqueta con datos complementarios
     */
    public function __invoke(Request $request, Tag $tag)
    {
        // Obtener término de búsqueda desde parámetros de la solicitud
        $query = $request->input('q');
        
        // Iniciar consulta con posts que tienen esta etiqueta específica (solo publicados)
        $postsQuery = $tag->posts()->where('is_published', true);
        
        // Aplicar filtro de búsqueda dentro de posts con la etiqueta si existe término
        if ($query) {
            $postsQuery = $postsQuery->where(function ($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")        // Buscar en título del post
                  ->orWhere('content', 'like', "%{$query}%");   // Buscar en contenido del post
            });
        }
        
        // Ejecutar consulta con relaciones eager loading y paginación
        $posts = $postsQuery->with(['user', 'category', 'tags'])    // Cargar relaciones para evitar N+1
                            ->orderBy('published_at', 'desc')       // Ordenar por fecha de publicación descendente
                            ->paginate(10)                          // Paginar con 10 posts por página
                            ->withQueryString();                    // Preservar parámetros de búsqueda en paginación
        
        // Obtener todas las categorías con contador de posts para sidebar
        $categories = Category::withCount('posts')->get();
        
        // Obtener todas las etiquetas con contador de posts para nube de etiquetas
        $tags = Tag::withCount('posts')->get();
        
        // Retornar vista del blog reutilizando template principal con contexto de etiqueta
        return view('blog.index', [
            'posts' => $posts,              // Posts filtrados por etiqueta con relaciones
            'categories' => $categories,    // Todas las categorías con estadísticas
            'tags' => $tags,               // Todas las etiquetas con estadísticas
            'query' => $query,             // Término de búsqueda para mantener en formulario
            'currentTag' => $tag,          // Etiqueta actual para destacar en nube de etiquetas
        ]);
    }
}
