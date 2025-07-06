<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

/**
 * Resource PostResource API v1 - Transformación de datos de posts para API
 * 
 * Esta clase transforma modelos Post de Eloquent en representaciones JSON
 * consistentes para la API REST v1. Proporciona una capa de abstracción
 * entre los modelos internos y la respuesta de la API, permitiendo control
 * granular sobre qué datos se exponen y cómo se formatean.
 * 
 * Funcionalidades principales:
 * - Transformación consistente de modelos Post a JSON
 * - Mapeo de campos internos a nombres de API (content -> body)
 * - Carga condicional de relaciones (whenLoaded)
 * - Esquema OpenAPI integrado para documentación Swagger
 * - Formateo automático de timestamps ISO 8601
 * - Soporte para relaciones anidadas (comentarios)
 * 
 * Características técnicas:
 * - Extiende JsonResource de Laravel para funcionalidad estándar
 * - Utiliza atributos PHP 8 para esquemas OpenAPI
 * - Implementa carga condicional para optimización de consultas
 * - Mapeo de campos para consistencia de API
 * - Formateo automático de fechas en ISO 8601
 * - Integración con documentación Swagger automática
 * 
 * Campos expuestos en la API:
 * - id: Identificador único del post (integer)
 * - title: Título del post (string)
 * - body: Contenido del post (mapeado desde content)
 * - createdAt: Fecha de creación (ISO 8601)
 * - updatedAt: Fecha de última actualización (ISO 8601)
 * - comments: Comentarios relacionados (array, carga condicional)
 * 
 * Casos de uso:
 * - Respuestas de endpoints GET /posts/{id}
 * - Transformación en colecciones de posts
 * - Respuestas de creación y actualización de posts
 * - Documentación automática de API con Swagger
 * - Consistencia en formato de respuestas JSON
 * 
 * @package App\Http\Resources\V1
 * @author Luis Cajigas
 * @version 1.0
 */
#[OA\Schema(
    schema: 'PostResource',
    title: 'Post Resource',
    description: 'Represents a single blog post',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'title', type: 'string', example: 'Understanding Laravel Resources'),
        new OA\Property(property: 'body', type: 'string', example: 'The main content of the post...'),
        new OA\Property(property: 'createdAt', type: 'string', format: 'date-time', example: '2024-01-01T12:00:00Z'),
        new OA\Property(property: 'updatedAt', type: 'string', format: 'date-time', example: '2024-01-02T15:30:00Z'),
        
        new OA\Property(property: 'comments', type: 'array', items: new OA\Items(ref: '#/components/schemas/CommentResource'), nullable: true)
    ]
)]
class PostResource extends JsonResource
{
    /**
     * Transforma el recurso en un array para respuesta JSON.
     * 
     * Convierte el modelo Post de Eloquent en una representación JSON
     * consistente para la API. Incluye mapeo de campos, formateo de
     * fechas y carga condicional de relaciones para optimizar las
     * consultas y proporcionar respuestas coherentes.
     * 
     * Transformaciones aplicadas:
     * - content -> body: Mapeo de campo interno a nombre de API
     * - Timestamps automáticos en formato ISO 8601
     * - Carga condicional de comentarios para evitar N+1 queries
     * - Estructura consistente para todos los endpoints
     * 
     * @param Request $request Solicitud HTTP actual (para contexto)
     * @return array<string, mixed> Representación del post para JSON
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,                              // ID único del post
            'title' => $this->title,                        // Título del post
            'body' => $this->content,                       // Contenido (mapeado desde content)
            'createdAt' => $this->created_at,               // Fecha de creación (ISO 8601)
            'updatedAt' => $this->updated_at,               // Fecha de actualización (ISO 8601)
            'comments' => $this->whenLoaded('comments'),    // Comentarios (solo si están cargados)
        ];
    }
}
