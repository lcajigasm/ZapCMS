<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;
use OpenApi\Attributes as OA;

/**
 * Form Request StorePostRequest API v1 - Validación para creación de posts via API
 * 
 * Esta clase maneja la validación y autorización para la creación de nuevos
 * posts del blog a través de la API REST v1. Implementa reglas de validación
 * específicas para posts y esquemas OpenAPI para documentación automática
 * de la API con Swagger.
 * 
 * Funcionalidades principales:
 * - Validación de campos esenciales para posts (título, contenido)
 * - Verificación de existencia de categorías mediante foreign key
 * - Autorización simplificada para usuarios autenticados
 * - Esquema OpenAPI integrado para documentación Swagger
 * - Validación de longitud de campos según límites de base de datos
 * - Soporte para campos opcionales con valores por defecto
 * 
 * Características técnicas:
 * - Extiende FormRequest para validación automática
 * - Utiliza atributos PHP 8 para esquemas OpenAPI
 * - Validación de relaciones con exists rule
 * - Campos opcionales con nullable para flexibilidad
 * - Integración con documentación Swagger automática
 * - Compatibilidad con endpoints REST estándar
 * 
 * Campos validados:
 * - title: Título del post (requerido, string, máximo 255 caracteres)
 * - body: Contenido del post (requerido, string, sin límite específico)
 * - category_id: ID de categoría (opcional, integer, debe existir en BD)
 * 
 * Campos automáticos (no validados):
 * - user_id: Asignado automáticamente del usuario autenticado
 * - created_at/updated_at: Timestamps automáticos de Eloquent
 * 
 * Casos de uso:
 * - Creación de posts desde aplicaciones cliente
 * - Validación de datos en endpoints API REST
 * - Integración con sistemas externos de gestión de contenido
 * - Documentación automática de API con Swagger
 * - Importación de contenido con validación
 * 
 * @package App\Http\Requests\Api\V1
 * @author Luis Cajigas
 * @version 1.0
 */
#[OA\Schema(
    schema: 'StorePostRequest',
    title: 'Store Post Request',
    description: 'Request body for creating a new post',
    required: ['title', 'body'],
    properties: [
        new OA\Property(property: 'title', type: 'string', maxLength: 255, example: 'My First Blog Post'),
        new OA\Property(property: 'body', type: 'string', example: 'This is the content of the post.'),
        new OA\Property(property: 'category_id', type: 'integer', nullable: true, description: 'ID of the category', example: 1)
    ]
)]
class StorePostRequest extends FormRequest
{
    /**
     * Determina si el usuario está autorizado para realizar esta solicitud.
     * 
     * Implementa una autorización permisiva que permite a cualquier usuario
     * autenticado crear posts a través de la API. Esta política puede ser
     * refinada en el futuro para incluir verificaciones de roles, permisos
     * específicos o restricciones basadas en el estado de la cuenta.
     * 
     * @return bool True para permitir a usuarios autenticados crear posts
     */
    public function authorize(): bool
    {
        // Permitir a cualquier usuario autenticado crear posts por ahora

        return true;
    }

    /**
     * Obtiene las reglas de validación que se aplican a la solicitud.
     * 
     * Define reglas de validación específicas para la creación de posts
     * a través de la API, enfocándose en los campos esenciales. Incluye
     * validación de relaciones con categorías existentes y límites de
     * longitud apropiados para la base de datos.
     * 
     * Reglas implementadas:
     * - title: Título requerido, string, máximo 255 caracteres
     * - body: Contenido requerido, string, sin límite específico
     * - category_id: ID de categoría opcional, integer, debe existir en BD
     * 
     * Campos manejados automáticamente:
     * - user_id: Asignado del usuario autenticado en el controlador
     * - slug: Generado automáticamente desde el título
     * - timestamps: created_at y updated_at manejados por Eloquent
     * 
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],                    // Título del post
            'body' => ['required', 'string'],                               // Contenido del post
            'category_id' => ['nullable', 'integer', 'exists:categories,id'], // Categoría opcional existente
        ];
    }
}
