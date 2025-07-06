<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

/**
 * Resource BlogResource API v1 - Transformación de datos de blogs para API
 * 
 * Esta clase transforma modelos Blog de Eloquent en representaciones JSON
 * consistentes para la API REST v1. Proporciona una capa de abstracción
 * entre los modelos internos de blogs y la respuesta de la API, permitiendo
 * control granular sobre la exposición de datos y formateo consistente.
 * 
 * Funcionalidades principales:
 * - Transformación consistente de modelos Blog a JSON
 * - Mapeo de campos internos a nombres de API (camelCase)
 * - Formateo automático de timestamps ISO 8601
 * - Esquema OpenAPI integrado para documentación Swagger
 * - Estructura optimizada para respuestas de API REST
 * - Preparado para expansión con metadatos adicionales
 * 
 * Características técnicas:
 * - Extiende JsonResource de Laravel para funcionalidad estándar
 * - Utiliza atributos PHP 8 para esquemas OpenAPI
 * - Mapeo de campos snake_case a camelCase para consistencia
 * - Formateo automático de fechas en ISO 8601
 * - Integración con documentación Swagger automática
 * - Estructura preparada para relaciones futuras
 * 
 * Campos expuestos en la API:
 * - id: Identificador único del blog (integer)
 * - name: Nombre del blog (string)
 * - description: Descripción del blog (string, nullable)
 * - createdAt: Fecha de creación (ISO 8601)
 * - updatedAt: Fecha de última actualización (ISO 8601)
 * 
 * Casos de uso:
 * - Respuestas de endpoints GET /blogs/{id}
 * - Transformación en colecciones de blogs
 * - Respuestas de creación y actualización de blogs
 * - Documentación automática de API con Swagger
 * - Consistencia en formato de respuestas JSON
 * 
 * @package App\Http\Resources\V1
 * @author Luis Cajigas
 * @version 1.0
 */
#[OA\Schema(
    schema: 'BlogResource',
    title: 'Blog Resource',
    description: 'Represents a single blog with its basic information',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'name', type: 'string', example: 'My Tech Blog'),
        new OA\Property(property: 'description', type: 'string', nullable: true, example: 'A blog about technology and programming'),
        new OA\Property(property: 'createdAt', type: 'string', format: 'date-time', example: '2024-01-01T12:00:00Z'),
        new OA\Property(property: 'updatedAt', type: 'string', format: 'date-time', example: '2024-01-02T15:30:00Z')
    ]
)]
class BlogResource extends JsonResource
{
    /**
     * Transforma el recurso en un array para respuesta JSON.
     * 
     * Convierte el modelo Blog de Eloquent en una representación JSON
     * consistente para la API. Incluye mapeo de campos a camelCase para
     * seguir convenciones de JavaScript y formateo automático de timestamps
     * en formato ISO 8601.
     * 
     * Transformaciones aplicadas:
     * - Campos en camelCase para consistencia con frontend
     * - Timestamps automáticos en formato ISO 8601
     * - Estructura consistente para todos los endpoints
     * - Preparado para futuras expansiones de metadatos
     * 
     * @param Request $request Solicitud HTTP actual (para contexto)
     * @return array<string, mixed> Representación del blog para JSON
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,                              // ID único del blog
            'name' => $this->name,                          // Nombre del blog
            'description' => $this->description,            // Descripción del blog
            'createdAt' => $this->created_at,               // Fecha de creación (ISO 8601)
            'updatedAt' => $this->updated_at,               // Fecha de actualización (ISO 8601)
        ];
    }
}
