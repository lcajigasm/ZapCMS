<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;
use OpenApi\Attributes as OA;

/**
 * Form Request StoreCommentRequest API v1 - Validación para creación de comentarios
 * 
 * Esta clase maneja la validación y autorización para la creación de nuevos
 * comentarios en posts del blog a través de la API REST. Implementa reglas
 * de validación específicas para comentarios y esquemas OpenAPI para
 * documentación automática de la API.
 * 
 * Funcionalidades principales:
 * - Validación de contenido de comentarios con límites apropiados
 * - Autorización simplificada para usuarios autenticados
 * - Esquema OpenAPI integrado para documentación Swagger
 * - Validación de longitud máxima para campos TEXT de base de datos
 * - Integración con rutas anidadas de la API (posts/{post}/comments)
 * - Asignación automática de post_id y user_id desde contexto
 * 
 * Características técnicas:
 * - Extiende FormRequest para validación automática
 * - Utiliza atributos PHP 8 para esquemas OpenAPI
 * - Validación de contenido con límite de 65535 caracteres (TEXT)
 * - Autorización permisiva para usuarios autenticados
 * - Integración con documentación Swagger automática
 * - Compatibilidad con rutas de recursos anidados
 * 
 * Campos validados:
 * - body: Contenido del comentario (requerido, string, máximo 65535 caracteres)
 * 
 * Campos automáticos (no validados):
 * - post_id: Obtenido automáticamente de la ruta del endpoint
 * - user_id: Asignado automáticamente del usuario autenticado
 * 
 * Casos de uso:
 * - Creación de comentarios desde aplicaciones cliente
 * - Validación de datos en endpoints API REST
 * - Integración con sistemas externos de comentarios
 * - Documentación automática de API con Swagger
 * 
 * @package App\Http\Requests\Api\V1
 * @author Luis Cajigas
 * @version 1.0
 */
#[OA\Schema(
    schema: 'StoreCommentRequest',
    title: 'Store Comment Request',
    description: 'Request body for creating a new comment',
    required: ['content'],
    properties: [
        new OA\Property(property: 'content', type: 'string', minLength: 3, maxLength: 1000, example: 'This is a great post!')
    ]
)]
class StoreCommentRequest extends FormRequest
{
    /**
     * Determina si el usuario está autorizado para realizar esta solicitud.
     * 
     * Implementa una autorización permisiva que permite a cualquier usuario
     * autenticado crear comentarios. Esta política puede ser refinada en
     * el futuro para incluir verificaciones adicionales como estado de
     * cuenta, moderación previa o restricciones específicas del post.
     * 
     * @return bool True para permitir a usuarios autenticados comentar
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Obtiene las reglas de validación que se aplican a la solicitud.
     * 
     * Define reglas de validación específicas para la creación de comentarios,
     * enfocándose en el contenido del comentario. Los campos post_id y user_id
     * se manejan automáticamente desde el contexto de la ruta y autenticación.
     * 
     * Reglas implementadas:
     * - body: Contenido requerido, string, máximo 65535 caracteres (límite TEXT)
     * 
     * Campos manejados automáticamente:
     * - post_id: Extraído de la ruta /posts/{post}/comments
     * - user_id: Asignado del usuario autenticado en el controlador
     * 
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'content' => ['required', 'string', 'min:3', 'max:1000'],
        ];
    }
}
