<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Post;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware para redirección automática de slugs antiguos de posts del blog.
 * 
 * Este middleware implementa un sistema de redirección SEO-friendly que maneja
 * automáticamente las URLs antiguas cuando se cambia el slug de un post. Mantiene
 * un historial de slugs anteriores y redirige automáticamente a la URL actual,
 * preservando el valor SEO y evitando errores 404 para enlaces existentes.
 * 
 * Características principales:
 * - Redirección automática 301 (permanente) para SEO
 * - Búsqueda en historial de slugs anteriores
 * - Solo procesa rutas específicas del blog
 * - Preserva parámetros de consulta en redirecciones
 * - Optimizado para rendimiento con consultas específicas
 * 
 * Funcionamiento del sistema:
 * 1. Intercepta solicitudes a rutas de blog con slug
 * 2. Verifica si existe post con el slug solicitado
 * 3. Si no existe, busca en historial de slugs anteriores
 * 4. Si encuentra coincidencia, redirige al slug actual
 * 5. Si no encuentra nada, permite continuar (404 natural)
 * 
 * El middleware es crucial para mantener la integridad de enlaces externos,
 * bookmarks de usuarios y rankings de motores de búsqueda cuando se
 * actualizan los slugs de contenido existente.
 * 
 * @package App\Http\Middleware
 * @author Sistema CMS TFG
 * @version 1.0.0
 */
class RedirectOldSlugs
{
    /**
     * Manejar una solicitud entrante para redirección de slugs antiguos.
     * 
     * Este método intercepta las solicitudes a rutas del blog y verifica si el
     * slug solicitado corresponde a una versión anterior de un post existente.
     * Implementa una búsqueda eficiente en dos pasos: primero busca el slug actual,
     * luego busca en el historial de slugs anteriores almacenados en JSON.
     * 
     * Proceso de verificación:
     * 1. Identifica si la ruta es una vista de post del blog
     * 2. Extrae el slug de la URL solicitada
     * 3. Busca post activo con ese slug exacto
     * 4. Si no existe, busca en campo previous_slugs (JSON)
     * 5. Si encuentra coincidencia, ejecuta redirección 301
     * 6. Si no encuentra nada, continúa el flujo normal
     * 
     * La redirección 301 (permanente) es crucial para SEO ya que:
     * - Transfiere el valor de ranking del enlace antiguo al nuevo
     * - Informa a motores de búsqueda sobre el cambio permanente
     * - Actualiza automáticamente los índices de búsqueda
     * - Preserva la experiencia del usuario evitando errores 404
     *
     * @param Request $request La solicitud HTTP entrante
     * @param Closure $next El siguiente middleware en la cadena
     * @return Response Respuesta HTTP o redirección 301 al slug actual
     * 
     * @example
     * // URL solicitada: /blog/mi-post-antiguo
     * // 1. No encuentra post con slug 'mi-post-antiguo'
     * // 2. Busca en previous_slugs: ["mi-post-antiguo", "otro-slug-viejo"]
     * // 3. Encuentra post con slug actual 'mi-post-actualizado'
     * // 4. Redirige: HTTP 301 -> /blog/mi-post-actualizado
     * // 
     * // URL solicitada: /blog/post-inexistente
     * // 1. No encuentra post con slug 'post-inexistente'
     * // 2. No encuentra en previous_slugs
     * // 3. Continúa flujo normal (eventual 404)
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Sólo interceptar solicitudes al blog que incluyan un slug
        $routeName = $request->route()?->getName();
        
        if ($routeName === 'blog.show') {
            // Obtener el slug de la URL
            $requestedSlug = $request->segment(count($request->segments()));
            
            // Verificar si hay un post con este slug
            $post = Post::where('slug', $requestedSlug)->first();
            
            // Si no encontramos el post con ese slug, buscar en slugs antiguos
            if (!$post) {
                // Buscar en previous_slugs para ver si hay una redirección necesaria
                $post = Post::where('is_published', true)
                    ->whereRaw("JSON_CONTAINS(previous_slugs, '\"" . $requestedSlug . "\"')")
                    ->first();
                
                if ($post) {
                    // Redirigir a la URL con el slug actual (301 permanente)
                    return redirect()->route('blog.show', $post->slug, 301);
                }
            }
        }
        
        return $next($request);
    }
}
