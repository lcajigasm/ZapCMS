<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use OpenApi\Attributes as OA;

/**
 * Collection BlogCollection API v1 - Colección de recursos de blogs para API
 * 
 * Esta clase maneja colecciones de recursos BlogResource para la API REST v1.
 * Proporciona una estructura consistente para respuestas de múltiples blogs
 * incluyendo metadatos de paginación, enlaces de navegación y información
 * de la colección siguiendo estándares REST.
 * 
 * Funcionalidades principales:
 * - Colección paginada de recursos BlogResource
 * - Metadatos de paginación automáticos (Laravel)
 * - Enlaces de navegación (first, last, prev, next)
 * - Esquema OpenAPI integrado para documentación Swagger
 * - Estructura consistente para respuestas de colecciones
 * - Soporte para filtrado y ordenamiento futuro
 * 
 * Características técnicas:
 * - Extiende ResourceCollection de Laravel
 * - Utiliza atributos PHP 8 para esquemas OpenAPI
 * - Especifica BlogResource como tipo de recurso coleccionado
 * - Hereda funcionalidad de paginación de Laravel
 * - Integración con documentación Swagger automática
 * - Estructura preparada para customización futura
 * 
 * Estructura de respuesta:
 * - data: Array de BlogResource transformados
 * - links: Enlaces de navegación de paginación
 * - meta: Metadatos de paginación (current_page, total, etc.)
 * 
 * Casos de uso:
 * - Respuestas de endpoints GET /blogs
 * - Listados paginados de blogs
 * - Navegación entre páginas de blogs
 * - Documentación automática de API con Swagger
 * - Consistencia en formato de colecciones JSON
 * 
 * @package App\Http\Resources\V1
 * @author Luis Cajigas
 * @version 1.0
 */
#[OA\Schema(
    schema: 'BlogCollection',
    title: 'Blog Collection',
    description: 'A collection of blogs with pagination links and meta information.',
    properties: [
        new OA\Property(property: 'data', type: 'array', description: "List of blog resources",
            items: new OA\Items(ref: '#/components/schemas/BlogResource')
        ),
        new OA\Property(property: 'links', type: 'object',
            properties: [
                new OA\Property(property: 'first', type: 'string', format: 'url', nullable: true, example: 'http://localhost/api/v1/blogs?page=1'),
                new OA\Property(property: 'last', type: 'string', format: 'url', nullable: true, example: 'http://localhost/api/v1/blogs?page=3'),
                new OA\Property(property: 'prev', type: 'string', format: 'url', nullable: true, example: null),
                new OA\Property(property: 'next', type: 'string', format: 'url', nullable: true, example: 'http://localhost/api/v1/blogs?page=2')
            ]
        ),
        new OA\Property(property: 'meta', type: 'object',
            properties: [
                new OA\Property(property: 'current_page', type: 'integer', example: 1),
                new OA\Property(property: 'from', type: 'integer', nullable: true, example: 1),
                new OA\Property(property: 'last_page', type: 'integer', example: 3),
                new OA\Property(property: 'path', type: 'string', format: 'url', example: 'http://localhost/api/v1/blogs'),
                new OA\Property(property: 'per_page', type: 'integer', example: 15),
                new OA\Property(property: 'to', type: 'integer', nullable: true, example: 15),
                new OA\Property(property: 'total', type: 'integer', example: 42)
            ]
        )
    ]
)]
class BlogCollection extends ResourceCollection
{
    /**
     * El recurso que esta colección recopila.
     * 
     * Especifica que esta colección maneja recursos de tipo BlogResource,
     * asegurando que cada elemento de la colección sea transformado
     * correctamente usando la lógica definida en BlogResource.
     *
     * @var string Nombre de clase completamente calificado del recurso
     */
    public $collects = \App\Http\Resources\V1\BlogResource::class;

    /**
     * Transforma la colección de recursos en un array para respuesta JSON.
     * 
     * Utiliza la implementación por defecto de ResourceCollection que
     * proporciona estructura estándar con datos, enlaces de paginación
     * y metadatos. Puede ser customizada en el futuro para agregar
     * información adicional específica de blogs.
     * 
     * Estructura de respuesta:
     * - data: Array de blogs transformados por BlogResource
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
