<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;
use OpenApi\Attributes as OA;

/**
 * Form Request UpdateBlogRequest API v1 - Validación para actualización de blogs via API
 * 
 * Esta clase maneja la validación y autorización para la actualización de
 * configuración de blogs a través de la API REST v1. Implementa reglas de
 * validación específicas para actualizaciones parciales de metadatos del blog
 * y esquemas OpenAPI para documentación automática.
 * 
 * Funcionalidades principales:
 * - Validación de actualización parcial con 'sometimes'
 * - Validación de metadatos básicos del blog (nombre, descripción)
 * - Autorización simplificada para usuarios autenticados
 * - Esquema OpenAPI integrado para documentación Swagger
 * - Validación de longitud de campos según límites de base de datos
 * - Soporte para campos opcionales en actualizaciones
 * 
 * Características técnicas:
 * - Extiende FormRequest para validación automática
 * - Utiliza atributos PHP 8 para esquemas OpenAPI
 * - Validación condicional con 'sometimes'
 * - Campos opcionales con nullable para flexibilidad
 * - Integración con documentación Swagger automática
 * - Compatibilidad con endpoints REST estándar
 * 
 * Campos validados:
 * - name: Nombre del blog (opcional, string, máximo 255 caracteres)
 * - description: Descripción del blog (opcional, string, nullable)
 * 
 * Validación condicional:
 * - Todos los campos son opcionales (sometimes) para permitir actualizaciones parciales
 * - Si se proporciona un campo, debe cumplir todas las reglas de validación
 * 
 * Casos de uso:
 * - Actualización de configuración del blog desde aplicaciones cliente
 * - Validación de datos en endpoints API REST PATCH/PUT
 * - Integración con sistemas externos de gestión de contenido
 * - Documentación automática de API con Swagger
 * - Modificación de metadatos del blog via API
 * 
 * @package App\Http\Requests\Api\V1
 * @author Luis Cajigas
 * @version 1.0
 */
#[OA\Schema(
    schema: 'UpdateBlogRequest',
    title: 'Update Blog Request',
    description: 'Request body for updating blog configuration (only include fields to be updated)',
    properties: [
        new OA\Property(property: 'name', type: 'string', maxLength: 255, example: 'My Updated Blog'),
        new OA\Property(property: 'description', type: 'string', nullable: true, example: 'Updated description of my blog')
    ]
)]
class UpdateBlogRequest extends FormRequest
{
    /**
     * Determina si el usuario está autorizado para realizar esta solicitud.
     * 
     * Implementa una autorización permisiva que permite a cualquier usuario
     * autenticado actualizar la configuración del blog a través de la API.
     * Esta política puede ser refinada en el futuro para incluir verificaciones
     * de roles específicos como administrador o editor.
     * 
     * @return bool True para permitir a usuarios autenticados actualizar blogs
     */
    public function authorize(): bool
    {
        return true; // Allow anyone authenticated for now
    }

    /**
     * Obtiene las reglas de validación que se aplican a la solicitud.
     * 
     * Define reglas de validación específicas para la actualización de
     * configuración del blog a través de la API, utilizando 'sometimes'
     * para permitir actualizaciones parciales. Incluye validación de
     * longitud apropiada para los campos de metadatos.
     * 
     * Reglas implementadas:
     * - name: Nombre opcional, string, máximo 255 caracteres
     * - description: Descripción opcional, string, nullable
     * 
     * Características especiales:
     * - 'sometimes': Solo valida si el campo está presente en la request
     * - 'nullable': Permite valores null para description
     * - Límites de longitud apropiados para base de datos
     * 
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'required', 'string', 'max:255'],      // Nombre opcional del blog
            'description' => ['sometimes', 'nullable', 'string'],          // Descripción opcional del blog
        ];
    }
}
