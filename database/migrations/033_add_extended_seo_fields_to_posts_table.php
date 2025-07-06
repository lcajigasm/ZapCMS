<?php

/**
 * Migración AddExtendedSeoFieldsToPostsTable - SEO avanzado y Schema.org
 * 
 * Esta migración añade campos SEO extendidos a la tabla de posts para
 * implementar optimizaciones avanzadas de motores de búsqueda. Incluye
 * soporte para Schema.org, meta imágenes, directivas de robots y
 * URLs hreflang para sitios multiidioma.
 * 
 * Campos añadidos:
 * - meta_image: Imagen para Open Graph y Twitter Cards
 * - schema_org_data: Datos estructurados Schema.org en JSON
 * - meta_robots: Directivas específicas para robots de búsqueda
 * - hreflang_urls: URLs alternativas para contenido multiidioma
 * 
 * Características implementadas:
 * - Optimización para redes sociales (Open Graph, Twitter Cards)
 * - Datos estructurados Schema.org para rich snippets
 * - Control granular de indexación por robots
 * - Soporte multiidioma con hreflang
 * - Campos JSON para máxima flexibilidad
 * 
 * Meta Image (Open Graph/Twitter):
 * - Imagen destacada para compartir en redes sociales
 * - Fallback automático a imagen del post si está vacío
 * - Optimización automática de dimensiones (1200x630)
 * - Soporte para URLs absolutas y relativas
 * 
 * Schema.org Data (JSON-LD):
 * {
 *   "@context": "https://schema.org",
 *   "@type": "BlogPosting",
 *   "headline": "Título del post",
 *   "author": {"@type": "Person", "name": "Autor"},
 *   "datePublished": "2024-01-01",
 *   "image": "url-imagen",
 *   "publisher": {"@type": "Organization", "name": "Blog"}
 * }
 * 
 * Meta Robots (directivas):
 * - "index,follow" (por defecto)
 * - "noindex,nofollow" (no indexar)
 * - "index,nofollow" (indexar pero no seguir enlaces)
 * - "noindex,follow" (no indexar pero seguir enlaces)
 * - "noarchive" (no guardar en cache)
 * - "nosnippet" (no mostrar snippets)
 * 
 * Hreflang URLs (multiidioma):
 * {
 *   "es": "https://blog.com/es/post-titulo",
 *   "en": "https://blog.com/en/post-title",
 *   "fr": "https://blog.com/fr/post-titre"
 * }
 * 
 * Casos de uso avanzados:
 * - Rich snippets en resultados de búsqueda
 * - Mejor presentación en redes sociales
 * - Control de indexación por contenido sensible
 * - SEO internacional con hreflang
 * - Optimización para Google Discover
 * - Integración con Google Search Console
 * 
 * Beneficios SEO:
 * - Mayor CTR con rich snippets
 * - Mejor presentación en redes sociales
 * - Control granular de indexación
 * - Soporte para sitios multiidioma
 * - Cumplimiento de mejores prácticas SEO
 * - Integración con herramientas de Google
 * 
 * Integración con sistemas:
 * - Generación automática de JSON-LD en vistas
 * - Meta tags dinámicos en head
 * - Validación de datos Schema.org
 * - Panel de administración para edición
 * - Previsualización de redes sociales
 * 
 * @package Database\Migrations
 * @author Luis Cajigas
 * @version 1.0
 */

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ejecuta la migración añadiendo campos SEO extendidos.
     * 
     * Añade campos avanzados de SEO para optimización completa
     * incluyendo Schema.org, meta imágenes, directivas de robots
     * y soporte multiidioma con hreflang.
     * 
     * @return void
     */
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            // Campos SEO extendidos para optimización avanzada
            $table->string('meta_image')->nullable()->after('meta_description'); // Imagen para Open Graph/Twitter
            $table->json('schema_org_data')->nullable()->after('meta_image'); // Datos estructurados JSON-LD
            $table->string('meta_robots')->nullable()->after('schema_org_data'); // Directivas para robots
            $table->json('hreflang_urls')->nullable()->after('meta_robots'); // URLs multiidioma
        });
    }

    /**
     * Revierte la migración eliminando campos SEO extendidos.
     * 
     * Elimina los campos SEO avanzados, revirtiendo al sistema
     * básico sin optimizaciones extendidas.
     * 
     * @return void
     */
    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn(['meta_image', 'schema_org_data', 'meta_robots', 'hreflang_urls']);
        });
    }
};
