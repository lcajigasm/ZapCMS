<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTagRequest;
use App\Http\Requests\UpdateTagRequest;
use App\Models\Tag;
use Illuminate\Support\Str;

/**
 * Controlador TagController - Gestiona las etiquetas del blog desde el panel de administración
 * 
 * Este controlador maneja todas las operaciones CRUD para las etiquetas del blog.
 * Las etiquetas proporcionan una forma flexible de clasificar y etiquetar posts
 * mediante relaciones many-to-many, permitiendo múltiples etiquetas por post.
 * 
 * Funcionalidades principales:
 * - Listado paginado de etiquetas con contador de posts asociados
 * - Búsqueda en nombre y slug de etiquetas
 * - Creación de etiquetas con generación automática de slugs
 * - Edición de etiquetas existentes
 * - Eliminación con limpieza automática de relaciones pivot
 * - Validación de datos mediante Form Requests
 * - Generación automática de URLs amigables
 * - Paginación optimizada para grandes cantidades de etiquetas
 * 
 * @package App\Http\Controllers\Admin
 * @author Luis Cajigas
 * @version 1.0
 */
class TagController extends Controller
{
    /**
     * Muestra una lista paginada de etiquetas con búsqueda y contador de posts.
     * 
     * Presenta todas las etiquetas del sistema con información sobre cuántos
     * posts tiene cada una. Incluye funcionalidad de búsqueda por nombre y slug.
     * Usa paginación de 30 elementos por página para manejar grandes cantidades.
     * 
     * @param \Illuminate\Http\Request $request Objeto de solicitud HTTP con parámetros de búsqueda
     * @return \Illuminate\View\View Vista del listado de etiquetas con resultados paginados
     */
    public function index(\Illuminate\Http\Request $request)
    {
        $query = $request->input('search');
        
        // Construir consulta base con contador de posts para mostrar estadísticas de uso
        $tagsQuery = Tag::withCount('posts');
        
        // Aplicar búsqueda si se proporciona un término
        if ($query) {
            $tagsQuery->where(function($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")      // Buscar en nombre de etiqueta
                  ->orWhere('slug', 'like', "%{$query}%");   // Buscar en slug de etiqueta
            });
        }
        
        // Ejecutar consulta ordenada alfabéticamente y paginar con más elementos por página
        $tags = $tagsQuery->orderBy('name')
                  ->paginate(30)
                  ->withQueryString();
        
        return view('admin.tags.index', compact('tags', 'query'));
    }

    /**
     * Muestra el formulario para crear una nueva etiqueta.
     * 
     * Presenta el formulario de creación de etiquetas con campos para
     * nombre y slug (opcional, se genera automáticamente si no se proporciona).
     * 
     * @return \Illuminate\View\View Vista del formulario de creación de etiqueta
     */
    public function create()
    {
        return view('admin.tags.create');
    }

    /**
     * Almacena una nueva etiqueta en el sistema.
     * 
     * Procesa la creación de una nueva etiqueta con validación de datos.
     * Si no se proporciona un slug, se genera automáticamente a partir del nombre
     * para crear URLs amigables y optimizadas para SEO.
     * 
     * @param StoreTagRequest $request Solicitud validada con datos de la etiqueta
     * @return \Illuminate\Http\RedirectResponse Redirección al listado con mensaje de éxito
     */
    public function store(StoreTagRequest $request)
    {
        // Crear etiqueta con slug automático si no se proporciona
        $tag = Tag::create([
            'name' => $request->name,
            'slug' => $request->slug ?? Str::slug($request->name),
        ]);
        
        return redirect()->route('admin.tags.index')
            ->with('success', 'Etiqueta creada correctamente.');
    }

    /**
     * Muestra el formulario para editar una etiqueta específica.
     * 
     * Presenta el formulario de edición con los datos actuales de la etiqueta.
     * Permite modificar tanto el nombre como el slug de la etiqueta.
     * 
     * @param Tag $tag Instancia de la etiqueta a editar
     * @return \Illuminate\View\View Vista del formulario de edición
     */
    public function edit(Tag $tag)
    {
        return view('admin.tags.edit', compact('tag'));
    }

    /**
     * Actualiza una etiqueta específica en el sistema.
     * 
     * Procesa la actualización de datos de la etiqueta con validación.
     * Regenera el slug automáticamente si no se proporciona uno nuevo,
     * manteniendo la consistencia de URLs.
     * 
     * @param UpdateTagRequest $request Solicitud validada con datos actualizados
     * @param Tag $tag Instancia de la etiqueta a actualizar
     * @return \Illuminate\Http\RedirectResponse Redirección al listado con mensaje de éxito
     */
    public function update(UpdateTagRequest $request, Tag $tag)
    {
        // Actualizar etiqueta con slug automático si no se proporciona
        $tag->update([
            'name' => $request->name,
            'slug' => $request->slug ?? Str::slug($request->name),
        ]);
        
        return redirect()->route('admin.tags.index')
            ->with('success', 'Etiqueta actualizada correctamente.');
    }

    /**
     * Elimina una etiqueta específica del sistema.
     * 
     * Elimina permanentemente una etiqueta del sistema. Las relaciones pivot
     * con posts se eliminan automáticamente gracias a la configuración de
     * la base de datos, manteniendo la integridad referencial.
     * 
     * @param Tag $tag Instancia de la etiqueta a eliminar
     * @return \Illuminate\Http\RedirectResponse Redirección al listado con mensaje de éxito
     */
    public function destroy(Tag $tag)
    {
        // Eliminar etiqueta (las relaciones pivot se eliminan automáticamente)
        $tag->delete();
        
        return redirect()->route('admin.tags.index')
            ->with('success', 'Etiqueta eliminada correctamente.');
    }
}
