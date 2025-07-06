<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

/**
 * Form Request CommentRequest - Validación para comentarios públicos
 * 
 * Esta clase maneja la validación para la creación de comentarios públicos
 * en el blog. Implementa reglas de validación específicas para comentarios
 * anónimos y autenticados, con sanitización automática de contenido para
 * prevenir ataques XSS y garantizar la seguridad del contenido.
 * 
 * Funcionalidades principales:
 * - Validación de comentarios públicos sin autenticación requerida
 * - Sanitización automática de contenido para prevenir XSS
 * - Validación de campos de identificación (nombre, email)
 * - Límites de longitud apropiados para contenido
 * - Procesamiento automático de datos validados
 * - Limpieza de etiquetas HTML maliciosas
 * 
 * Características técnicas:
 * - Extiende FormRequest para validación automática
 * - Autorización pública (no requiere autenticación)
 * - Sobrescribe método validated() para sanitización
 * - Utiliza strip_tags() para limpieza de contenido
 * - Validación de formato de email RFC compliant
 * - Límites de longitud específicos para cada campo
 * 
 * Campos validados:
 * - name: Nombre del comentarista (requerido, string, máximo 120 caracteres)
 * - email: Email del comentarista (requerido, formato email, máximo 180 caracteres)
 * - content: Contenido del comentario (requerido, string, máximo 5000 caracteres)
 * 
 * Seguridad implementada:
 * - Sanitización automática con strip_tags()
 * - Prevención de ataques XSS
 * - Validación de formato de email
 * - Límites de longitud para prevenir spam
 * 
 * Casos de uso:
 * - Comentarios públicos en posts del blog
 * - Formularios de contacto anónimos
 * - Sistemas de feedback sin registro
 * - Comentarios de usuarios no autenticados
 * 
 * @package App\Http\Requests
 * @author Luis Cajigas
 * @version 1.0
 */
class CommentRequest extends FormRequest
{
    /**
     * Determina si el usuario está autorizado para realizar esta solicitud.
     * 
     * Para comentarios públicos, siempre retorna true ya que no se requiere
     * autenticación. Esto permite que cualquier visitante del blog pueda
     * dejar comentarios sin necesidad de crear una cuenta.
     * 
     * @return bool Siempre true para permitir comentarios públicos
     */
    public function authorize(): bool
    {
        // Acceso público (no se requiere autenticación para comentar)
        return true;
    }

    /**
     * Obtiene las reglas de validación que se aplican a la solicitud.
     * 
     * Define reglas de validación específicas para comentarios públicos,
     * incluyendo validación de identificación del comentarista y contenido
     * del comentario con límites apropiados para prevenir spam.
     * 
     * Reglas implementadas:
     * - name: Nombre requerido, string, máximo 120 caracteres
     * - email: Email requerido, formato válido, máximo 180 caracteres
     * - content: Contenido requerido, string, máximo 5000 caracteres
     * 
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],        // Nombre del comentarista
            'email' => ['required', 'email', 'max:180'],       // Email del comentarista
            'content' => ['required', 'string', 'max:5000'],   // Contenido del comentario
        ];
    }

    /**
     * Obtiene los datos validados con sanitización automática aplicada.
     * 
     * Sobrescribe el método validated() para aplicar sanitización automática
     * al contenido y nombre del comentario, eliminando etiquetas HTML para
     * prevenir ataques XSS y garantizar la seguridad del contenido.
     * 
     * Sanitización aplicada:
     * - content: Eliminación de todas las etiquetas HTML
     * - name: Eliminación de todas las etiquetas HTML
     * - email: Sin sanitización (ya validado por regla email)
     * 
     * @param string|null $key Clave específica a obtener
     * @param mixed $default Valor por defecto si la clave no existe
     * @return array|mixed Datos validados y sanitizados
     */
    public function validated($key = null, $default = null)
    {
        $data = parent::validated($key, $default);
        // Sanitización: eliminar etiquetas para prevenir XSS
        $data['content'] = strip_tags($data['content']);
        $data['name'] = strip_tags($data['name']);
        return $data;
    }
}
