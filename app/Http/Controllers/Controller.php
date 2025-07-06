<?php

/**
 * Controlador Base del CMS-TFG
 * 
 * Controlador abstracto base que proporciona funcionalidades comunes
 * para todos los controladores del sistema CMS-TFG. Extiende el
 * controlador base de Laravel e incluye traits esenciales para
 * autorización y validación.
 * 
 * Funcionalidades proporcionadas:
 * - Autorización de requests mediante policies y gates
 * - Validación de datos de entrada con reglas personalizadas
 * - Base común para todos los controladores del sistema
 * - Integración con middleware de autenticación y autorización
 * 
 * Traits incluidos:
 * - AuthorizesRequests: Métodos de autorización (authorize, can, cannot)
 * - ValidatesRequests: Métodos de validación (validate, validateWithBag)
 * 
 * Casos de uso:
 * - Herencia para todos los controladores del CMS
 * - Autorización granular en acciones específicas
 * - Validación consistente de formularios
 * - Base para middleware personalizado
 * - Gestión centralizada de errores de autorización
 * 
 * Métodos heredados disponibles:
 * - authorize(): Verificar permisos con policies
 * - validate(): Validar datos de request
 * - can(): Verificar capacidades del usuario
 * - cannot(): Verificar restricciones del usuario
 * 
 * @package App\Http\Controllers
 * @author Luis Cajigas
 * @version 1.0
 */

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

/**
 * Controlador base abstracto para el CMS-TFG
 * 
 * Proporciona funcionalidades comunes de autorización y validación
 * para todos los controladores del sistema. Debe ser extendido por
 * todos los controladores específicos del CMS.
 */
abstract class Controller extends BaseController
{
    // Trait para métodos de autorización (authorize, can, cannot)
    // Trait para métodos de validación (validate, validateWithBag)
    use AuthorizesRequests, ValidatesRequests;
}
