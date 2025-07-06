<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Modelo Setting - Representa la configuración del sistema CMS
 * 
 * Este modelo gestiona todas las configuraciones del sistema mediante un patrón
 * clave-valor flexible. Permite almacenar configuraciones dinámicas sin necesidad
 * de modificar la estructura de la base de datos para nuevas opciones.
 * 
 * Funcionalidades principales:
 * - Sistema de configuración clave-valor flexible
 * - Almacenamiento de configuraciones del sistema
 * - Configuraciones dinámicas sin cambios de esquema
 * - Soporte para diferentes tipos de valores
 * - Configuración centralizada del CMS
 * 
 * Características técnicas:
 * - Patrón clave-valor para máxima flexibilidad
 * - Utiliza HasFactory para testing automatizado
 * - Campos de texto para valores complejos (JSON, etc.)
 * - Preparado para cacheo de configuraciones
 * - Integración con sistema de configuración de Laravel
 * 
 * Campos principales:
 * - key: Clave única de la configuración
 * - value: Valor de la configuración (texto flexible)
 * 
 * Ejemplos de configuraciones:
 * - site_name: Nombre del sitio web
 * - site_description: Descripción del sitio
 * - posts_per_page: Número de posts por página
 * - comments_enabled: Habilitar comentarios globalmente
 * - maintenance_mode: Modo de mantenimiento
 * - analytics_code: Código de Google Analytics
 * - social_media_links: Enlaces de redes sociales (JSON)
 * 
 * Casos de uso:
 * - Configuración global del CMS
 * - Opciones de personalización del sitio
 * - Configuraciones de funcionalidades
 * - Almacenamiento de API keys y tokens
 * - Configuraciones de terceros
 * 
 * @package App\Models
 * @author Luis Cajigas
 * @version 1.0
 */
class Setting extends Model
{
    use HasFactory;

    /**
     * Los atributos que son asignables masivamente.
     * 
     * Define qué campos pueden ser asignados mediante mass assignment,
     * proporcionando seguridad contra ataques de asignación masiva.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'key',      // Clave única de la configuración
        'value',    // Valor de la configuración (flexible)
    ];
    
    /**
     * Obtener una configuración por su clave.
     * 
     * Método estático de conveniencia para obtener rápidamente
     * el valor de una configuración específica por su clave.
     * 
     * @param string $key Clave de la configuración
     * @param mixed $default Valor por defecto si no existe
     * @return mixed Valor de la configuración o valor por defecto
     */
    public static function get(string $key, $default = null)
    {
        $setting = static::where('key', $key)->first();
        return $setting ? $setting->value : $default;
    }
    
    /**
     * Establecer una configuración.
     * 
     * Método estático de conveniencia para crear o actualizar
     * una configuración específica por su clave.
     * 
     * @param string $key Clave de la configuración
     * @param mixed $value Valor a almacenar
     * @return Setting Instancia del modelo Setting
     */
    public static function set(string $key, $value): Setting
    {
        return static::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );
    }
}
