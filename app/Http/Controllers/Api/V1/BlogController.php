<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Blog;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreBlogRequest;
use App\Http\Requests\Api\V1\UpdateBlogRequest;
use App\Http\Resources\V1\BlogCollection;
use App\Http\Resources\V1\BlogResource;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * Controlador BlogController API v1 - Gestión de configuración del blog mediante API REST
 * 
 * Este controlador implementa una API REST para la gestión de la configuración
 * general del blog, proporcionando endpoints para operaciones CRUD sobre las
 * configuraciones y metadatos del blog. Permite administrar aspectos como
 * título del blog, descripción, configuraciones SEO y otros parámetros globales.
 * 
 * Funcionalidades principales:
 * - Listado paginado de configuraciones del blog
 * - Creación de nuevas configuraciones con validación
 * - Visualización de configuraciones específicas
 * - Actualización de configuraciones existentes
 * - Eliminación de configuraciones obsoletas
 * - Respuestas HTTP apropiadas según estándares REST
 * - Utilización de Laravel Resources para transformación de datos
 * 
 * Características técnicas:
 * - Implementa paginación automática para listados
 * - Utiliza Form Requests personalizados para validación robusta
 * - Códigos de estado HTTP semánticamente correctos
 * - Transformación de datos mediante Laravel Resources
 * - Operaciones CRUD completas para gestión de configuración
 * - Manejo de errores y respuestas consistentes
 * 
 * Casos de uso:
 * - Configuración remota del blog desde aplicaciones de administración
 * - Sincronización de configuraciones entre múltiples entornos
 * - Gestión programática de metadatos y configuraciones SEO
 * - Integración con sistemas externos de gestión de contenido
 * - Administración de configuraciones desde interfaces móviles
 * 
 * Nota: Este controlador maneja la configuración general del blog,
 * no los posts individuales que se gestionan en PostController.
 * 
 * @package App\Http\Controllers\Api\V1
 * @author Luis Cajigas
 * @version 1.0
 */
class BlogController extends Controller
{
    /**
     * Lista todas las configuraciones del blog de forma paginada.
     * 
     * Devuelve una colección paginada de todas las configuraciones del blog
     * disponibles utilizando Laravel Resources para garantizar un formato
     * de respuesta consistente. Útil para obtener múltiples configuraciones
     * o realizar sincronización de configuraciones.
     *
     * @return BlogCollection Colección paginada de recursos Blog con metadatos
     */
    public function index()
    {
        // Retornar colección paginada de configuraciones usando Resource para formato consistente
        return new BlogCollection(Blog::paginate());
    }

    /**
     * Crea una nueva configuración del blog con validación robusta.
     * 
     * Procesa la creación de una nueva configuración del blog aplicando
     * validaciones mediante StoreBlogRequest para garantizar integridad
     * de datos. Útil para establecer nuevas configuraciones o parámetros
     * del blog desde aplicaciones cliente.
     *
     * @param StoreBlogRequest $request Solicitud validada con datos de configuración
     * @return \Illuminate\Http\JsonResponse Respuesta JSON con la configuración creada
     */
    public function store(StoreBlogRequest $request)
    {
        // Crear configuración del blog con datos validados
        $blog = Blog::create($request->validated());
        
        // Retornar la configuración creada con código 201 Created
        return (new BlogResource($blog))
                ->response()
                ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * Muestra una configuración específica del blog.
     * 
     * Recupera una configuración individual del blog utilizando model binding
     * de Laravel para resolución automática. Utiliza BlogResource para
     * formatear la respuesta de manera consistente con el resto de la API.
     * Útil para obtener configuraciones específicas por ID.
     *
     * @param Blog $blog Instancia de la configuración resuelta automáticamente
     * @return BlogResource Recurso de la configuración con formato JSON
     */
    public function show(Blog $blog)
    {
        // Retornar configuración formateada mediante Resource
        return new BlogResource($blog);
    }

    /**
     * Actualiza una configuración existente del blog.
     * 
     * Procesa la actualización de una configuración del blog aplicando
     * validaciones mediante UpdateBlogRequest y actualizando solo los
     * campos modificados. Útil para modificar configuraciones como
     * título del blog, descripción, configuraciones SEO, etc.
     *
     * @param UpdateBlogRequest $request Solicitud validada con datos actualizados
     * @param Blog $blog Instancia de la configuración a actualizar
     * @return BlogResource Recurso de la configuración actualizada
     */
    public function update(UpdateBlogRequest $request, Blog $blog)
    {
        // Actualizar configuración del blog con datos validados
        $blog->update($request->validated());
        
        // Retornar configuración actualizada formateada mediante Resource
        return new BlogResource($blog);
    }

    /**
     * Elimina una configuración específica del blog.
     * 
     * Procesa la eliminación permanente de una configuración del blog.
     * Útil para remover configuraciones obsoletas o temporales.
     * Retorna respuesta HTTP 204 No Content en caso de éxito según
     * estándares REST.
     *
     * @param Blog $blog Instancia de la configuración a eliminar
     * @return \Illuminate\Http\Response Respuesta HTTP 204 No Content
     */
    public function destroy(Blog $blog)
    {
        // Eliminar configuración del blog
        $blog->delete();
        
        // Retornar respuesta 204 No Content según estándares REST
        return response()->noContent();
    }
}
