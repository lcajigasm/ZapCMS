<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;
use OpenApi\Attributes as OA;

/**
 * Form Request StoreBlogRequest API v1 - Validación para creación de blogs via API
 * 
 * Esta clase maneja la validación y autorización para la creación de nuevos
 * blogs a través de la API REST v1. Implementa reglas de validación específicas
 * para metadatos básicos del blog y esquemas OpenAPI para documentación automática
 * de la API con Swagger.
 * 
 * Funcionalidades principales:
 * - Validación de campos esenciales para blogs (nombre, descripción)
 * - Autorización simplificada para usuarios autenticados
 * - Esquema OpenAPI integrado para documentación Swagger
 * - Validación de longitud de campos según límites de base de datos
 * - Soporte para campos opcionales con nullable
 * - Compatibilidad con endpoints REST estándar
 * 
 * Características técnicas:
 * - Extiende FormRequest para validación automática
 * - Utiliza atributos PHP 8 para esquemas OpenAPI
 * - Campos opcionales con nullable para flexibilidad
 * - Límites de longitud apropiados para base de datos
 * - Integración con documentación Swagger automática
 * - Compatibilidad con endpoints REST estándar
 * 
 * Campos validados:
 * - name: Nombre del blog (requerido, string, máximo 255 caracteres)
 * - description: Descripción del blog (opcional, string, nullable)
 * 
 * Campos automáticos (no validados):
 * - created_at/updated_at: Timestamps automáticos de Eloquent
 * - user_id: Asignado automáticamente del usuario autenticado
 * 
 * Casos de uso:
 * - Creación de blogs desde aplicaciones cliente
 * - Validación de datos en endpoints API REST
 * - Integración con sistemas externos de gestión de contenido
 * - Documentación automática de API con Swagger
 * - Configuración inicial de blogs via API
 * 
 * @package App\Http\Requests\Api\V1
 * @author Luis Cajigas
 * @version 1.0
 */
#[OA\Schema(
    schema: 'StoreBlogRequest',
    title: 'Store Blog Request',
    description: 'Request body for creating a new blog',
    required: ['name'],
    properties: [
        new OA\Property(property: 'name', type: 'string', maxLength: 255, example: 'My New Blog'),
        new OA\Property(property: 'description', type: 'string', nullable: true, example: 'Description of my new blog')
    ]
)]
class StoreBlogRequest extends FormRequest
{
    /**
     * Determina si el usuario está autorizado para realizar esta solicitud.
     * 
     * Implementa una autorización permisiva que permite a cualquier usuario
     * autenticado crear blogs a través de la API. Esta política puede ser
     * refinada en el futuro para incluir verificaciones de roles específicos,
     * límites de blogs por usuario o restricciones de cuenta.
     * 
     * @return bool True para permitir a usuarios autenticados crear blogs
     */
    public function authorize(): bool
    {
        return true; // Allow anyone authenticated for now
    }

    /**
     * Obtiene las reglas de validación que se aplican a la solicitud.
     * 
     * Define reglas de validación específicas para la creación de blogs
     * a través de la API, enfocándose en los campos esenciales. Incluye
     * validación de longitud apropiada para los campos de metadatos
     * y soporte para descripción opcional.
     * 
     * Reglas implementadas:
     * - name: Nombre requerido, string, máximo 255 caracteres
     * - description: Descripción opcional, string, nullable
     * 
     * Campos manejados automáticamente:
     * - user_id: Asignado del usuario autenticado en el controlador
     * - timestamps: created_at y updated_at manejados por Eloquent
     * 
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],        // Nombre requerido del blog
            'description' => ['nullable', 'string'],            // Descripción opcional del blog
        ];
    }
}
