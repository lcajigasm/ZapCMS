<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use OpenApi\Attributes as OA;
use App\Http\Resources\V1\PostResource;

/**
 * Collection PostCollection API v1 - Colección de recursos de posts para API
 * 
 * Esta clase maneja colecciones de recursos PostResource para la API REST v1.
 * Proporciona una estructura consistente para respuestas de múltiples posts
 * incluyendo metadatos de paginación, enlaces de navegación y información
 * de la colección siguiendo estándares REST.
 * 
 * Funcionalidades principales:
 * - Colección paginada de recursos PostResource
 * - Metadatos de paginación automáticos (Laravel)
 * - Enlaces de navegación (first, last, prev, next)
 * - Esquema OpenAPI integrado para documentación Swagger
 * - Estructura consistente para respuestas de colecciones
 * - Soporte para filtrado y ordenamiento futuro
 * - Carga condicional de relaciones (comentarios)
 * 
 * Características técnicas:
 * - Extiende ResourceCollection de Laravel
 * - Utiliza atributos PHP 8 para esquemas OpenAPI
 * - Especifica PostResource como tipo de recurso coleccionado
 * - Hereda funcionalidad de paginación de Laravel
 * - Integración con documentación Swagger automática
 * - Estructura preparada para customización futura
 * - Soporte para eager loading de relaciones
 * 
 * Estructura de respuesta:
 * - data: Array de PostResource transformados
 * - links: Enlaces de navegación de paginación
 * - meta: Metadatos de paginación (current_page, total, etc.)
 * 
 * Casos de uso:
 * - Respuestas de endpoints GET /posts
 * - Listados paginados de posts del blog
 * - Navegación entre páginas de posts
 * - Documentación automática de API con Swagger
 * - Consistencia en formato de colecciones JSON
 * - Feeds de contenido para aplicaciones cliente
 * 
 * @package App\Http\Resources\V1
 * @author Luis Cajigas
 * @version 1.0
 */
#[OA\Schema(
    schema: 'PostCollection',
    title: 'Post Collection',
    description: 'A collection of posts with pagination links and meta information.',
    properties: [
        new OA\Property(property: 'data', type: 'array', description: "List of post resources",
            items: new OA\Items(
                type: 'object',
                properties: [
                    new OA\Property(property: 'id', type: 'integer', example: 1),
                    new OA\Property(property: 'title', type: 'string', example: 'Understanding Laravel Resources'),
                    new OA\Property(property: 'body', type: 'string', example: 'The main content of the post...'),
                    new OA\Property(property: 'createdAt', type: 'string', format: 'date-time', example: '2024-01-01T12:00:00Z'),
                    new OA\Property(property: 'updatedAt', type: 'string', format: 'date-time', example: '2024-01-02T15:30:00Z'),
                    new OA\Property(property: 'comments', type: 'array', items: new OA\Items(ref: '#/components/schemas/CommentResource'), nullable: true)
                ]
            )
        ),
        new OA\Property(property: 'links', type: 'object',
            properties: [
                new OA\Property(property: 'first', type: 'string', format: 'url', nullable: true, example: 'http://localhost/api/v1/posts?page=1'),
                new OA\Property(property: 'last', type: 'string', format: 'url', nullable: true, example: 'http://localhost/api/v1/posts?page=5'),
                new OA\Property(property: 'prev', type: 'string', format: 'url', nullable: true, example: null),
                new OA\Property(property: 'next', type: 'string', format: 'url', nullable: true, example: 'http://localhost/api/v1/posts?page=2')
            ]
        ),
        new OA\Property(property: 'meta', type: 'object',
            properties: [
                new OA\Property(property: 'current_page', type: 'integer', example: 1),
                new OA\Property(property: 'from', type: 'integer', nullable: true, example: 1),
                new OA\Property(property: 'last_page', type: 'integer', example: 5),
                new OA\Property(property: 'path', type: 'string', format: 'url', example: 'http://localhost/api/v1/posts'),
                new OA\Property(property: 'per_page', type: 'integer', example: 15),
                new OA\Property(property: 'to', type: 'integer', nullable: true, example: 15),
                new OA\Property(property: 'total', type: 'integer', example: 75)
            ]
        )
    ]
)]
class PostCollection extends ResourceCollection
{
    /**
     * El recurso que esta colección recopila.
     * 
     * Especifica que esta colección maneja recursos de tipo PostResource,
     * asegurando que cada elemento de la colección sea transformado
     * correctamente usando la lógica definida en PostResource.
     *
     * @var string Nombre de clase completamente calificado del recurso
     */
    public $collects = \App\Http\Resources\V1\PostResource::class;

    /**
     * Transforma la colección de recursos en un array para respuesta JSON.
     * 
     * Utiliza la implementación por defecto de ResourceCollection que
     * proporciona estructura estándar con datos, enlaces de paginación
     * y metadatos. Puede ser customizada en el futuro para agregar
     * información adicional específica de posts.
     * 
     * Estructura de respuesta:
     * - data: Array de posts transformados por PostResource
     * - links: Enlaces de navegación (first, last, prev, next)
     * - meta: Información de paginación (total, current_page, etc.)
     * 
     * @param Request $request Solicitud HTTP actual (para contexto)
     * @return array<int|string, mixed> Colección transformada para JSON
     */
    public function toArray(Request $request): array
    {
        return parent::toArray($request);
    }
}
