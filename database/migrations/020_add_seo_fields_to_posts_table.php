<?php

/**
 * Migración AddSeoFieldsToPostsTable - Optimización SEO avanzada para posts
 * 
 * Esta migración añade campos especializados para optimización de motores de
 * búsqueda (SEO) a la tabla de posts. Implementa funcionalidades avanzadas
 * como meta tags personalizados, gestión de URLs canónicas, historial de
 * slugs y índices optimizados para mejorar el posicionamiento web.
 * 
 * Campos añadidos:
 * - meta_title: Título SEO personalizado para <title> tag
 * - meta_description: Descripción meta para motores de búsqueda
 * - previous_slugs: Historial de slugs anteriores en formato JSON
 * - canonical_url: URL canónica para evitar contenido duplicado
 * 
 * Índices añadidos:
 * - slug: Optimización para búsquedas por URL amigable
 * - is_published: Filtrado rápido de posts publicados
 * 
 * Características implementadas:
 * - Meta tags personalizados independientes del título/contenido
 * - Gestión de redirecciones automáticas por cambio de slug
 * - URLs canónicas para prevenir penalizaciones por contenido duplicado
 * - Historial completo de cambios de URL para SEO
 * - Índices optimizados para consultas frecuentes
 * 
 * Casos de uso SEO:
 * - Títulos optimizados para motores de búsqueda
 * - Descripciones meta atractivas para CTR
 * - Redirecciones 301 automáticas por cambio de slug
 * - Prevención de errores 404 por URLs antiguas
 * - Consolidación de autoridad de dominio
 * - Optimización para snippets de búsqueda
 * 
 * Funcionalidades avanzadas:
 * - Fallback automático: meta_title → title si está vacío
 * - Generación automática de meta_description desde contenido
 * - Redirecciones inteligentes usando previous_slugs
 * - Validación de URLs canónicas
 * - Integración con sitemaps dinámicos
 * 
 * Estructura previous_slugs (JSON):
 * ["slug-anterior-1", "slug-anterior-2", "slug-original"]
 * 
 * Integración con sistemas:
 * - Middleware de redirecciones automáticas
 * - Generación dinámica de meta tags en vistas
 * - Sitemap XML con URLs canónicas
 * - Schema.org markup automático
 * - Open Graph y Twitter Cards
 * 
 * Optimizaciones de rendimiento:
 * - Índice en slug para búsquedas rápidas por URL
 * - Índice en is_published para filtrado eficiente
 * - Consultas optimizadas para redirecciones
 * - Cache de meta tags para mejor rendimiento
 * 
 * Beneficios SEO:
 * - Mejor posicionamiento en buscadores
 * - Mayor CTR con meta descriptions optimizadas
 * - Preservación de autoridad por redirecciones 301
 * - Prevención de contenido duplicado
 * - Mejor experiencia de usuario con URLs consistentes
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
     * Ejecuta la migración añadiendo campos SEO avanzados.
     * 
     * Añade campos especializados para SEO y crea índices optimizados
     * para mejorar el rendimiento de consultas relacionadas con
     * posicionamiento web y gestión de URLs.
     * 
     * @return void
     */
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            // Campos para optimización SEO avanzada
            $table->string('meta_title')->nullable()->after('title'); // Título SEO personalizado
            $table->text('meta_description')->nullable()->after('content'); // Descripción meta para buscadores
            $table->json('previous_slugs')->nullable()->after('slug'); // Historial de slugs para redirecciones
            $table->string('canonical_url')->nullable()->after('previous_slugs'); // URL canónica
            
            // Índices para optimizar consultas SEO frecuentes
            $table->index('slug'); // Búsquedas rápidas por URL amigable
            $table->index('is_published'); // Filtrado eficiente de posts publicados
        });
    }

    /**
     * Revierte la migración eliminando campos SEO.
     * 
     * Elimina los campos SEO añadidos y sus índices asociados,
     * revirtiendo al sistema básico sin optimizaciones avanzadas.
     * 
     * @return void
     */
    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            // Eliminar campos SEO
            $table->dropColumn(['meta_title', 'meta_description', 'previous_slugs', 'canonical_url']);
            
            // Eliminar índices SEO
            $table->dropIndex(['slug', 'is_published']);
        });
    }
};
