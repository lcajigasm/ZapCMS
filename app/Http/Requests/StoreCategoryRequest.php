<?php

namespace App\Http\Requests;

use App\Models\Category;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

/**
 * Form Request StoreCategoryRequest - Validación para creación de categorías
 * 
 * Esta clase maneja la validación y autorización para la creación de nuevas
 * categorías en el sistema de blog. Implementa reglas de validación robustas
 * para garantizar la integridad de los datos y verifica que el usuario tenga
 * permisos para crear categorías mediante el sistema de políticas de Laravel.
 * 
 * Funcionalidades principales:
 * - Autorización basada en políticas de Laravel (CategoryPolicy)
 * - Validación de campos requeridos para categorías
 * - Verificación de unicidad de slug para URLs amigables
 * - Validación de longitud de nombre y slug
 * - Integración con sistema de autenticación
 * - Prevención de duplicados mediante validación unique
 * 
 * Características técnicas:
 * - Extiende FormRequest para validación automática
 * - Utiliza Laravel Policy para autorización granular
 * - Validación de unicidad con unique rule
 * - Límites de longitud apropiados para base de datos
 * - Integración con middleware de autenticación
 * - Verificación de permisos específicos para creación
 * 
 * Campos validados:
 * - name: Nombre de la categoría (requerido, string, máximo 120 caracteres)
 * - slug: Slug único para URLs (requerido, string, máximo 120 caracteres, único)
 * 
 * Casos de uso:
 * - Creación de categorías desde panel de administración
 * - Validación de datos en formularios web
 * - Gestión de taxonomía del blog
 * - Organización de contenido por categorías
 * - Estructuración jerárquica de contenido
 * 
 * @package App\Http\Requests
 * @author Luis Cajigas
 * @version 1.0
 */
class StoreCategoryRequest extends FormRequest
{
    /**
     * Determina si el usuario está autorizado para realizar esta solicitud.
     * 
     * Verifica que el usuario esté autenticado y tenga permisos para crear
     * categorías mediante el sistema de políticas de Laravel. Utiliza la política
     * CategoryPolicy para determinar si el usuario puede crear nuevas categorías.
     * 
     * @return bool True si el usuario puede crear categorías, false en caso contrario
     */
    public function authorize(): bool
    {
        return Auth::check() && $this->user()->can('create', Category::class);
    }

    /**
     * Obtiene las reglas de validación que se aplican a la solicitud.
     * 
     * Define un conjunto de reglas de validación para garantizar que todos
     * los datos necesarios para crear una categoría estén presentes y sean
     * válidos. Incluye validación de unicidad para el slug para evitar
     * conflictos en URLs.
     * 
     * Reglas implementadas:
     * - name: Nombre requerido, string, máximo 120 caracteres
     * - slug: Slug requerido, string, máximo 120 caracteres, único en tabla categories
     * 
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:120',                  // Nombre de la categoría
            'slug' => 'required|string|max:120|unique:categories', // Slug único para URLs
        ];
    }
}
