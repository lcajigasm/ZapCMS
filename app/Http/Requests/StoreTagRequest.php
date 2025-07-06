<?php

namespace App\Http\Requests;

use App\Models\Tag;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

/**
 * Form Request StoreTagRequest - Validación para creación de etiquetas
 * 
 * Esta clase maneja la validación y autorización para la creación de nuevas
 * etiquetas en el sistema de blog. Implementa reglas de validación robustas
 * para garantizar la integridad de los datos y verifica que el usuario tenga
 * permisos para crear etiquetas mediante el sistema de políticas de Laravel.
 * 
 * Funcionalidades principales:
 * - Autorización basada en políticas de Laravel (TagPolicy)
 * - Validación de campos requeridos para etiquetas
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
 * - name: Nombre de la etiqueta (requerido, string, máximo 120 caracteres)
 * - slug: Slug único para URLs (requerido, string, máximo 120 caracteres, único)
 * 
 * Casos de uso:
 * - Creación de etiquetas desde panel de administración
 * - Validación de datos en formularios web
 * - Gestión de taxonomía del blog
 * - Organización de contenido por etiquetas
 * - Creación masiva de etiquetas con validación
 * 
 * @package App\Http\Requests
 * @author Luis Cajigas
 * @version 1.0
 */
class StoreTagRequest extends FormRequest
{
    /**
     * Determina si el usuario está autorizado para realizar esta solicitud.
     * 
     * Verifica que el usuario esté autenticado y tenga permisos para crear
     * etiquetas mediante el sistema de políticas de Laravel. Utiliza la política
     * TagPolicy para determinar si el usuario puede crear nuevas etiquetas.
     * 
     * @return bool True si el usuario puede crear etiquetas, false en caso contrario
     */
    public function authorize(): bool
    {
        return Auth::check() && $this->user()->can('create', Tag::class);
    }

    /**
     * Obtiene las reglas de validación que se aplican a la solicitud.
     * 
     * Define un conjunto de reglas de validación para garantizar que todos
     * los datos necesarios para crear una etiqueta estén presentes y sean
     * válidos. Incluye validación de unicidad para el slug para evitar
     * conflictos en URLs.
     * 
     * Reglas implementadas:
     * - name: Nombre requerido, string, máximo 120 caracteres
     * - slug: Slug requerido, string, máximo 120 caracteres, único en tabla tags
     * 
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:120',              // Nombre de la etiqueta
            'slug' => 'required|string|max:120|unique:tags',  // Slug único para URLs
        ];
    }
}
