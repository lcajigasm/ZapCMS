<?php

namespace App\Http\Controllers\Blog;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;

/**
 * Controlador ShowController - Visualización de posts individuales del blog
 * 
 * Este controlador maneja la visualización de posts individuales del blog público.
 * Incluye funcionalidades de autorización, tracking de visitas, optimización SEO
 * y carga de relaciones necesarias para la vista completa del post.
 * 
 * Funcionalidades principales:
 * - Visualización de posts publicados con todas sus relaciones
 * - Control de acceso para posts no publicados (solo admin y autor)
 * - Tracking automático de visitas para analíticas
 * - Optimización SEO con meta descripciones automáticas
 * - Carga eager loading de comentarios, autor, categoría y etiquetas
 * - Protección contra acceso no autorizado con error 404
 * - Exclusión de tracking para administradores y entornos de testing
 * 
 * @package App\Http\Controllers\Blog
 * @author Luis Cajigas
 * @version 1.0
 */
class ShowController extends Controller
{
    /**
     * Maneja la solicitud para mostrar un post individual del blog.
     * 
     * Procesa la visualización de un post específico con todas sus relaciones,
     * verifica permisos de acceso, registra la visita para analíticas y
     * prepara los datos SEO necesarios para la vista.
     * 
     * @param Request $request Objeto de solicitud HTTP con información del usuario
     * @param Post $post Instancia del post a mostrar (inyección de dependencia via route model binding)
     * @return \Illuminate\View\View Vista del post con datos completos y metadatos SEO
     * @throws \Symfony\Component\HttpKernel\Exception\NotFoundHttpException Si el post no está publicado y el usuario no tiene permisos
     */
    public function __invoke(Request $request, Post $post)
    {
        // Cargar todas las relaciones necesarias para la vista del post
        $post->load(['user', 'category', 'tags', 'comments' => function($q) {
            $q->latest();  // Comentarios ordenados por más recientes primero
        }]);
        
        // Verificar autorización para ver posts no publicados
        // Solo administradores y el autor del post pueden ver posts no publicados
        if (!$post->is_published && !($request->user() && ($request->user()->is_admin || $request->user()->id === $post->user_id))) {
            abort(404);  // Mostrar 404 en lugar de 403 para no revelar existencia del post
        }
        
        // Registrar visita para analíticas (excluir admins y entorno de testing)
        if (method_exists($post, 'visits') && !($request->user() && $request->user()->is_admin) && !app()->environment('testing')) {
            $post->visits()->create([
                'ip_address' => $request->ip(),           // IP del visitante para geolocalización
                'user_agent' => $request->userAgent(),   // User agent para análisis de dispositivos
                'user_id' => $request->user()?->id,      // ID del usuario si está autenticado
                'url' => $request->fullUrl(),            // URL completa visitada
                'visited_at' => now(),                   // Timestamp de la visita
            ]);
        }

        // Retornar vista del post con datos completos y metadatos SEO
        return view('blog.show', [
            'post' => $post,                                    // Post con todas las relaciones cargadas
            'model' => $post,                                   // Modelo para componentes SEO reutilizables
            'metaDescription' => $post->generateMetaDescription(), // Meta descripción automática para SEO
        ]);
    }
}
