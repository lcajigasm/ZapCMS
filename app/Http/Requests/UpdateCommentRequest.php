<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\CommentStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

/**
 * Form Request UpdateCommentRequest - Validación para actualización de comentarios
 * 
 * Esta clase maneja la validación y autorización para la actualización de
 * comentarios existentes en el sistema de blog. Implementa reglas de validación
 * complejas que incluyen prevención de auto-referencia, gestión de estados,
 * validación condicional y soporte para campos opcionales en actualizaciones parciales.
 * 
 * Funcionalidades principales:
 * - Validación de actualización parcial con 'sometimes'
 * - Prevención de auto-referencia en comentarios padre
 * - Gestión completa de estados de comentarios
 * - Validación de metadatos técnicos (IP, User Agent)
 * - Preparación automática de URLs
 * - Mensajes de error personalizados y específicos
 * - Autorización pública para flexibilidad
 * 
 * Características técnicas:
 * - Extiende FormRequest para validación automática
 * - Utiliza strict types para mayor seguridad
 * - Implementa validación condicional con 'sometimes'
 * - Utiliza Rule::notIn() para prevenir auto-referencia
 * - Validación de enums para estados
 * - Preprocesamiento de datos con prepareForValidation()
 * - Validación de direcciones IP y URLs
 * 
 * Campos validados:
 * - post_id: ID del post (opcional, debe existir en posts)
 * - commenter_id: ID del comentarista (opcional, debe existir en commenters)
 * - parent_id: ID de comentario padre (opcional, no puede ser el mismo comentario)
 * - name: Nombre del comentarista (requerido, string, máximo 120 caracteres)
 * - email: Email del comentarista (requerido, formato RFC, máximo 180 caracteres)
 * - content: Contenido del comentario (requerido, string, mínimo 2, máximo 5000 caracteres)
 * - status: Estado del comentario (requerido, enum CommentStatus)
 * - website: Sitio web del comentarista (opcional, URL válida, máximo 255 caracteres)
 * - ip_address: Dirección IP (opcional, formato IP válido)
 * - user_agent: User Agent del navegador (opcional, string, máximo 500 caracteres)
 * 
 * Validaciones especiales:
 * - Prevención de auto-referencia: parent_id no puede ser el ID del comentario actual
 * - Validación de IP: acepta tanto IPv4 como IPv6
 * - Normalización de URLs: agrega HTTPS automáticamente si falta protocolo
 * 
 * Casos de uso:
 * - Actualización de comentarios desde panel de administración
 * - Moderación de comentarios con cambio de estado
 * - Edición de contenido de comentarios
 * - Actualización de metadatos técnicos
 * - Gestión de comentarios anidados
 * 
 * @package App\Http\Requests
 * @author Luis Cajigas
 * @version 1.0
 */
class UpdateCommentRequest extends FormRequest
{
    /**
     * Determina si el usuario está autorizado para realizar esta solicitud.
     * 
     * Para la actualización de comentarios, siempre retorna true permitiendo
     * flexibilidad en la autorización. La autorización específica debe
     * manejarse en el controlador o mediante middleware según las necesidades
     * del sistema.
     * 
     * @return bool Siempre true para permitir actualizaciones
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Obtiene las reglas de validación que se aplican a la solicitud.
     * 
     * Define un conjunto completo de reglas de validación para la actualización
     * de comentarios, incluyendo validación de relaciones, prevención de
     * auto-referencia y validación de metadatos técnicos. Utiliza 'sometimes'
     * para permitir actualizaciones parciales.
     * 
     * Reglas implementadas:
     * - post_id: Post asociado opcional (debe existir en BD)
     * - commenter_id: Comentarista asociado opcional (debe existir en BD)
     * - parent_id: Comentario padre opcional (no puede ser el mismo comentario)
     * - name: Nombre requerido del comentarista
     * - email: Email requerido con formato RFC
     * - content: Contenido requerido con límites de longitud
     * - status: Estado requerido usando enum CommentStatus
     * - website: URL opcional del comentarista
     * - ip_address: Dirección IP opcional
     * - user_agent: User Agent opcional del navegador
     * 
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $commentId = $this->route('comment')?->id;
        
        return [
            'post_id' => ['sometimes', 'exists:posts,id'],                             // Post asociado opcional
            'commenter_id' => ['sometimes', 'nullable', 'exists:commenters,id'],      // Comentarista asociado opcional
            'parent_id' => [                                                           // Comentario padre con prevención auto-referencia
                'sometimes',
                'nullable', 
                'exists:comments,id',
                Rule::notIn([$commentId]), // Prevenir auto-referencia
            ],
            'name' => ['required', 'string', 'max:120'],                               // Nombre del comentarista
            'email' => [                                                               // Email del comentarista
                'required', 
                'email:rfc', 
                'max:180'
            ],
            'content' => ['required', 'string', 'min:2', 'max:5000'],                 // Contenido del comentario
            'status' => ['required', new Enum(CommentStatus::class)],                 // Estado del comentario
            'website' => ['sometimes', 'nullable', 'url', 'max:255'],                 // Sitio web opcional
            'ip_address' => ['sometimes', 'nullable', 'ip'],                          // Dirección IP opcional
            'user_agent' => ['sometimes', 'nullable', 'string', 'max:500'],           // User Agent opcional
        ];
    }

    /**
     * Obtiene mensajes personalizados para errores de validación.
     * 
     * Define mensajes de error específicos y localizados para mejorar
     * la experiencia del usuario al recibir feedback sobre errores
     * de validación en el formulario de actualización de comentarios.
     * 
     * @return array<string, string> Array de mensajes personalizados
     */
    public function messages(): array
    {
        return [
            'name.required_without' => 'The name field is required when not associated with a commenter.',
            'email.required_without' => 'The email field is required when not associated with a commenter.',
            'email.unique' => 'This email has already been used to comment on this post.',
            'parent_id.not_in' => 'A comment cannot be its own parent.',
            'content.min' => 'The comment must be at least :min characters.',
            'content.max' => 'The comment may not be greater than :max characters.',
        ];
    }

    /**
     * Prepara los datos para validación.
     * 
     * Realiza preprocesamiento de los datos antes de la validación,
     * específicamente normalizando URLs del campo website agregando
     * el protocolo HTTPS si no está presente para garantizar URLs válidas.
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
