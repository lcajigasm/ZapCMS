<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\CommentStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

/**
 * Form Request StoreCommentRequest - Validación para creación de comentarios avanzados
 * 
 * Esta clase maneja la validación y autorización para la creación de nuevos
 * comentarios en el sistema de blog con funcionalidades avanzadas. Implementa
 * reglas de validación complejas que incluyen soporte para comentarios anidados,
 * usuarios autenticados y anónimos, estados de moderación y validación condicional.
 * 
 * Funcionalidades principales:
 * - Validación condicional para usuarios autenticados vs anónimos
 * - Soporte para comentarios anidados (parent_id)
 * - Gestión de estados de comentarios con enums
 * - Validación de email RFC compliant
 * - Preparación automática de datos (URLs)
 * - Mensajes de error personalizados
 * - Autorización pública sin restricciones
 * 
 * Características técnicas:
 * - Extiende FormRequest para validación automática
 * - Utiliza strict types para mayor seguridad
 * - Implementa validación condicional con required_if
 * - Utiliza Enums para validación de estados
 * - Preprocesamiento de datos con prepareForValidation()
 * - Mensajes de error localizados personalizados
 * - Validación de relaciones con exists rule
 * 
 * Campos validados:
 * - parent_id: ID de comentario padre (opcional, debe existir en comments)
 * - name: Nombre del comentarista (requerido si no autenticado, máximo 120 caracteres)
 * - email: Email del comentarista (requerido si no autenticado, formato RFC, máximo 180 caracteres)
 * - content: Contenido del comentario (requerido, string, mínimo 2, máximo 5000 caracteres)
 * - status: Estado del comentario (opcional, enum CommentStatus)
 * 
 * Validación condicional:
 * - name y email son requeridos solo si user_authenticated es false
 * - Permite comentarios tanto de usuarios registrados como anónimos
 * 
 * Casos de uso:
 * - Creación de comentarios desde formularios web
 * - Comentarios anidados (respuestas a comentarios)
 * - Moderación de comentarios con estados
 * - Comentarios de usuarios autenticados y anónimos
 * - Sistemas de discusión avanzados
 * 
 * @package App\Http\Requests
 * @author Luis Cajigas
 * @version 1.0
 */
class StoreCommentRequest extends FormRequest
{
    /**
     * Determina si el usuario está autorizado para realizar esta solicitud.
     * 
     * Para la creación de comentarios, siempre retorna true permitiendo
     * tanto a usuarios autenticados como anónimos crear comentarios.
     * La validación específica se maneja a través de las reglas de validación.
     * 
     * @return bool Siempre true para permitir comentarios públicos
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Obtiene las reglas de validación que se aplican a la solicitud.
     * 
     * Define un conjunto complejo de reglas de validación que incluye
     * validación condicional para usuarios autenticados vs anónimos,
     * soporte para comentarios anidados y validación de estados mediante enums.
     * 
     * Reglas implementadas:
     * - parent_id: Comentario padre opcional (debe existir en BD)
     * - name: Nombre requerido solo si no está autenticado
     * - email: Email requerido solo si no está autenticado (formato RFC)
     * - content: Contenido requerido con límites de longitud
     * - status: Estado opcional usando enum CommentStatus
     * 
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // El post_id ahora viene de la ruta, no del formulario
            'parent_id' => ['nullable', 'exists:comments,id'],                          // Comentario padre opcional
            'name' => ['required_if:user_authenticated,false', 'string', 'max:120', 'nullable'], // Nombre si no autenticado
            'email' => [                                                                // Email si no autenticado
                'required_if:user_authenticated,false', 
                'email:rfc', 
                'max:180', 
                'nullable'
            ],
            'content' => ['required', 'string', 'min:2', 'max:5000'],                  // Contenido del comentario
            'status' => ['sometimes', new Enum(CommentStatus::class)],                 // Estado del comentario
        ];
    }

    /**
     * Obtiene mensajes personalizados para errores de validación.
     * 
     * Define mensajes de error específicos y localizados para mejorar
     * la experiencia del usuario al recibir feedback sobre errores
     * de validación en el formulario de comentarios.
     * 
     * @return array<string, string> Array de mensajes personalizados
     */
    public function messages(): array
    {
        return [
            'name.required_without' => 'The name field is required when not logged in.',
            'email.required_without' => 'The email field is required when not logged in.',
            'email.unique' => 'You have already commented on this post with this email address.',
            'content.min' => 'Your comment must be at least :min characters long.',
            'content.max' => 'Your comment may not be longer than :max characters.',
        ];
    }

    /**
     * Prepara los datos para validación.
     * 
     * Realiza preprocesamiento de los datos antes de la validación,
     * específicamente normalizando URLs del campo website agregando
     * el protocolo HTTPS si no está presente.
     * 
     * @return void
     */
    protected function prepareForValidation(): void
    {
        if ($this->has('website') && ! empty($this->website) && ! str_starts_with($this->website, 'http')) {
            $this->merge([
                'website' => 'https://' . $this->website,
            ]);
        }
    }
}
