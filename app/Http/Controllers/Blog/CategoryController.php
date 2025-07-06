<?php

namespace App\Http\Controllers\Blog;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;

/**
 * Controlador CategoryController - Visualización de posts por categoría
 * 
 * Este controlador maneja la visualización de posts filtrados por una categoría
 * específica en el blog público. Proporciona funcionalidades de búsqueda dentro
 * de la categoría, paginación y elementos complementarios para navegación.
 * 
 * Funcionalidades principales:
 * - Listado paginado de posts de una categoría específica
 * - Búsqueda dentro de posts de la categoría seleccionada
 * - Filtrado automático de posts publicados únicamente
 * - Sidebar con todas las categorías y estadísticas
 * - Nube de etiquetas para navegación cruzada
 * - Optimización de consultas con eager loading
 * - Preservación de parámetros de búsqueda en paginación
 * - Indicador visual de categoría actualmente seleccionada
 * 
 * Características técnicas:
 * - Route model binding para resolución automática de categorías
 * - Reutilización de vista del índice principal con datos contextuales
 * - Consultas optimizadas con withCount() para estadísticas
 * - Paginación con preservación de query string
 * - Eager loading para prevenir problema N+1
 * 
 * Casos de uso:
 * - Navegación por categorías en el blog público
 * - Búsqueda específica dentro de una categoría
 * - Exploración de contenido relacionado por tema
 * - SEO con URLs amigables por categoría
 * 
 * @package App\Http\Controllers\Blog
 * @author Luis Cajigas
 * @version 1.0
 */
class CategoryController extends Controller
{
    /**
     * Maneja la solicitud para mostrar posts de una categoría específica.
     * 
     * Procesa la visualización de posts filtrados por categoría con funcionalidades
     * de búsqueda dentro de la categoría. Reutiliza la vista del índice principal
     * pero con datos filtrados y contexto de categoría actual.
     * 
     * Proceso de filtrado:
     * 1. Obtener posts de la categoría específica (solo publicados)
     * 2. Aplicar filtro de búsqueda si existe término
     * 3. Cargar relaciones necesarias con eager loading
     * 4. Paginar resultados preservando parámetros
     * 5. Obtener datos complementarios para sidebar
     * 6. Retornar vista con contexto de categoría
     * 
     * @param Request $request Objeto de solicitud HTTP con parámetros opcionales de búsqueda
     * @param Category $category Instancia de la categoría a filtrar (route model binding)
     * @return \Illuminate\View\View Vista del blog filtrada por categoría con datos complementarios
     */
    public function __invoke(Request $request, Category $category)
    {
        // Obtener término de búsqueda desde parámetros de la solicitud
        $query = $request->input('q');
        
        // Iniciar consulta con posts de esta categoría específica (solo publicados)
        $postsQuery = $category->posts()->where('is_published', true);
        
        // Aplicar filtro de búsqueda dentro de la categoría si existe término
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
        
        // Retornar vista del blog reutilizando template principal con contexto de categoría
        return view('blog.index', [
            'posts' => $posts,                  // Posts filtrados por categoría con relaciones
            'categories' => $categories,        // Todas las categorías con estadísticas
            'tags' => $tags,                   // Todas las etiquetas con estadísticas
            'query' => $query,                 // Término de búsqueda para mantener en formulario
            'currentCategory' => $category,    // Categoría actual para destacar en sidebar
        ]);
    }
}
