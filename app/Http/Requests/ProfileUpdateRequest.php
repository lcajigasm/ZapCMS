<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Form Request ProfileUpdateRequest - Validación para actualización de perfil de usuario
 * 
 * Esta clase maneja la validación para la actualización de perfiles de usuario,
 * incluyendo información personal, configuración de idioma y gestión de avatares.
 * Implementa validaciones robustas para garantizar la integridad de los datos
 * y la seguridad en la subida de archivos de imagen.
 * 
 * Funcionalidades principales:
 * - Validación de información personal (nombre, email)
 * - Verificación de unicidad de email excluyendo usuario actual
 * - Validación de configuración de idioma multiidioma
 * - Validación avanzada de avatares con múltiples restricciones
 * - Verificación de formatos de imagen permitidos
 * - Validación de dimensiones y tamaño de archivos
 * - Integración con sistema de localización
 * 
 * Características técnicas:
 * - Extiende FormRequest para validación automática
 * - Utiliza Rule::unique() con exclusión del usuario actual
 * - Validación de archivos con múltiples restricciones
 * - Verificación de dimensiones de imagen
 * - Validación de tipos MIME específicos
 * - Integración con configuración de idiomas disponibles
 * 
 * Campos validados:
 * - name: Nombre del usuario (requerido, string, máximo 255 caracteres)
 * - email: Email único (requerido, formato email, excluyendo usuario actual)
 * - preferred_locale: Idioma preferido (requerido, debe estar en configuración)
 * - avatar: Imagen de avatar (opcional, múltiples validaciones de seguridad)
 * 
 * Validaciones de avatar:
 * - Formato: JPEG, JPG, PNG, GIF, WebP
 * - Tamaño máximo: 2MB
 * - Dimensiones: mínimo 50x50px, máximo 2000x2000px
 * - Verificación de tipo MIME para seguridad
 * 
 * Casos de uso:
 * - Actualización de perfil desde panel de usuario
 * - Cambio de configuración de idioma
 * - Subida y actualización de avatares
 * - Modificación de datos personales
 * - Integración con sistema multiidioma
 * 
 * @package App\Http\Requests
 * @author Luis Cajigas
 * @version 1.0
 */
class ProfileUpdateRequest extends FormRequest
{
    /**
     * Obtiene las reglas de validación que se aplican a la solicitud.
     * 
     * Define un conjunto completo de reglas de validación para la actualización
     * de perfiles de usuario, incluyendo validaciones específicas para cada
     * campo y restricciones de seguridad para archivos de imagen.
     * 
     * Reglas implementadas:
     * - name: Nombre requerido, string, máximo 255 caracteres
     * - email: Email único excluyendo usuario actual, formato válido
     * - preferred_locale: Idioma válido según configuración disponible
     * - avatar: Imagen opcional con múltiples validaciones de seguridad
     * 
     * Validaciones especiales:
     * - Email: Unicidad con exclusión del usuario actual para permitir mantener mismo email
     * - Locale: Verificación contra idiomas configurados en app.available_locales
     * - Avatar: Validaciones exhaustivas de seguridad para prevenir ataques
     * 
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // Información personal básica
            'name' => ['required', 'string', 'max:255'],
            
            // Email único excluyendo el usuario actual
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($this->user()->id),
            ],
            
            // Idioma preferido del usuario (debe estar en configuración)
            'preferred_locale' => ['required', 'string', Rule::in(array_keys(config('app.available_locales', [])))],
            
            // Avatar con validaciones de seguridad exhaustivas
            'avatar' => [
                'nullable',                                                                      // Campo opcional
                'image',                                                                         // Debe ser imagen válida
                'max:2048',                                                                      // Máximo 2MB
                'mimes:jpeg,jpg,png,gif,webp',                                                  // Formatos permitidos
                'dimensions:min_width=50,min_height=50,max_width=2000,max_height=2000'         // Dimensiones válidas
            ],
        ];
    }
}
