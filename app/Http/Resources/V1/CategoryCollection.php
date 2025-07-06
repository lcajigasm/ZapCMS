<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use OpenApi\Attributes as OA;

/**
 * Collection CategoryCollection API v1 - Colección de recursos de categorías para API
 * 
 * Esta clase maneja colecciones de recursos CategoryResource para la API REST v1.
 * Proporciona una estructura consistente para respuestas de múltiples categorías
 * incluyendo metadatos de paginación, enlaces de navegación y información
 * de la colección siguiendo estándares REST.
 * 
 * Funcionalidades principales:
 * - Colección paginada de recursos CategoryResource
 * - Metadatos de paginación automáticos (Laravel)
 * - Enlaces de navegación (first, last, prev, next)
 * - Esquema OpenAPI integrado para documentación Swagger
 * - Estructura consistente para respuestas de colecciones
 * - Soporte para filtrado y ordenamiento futuro
 * 
 * Características técnicas:
 * - Extiende ResourceCollection de Laravel
 * - Utiliza atributos PHP 8 para esquemas OpenAPI
 * - Especifica CategoryResource como tipo de recurso coleccionado
 * - Hereda funcionalidad de paginación de Laravel
 * - Integración con documentación Swagger automática
 * - Estructura preparada para customización futura
 * 
 * Estructura de respuesta:
 * - data: Array de CategoryResource transformados
 * - links: Enlaces de navegación de paginación
 * - meta: Metadatos de paginación (current_page, total, etc.)
 * 
 * Casos de uso:
 * - Respuestas de endpoints GET /categories
 * - Listados paginados de categorías
 * - Navegación entre páginas de categorías
 * - Documentación automática de API con Swagger
 * - Consistencia en formato de colecciones JSON
 * - Filtrado y organización de contenido por taxonomía
 * 
 * @package App\Http\Resources\V1
 * @author Luis Cajigas
 * @version 1.0
 */
#[OA\Schema(
    schema: 'CategoryCollection',
    title: 'Category Collection',
    description: 'A collection of categories with pagination links and meta information.',
    properties: [
        new OA\Property(property: 'data', type: 'array', description: "List of category resources",
            items: new OA\Items(ref: '#/components/schemas/CategoryResource')
        ),
        new OA\Property(property: 'links', type: 'object',
            properties: [
                new OA\Property(property: 'first', type: 'string', format: 'url', nullable: true, example: 'http://localhost/api/v1/categories?page=1'),
                new OA\Property(property: 'last', type: 'string', format: 'url', nullable: true, example: 'http://localhost/api/v1/categories?page=2'),
                new OA\Property(property: 'prev', type: 'string', format: 'url', nullable: true, example: null),
                new OA\Property(property: 'next', type: 'string', format: 'url', nullable: true, example: 'http://localhost/api/v1/categories?page=2')
            ]
        ),
        new OA\Property(property: 'meta', type: 'object',
            properties: [
                new OA\Property(property: 'current_page', type: 'integer', example: 1),
                new OA\Property(property: 'from', type: 'integer', nullable: true, example: 1),
                new OA\Property(property: 'last_page', type: 'integer', example: 2),
                new OA\Property(property: 'path', type: 'string', format: 'url', example: 'http://localhost/api/v1/categories'),
                new OA\Property(property: 'per_page', type: 'integer', example: 15),
                new OA\Property(property: 'to', type: 'integer', nullable: true, example: 15),
                new OA\Property(property: 'total', type: 'integer', example: 25)
            ]
        )
    ]
)]
class CategoryCollection extends ResourceCollection
{
    /**
     * El recurso que esta colección recopila.
     * 
     * Especifica que esta colección maneja recursos de tipo CategoryResource,
     * asegurando que cada elemento de la colección sea transformado
     * correctamente usando la lógica definida en CategoryResource.
     *
     * @var string Nombre de clase completamente calificado del recurso
     */
    public $collects = \App\Http\Resources\V1\CategoryResource::class;

    /**
     * Transforma la colección de recursos en un array para respuesta JSON.
     * 
     * Utiliza la implementación por defecto de ResourceCollection que
     * proporciona estructura estándar con datos, enlaces de paginación
     * y metadatos. Puede ser customizada en el futuro para agregar
     * información adicional específica de categorías.
     * 
     * Estructura de respuesta:
     * - data: Array de categorías transformadas por CategoryResource
     * - links: Enlaces de navegación (first, last, prev, next)
     * - meta: Información de paginación (total, current_page, etc.)
     * 
     * @param Request $request Solicitud HTTP actual (para contexto)
     * @return array<int|string, mixed> Colección transformada para JSON
     */
    public function toArray(Request $request): array
    {
        return parent::toArray($request);
        // Opcionalmente personalizar la estructura si es necesario, ej.:
        // return [
        //     'data' => $this->collection,
        //     'meta' => [
        //         'total_categories' => $this->collection->count(),
        //         'categories_with_posts' => $this->collection->filter(fn($cat) => $cat->posts_count > 0)->count(),
        //     ],
        // ];
    }
}
