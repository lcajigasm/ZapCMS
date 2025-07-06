<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Modelo Blog - Representa la configuración y metadatos del blog en el sistema CMS
 * 
 * Este modelo gestiona la información básica y configuración del blog, incluyendo
 * nombre, descripción y metadatos generales. Actúa como contenedor principal
 * para la configuración global del sitio web y blog.
 * 
 * Funcionalidades principales:
 * - Gestión de información básica del blog (nombre y descripción)
 * - Configuración global del sitio web
 * - Metadatos principales para SEO y branding
 * - Soporte para factory en testing y seeding
 * - Base para futuras expansiones de configuración
 * 
 * Características técnicas:
 * - Modelo simple con campos básicos de configuración
 * - Utiliza HasFactory para testing automatizado
 * - Preparado para expansión con campos adicionales
 * - Integración con sistema de configuración global
 * - Soporte para múltiples blogs en futuras versiones
 * 
 * Campos principales:
 * - name: Nombre del blog/sitio web
 * - description: Descripción general del blog
 * 
 * Casos de uso:
 * - Configuración inicial del sitio web
 * - Metadatos para SEO global del sitio
 * - Información mostrada en headers y footers
 * - Configuración de branding del blog
 * - Base para configuraciones avanzadas futuras
 * 
 * @package App\Models
 * @author Luis Cajigas
 * @version 1.0
 */
class Blog extends Model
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
        'name',         // Nombre del blog/sitio web
        'description'   // Descripción general del blog
    ];
}
