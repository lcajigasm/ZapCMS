<?php

namespace App\Http\Controllers\Blog;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Http\Request;

/**
 * Controlador IndexController - Página principal del blog público
 * 
 * Este controlador maneja la página principal del blog donde se muestran todos
 * los posts publicados. Incluye funcionalidades de búsqueda, paginación y
 * elementos complementarios como categorías y nube de etiquetas.
 * 
 * Funcionalidades principales:
 * - Listado paginado de posts publicados ordenados cronológicamente
 * - Búsqueda en tiempo real por título y contenido de posts
 * - Sidebar con categorías y contador de posts por categoría
 * - Nube de etiquetas con estadísticas de uso
 * - Optimización de consultas con eager loading
 * - Paginación con preservación de parámetros de búsqueda
 * - Filtrado automático de posts no publicados
 * 
 * @package App\Http\Controllers\Blog
 * @author Luis Cajigas
 * @version 1.0
 */
class IndexController extends Controller
{
    /**
     * Maneja la solicitud entrante para mostrar la página principal del blog.
     * 
     * Procesa la solicitud para mostrar el listado principal de posts del blog
     * con funcionalidades de búsqueda y elementos complementarios. Optimiza
     * las consultas mediante eager loading y proporciona datos para sidebar.
     * 
     * @param Request $request Objeto de solicitud HTTP con parámetros opcionales de búsqueda
     * @return \Illuminate\View\View Vista del blog con posts, categorías y etiquetas
     */
    public function __invoke(Request $request)
    {
        // Obtener término de búsqueda desde parámetros de la solicitud
        $query = $request->input('q');
        
        // Iniciar consulta base con posts publicados únicamente
        $postsQuery = Post::where('is_published', true);
        
        // Aplicar filtro de búsqueda si existe término de búsqueda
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
        
        // Retornar vista del blog con todos los datos necesarios
        return view('blog.index', [
            'posts' => $posts,           // Posts paginados con relaciones cargadas
            'categories' => $categories, // Categorías con estadísticas para sidebar
            'tags' => $tags,            // Etiquetas con estadísticas para nube
            'query' => $query,          // Término de búsqueda para mantener en formulario
        ]);
    }
}
