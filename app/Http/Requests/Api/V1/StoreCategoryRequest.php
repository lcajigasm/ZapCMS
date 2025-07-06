<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use OpenApi\Attributes as OA;

/**
 * Form Request StoreCategoryRequest API v1 - Validación para creación de categorías via API
 * 
 * Esta clase maneja la validación y autorización para la creación de nuevas
 * categorías del blog a través de la API REST v1. Implementa reglas de validación
 * específicas para categorías y esquemas OpenAPI para documentación automática
 * de la API con Swagger.
 * 
 * Funcionalidades principales:
 * - Validación de campos esenciales para categorías (nombre, slug)
 * - Verificación de unicidad de nombre y slug
 * - Autorización simplificada para usuarios autenticados
 * - Esquema OpenAPI integrado para documentación Swagger
 * - Validación de longitud de campos según límites de base de datos
 * - Prevención de duplicados mediante validación unique
 * 
 * Características técnicas:
 * - Extiende FormRequest para validación automática
 * - Utiliza atributos PHP 8 para esquemas OpenAPI
 * - Validación de unicidad con Rule::unique()
 * - Límites de longitud apropiados para base de datos
 * - Integración con documentación Swagger automática
 * - Compatibilidad con endpoints REST estándar
 * 
 * Campos validados:
 * - name: Nombre de la categoría (requerido, string, máximo 255 caracteres, único)
 * - slug: Slug para URLs (requerido, string, máximo 255 caracteres, único)
 * 
 * Campos automáticos (no validados):
 * - created_at/updated_at: Timestamps automáticos de Eloquent
 * 
 * Casos de uso:
 * - Creación de categorías desde aplicaciones cliente
 * - Validación de datos en endpoints API REST
 * - Integración con sistemas externos de gestión de contenido
 * - Documentación automática de API con Swagger
 * - Gestión de taxonomía del blog via API
 * 
 * @package App\Http\Requests\Api\V1
 * @author Luis Cajigas
 * @version 1.0
 */
#[OA\Schema(
    schema: 'StoreCategoryRequest',
    title: 'Store Category Request',
    description: 'Request body for creating a new category',
    required: ['name', 'slug'],
    properties: [
        new OA\Property(property: 'name', type: 'string', maxLength: 255, example: 'Technology'),
        new OA\Property(property: 'slug', type: 'string', maxLength: 255, example: 'technology')
    ]
)]
class StoreCategoryRequest extends FormRequest
{
    /**
     * Determina si el usuario está autorizado para realizar esta solicitud.
     * 
     * Implementa una autorización permisiva que permite a cualquier usuario
     * autenticado crear categorías a través de la API. Esta política puede ser
     * refinada en el futuro para incluir verificaciones de roles, permisos
     * específicos o restricciones basadas en el estado de la cuenta.
     * 
     * @return bool True para permitir a usuarios autenticados crear categorías
     */
    public function authorize(): bool
    {
        return true; // Permitir a cualquier usuario autenticado por ahora
    }

    /**
     * Obtiene las reglas de validación que se aplican a la solicitud.
     * 
     * Define reglas de validación específicas para la creación de categorías
     * a través de la API, enfocándose en los campos esenciales. Incluye
     * validación de unicidad para nombre y slug para evitar duplicados
     * y conflictos en URLs.
     * 
     * Reglas implementadas:
     * - name: Nombre requerido, string, máximo 255 caracteres, único en tabla categories
     * - slug: Slug requerido, string, máximo 255 caracteres, único en tabla categories
     * 
     * Campos manejados automáticamente:
     * - timestamps: created_at y updated_at manejados por Eloquent
     * 
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', Rule::unique('categories', 'name')], // Nombre único de categoría
            'slug' => ['required', 'string', 'max:255', Rule::unique('categories', 'slug')], // Slug único para URLs
        ];
    }
}
