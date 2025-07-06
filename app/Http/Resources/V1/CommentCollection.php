<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use OpenApi\Attributes as OA;

/**
 * Collection CommentCollection API v1 - Colección de recursos de comentarios para API
 * 
 * Esta clase maneja colecciones de recursos CommentResource para la API REST v1.
 * Proporciona una estructura consistente para respuestas de múltiples comentarios
 * incluyendo metadatos de paginación, enlaces de navegación y información
 * de la colección siguiendo estándares REST.
 * 
 * Funcionalidades principales:
 * - Colección paginada de recursos CommentResource
 * - Metadatos de paginación automáticos (Laravel)
 * - Enlaces de navegación (first, last, prev, next)
 * - Esquema OpenAPI integrado para documentación Swagger
 * - Estructura consistente para respuestas de colecciones
 * - Soporte para filtrado y ordenamiento futuro
 * - Integración con endpoints de posts anidados
 * 
 * Características técnicas:
 * - Extiende ResourceCollection de Laravel
 * - Utiliza atributos PHP 8 para esquemas OpenAPI
 * - Especifica CommentResource como tipo de recurso coleccionado
 * - Hereda funcionalidad de paginación de Laravel
 * - Integración con documentación Swagger automática
 * - Estructura preparada para customización futura
 * - Soporte para rutas anidadas (/posts/{post}/comments)
 * 
 * Estructura de respuesta:
 * - data: Array de CommentResource transformados
 * - links: Enlaces de navegación de paginación
 * - meta: Metadatos de paginación (current_page, total, etc.)
 * 
 * Casos de uso:
 * - Respuestas de endpoints GET /posts/{post}/comments
 * - Listados paginados de comentarios de un post
 * - Navegación entre páginas de comentarios
 * - Documentación automática de API con Swagger
 * - Consistencia en formato de colecciones JSON
 * - Sistemas de discusión y feedback
 * 
 * @package App\Http\Resources\V1
 * @author Luis Cajigas
 * @version 1.0
 */
#[OA\Schema(
    schema: 'CommentCollection',
    title: 'Comment Collection',
    description: 'A collection of comments with pagination links and meta information.',
    properties: [
        new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/CommentResource')),
        new OA\Property(property: 'links', type: 'object',
            properties: [
                new OA\Property(property: 'first', type: 'string', format: 'url', nullable: true, example: 'http://localhost/api/v1/posts/1/comments?page=1'),
                new OA\Property(property: 'last', type: 'string', format: 'url', nullable: true, example: 'http://localhost/api/v1/posts/1/comments?page=3'),
                new OA\Property(property: 'prev', type: 'string', format: 'url', nullable: true, example: null),
                new OA\Property(property: 'next', type: 'string', format: 'url', nullable: true, example: 'http://localhost/api/v1/posts/1/comments?page=2')
            ]
        ),
        new OA\Property(property: 'meta', type: 'object',
            properties: [
                new OA\Property(property: 'current_page', type: 'integer', example: 1),
                new OA\Property(property: 'from', type: 'integer', nullable: true, example: 1),
                new OA\Property(property: 'last_page', type: 'integer', example: 3),
                new OA\Property(property: 'path', type: 'string', format: 'url', example: 'http://localhost/api/v1/posts/1/comments'),
                new OA\Property(property: 'per_page', type: 'integer', example: 15),
                new OA\Property(property: 'to', type: 'integer', nullable: true, example: 15),
                new OA\Property(property: 'total', type: 'integer', example: 42)
            ]
        )
    ]
)]
class CommentCollection extends ResourceCollection
{
    /**
     * El recurso que esta colección recopila.
     * 
     * Especifica que esta colección maneja recursos de tipo CommentResource,
     * asegurando que cada elemento de la colección sea transformado
     * correctamente usando la lógica definida en CommentResource.
     *
     * @var string Nombre de clase completamente calificado del recurso
     */
    public $collects = \App\Http\Resources\V1\CommentResource::class;

    /**
     * Transforma la colección de recursos en un array para respuesta JSON.
     * 
     * Utiliza la implementación por defecto de ResourceCollection que
     * proporciona estructura estándar con datos, enlaces de paginación
     * y metadatos. Puede ser customizada en el futuro para agregar
     * información adicional específica de comentarios.
     * 
     * Estructura de respuesta:
     * - data: Array de comentarios transformados por CommentResource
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
