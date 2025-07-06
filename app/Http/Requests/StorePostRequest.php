<?php

namespace App\Http\Requests;

use App\Models\Post;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

/**
 * Form Request StorePostRequest - Validación para creación de posts
 * 
 * Esta clase maneja la validación y autorización para la creación de nuevos
 * posts en el blog. Implementa reglas de validación robustas para garantizar
 * la integridad de los datos y verifica que el usuario tenga permisos para
 * crear posts mediante el sistema de políticas de Laravel.
 * 
 * Funcionalidades principales:
 * - Autorización basada en políticas de Laravel (PostPolicy)
 * - Validación de campos requeridos y formatos
 * - Verificación de existencia de categorías y etiquetas
 * - Validación de longitud de título y contenido
 * - Verificación de tipos de datos para campos booleanos
 * - Validación de arrays para etiquetas múltiples
 * - Integración con sistema de autenticación
 * 
 * Características técnicas:
 * - Extiende FormRequest para validación automática
 * - Utiliza Laravel Policy para autorización granular
 * - Validación de relaciones con exists rule
 * - Soporte para campos opcionales con valores por defecto
 * - Validación de arrays anidados para etiquetas
 * - Integración con middleware de autenticación
 * 
 * Campos validados:
 * - title: Título del post (requerido, máximo 200 caracteres)
 * - category_id: ID de categoría existente (requerido)
 * - tags: Array de IDs de etiquetas existentes (requerido, mínimo 1)
 * - content: Contenido del post (requerido)
 * - is_published: Estado de publicación (booleano, opcional)
 * - comments_enabled: Habilitar comentarios (booleano, opcional)
 * 
 * Casos de uso:
 * - Creación de posts desde panel de administración
 * - Validación de datos en API REST
 * - Creación de posts desde frontend público
 * - Importación de contenido con validación
 * 
 * @package App\Http\Requests
 * @author Luis Cajigas
 * @version 1.0
 */
class StorePostRequest extends FormRequest
{
    /**
     * Determina si el usuario está autorizado para realizar esta solicitud.
     * 
     * Verifica que el usuario esté autenticado y tenga permisos para crear
     * posts mediante el sistema de políticas de Laravel. Utiliza la política
     * PostPolicy para determinar si el usuario puede crear nuevos posts.
     * 
     * @return bool True si el usuario puede crear posts, false en caso contrario
     */
    public function authorize(): bool
    {
        // Verificar autenticación y permisos de creación mediante PostPolicy
        return Auth::check() && $this->user()->can('create', Post::class);
    }

    /**
     * Obtiene las reglas de validación que se aplican a la solicitud.
     * 
     * Define un conjunto completo de reglas de validación para garantizar
     * que todos los datos necesarios para crear un post estén presentes
     * y sean válidos. Incluye validación de relaciones con categorías
     * y etiquetas existentes.
     * 
     * Reglas implementadas:
     * - title: Título requerido, string, máximo 200 caracteres
     * - category_id: ID de categoría requerido y existente en BD
     * - tags: Array de etiquetas requerido con mínimo 1 elemento
     * - tags.*: Cada etiqueta debe existir en la tabla tags
     * - content: Contenido requerido como string
     * - is_published: Booleano opcional para estado de publicación
     * - comments_enabled: Booleano opcional para habilitar comentarios
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:200',              // Título del post
            'category_id' => 'required|exists:categories,id',  // Categoría existente
            'tags' => 'required|array|min:1',                  // Array de etiquetas (mínimo 1)
            'tags.*' => 'exists:tags,id',                      // Cada etiqueta debe existir
            'content' => 'required|string',                    // Contenido del post
            'is_published' => 'required|in:published,draft',   // Estado de publicación con valores específicos
            'comments_enabled' => 'required|in:enabled,disabled', // Habilitar comentarios con valores específicos
        ];
    }
}
