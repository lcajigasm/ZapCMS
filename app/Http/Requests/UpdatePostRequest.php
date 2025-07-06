<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

/**
 * Form Request UpdatePostRequest - Validación para actualización de posts
 * 
 * Esta clase maneja la validación y autorización para la actualización de
 * posts existentes en el sistema de blog. Implementa reglas de validación
 * robustas, autorización basada en políticas y preprocesamiento de datos
 * para campos booleanos específicos del formulario web.
 * 
 * Funcionalidades principales:
 * - Autorización basada en políticas de Laravel (PostPolicy)
 * - Validación de campos requeridos para posts
 * - Verificación de existencia de categorías y etiquetas
 * - Preprocesamiento de campos booleanos desde formularios
 * - Validación de longitud de título y contenido
 * - Verificación de tipos de datos para campos booleanos
 * - Validación de arrays para etiquetas múltiples
 * 
 * Características técnicas:
 * - Extiende FormRequest para validación automática
 * - Utiliza Laravel Policy para autorización granular
 * - Preprocesamiento con prepareForValidation()
 * - Validación de relaciones con exists rule
 * - Conversión de strings a booleanos para formularios web
 * - Integración con middleware de autenticación
 * - Obtiene post desde parámetros de ruta
 * 
 * Campos validados:
 * - title: Título del post (requerido, string, máximo 200 caracteres)
 * - category_id: ID de categoría existente (requerido)
 * - tags: Array de IDs de etiquetas existentes (requerido, mínimo 1)
 * - content: Contenido del post (requerido, string)
 * - is_published: Estado de publicación (booleano, opcional)
 * - comments_enabled: Habilitar comentarios (booleano, opcional)
 * 
 * Preprocesamiento de datos:
 * - is_published: Convierte 'published' a true, otros valores a false
 * - comments_enabled: Convierte 'enabled' a true, otros valores a false
 * 
 * Casos de uso:
 * - Actualización de posts desde panel de administración
 * - Validación de datos en formularios de edición
 * - Modificación de contenido y metadatos de posts
 * - Gestión de estado de publicación
 * - Configuración de comentarios en posts
 * 
 * @package App\Http\Requests
 * @author Luis Cajigas
 * @version 1.0
 */
class UpdatePostRequest extends FormRequest
{
    /**
     * Determina si el usuario está autorizado para realizar esta solicitud.
     * 
     * Verifica que el usuario esté autenticado y tenga permisos para actualizar
     * el post específico mediante el sistema de políticas de Laravel. Utiliza
     * la política PostPolicy para determinar si el usuario puede modificar el
     * post obtenido de los parámetros de ruta.
     * 
     * @return bool True si el usuario puede actualizar el post, false en caso contrario
     */
    public function authorize(): bool
    {
        return Auth::check() && $this->user()->can('update', $this->route('post'));
    }

    /**
     * Prepara los datos para validación.
     * 
     * Realiza preprocesamiento de los datos antes de la validación,
     * específicamente convirtiendo valores de formularios web para
     * campos booleanos a valores booleanos reales que Laravel puede
     * procesar correctamente.
     * 
     * Conversiones realizadas:
     * - is_published: 'published' → true, otros → false
     * - comments_enabled: 'enabled' → true, otros → false
     * 
     * @return void
     */
    protected function prepareForValidation(): void
    {
        $this->merge([            
            'is_published' => $this->input('is_published') === 'published',        // Convertir string a booleano
            'comments_enabled' => $this->input('comments_enabled') === 'enabled',  // Convertir string a booleano
        ]);
    }

    /**
     * Obtiene las reglas de validación que se aplican a la solicitud.
     * 
     * Define un conjunto completo de reglas de validación para garantizar
     * que todos los datos necesarios para actualizar un post estén presentes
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
            'is_published' => 'boolean',                       // Estado de publicación (opcional)
            'comments_enabled' => 'boolean',                   // Habilitar comentarios (opcional)
        ];
    }
}
