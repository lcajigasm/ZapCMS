<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

/**
 * Resource CommentResource API v1 - Transformación de datos de comentarios para API
 * 
 * Esta clase transforma modelos Comment de Eloquent en representaciones JSON
 * consistentes para la API REST v1. Proporciona una capa de abstracción
 * entre los modelos internos de comentarios y la respuesta de la API,
 * permitiendo control granular sobre la exposición de datos.
 * 
 * Funcionalidades principales:
 * - Transformación consistente de modelos Comment a JSON
 * - Mapeo de campos internos a nombres de API (user_id -> userId)
 * - Formateo automático de timestamps ISO 8601
 * - Esquema OpenAPI integrado para documentación Swagger
 * - Preparación para carga condicional de relaciones usuario
 * - Estructura optimizada para respuestas de API REST
 * 
 * Características técnicas:
 * - Extiende JsonResource de Laravel para funcionalidad estándar
 * - Utiliza atributos PHP 8 para esquemas OpenAPI
 * - Mapeo de campos snake_case a camelCase para consistencia
 * - Formateo automático de fechas en ISO 8601
 * - Integración con documentación Swagger automática
 * - Preparado para expansión con relaciones usuario
 * 
 * Campos expuestos en la API:
 * - id: Identificador único del comentario (integer)
 * - body: Contenido del comentario (string)
 * - userId: ID del usuario autor (integer, mapeado desde user_id)
 * - postId: ID del post relacionado (integer, mapeado desde post_id)
 * - createdAt: Fecha de creación (ISO 8601)
 * - updatedAt: Fecha de última actualización (ISO 8601)
 * 
 * Casos de uso:
 * - Respuestas de endpoints GET /posts/{post}/comments
 * - Transformación en colecciones de comentarios
 * - Respuestas de creación y actualización de comentarios
 * - Documentación automática de API con Swagger
 * - Consistencia en formato de respuestas JSON
 * 
 * @package App\Http\Resources\V1
 * @author Luis Cajigas
 * @version 1.0
 */
#[OA\Schema(
    schema: 'CommentResource',
    title: 'Comment Resource',
    description: 'Represents a single comment on a post',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 101),
        new OA\Property(property: 'body', type: 'string', example: 'This is a insightful comment!'),
        new OA\Property(property: 'userId', type: 'integer', description: 'ID of the user who wrote the comment', example: 5),
        new OA\Property(property: 'postId', type: 'integer', description: 'ID of the post this comment belongs to', example: 1),
        new OA\Property(property: 'createdAt', type: 'string', format: 'date-time', example: '2024-01-03T10:00:00Z'),
        new OA\Property(property: 'updatedAt', type: 'string', format: 'date-time', example: '2024-01-03T11:20:00Z')
        // Later, add user details: new OA\Property(property: 'user', ref: '#/components/schemas/UserResource', nullable: true)
    ]
)]
class CommentResource extends JsonResource
{
    /**
     * Transforma el recurso en un array para respuesta JSON.
     * 
     * Convierte el modelo Comment de Eloquent en una representación JSON
     * consistente para la API. Incluye mapeo de campos de snake_case a
     * camelCase para seguir convenciones de JavaScript y formateo automático
     * de timestamps en formato ISO 8601.
     * 
     * Transformaciones aplicadas:
     * - user_id -> userId: Mapeo a camelCase para consistencia
     * - post_id -> postId: Mapeo a camelCase para consistencia
     * - Timestamps automáticos en formato ISO 8601
     * - Estructura consistente para todos los endpoints
     * 
     * Futuras expansiones:
     * - Carga condicional de datos de usuario autor
     * - Información de estado del comentario (aprobado, pendiente)
     * - Metadatos adicionales como IP, user agent
     * 
     * @param Request $request Solicitud HTTP actual (para contexto)
     * @return array<string, mixed> Representación del comentario para JSON
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,                              // ID único del comentario
            'body' => $this->body,                          // Contenido del comentario
            'userId' => $this->user_id,                     // ID del usuario autor (camelCase)
            'postId' => $this->post_id,                     // ID del post relacionado (camelCase)
            'createdAt' => $this->created_at,               // Fecha de creación (ISO 8601)
            'updatedAt' => $this->updated_at,               // Fecha de actualización (ISO 8601)
            // Consider adding user details later: 'user' => new UserResource($this->whenLoaded('user'))
        ];
    }
}
