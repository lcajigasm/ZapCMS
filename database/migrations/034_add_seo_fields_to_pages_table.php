<?php

/**
 * Migración AddSeoFieldsToPagesTable - SEO completo para páginas estáticas
 * 
 * Esta migración añade campos SEO completos a la tabla de páginas para
 * implementar optimización avanzada de motores de búsqueda en páginas
 * estáticas. Incluye todos los campos necesarios para SEO profesional,
 * Schema.org, gestión de URLs y optimización para redes sociales.
 * 
 * Campos añadidos:
 * - meta_title: Título SEO optimizado (máximo 60 caracteres)
 * - meta_description: Descripción meta para motores de búsqueda
 * - meta_image: Imagen para Open Graph y Twitter Cards
 * - schema_org_data: Datos estructurados Schema.org en JSON
 * - meta_robots: Directivas específicas para robots de búsqueda
 * - hreflang_urls: URLs alternativas para contenido multiidioma
 * - previous_slugs: Historial de slugs para redirecciones 301
 * - canonical_url: URL canónica para evitar contenido duplicado
 * 
 * Características implementadas:
 * - SEO completo para páginas estáticas (About, Contact, etc.)
 * - Optimización para redes sociales con meta imágenes
 * - Datos estructurados para rich snippets
 * - Gestión de redirecciones por cambio de slug
 * - Control granular de indexación
 * - Soporte multiidioma con hreflang
 * - URLs canónicas para prevenir duplicados
 * 
 * Meta Title optimizado:
 * - Límite de 60 caracteres para mejores resultados
 * - Fallback automático al título de la página
 * - Optimización para CTR en resultados de búsqueda
 * - Incluye palabras clave relevantes
 * 
 * Schema.org para páginas (ejemplos):
 * - WebPage: Páginas generales
 * - AboutPage: Página "Acerca de"
 * - ContactPage: Página de contacto
 * - FAQPage: Página de preguntas frecuentes
 * - Organization: Información de la empresa
 * 
 * Casos de uso específicos:
 * - Página de inicio con Schema.org Organization
 * - Página About con datos de empresa/persona
 * - Página Contact con información de contacto
 * - Páginas de servicios con datos estructurados
 * - Landing pages con optimización completa
 * - Páginas legales (Privacidad, Términos)
 * 
 * Gestión de URLs:
 * - previous_slugs: Historial para redirecciones automáticas
 * - canonical_url: URL principal para evitar duplicados
 * - Redirecciones 301 automáticas por cambio de slug
 * - Preservación de autoridad de dominio
 * 
 * Optimizaciones implementadas:
 * - Índice en slug para búsquedas rápidas por URL
 * - Campos JSON para flexibilidad máxima
 * - Estructura preparada para cache de SEO
 * - Validación de longitud en meta_title
 * 
 * Integración con sistemas:
 * - Generación automática de meta tags en head
 * - JSON-LD automático en páginas
 * - Middleware de redirecciones por previous_slugs
 * - Panel de administración para edición SEO
 * - Previsualización de redes sociales
 * - Validación de datos Schema.org
 * 
 * Beneficios SEO para páginas:
 * - Mejor posicionamiento de páginas institucionales
 * - Rich snippets en resultados de búsqueda
 * - Optimización para búsquedas locales (Contact)
 * - Mejor presentación en redes sociales
 * - Preservación de autoridad por redirecciones
 * - Cumplimiento de mejores prácticas SEO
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
     * Ejecuta la migración añadiendo campos SEO completos.
     * 
     * Añade todos los campos necesarios para SEO profesional
     * en páginas estáticas, incluyendo optimización para
     * motores de búsqueda, redes sociales y datos estructurados.
     * 
     * @return void
     */
    public function up(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            // Campos SEO básicos optimizados
            $table->string('meta_title', 60)->nullable()->after('content'); // Título SEO (máx 60 chars)
            $table->text('meta_description')->nullable()->after('meta_title'); // Descripción meta
            
            // Campos SEO avanzados
            $table->string('meta_image')->nullable()->after('meta_description'); // Imagen Open Graph/Twitter
            $table->json('schema_org_data')->nullable()->after('meta_image'); // Datos estructurados JSON-LD
            $table->string('meta_robots')->nullable()->after('schema_org_data'); // Directivas robots
            $table->json('hreflang_urls')->nullable()->after('meta_robots'); // URLs multiidioma
            
            // Gestión de URLs y redirecciones
            $table->json('previous_slugs')->nullable()->after('slug'); // Historial slugs para redirecciones
            $table->string('canonical_url')->nullable()->after('previous_slugs'); // URL canónica
            
            // Índice para optimizar búsquedas por URL
            $table->index('slug');
        });
    }

    /**
     * Revierte la migración eliminando campos SEO.
     * 
     * Elimina todos los campos SEO añadidos y sus índices,
     * revirtiendo al sistema básico sin optimizaciones SEO.
     * 
     * @return void
     */
    public function down(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            // Eliminar todos los campos SEO añadidos
            $table->dropColumn([
                'meta_title',
                'meta_description',
                'meta_image',
                'schema_org_data',
                'meta_robots',
                'hreflang_urls',
                'previous_slugs',
                'canonical_url'
            ]);
            
            // Eliminar índice de slug
            $table->dropIndex(['slug']);
        });
    }
};
