<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;
use OpenApi\Attributes as OA;

/**
 * Form Request UpdatePostRequest API v1 - Validación para actualización de posts via API
 * 
 * Esta clase maneja la validación y autorización para la actualización de
 * posts existentes del blog a través de la API REST v1. Implementa reglas
 * de validación específicas para actualizaciones parciales y esquemas OpenAPI
 * para documentación automática de la API con Swagger.
 * 
 * Funcionalidades principales:
 * - Validación de actualización parcial con 'sometimes'
 * - Verificación de existencia de categorías mediante foreign key
 * - Autorización simplificada para usuarios autenticados
 * - Esquema OpenAPI integrado para documentación Swagger
 * - Validación de longitud de campos según límites de base de datos
 * - Soporte para campos opcionales en actualizaciones
 * 
 * Características técnicas:
 * - Extiende FormRequest para validación automática
 * - Utiliza atributos PHP 8 para esquemas OpenAPI
 * - Validación condicional con 'sometimes'
 * - Validación de relaciones con exists rule
 * - Campos opcionales con nullable para flexibilidad
 * - Integración con documentación Swagger automática
 * 
 * Campos validados:
 * - title: Título del post (opcional, string, máximo 255 caracteres)
 * - body: Contenido del post (opcional, string, sin límite específico)
 * - category_id: ID de categoría (opcional, integer, debe existir en BD)
 * 
 * Validación condicional:
 * - Todos los campos son opcionales (sometimes) para permitir actualizaciones parciales
 * - Si se proporciona un campo, debe cumplir todas las reglas de validación
 * 
 * Casos de uso:
 * - Actualización de posts desde aplicaciones cliente
 * - Validación de datos en endpoints API REST PATCH/PUT
 * - Integración con sistemas externos de gestión de contenido
 * - Documentación automática de API con Swagger
 * - Modificación parcial de posts via API
 * 
 * @package App\Http\Requests\Api\V1
 * @author Luis Cajigas
 * @version 1.0
 */
#[OA\Schema(
    schema: 'UpdatePostRequest',
    title: 'Update Post Request',
    description: 'Request body for updating an existing post (only include fields to be updated)',
    properties: [
        new OA\Property(property: 'title', type: 'string', maxLength: 255, example: 'Updated Post Title'),
        new OA\Property(property: 'body', type: 'string', example: 'Updated content of the post.'),
        new OA\Property(property: 'category_id', type: 'integer', nullable: true, description: 'ID of the category', example: 2)
    ]
)]
class UpdatePostRequest extends FormRequest
{
    /**
     * Determina si el usuario está autorizado para realizar esta solicitud.
     * 
     * Implementa una autorización permisiva que permite a cualquier usuario
     * autenticado actualizar posts a través de la API. Esta política puede ser
     * refinada en el futuro para incluir verificaciones de roles, permisos
     * específicos o restricciones basadas en la propiedad del recurso.
     * 
     * @return bool True para permitir a usuarios autenticados actualizar posts
     */
    public function authorize(): bool
    {
        return true; // Allow anyone authenticated for now
    }

    /**
     * Obtiene las reglas de validación que se aplican a la solicitud.
     * 
     * Define reglas de validación específicas para la actualización de posts
     * a través de la API, utilizando 'sometimes' para permitir actualizaciones
     * parciales. Incluye validación de relaciones con categorías existentes
     * y límites de longitud apropiados para la base de datos.
     * 
     * Reglas implementadas:
     * - title: Título opcional, string, máximo 255 caracteres
     * - body: Contenido opcional, string, sin límite específico
     * - category_id: ID de categoría opcional, integer, debe existir en BD
     * 
     * Características especiales:
     * - 'sometimes': Solo valida si el campo está presente en la request
     * - 'nullable': Permite valores null para category_id
     * - 'exists': Verifica que la categoría exista en la base de datos
     * 
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // Use 'sometimes' so rules only apply if the field is present in the request
        return [
            'title' => ['sometimes', 'required', 'string', 'max:255'],                         // Título opcional del post
            'body' => ['sometimes', 'required', 'string'],                                     // Contenido opcional del post
            'category_id' => ['sometimes', 'nullable', 'integer', 'exists:categories,id'],     // Categoría opcional existente
        ];
    }
}
