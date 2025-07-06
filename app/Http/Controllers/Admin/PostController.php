<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

/**
 * Controlador PostController - Gestiona los posts del blog en el panel de administración
 * 
 * Este controlador maneja todas las operaciones CRUD para los posts del blog
 * desde el panel de administración. Incluye funcionalidades de búsqueda,
 * gestión de categorías y etiquetas, control de publicación y autorización.
 * 
 * Funcionalidades principales:
 * - Listado paginado de posts con búsqueda avanzada
 * - Creación de nuevos posts con categorías y etiquetas
 * - Edición completa de posts existentes
 * - Control de estado de publicación y comentarios
 * - Eliminación con autorización mediante Gates
 * - Gestión automática de slugs SEO-friendly
 * - Sincronización de relaciones many-to-many con etiquetas
 * 
 * @package App\Http\Controllers\Admin
 * @author Luis Cajigas
 * @version 1.0
 */
class PostController extends Controller
{
    /**
     * Mostrar un listado paginado de posts con funcionalidad de búsqueda.
     * 
     * Presenta una lista de todos los posts del sistema con capacidades de búsqueda
     * avanzada que incluye título, contenido, categoría y autor. Los resultados
     * se paginan para mejorar el rendimiento.
     * 
     * @param Request $request Objeto de solicitud HTTP con parámetros de búsqueda
     * @return \Illuminate\View\View Vista del listado de posts con resultados paginados
     */
    public function index(Request $request)
    {
        $query = $request->input('search');
        
        // Construir consulta base con relaciones eager loading para optimizar rendimiento
        $posts = Post::with(['user', 'category']);
        
        // Aplicar filtros de búsqueda si se proporciona un término
        if ($query) {
            $posts->where(function($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")                    // Buscar en título
                  ->orWhere('content', 'like', "%{$query}%")                // Buscar en contenido
                  ->orWhereHas('category', function($categoryQuery) use ($query) {
                      $categoryQuery->where('name', 'like', "%{$query}%");  // Buscar en categoría
                  })
                  ->orWhereHas('user', function($userQuery) use ($query) {
                      $userQuery->where('name', 'like', "%{$query}%");      // Buscar en autor
                  });
            });
        }
        
        // Ordenar por fecha de publicación descendente y paginar resultados
        $posts = $posts->orderBy('published_at', 'desc')
                    ->paginate(15)
                    ->withQueryString();
        
        return view('admin.posts.index', compact('posts', 'query'));
    }

    /**
     * Mostrar el formulario para crear un nuevo post.
     * 
     * Prepara y muestra el formulario de creación de posts, cargando
     * todas las categorías y etiquetas disponibles para la selección.
     * 
     * @return \Illuminate\View\View Vista del formulario de creación
     */
    public function create()
    {
        // Cargar categorías y etiquetas ordenadas alfabéticamente
        $categories = Category::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();
        
        return view('admin.posts.create', compact('categories', 'tags'));
    }

    /**
     * Almacenar un nuevo post en la base de datos.
     * 
     * Procesa los datos del formulario de creación, crea el post con
     * todos sus metadatos, gestiona el estado de publicación y
     * sincroniza las etiquetas asociadas.
     * 
     * @param StorePostRequest $request Solicitud validada con datos del post
     * @return \Illuminate\Http\RedirectResponse Redirección al formulario de edición
     */
    public function store(StorePostRequest $request)
    {
        // Crear nueva instancia de post con datos validados (excluyendo campos especiales)
        $post = new Post($request->except(['is_published', 'comments_enabled']));
        $post->slug = Str::slug($request->title);           // Generar slug SEO-friendly
        $post->user_id = Auth::id();                        // Asignar autor actual
        
        // Procesar estados booleanos desde radio buttons del formulario
        $isPublished = $request->input('is_published') === 'published';
        $commentsEnabled = $request->input('comments_enabled') === 'enabled';
        
        // Establecer estados y fecha de publicación
        $post->is_published = $isPublished;
        $post->comments_enabled = $commentsEnabled;
        $post->published_at = $isPublished ? now() : null;  // Solo establecer fecha si se publica
        $post->save();
        
        // Sincronizar etiquetas seleccionadas (relación many-to-many)
        if ($request->has('tags')) {
            $post->tags()->sync($request->tags);
        }
        
        // Redireccionar al formulario de edición con mensaje de éxito
        return redirect()->route('admin.posts.edit', $post)
            ->with('success', __('posts.post_created') . ' ' . 
                   ($post->comments_enabled ? __('posts.comments_now_enabled') : __('posts.comments_now_disabled')));
    }

    /**
     * Mostrar el formulario para editar un post existente.
     * 
     * Prepara el formulario de edición con todos los datos del post,
     * categorías, etiquetas y etiquetas seleccionadas. Verifica
     * autorización antes de permitir la edición.
     * 
     * @param Post $post Instancia del post a editar
     * @return \Illuminate\View\View Vista del formulario de edición
     */
    public function edit(Post $post)
    {
        // Verificar autorización para editar este post
        if (! Gate::allows('update', $post)) {
            abort(403);
        }
        
        // Cargar datos necesarios para el formulario
        $categories = Category::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();
        $selectedTags = $post->tags->pluck('id')->toArray();    // IDs de etiquetas actuales
        
        return view('admin.posts.edit', compact('post', 'categories', 'tags', 'selectedTags'));
    }

    /**
     * Actualizar un post existente en la base de datos.
     * 
     * Procesa la actualización del post, gestionando cambios en el estado
     * de publicación, comentarios, etiquetas y otros metadatos. Mantiene
     * la integridad de las fechas de publicación.
     * 
     * @param UpdatePostRequest $request Solicitud validada con datos actualizados
     * @param Post $post Instancia del post a actualizar
     * @return \Illuminate\Http\RedirectResponse Redirección al formulario de edición
     */
    public function update(UpdatePostRequest $request, Post $post)
    {
        // Guardar estado anterior para detectar cambios en publicación
        $wasPublishedBefore = $post->is_published;
        
        // Obtener datos validados del request
        $validatedData = $request->validated();
        
        // Aplicar todos los cambios validados al modelo
        $post->fill($validatedData);
        $post->slug = Str::slug($request->title);           // Regenerar slug por si cambió el título
        
        // Establecer explícitamente el estado de comentarios (crítico para evitar bugs)
        $post->comments_enabled = $validatedData['comments_enabled'] ?? false;
        
        // Gestionar lógica de publicación y fechas
        $isPublished = $validatedData['is_published'];
        
        if ($isPublished) {
            // Si se está publicando por primera vez o republicando sin fecha previa
            if (!$wasPublishedBefore || $post->published_at === null) {
                $post->published_at = now();
            }
            // Si ya estaba publicado, mantener la fecha original
        }
        // Si se mueve a borrador, mantener la fecha de publicación original
        
        $post->save();

        // Sincronizar etiquetas (actualizar relación many-to-many)
        if (isset($validatedData['tags'])) {
            $post->tags()->sync($validatedData['tags']);
        } else {
            $post->tags()->detach();                        // Remover todas las etiquetas si no se seleccionaron
        }
        
        // Obtener estado actualizado para el mensaje de confirmación
        $commentsNowEnabled = $post->fresh()->comments_enabled;

        // Redireccionar con mensaje de éxito
        return redirect()->route('admin.posts.edit', $post->fresh())
            ->with('success', __('posts.post_updated') . ' ' . 
                   ($commentsNowEnabled ? __('posts.comments_now_enabled') : __('posts.comments_now_disabled')));
    }

    /**
     * Eliminar un post del sistema.
     * 
     * Elimina permanentemente un post después de verificar que el usuario
     * tiene autorización para realizar esta acción. Las relaciones
     * asociadas se manejan automáticamente según la configuración del modelo.
     * 
     * @param Post $post Instancia del post a eliminar
     * @return \Illuminate\Http\RedirectResponse Redirección al listado de posts
     */
    public function destroy(Post $post)
    {
        // Verificar autorización para eliminar este post
        if (! Gate::allows('delete', $post)) {
            abort(403);
        }
        
        // Eliminar el post (las relaciones se manejan automáticamente)
        $post->delete();
        
        // Redireccionar al listado con mensaje de confirmación
        return redirect()->route('admin.posts.index')
            ->with('success', __('posts.post_deleted'));
    }
}
