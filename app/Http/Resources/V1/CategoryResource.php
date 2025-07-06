<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

/**
 * Resource CategoryResource API v1 - Transformación de datos de categorías para API
 * 
 * Esta clase transforma modelos Category de Eloquent en representaciones JSON
 * consistentes para la API REST v1. Proporciona una capa de abstracción
 * entre los modelos internos de categorías y la respuesta de la API, permitiendo
 * control granular sobre la exposición de datos y formateo consistente.
 * 
 * Funcionalidades principales:
 * - Transformación consistente de modelos Category a JSON
 * - Mapeo de campos internos a nombres de API (camelCase)
 * - Formateo automático de timestamps ISO 8601
 * - Esquema OpenAPI integrado para documentación Swagger
 * - Estructura optimizada para respuestas de API REST
 * - Preparado para expansión con relaciones de posts
 * 
 * Características técnicas:
 * - Extiende JsonResource de Laravel para funcionalidad estándar
 * - Utiliza atributos PHP 8 para esquemas OpenAPI
 * - Mapeo de campos snake_case a camelCase para consistencia
 * - Formateo automático de fechas en ISO 8601
 * - Integración con documentación Swagger automática
 * - Estructura preparada para carga condicional de relaciones
 * 
 * Campos expuestos en la API:
 * - id: Identificador único de la categoría (integer)
 * - name: Nombre de la categoría (string)
 * - slug: Slug para URLs amigables (string)
 * - createdAt: Fecha de creación (ISO 8601)
 * - updatedAt: Fecha de última actualización (ISO 8601)
 * 
 * Casos de uso:
 * - Respuestas de endpoints GET /categories/{id}
 * - Transformación en colecciones de categorías
 * - Respuestas de creación y actualización de categorías
 * - Documentación automática de API con Swagger
 * - Consistencia en formato de respuestas JSON
 * - Navegación y filtrado de contenido por categorías
 * 
 * @package App\Http\Resources\V1
 * @author Luis Cajigas
 * @version 1.0
 */
#[OA\Schema(
    schema: 'CategoryResource',
    title: 'Category Resource',
    description: 'Represents a single category for organizing blog content',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'name', type: 'string', example: 'Technology'),
        new OA\Property(property: 'slug', type: 'string', example: 'technology'),
        new OA\Property(property: 'createdAt', type: 'string', format: 'date-time', example: '2024-01-01T12:00:00Z'),
        new OA\Property(property: 'updatedAt', type: 'string', format: 'date-time', example: '2024-01-02T15:30:00Z')
    ]
)]
class CategoryResource extends JsonResource
{
    /**
     * Transforma el recurso en un array para respuesta JSON.
     * 
     * Convierte el modelo Category de Eloquent en una representación JSON
     * consistente para la API. Incluye mapeo de campos a camelCase para
     * seguir convenciones de JavaScript y formateo automático de timestamps
     * en formato ISO 8601.
     * 
     * Transformaciones aplicadas:
     * - Campos en camelCase para consistencia con frontend
     * - Timestamps automáticos en formato ISO 8601
     * - Estructura consistente para todos los endpoints
     * - Slug incluido para navegación y URLs amigables
     * - Preparado para futuras expansiones con posts relacionados
     * 
     * @param Request $request Solicitud HTTP actual (para contexto)
     * @return array<string, mixed> Representación de la categoría para JSON
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,                              // ID único de la categoría
            'name' => $this->name,                          // Nombre de la categoría
            'slug' => $this->slug,                          // Slug para URLs amigables
            'createdAt' => $this->created_at,               // Fecha de creación (ISO 8601)
            'updatedAt' => $this->updated_at,               // Fecha de actualización (ISO 8601)
        ];
    }
}
