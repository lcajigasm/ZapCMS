<?php

/**
 * Migración AddIsHomepageToPagestable - Sistema de página de inicio configurable
 * 
 * Esta migración añade funcionalidad para designar cualquier página estática
 * como página de inicio del sitio web. Permite flexibilidad total en el diseño
 * de la página principal, pudiendo usar contenido personalizado en lugar del
 * listado de posts por defecto del blog.
 * 
 * Campo añadido:
 * - is_homepage: Marca booleana para identificar la página de inicio
 * 
 * Características implementadas:
 * - Campo booleano con valor por defecto false
 * - Índice para optimizar consultas de página de inicio
 * - Posicionado después del contenido para organización lógica
 * - Sistema de página única como homepage (solo una puede ser true)
 * - Fallback automático al blog si no hay página marcada
 * 
 * Casos de uso:
 * - Landing page corporativa personalizada
 * - Página de bienvenida con contenido específico
 * - Portal de empresa con información institucional
 * - Página de productos o servicios como inicio
 * - Diseño personalizado diferente al blog tradicional
 * - Contenido estático promocional en homepage
 * 
 * Lógica de funcionamiento:
 * 1. Solo una página puede tener is_homepage = true
 * 2. Si existe página marcada, se muestra como inicio
 * 3. Si no existe, se muestra el listado de posts del blog
 * 4. Cambio automático cuando se marca nueva página como inicio
 * 
 * Optimizaciones implementadas:
 * - Índice en is_homepage para consultas rápidas
 * - Consulta optimizada WHERE is_homepage = true
 * - Cache de página de inicio para mejor rendimiento
 * - Validación para evitar múltiples páginas de inicio
 * 
 * Integración con sistemas:
 * - Routing dinámico en web.php
 * - Controller específico para homepage
 * - Middleware de detección de página de inicio
 * - Panel de administración para gestión
 * - SEO optimizado para página principal
 * 
 * Ventajas del sistema:
 * - Flexibilidad total en diseño de homepage
 * - Contenido personalizable desde admin panel
 * - SEO mejorado con contenido específico
 * - Experiencia de usuario adaptable
 * - Fácil cambio de página de inicio
 * 
 * @package Database\Migrations
 * @author Luis Cajigas
 * @version 1.0
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ejecuta la migración añadiendo el campo is_homepage.
     * 
     * Añade el campo is_homepage a la tabla pages para permitir
     * designar cualquier página como página de inicio del sitio.
     * Incluye índice para optimizar la consulta de homepage.
     * 
     * @return void
     */
    public function up(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            // Campo para marcar página como homepage con índice para optimización
            // Por defecto false - solo una página puede ser homepage
            $table->boolean('is_homepage')->default(false)->after('content')->index();
        });
    }

    /**
     * Revierte la migración eliminando el campo is_homepage.
     * 
     * Elimina el campo is_homepage y su índice asociado de la tabla pages,
     * revirtiendo al sistema original donde solo el blog puede ser homepage.
     * 
     * @return void
     */
    public function down(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            $table->dropColumn('is_homepage');
        });
    }
};
