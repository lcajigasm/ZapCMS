<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Support\Str;

/**
 * Controlador CategoryController - Gestiona las categorías del blog desde el panel de administración
 * 
 * Este controlador maneja todas las operaciones CRUD para las categorías del blog.
 * Las categorías proporcionan una forma de organizar y clasificar los posts del blog
 * de manera jerárquica y estructurada.
 * 
 * Funcionalidades principales:
 * - Listado paginado de categorías con contador de posts
 * - Búsqueda en nombre y slug de categorías
 * - Creación de categorías con generación automática de slugs
 * - Edición de categorías existentes
 * - Eliminación con protección para categorías que tienen posts
 * - Validación de datos mediante Form Requests
 * - Generación automática de URLs amigables
 * 
 * @package App\Http\Controllers\Admin
 * @author Luis Cajigas
 * @version 1.0
 */
class CategoryController extends Controller
{
    /**
     * Muestra una lista paginada de categorías con búsqueda y contador de posts.
     * 
     * Presenta todas las categorías del sistema con información sobre cuántos
     * posts tiene cada una. Incluye funcionalidad de búsqueda por nombre y slug.
     * 
     * @param \Illuminate\Http\Request $request Objeto de solicitud HTTP con parámetros de búsqueda
     * @return \Illuminate\View\View Vista del listado de categorías con resultados paginados
     */
    public function index(\Illuminate\Http\Request $request)
    {
        $query = $request->input('search');
        
        // Construir consulta base con contador de posts para mostrar estadísticas
        $categoriesQuery = Category::withCount('posts');
        
        // Aplicar búsqueda si se proporciona un término
        if ($query) {
            $categoriesQuery->where(function($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")      // Buscar en nombre de categoría
                  ->orWhere('slug', 'like', "%{$query}%");   // Buscar en slug de categoría
            });
        }
        
        // Ejecutar consulta ordenada alfabéticamente y paginar
        $categories = $categoriesQuery->orderBy('name')
                        ->paginate(20)
                        ->withQueryString();
        
        return view('admin.categories.index', compact('categories', 'query'));
    }

    /**
     * Muestra el formulario para crear una nueva categoría.
     * 
     * Presenta el formulario de creación de categorías con campos para
     * nombre y slug (opcional, se genera automáticamente si no se proporciona).
     * 
     * @return \Illuminate\View\View Vista del formulario de creación de categoría
     */
    public function create()
    {
        return view('admin.categories.create');
    }

    /**
     * Almacena una nueva categoría en el sistema.
     * 
     * Procesa la creación de una nueva categoría con validación de datos.
     * Si no se proporciona un slug, se genera automáticamente a partir del nombre.
     * 
     * @param StoreCategoryRequest $request Solicitud validada con datos de la categoría
     * @return \Illuminate\Http\RedirectResponse Redirección al listado con mensaje de éxito
     */
    public function store(StoreCategoryRequest $request)
    {
        // Crear categoría con slug automático si no se proporciona
        $category = Category::create([
            'name' => $request->name,
            'slug' => $request->slug ?? Str::slug($request->name),
        ]);
        
        return redirect()->route('admin.categories.index')
            ->with('success', 'Categoría creada correctamente.');
    }

    /**
     * Muestra el formulario para editar una categoría específica.
     * 
     * Presenta el formulario de edición con los datos actuales de la categoría.
     * Permite modificar tanto el nombre como el slug de la categoría.
     * 
     * @param Category $category Instancia de la categoría a editar
     * @return \Illuminate\View\View Vista del formulario de edición
     */
    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    /**
     * Actualiza una categoría específica en el sistema.
     * 
     * Procesa la actualización de datos de la categoría con validación.
     * Regenera el slug automáticamente si no se proporciona uno nuevo.
     * 
     * @param UpdateCategoryRequest $request Solicitud validada con datos actualizados
     * @param Category $category Instancia de la categoría a actualizar
     * @return \Illuminate\Http\RedirectResponse Redirección al listado con mensaje de éxito
     */
    public function update(UpdateCategoryRequest $request, Category $category)
    {
        // Actualizar categoría con slug automático si no se proporciona
        $category->update([
            'name' => $request->name,
            'slug' => $request->slug ?? Str::slug($request->name),
        ]);
        
        return redirect()->route('admin.categories.index')
            ->with('success', 'Categoría actualizada correctamente.');
    }

    /**
     * Elimina una categoría específica del sistema.
     * 
     * Elimina permanentemente una categoría después de verificar que no
     * tenga posts asociados. Esta protección evita la pérdida de relaciones
     * de datos y mantiene la integridad referencial.
     * 
     * @param Category $category Instancia de la categoría a eliminar
     * @return \Illuminate\Http\RedirectResponse Redirección al listado con mensaje de estado
     */
    public function destroy(Category $category)
    {
        // Protección: verificar que la categoría no tenga posts asociados
        if ($category->posts()->count() > 0) {
            return redirect()->route('admin.categories.index')
                ->with('error', 'No se puede eliminar una categoría que tiene entradas.');
        }
        
        // Eliminar categoría si no tiene posts asociados
        $category->delete();
        
        return redirect()->route('admin.categories.index')
            ->with('success', 'Categoría eliminada correctamente.');
    }
}
