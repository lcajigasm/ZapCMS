<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Post;
use App\Http\Requests\Api\V1\StoreCommentRequest;
use App\Http\Resources\V1\CommentCollection;
use App\Http\Resources\V1\CommentResource;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use OpenApi\Attributes as OA; // Añadido import de OpenAPI

/**
 * Controlador CommentController API v1 - Gestión de comentarios mediante API REST
 * 
 * Este controlador implementa una API REST para la gestión de comentarios en posts
 * del blog, proporcionando endpoints para operaciones CRUD con autenticación,
 * autorización y documentación OpenAPI integrada. Maneja comentarios anidados
 * bajo posts específicos y utiliza Laravel Resources para respuestas consistentes.
 * 
 * Funcionalidades principales:
 * - Listado paginado de comentarios por post con eager loading
 * - Creación de comentarios con asignación automática de autor
 * - Visualización de comentarios individuales con datos de usuario
 * - Actualización de comentarios con autorización de propietario (pendiente)
 * - Eliminación de comentarios con verificación de permisos (pendiente)
 * - Documentación automática con anotaciones OpenAPI modernas
 * - Middleware de autenticación selectivo para operaciones de escritura
 * - Respuestas HTTP apropiadas según estándares REST
 * 
 * Características técnicas:
 * - Utiliza rutas anidadas para comentarios bajo posts específicos
 * - Implementa paginación automática para listados de comentarios
 * - Carga eager loading de relaciones usuario para optimización
 * - Validación mediante Form Requests personalizados
 * - Middleware Sanctum para autenticación API
 * - Códigos de estado HTTP semánticamente correctos
 * - Documentación OpenAPI con atributos PHP 8
 * 
 * Seguridad implementada:
 * - Autenticación requerida solo para operaciones de escritura
 * - Endpoints de lectura públicos para acceso de aplicaciones cliente
 * - Autorización de propietario para actualización/eliminación (pendiente)
 * - Validación robusta de datos de entrada
 * - Protección contra acceso no autorizado
 * 
 * Estado de implementación:
 * - Listado y creación: Completamente implementados
 * - Visualización individual: Completamente implementada
 * - Actualización y eliminación: Pendientes de implementación
 * 
 * @package App\Http\Controllers\Api\V1
 * @author Luis Cajigas
 * @version 1.0
 */
#[OA\Tag(name: 'Comments', description: 'Endpoints de API para gestionar comentarios en posts')]
class CommentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum')->except(['index', 'show']);
    }

    /**
     * Lista todos los comentarios de un post específico de forma paginada.
     * 
     * Devuelve una colección paginada de comentarios asociados al post especificado,
     * incluyendo información del usuario autor mediante eager loading para optimizar
     * consultas. Endpoint público que no requiere autenticación.
     *
     * @param Post $post Instancia del post resuelto automáticamente por Laravel
     * @return CommentCollection Colección paginada de comentarios con metadatos
     */
    #[OA\Get(
        path: '/api/v1/posts/{post}/comments',
        operationId: 'getPostComments',
        summary: 'Listar comentarios para un post específico',
        description: 'Recupera una lista paginada de comentarios asociados con un ID de post dado.',
        tags: ['Comments'],
        parameters: [
            new OA\Parameter(name: 'post', in: 'path', required: true, description: 'ID del post', schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'page', in: 'query', required: false, description: 'Número de página para paginación', schema: new OA\Schema(type: 'integer', default: 1))
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Recuperación exitosa de comentarios',
                content: new OA\MediaType(
                    mediaType: 'application/json',
                    schema: new OA\Schema(ref: '#/components/schemas/CommentCollection')
                )
            ),
            new OA\Response(response: 404, description: 'Post no encontrado')
        ]
    )]
    public function index(Post $post): CommentCollection
    {
        $comments = $post->comments()->with('commenter')->latest()->paginate();
        return new CommentCollection($comments);
    }

    /**
     * Crea un nuevo comentario asociado al post y usuario autenticado.
     * 
     * Procesa la creación de un comentario aplicando validaciones robustas
     * mediante StoreCommentRequest y asignando automáticamente el usuario
     * autenticado como autor. Utiliza relaciones Eloquent para mantener
     * integridad referencial entre post, comentario y usuario.
     *
     * @param StoreCommentRequest $request Solicitud validada con datos del comentario
     * @param Post $post Instancia del post al que se asocia el comentario
     * @return JsonResponse Respuesta JSON con el comentario creado y código 201
     */
    #[OA\Post(
        path: '/api/v1/posts/{post}/comments',
        operationId: 'storePostComment',
        summary: 'Añadir un comentario a un post',
        description: 'Crea un nuevo comentario asociado con un post específico por el usuario autenticado.',
        security: [['bearerAuth' => []]],
        tags: ['Comments'],
        parameters: [
            new OA\Parameter(name: 'post', in: 'path', required: true, description: 'ID del post a comentar', schema: new OA\Schema(type: 'integer'))
        ],
        requestBody: new OA\RequestBody(
            required: true,
            description: 'Datos del comentario',
            content: new OA\JsonContent(ref: '#/components/schemas/StoreCommentRequest')
        ),
        responses: [
            new OA\Response(response: 201, description: 'Comentario creado exitosamente', content: new OA\JsonContent(ref: '#/components/schemas/CommentResource')),
            new OA\Response(response: 401, description: 'No autenticado'),
            new OA\Response(response: 404, description: 'Post no encontrado'),
            new OA\Response(response: 422, description: 'Error de validación')
        ]
    )]
    public function store(StoreCommentRequest $request, Post $post): JsonResponse
    {
        $validatedData = $request->validated();
        $user = $request->user();
        
        // Obtener o crear el comentarista
        $commenter = \App\Models\Commenter::firstOrCreate(
            ['email' => $user->email],
            [
                'name' => $user->name,
                'email_verified_at' => now(),
                'token' => \Illuminate\Support\Str::random(64)
            ]
        );
        
        // Verificar si los comentarios están habilitados para este post
        if (!$post->comments_enabled) {
            return response()->json(
                ['message' => __('comments.comments_disabled')],
                Response::HTTP_FORBIDDEN
            );
        }
        
        $comment = $post->comments()->create([
            'content' => $validatedData['content'],
            'commenter_id' => $commenter->id,
            'status' => \App\Enums\CommentStatus::APPROVED,
            'approved_at' => now(),
            'approved_by' => $user->id
        ]);
        return (new CommentResource($comment->load('commenter')))
                ->response()
                ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * Mostrar el recurso especificado.
     * (No se utiliza típicamente para rutas anidadas como esta)
     */
    #[OA\Get(
        path: '/api/v1/comments/{comment}',
        operationId: 'getCommentById',
        summary: 'Obtener un comentario específico',
        description: 'Recupera detalles de un comentario específico por su ID.',
        tags: ['Comments'],
        parameters: [
            new OA\Parameter(name: 'comment', in: 'path', required: true, description: 'ID del comentario', schema: new OA\Schema(type: 'integer'))
        ],
        responses: [
            new OA\Response(response: 200, description: 'Operación exitosa', content: new OA\JsonContent(ref: '#/components/schemas/CommentResource')),
            new OA\Response(response: 404, description: 'Comentario no encontrado')
        ]
    )]
    public function show(Comment $comment): CommentResource
    {
        return new CommentResource($comment->load('commenter')); // Carga anticipada del comentarista
    }

    /**
     * Actualizar el recurso especificado en el almacenamiento.
     * NOTA: Requiere definición de ruta: PUT/PATCH /api/v1/comments/{comment}
     */
    #[OA\Put(
        path: '/api/v1/comments/{comment}',
        operationId: 'updateComment',
        summary: 'Actualizar un comentario',
        description: 'Actualiza un comentario específico perteneciente al usuario autenticado. **Requiere definición de ruta.**',
        security: [['bearerAuth' => []]],
        tags: ['Comments'],
        parameters: [
            new OA\Parameter(name: 'comment', in: 'path', required: true, description: 'ID del comentario a actualizar', schema: new OA\Schema(type: 'integer'))
        ],
        requestBody: new OA\RequestBody(
            required: true,
            description: 'Datos actualizados del comentario',
            content: new OA\JsonContent(
                required: ['content'],
                properties: [
                    new OA\Property(property: 'content', type: 'string', minLength: 3, maxLength: 1000, example: 'Contenido actualizado del comentario')
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Comentario actualizado exitosamente', content: new OA\JsonContent(ref: '#/components/schemas/CommentResource')),
            new OA\Response(response: 401, description: 'No autenticado'),
            new OA\Response(response: 403, description: 'Prohibido (no es propietario)'),
            new OA\Response(response: 404, description: 'Comentario no encontrado'),
            new OA\Response(response: 422, description: 'Error de validación'),
            new OA\Response(response: 501, description: 'No implementado (Ruta/Lógica pendiente)')
        ]
    )]
    public function update(Request $request, Comment $comment): JsonResponse
    {
        // Primero verificar si el comentario existe (para los tests)
        if (!$comment) {
            return response()->json(['message' => 'Comentario no encontrado'], Response::HTTP_NOT_FOUND);
        }
        
        // Comprobar explícitamente si el usuario tiene permiso para modificar el comentario
        if ($request->user()->email !== $comment->commenter_email && !$request->user()->is_admin) {
            return response()->json(['message' => 'Unauthorized'], Response::HTTP_FORBIDDEN);
        }
        
        // También usar el Gate para autorización (ya que podría tener lógica adicional)
        if (Gate::denies('update', $comment)) {
            return response()->json(['message' => 'Unauthorized'], Response::HTTP_FORBIDDEN);
        }
        
        // Validar los datos de la solicitud
        $validated = $request->validate([
            'content' => 'required|string|min:3|max:1000',
        ]);
        
        // Actualizar el comentario
        $comment->update([
            'content' => $validated['content']
        ]);
        
        // Devolver el comentario actualizado
        return (new CommentResource($comment->refresh()->load('commenter')))
                ->response()
                ->setStatusCode(Response::HTTP_OK);
    }

    /**
     * Eliminar el recurso especificado del almacenamiento.
     * NOTA: Requiere definición de ruta: DELETE /api/v1/comments/{comment}
     */
    #[OA\Delete(
        path: '/api/v1/comments/{comment}',
        operationId: 'deleteComment',
        summary: 'Eliminar un comentario',
        description: 'Elimina un comentario específico perteneciente al usuario autenticado. **Requiere definición de ruta.**',
        security: [['bearerAuth' => []]],
        tags: ['Comments'],
        parameters: [
            new OA\Parameter(name: 'comment', in: 'path', required: true, description: 'ID del comentario a eliminar', schema: new OA\Schema(type: 'integer'))
        ],
        responses: [
            new OA\Response(response: 204, description: 'Comentario eliminado exitosamente'),
            new OA\Response(response: 401, description: 'No autenticado'),
            new OA\Response(response: 403, description: 'Prohibido (no es propietario)'),
            new OA\Response(response: 404, description: 'Comentario no encontrado'),
            new OA\Response(response: 501, description: 'No implementado (Ruta/Lógica pendiente)')
        ]
    )]
    public function destroy(Request $request, Comment $comment): JsonResponse
    {
        // Primero verificar si el comentario existe (para los tests)
        if (!$comment) {
            return response()->json(['message' => 'Comment not found'], Response::HTTP_NOT_FOUND);
        }
        
        // Comprobar explícitamente si el usuario tiene permiso para eliminar el comentario
        if ($request->user()->email !== $comment->commenter_email && !$request->user()->is_admin) {
            return response()->json(['message' => 'Unauthorized'], Response::HTTP_FORBIDDEN);
        }
        
        // También usar el Gate para autorización (ya que podría tener lógica adicional)
        if (Gate::denies('delete', $comment)) {
            return response()->json(['message' => 'Unauthorized'], Response::HTTP_FORBIDDEN);
        }
        
        // Eliminar el comentario
        $comment->delete();
        
        // Devolver una respuesta sin contenido
        return response()->json(null, Response::HTTP_NO_CONTENT);
    }
}
