<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use OpenApi\Attributes as OA;

/**
 * Form Request UpdateCategoryRequest API v1 - Validación para actualización de categorías via API
 * 
 * Esta clase maneja la validación y autorización para la actualización de
 * categorías existentes del blog a través de la API REST v1. Implementa reglas
 * de validación específicas para actualizaciones parciales, verificación de
 * unicidad excluyendo el registro actual y esquemas OpenAPI para documentación.
 * 
 * Funcionalidades principales:
 * - Validación de actualización parcial con 'sometimes'
 * - Verificación de unicidad excluyendo categoría actual
 * - Autorización simplificada para usuarios autenticados
 * - Esquema OpenAPI integrado para documentación Swagger
 * - Validación de longitud de campos según límites de base de datos
 * - Prevención de duplicados con exclusión de registro actual
 * 
 * Características técnicas:
 * - Extiende FormRequest para validación automática
 * - Utiliza atributos PHP 8 para esquemas OpenAPI
 * - Utiliza Rule::unique()->ignore() para exclusión
 * - Validación condicional con 'sometimes'
 * - Obtiene categoría desde parámetros de ruta
 * - Integración con documentación Swagger automática
 * 
 * Campos validados:
 * - name: Nombre de la categoría (opcional, string, máximo 255 caracteres, único excluyendo actual)
 * - slug: Slug para URLs (opcional, string, máximo 255 caracteres, único excluyendo actual)
 * 
 * Validación condicional:
 * - Todos los campos son opcionales (sometimes) para permitir actualizaciones parciales
 * - Si se proporciona un campo, debe cumplir todas las reglas de validación
 * 
 * Casos de uso:
 * - Actualización de categorías desde aplicaciones cliente
 * - Validación de datos en endpoints API REST PATCH/PUT
 * - Integración con sistemas externos de gestión de contenido
 * - Documentación automática de API con Swagger
 * - Modificación parcial de categorías via API
 * 
 * @package App\Http\Requests\Api\V1
 * @author Luis Cajigas
 * @version 1.0
 */
#[OA\Schema(
    schema: 'UpdateCategoryRequest',
    title: 'Update Category Request',
    description: 'Request body for updating an existing category (only include fields to be updated)',
    properties: [
        new OA\Property(property: 'name', type: 'string', maxLength: 255, example: 'Updated Technology'),
        new OA\Property(property: 'slug', type: 'string', maxLength: 255, example: 'updated-technology')
    ]
)]
class UpdateCategoryRequest extends FormRequest
{
    /**
     * Determina si el usuario está autorizado para realizar esta solicitud.
     * 
     * Implementa una autorización permisiva que permite a cualquier usuario
     * autenticado actualizar categorías a través de la API. Esta política puede
     * ser refinada en el futuro para incluir verificaciones de roles, permisos
     * específicos o restricciones basadas en la propiedad del recurso.
     * 
     * @return bool True para permitir a usuarios autenticados actualizar categorías
     */
    public function authorize(): bool
    {
        return true; // Permitir a cualquier usuario autenticado por ahora
    }

    /**
     * Obtiene las reglas de validación que se aplican a la solicitud.
     * 
     * Define reglas de validación específicas para la actualización de categorías
     * a través de la API, utilizando 'sometimes' para permitir actualizaciones
     * parciales. Incluye validación de unicidad excluyendo la categoría actual
     * para permitir mantener los mismos valores.
     * 
     * Reglas implementadas:
     * - name: Nombre opcional, string, máximo 255 caracteres, único excluyendo actual
     * - slug: Slug opcional, string, máximo 255 caracteres, único excluyendo actual
     * 
     * Características especiales:
     * - 'sometimes': Solo valida si el campo está presente en la request
     * - Rule::unique()->ignore(): Excluye la categoría actual de la validación de unicidad
     * 
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // Obtener la categoría que se está actualizando desde la ruta
        $category = $this->route('category'); // Asume que el nombre del parámetro de ruta es 'category'

        return [
            'name' => [                                                                 // Nombre único excluyendo actual
                'sometimes', 
                'required', 
                'string', 
                'max:255', 
                Rule::unique('categories', 'name')->ignore($category->id)
            ],
            'slug' => [                                                                 // Slug único excluyendo actual
                'sometimes', 
                'required', 
                'string', 
                'max:255', 
                Rule::unique('categories', 'slug')->ignore($category->id)
            ],
        ];
    }
}
