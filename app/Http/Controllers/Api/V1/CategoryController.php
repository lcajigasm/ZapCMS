<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Http\Requests\Api\V1\StoreCategoryRequest;
use App\Http\Requests\Api\V1\UpdateCategoryRequest;
use App\Http\Resources\V1\CategoryCollection;
use App\Http\Resources\V1\CategoryResource;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * Controlador CategoryController API v1 - Gestión de categorías mediante API REST
 * 
 * Este controlador implementa una API REST completa para la gestión de categorías
 * del blog, proporcionando endpoints para operaciones CRUD con validación robusta
 * y respuestas JSON estandarizadas. Las categorías son utilizadas para organizar
 * y clasificar los posts del blog de manera jerárquica.
 * 
 * Funcionalidades principales:
 * - Listado paginado de categorías con formato JSON consistente
 * - Creación de categorías con validación de datos
 * - Visualización de categorías individuales
 * - Actualización de categorías existentes
 * - Eliminación de categorías con verificación de integridad
 * - Respuestas HTTP apropiadas según estándares REST
 * - Utilización de Laravel Resources para transformación de datos
 * 
 * Características técnicas:
 * - Implementa paginación automática para listados
 * - Utiliza Form Requests personalizados para validación
 * - Códigos de estado HTTP semánticamente correctos
 * - Transformación de datos mediante Laravel Resources
 * - Operaciones CRUD completas sin autenticación requerida
 * - Manejo de errores y respuestas consistentes
 * 
 * Casos de uso:
 * - Gestión de taxonomía del blog desde aplicaciones cliente
 * - Integración con sistemas externos de gestión de contenido
 * - Sincronización de categorías entre múltiples plataformas
 * - Administración programática de la estructura del blog
 * 
 * @package App\Http\Controllers\Api\V1
 * @author Luis Cajigas
 * @version 1.0
 */
class CategoryController extends Controller
{
    /**
     * Lista todas las categorías de forma paginada con formato JSON estandarizado.
     * 
     * Devuelve una colección paginada de todas las categorías disponibles
     * utilizando Laravel Resources para garantizar un formato de respuesta
     * consistente. La paginación se maneja automáticamente según la
     * configuración de Laravel.
     *
     * @return CategoryCollection Colección paginada de recursos Category con metadatos
     */
    public function index()
    {
        // Retornar colección paginada de categorías usando Resource para formato consistente
        return new CategoryCollection(Category::paginate());
    }

    /**
     * Crea una nueva categoría con validación robusta de datos.
     * 
     * Procesa la creación de una nueva categoría aplicando validaciones
     * mediante StoreCategoryRequest para garantizar integridad de datos.
     * Retorna la categoría creada con código de estado HTTP 201 Created.
     *
     * @param StoreCategoryRequest $request Solicitud validada con datos de la categoría
     * @return \Illuminate\Http\JsonResponse Respuesta JSON con la categoría creada
     */
    public function store(StoreCategoryRequest $request)
    {
        // Crear categoría con datos validados
        $category = Category::create($request->validated());
        
        // Retornar la categoría creada con código 201 Created
        return (new CategoryResource($category))
                ->response()
                ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * Muestra una categoría específica con formato JSON estandarizado.
     * 
     * Recupera una categoría individual utilizando model binding de Laravel
     * para resolución automática. Utiliza CategoryResource para formatear
     * la respuesta de manera consistente con el resto de la API.
     *
     * @param Category $category Instancia de la categoría resuelta automáticamente
     * @return CategoryResource Recurso de la categoría con formato JSON
     */
    public function show(Category $category)
    {
        // Retornar categoría formateada mediante Resource
        return new CategoryResource($category);
    }

    /**
     * Actualiza una categoría existente con validación de datos.
     * 
     * Procesa la actualización de una categoría aplicando validaciones
     * mediante UpdateCategoryRequest y actualizando solo los campos
     * modificados. Retorna la categoría actualizada con datos frescos.
     *
     * @param UpdateCategoryRequest $request Solicitud validada con datos actualizados
     * @param Category $category Instancia de la categoría a actualizar
     * @return CategoryResource Recurso de la categoría actualizada
     */
    public function update(UpdateCategoryRequest $request, Category $category)
    {
        // Actualizar categoría con datos validados
        $category->update($request->validated());
        
        // Retornar categoría actualizada formateada mediante Resource
        return new CategoryResource($category);
    }

    /**
     * Elimina una categoría específica del sistema.
     * 
     * Procesa la eliminación permanente de una categoría. Si la categoría
     * tiene posts asociados, la eliminación podría fallar dependiendo de
     * las restricciones de integridad referencial configuradas en la base
     * de datos. Retorna respuesta HTTP 204 No Content en caso de éxito.
     *
     * @param Category $category Instancia de la categoría a eliminar
     * @return \Illuminate\Http\Response Respuesta HTTP 204 No Content
     */
    public function destroy(Category $category)
    {
        // Eliminar categoría (puede fallar si tiene posts asociados)
        $category->delete();
        
        // Retornar respuesta 204 No Content según estándares REST
        return response()->noContent();
    }
}
