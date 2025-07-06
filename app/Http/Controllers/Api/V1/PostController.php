<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StorePostRequest;
use App\Http\Requests\Api\V1\UpdatePostRequest;
use App\Http\Resources\V1\PostCollection;
use App\Http\Resources\V1\PostResource;
use App\Http\Resources\V1\CommentResource;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use OpenApi\Annotations as OA;

/**
 * Controlador PostController API v1 - Gestión de posts mediante API REST
 * 
 * Este controlador implementa una API REST completa para la gestión de posts
 * del blog, proporcionando endpoints para operaciones CRUD con autenticación,
 * autorización y documentación OpenAPI/Swagger integrada. Utiliza Laravel
 * Resources para formatear respuestas consistentes y Form Requests para
 * validación robusta de datos.
 * 
 * Funcionalidades principales:
 * - Listado paginado de posts con formato JSON estandarizado
 * - Creación de posts con validación y asignación automática de autor
 * - Visualización de posts individuales con comentarios relacionados
 * - Actualización de posts con autorización de propietario
 * - Eliminación de posts con verificación de permisos
 * - Documentación automática con anotaciones OpenAPI
 * - Respuestas HTTP apropiadas según estándares REST
 * - Integración con sistema de autorización mediante Gates
 * 
 * Características técnicas:
 * - Utiliza Laravel Resources para transformación de datos
 * - Implementa paginación automática para listados
 * - Carga eager loading de relaciones para optimización
 * - Validación mediante Form Requests personalizados
 * - Autorización granular con Laravel Gates
 * - Códigos de estado HTTP semánticamente correctos
 * - Documentación OpenAPI para generación de Swagger
 * 
 * Seguridad implementada:
 * - Autenticación requerida para operaciones de escritura
 * - Autorización de propietario para actualización/eliminación
 * - Validación robusta de datos de entrada
 * - Protección contra acceso no autorizado
 * 
 * @OA\Tag(
 *     name="Posts",
 *     description="Endpoints de API para Posts"
 * )
 * 
 * @package App\Http\Controllers\Api\V1
 * @author Luis Cajigas
 * @version 1.0
 */
class PostController extends Controller
{
    /**
     * Lista todos los posts de forma paginada con formato JSON estandarizado.
     * 
     * @OA\Get(
     *     path="/api/v1/posts",
     *     operationId="listPosts",
     *     summary="Obtener listado paginado de posts del blog",
     *     description="Recupera un listado paginado de todos los posts publicados en el blog con metadatos de paginación",
     *     security={{"bearerAuth": {}}},
     *     tags={"Posts"},
     *     @OA\Parameter(
     *         name="page",
     *         in="query",
     *         description="Número de página para paginación",
     *         required=false,
     *         @OA\Schema(type="integer", default=1, minimum=1)
     *     ),
     *     @OA\Parameter(
     *         name="per_page",
     *         in="query",
     *         description="Número de posts por página (máximo 100)",
     *         required=false,
     *         @OA\Schema(type="integer", default=15, minimum=1, maximum=100)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Lista de posts obtenida correctamente",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(
     *                 property="data",
     *                 type="array",
     *                 @OA\Items(
     *                     type="object",
     *                     @OA\Property(property="id", type="integer", example=1),
     *                     @OA\Property(property="title", type="string", example="Mi primer post en ZapCMS"),
     *                     @OA\Property(property="slug", type="string", example="mi-primer-post-zapcms"),
     *                     @OA\Property(property="content", type="string", example="Contenido del post..."),
     *                     @OA\Property(property="published_at", type="string", format="date-time", example="2024-01-15T10:30:00Z")
     *                 )
     *             ),
     *             @OA\Property(
     *                 property="meta",
     *                 type="object",
     *                 @OA\Property(property="current_page", type="integer", example=1),
     *                 @OA\Property(property="total", type="integer", example=50),
     *                 @OA\Property(property="per_page", type="integer", example=15),
     *                 @OA\Property(property="last_page", type="integer", example=4)
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="No autorizado - Token de autenticación inválido o faltante",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="message", type="string", example="Unauthenticated"),
     *             @OA\Property(property="error", type="string", example="Token de autenticación requerido")
     *         )
     *     )
     * )
     * 
     * Devuelve una colección paginada de todos los posts disponibles utilizando
     * Laravel Resources para garantizar un formato de respuesta consistente.
     * La paginación se maneja automáticamente según la configuración de Laravel.
     *
     * @return PostCollection Colección paginada de recursos Post con metadatos de paginación
     */
    public function index(): PostCollection
    {
        // Devolver una colección paginada de posts usando Resource para formato consistente
        return new PostCollection(Post::paginate());
    }

    /**
     * Crea un nuevo post asignándolo automáticamente al usuario autenticado.
     *
     * @OA\Post(
     *     path="/api/v1/posts",
     *     operationId="storePost",
     *     summary="Crear un nuevo post",
     *     description="Almacena un nuevo post creado por el usuario autenticado.",
     *     security={{"bearerAuth":{}}},
     *     tags={"Posts"},
     *     @OA\RequestBody(
     *         required=true,
     *         description="Datos del post",
     *         @OA\JsonContent(
     *             @OA\Property(property="title", type="string", example="Título del Nuevo Post"),
     *             @OA\Property(property="content", type="string", example="Contenido del post aquí...")
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Post creado exitosamente",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="id", type="integer", example=1),
     *             @OA\Property(property="title", type="string", example="Entendiendo los Recursos de Laravel"),
     *             @OA\Property(property="body", type="string", example="El contenido principal del post..."),
     *             @OA\Property(property="createdAt", type="string", format="date-time", example="2024-01-01T12:00:00Z"),
     *             @OA\Property(property="updatedAt", type="string", format="date-time", example="2024-01-02T15:30:00Z"),
     *             @OA\Property(
     *                 property="comments",
     *                 type="array",
     *                 nullable=true,
     *                 @OA\Items(
     *                     type="object",
     *                     @OA\Property(property="id", type="integer"),
     *                     @OA\Property(property="content", type="string"),
     *                     @OA\Property(
     *                         property="user",
     *                         type="object",
     *                         @OA\Property(property="id", type="integer"),
     *                         @OA\Property(property="name", type="string")
     *                     )
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(response=401, description="No autenticado"),
     *     @OA\Response(response=422, description="Error de validación")
     * )
     * 
     * Procesa la creación de un nuevo post aplicando validaciones robustas
     * mediante StorePostRequest y asignando automáticamente el usuario
     * autenticado como autor. Utiliza la relación Eloquent para mantener
     * integridad referencial.
     *
     * @param StorePostRequest $request Solicitud validada con datos del post
     * @return PostResource Recurso del post creado con formato JSON estandarizado
     */
    public function store(StorePostRequest $request): PostResource
    {
        // Crear post asociado al usuario autenticado usando relación Eloquent
        $post = $request->user()->posts()->create($request->validated());
        
        // Retornar el post creado formateado mediante Resource
        return new PostResource($post);
    }

    /**
     * Muestra un post específico con sus comentarios relacionados.
     *
     * @OA\Get(
     *     path="/api/v1/posts/{post}",
     *     operationId="showPost",
     *     summary="Obtener un post específico",
     *     description="Recupera detalles de un post específico por su ID.",
     *     security={{"bearerAuth": {}}},
     *     tags={"Posts"},
     *     @OA\Parameter(
     *         name="post",
     *         in="path",
     *         required=true,
     *         description="ID del post",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Operación exitosa",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="id", type="integer", example=1),
     *             @OA\Property(property="title", type="string", example="Título del Post"),
     *             @OA\Property(property="body", type="string", example="Contenido del post..."),
     *             @OA\Property(property="createdAt", type="string", format="date-time"),
     *             @OA\Property(property="updatedAt", type="string", format="date-time")
     *         )
     *     ),
     *     @OA\Response(response=404, description="Post no encontrado")
     * )
     * 
     * Recupera un post específico utilizando model binding de Laravel para
     * resolución automática. Incluye eager loading de comentarios para
     * optimizar consultas y proporcionar información completa del post.
     *
     * @param Post $post Instancia del post resuelto automáticamente por Laravel
     * @return PostResource Recurso del post con comentarios incluidos
     */
    public function show(Post $post)
    {
        // Cargar comentarios anticipadamente para optimizar la respuesta y evitar N+1
        $post->load('comments');
        
        // Devolver el post formateado mediante el recurso con comentarios incluidos
        return new PostResource($post);
    }

    /**
     * Actualiza un post existente con autorización de propietario.
     *
     * @OA\Put(
     *     path="/api/v1/posts/{post}",
     *     operationId="updatePost",
     *     summary="Actualizar un post existente",
     *     description="Actualiza un post específico perteneciente al usuario autenticado.",
     *     security={{"bearerAuth":{}}},
     *     tags={"Posts"},
     *     @OA\Parameter(
     *         name="post",
     *         in="path",
     *         required=true,
     *         description="ID del post a actualizar",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         description="Datos actualizados del post",
     *         @OA\JsonContent(
     *             @OA\Property(property="title", type="string", example="Título del Post Actualizado"),
     *             @OA\Property(property="body", type="string", example="Contenido actualizado del post...")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Post actualizado exitosamente",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="id", type="integer", example=1),
     *             @OA\Property(property="title", type="string", example="Título Actualizado"),
     *             @OA\Property(property="body", type="string", example="Contenido actualizado..."),
     *             @OA\Property(property="createdAt", type="string", format="date-time", example="2024-01-01T12:00:00Z"),
     *             @OA\Property(property="updatedAt", type="string", format="date-time", example="2024-01-03T18:00:00Z"),
     *             @OA\Property(
     *                 property="comments",
     *                 type="array",
     *                 nullable=true,
     *                 @OA\Items(
     *                     type="object",
     *                     @OA\Property(property="id", type="integer"),
     *                     @OA\Property(property="content", type="string"),
     *                     @OA\Property(
     *                         property="user",
     *                         type="object",
     *                         @OA\Property(property="id", type="integer"),
     *                         @OA\Property(property="name", type="string")
     *                     )
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(response=401, description="No autenticado"),
     *     @OA\Response(response=403, description="Prohibido (no es propietario)"),
     *     @OA\Response(response=404, description="Post no encontrado"),
     *     @OA\Response(response=422, description="Error de validación")
     * )
     * 
     * Procesa la actualización de un post existente verificando primero que
     * el usuario autenticado tenga permisos de edición mediante Laravel Gates.
     * Aplica validaciones robustas y actualiza solo los campos modificados.
     * 
     * @param UpdatePostRequest $request Solicitud validada con datos actualizados
     * @param Post $post Instancia del post a actualizar
     * @return PostResource Recurso del post actualizado con datos frescos
     */
    public function update(UpdatePostRequest $request, Post $post): PostResource
    {
        // Verificar autorización usando Gate para asegurar que solo el propietario puede editar
        Gate::authorize('update', $post);
        
        // Actualizar el post con los datos validados
        $post->update($request->validated());
        
        // Retornar el post actualizado con datos frescos de la base de datos
        return new PostResource($post->refresh());
    }

    /**
     * Elimina un post específico con verificación de permisos de propietario.
     *
     * @OA\Delete(
     *     path="/api/v1/posts/{post}",
     *     operationId="deletePost",
     *     summary="Eliminar un post",
     *     description="Elimina un post específico perteneciente al usuario autenticado.",
     *     tags={"Posts"},
     *     security={{"bearerAuth": {}}},
     *     @OA\Parameter(
     *         name="post",
     *         in="path",
     *         required=true,
     *         description="ID del post a eliminar",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(response=204, description="Post eliminado exitosamente"),
     *     @OA\Response(response=401, description="No autenticado"),
     *     @OA\Response(response=403, description="Prohibido (no es propietario)"),
     *     @OA\Response(response=404, description="Post no encontrado")
     * )
     * 
     * Procesa la eliminación permanente de un post verificando primero que
     * el usuario autenticado tenga permisos de eliminación. Utiliza soft
     * deletes si están configurados en el modelo para permitir recuperación.
     *
     * @param Post $post Instancia del post a eliminar
     * @return Response Respuesta HTTP 204 (No Content) indicando eliminación exitosa
     */
    public function destroy(Post $post): Response
    {
        // Verificar autorización usando Gate para asegurar que solo el propietario puede eliminar
        Gate::authorize('delete', $post);
        
        // Eliminar el post (soft delete si está configurado en el modelo)
        $post->delete();
        
        // Retornar respuesta 204 No Content según estándares REST
        return response()->noContent();
    }
}
