<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

/**
 * Form Request UpdateCategoryRequest - Validación para actualización de categorías
 * 
 * Esta clase maneja la validación y autorización para la actualización de
 * categorías existentes en el sistema de blog. Implementa reglas de validación
 * robustas que incluyen verificación de unicidad excluyendo la categoría actual,
 * y verifica que el usuario tenga permisos para modificar la categoría específica.
 * 
 * Funcionalidades principales:
 * - Autorización basada en políticas de Laravel (CategoryPolicy)
 * - Validación de campos con exclusión de registro actual
 * - Verificación de unicidad de slug excluyendo categoría actual
 * - Validación de longitud de nombre y slug
 * - Integración con sistema de autenticación
 * - Prevención de duplicados con Rule::unique()->ignore()
 * 
 * Características técnicas:
 * - Extiende FormRequest para validación automática
 * - Utiliza Laravel Policy para autorización granular
 * - Utiliza Rule::unique()->ignore() para exclusión de registro actual
 * - Obtiene categoría desde parámetros de ruta
 * - Límites de longitud apropiados para base de datos
 * - Integración con middleware de autenticación
 * 
 * Campos validados:
 * - name: Nombre de la categoría (requerido, string, máximo 120 caracteres)
 * - slug: Slug único para URLs (requerido, string, máximo 120 caracteres, único excluyendo actual)
 * 
 * Casos de uso:
 * - Actualización de categorías desde panel de administración
 * - Validación de datos en formularios de edición
 * - Modificación de taxonomía del blog
 * - Corrección de nombres y slugs de categorías
 * - Gestión de URLs amigables para categorías
 * 
 * @package App\Http\Requests
 * @author Luis Cajigas
 * @version 1.0
 */
class UpdateCategoryRequest extends FormRequest
{
    /**
     * Determina si el usuario está autorizado para realizar esta solicitud.
     * 
     * Verifica que el usuario esté autenticado y tenga permisos para actualizar
     * la categoría específica mediante el sistema de políticas de Laravel. Utiliza
     * la política CategoryPolicy para determinar si el usuario puede modificar la
     * categoría obtenida de los parámetros de ruta.
     * 
     * @return bool True si el usuario puede actualizar la categoría, false en caso contrario
     */
    public function authorize(): bool
    {
        return Auth::check() && $this->user()->can('update', $this->route('category'));
    }

    /**
     * Obtiene las reglas de validación que se aplican a la solicitud.
     * 
     * Define un conjunto de reglas de validación para garantizar que todos
     * los datos necesarios para actualizar una categoría estén presentes y sean
     * válidos. Incluye validación de unicidad para el slug excluyendo la
     * categoría actual para permitir mantener el mismo slug.
     * 
     * Reglas implementadas:
     * - name: Nombre requerido, string, máximo 120 caracteres
     * - slug: Slug requerido, string, máximo 120 caracteres, único excluyendo categoría actual
     * 
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:120',                                        // Nombre de la categoría
            'slug' => [                                                                 // Slug único excluyendo actual
                'required',
                'string',
                'max:120',
                Rule::unique('categories')->ignore($this->route('category')),
            ],
        ];
    }
}
