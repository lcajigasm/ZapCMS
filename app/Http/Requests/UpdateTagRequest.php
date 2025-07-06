<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

/**
 * Form Request UpdateTagRequest - Validación para actualización de etiquetas
 * 
 * Esta clase maneja la validación y autorización para la actualización de
 * etiquetas existentes en el sistema de blog. Implementa reglas de validación
 * robustas que incluyen verificación de unicidad excluyendo la etiqueta actual,
 * y verifica que el usuario tenga permisos para modificar la etiqueta específica.
 * 
 * Funcionalidades principales:
 * - Autorización basada en políticas de Laravel (TagPolicy)
 * - Validación de campos con exclusión de registro actual
 * - Verificación de unicidad de slug excluyendo etiqueta actual
 * - Validación de longitud de nombre y slug
 * - Integración con sistema de autenticación
 * - Prevención de duplicados con Rule::unique()->ignore()
 * 
 * Características técnicas:
 * - Extiende FormRequest para validación automática
 * - Utiliza Laravel Policy para autorización granular
 * - Utiliza Rule::unique()->ignore() para exclusión de registro actual
 * - Obtiene etiqueta desde parámetros de ruta
 * - Límites de longitud apropiados para base de datos
 * - Integración con middleware de autenticación
 * 
 * Campos validados:
 * - name: Nombre de la etiqueta (requerido, string, máximo 120 caracteres)
 * - slug: Slug único para URLs (requerido, string, máximo 120 caracteres, único excluyendo actual)
 * 
 * Casos de uso:
 * - Actualización de etiquetas desde panel de administración
 * - Validación de datos en formularios de edición
 * - Modificación de taxonomía del blog
 * - Corrección de nombres y slugs de etiquetas
 * - Gestión de URLs amigables para etiquetas
 * 
 * @package App\Http\Requests
 * @author Luis Cajigas
 * @version 1.0
 */
class UpdateTagRequest extends FormRequest
{
    /**
     * Determina si el usuario está autorizado para realizar esta solicitud.
     * 
     * Verifica que el usuario esté autenticado y tenga permisos para actualizar
     * la etiqueta específica mediante el sistema de políticas de Laravel. Utiliza
     * la política TagPolicy para determinar si el usuario puede modificar la
     * etiqueta obtenida de los parámetros de ruta.
     * 
     * @return bool True si el usuario puede actualizar la etiqueta, false en caso contrario
     */
    public function authorize(): bool
    {
        return Auth::check() && $this->user()->can('update', $this->route('tag'));
    }

    /**
     * Obtiene las reglas de validación que se aplican a la solicitud.
     * 
     * Define un conjunto de reglas de validación para garantizar que todos
     * los datos necesarios para actualizar una etiqueta estén presentes y sean
     * válidos. Incluye validación de unicidad para el slug excluyendo la
     * etiqueta actual para permitir mantener el mismo slug.
     * 
     * Reglas implementadas:
     * - name: Nombre requerido, string, máximo 120 caracteres
     * - slug: Slug requerido, string, máximo 120 caracteres, único excluyendo etiqueta actual
     * 
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:120',                                    // Nombre de la etiqueta
            'slug' => [                                                             // Slug único excluyendo actual
                'required',
                'string',
                'max:120',
                Rule::unique('tags')->ignore($this->route('tag')),
            ],
        ];
    }
}
