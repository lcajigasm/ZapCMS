<?php

/**
 * Migración CreateCategoriesTable - Sistema de categorización de contenido
 * 
 * Esta migración crea la tabla para el sistema de categorías del blog,
 * permitiendo organizar y clasificar los posts de manera jerárquica.
 * Las categorías proporcionan una estructura organizativa principal
 * para el contenido del CMS.
 * 
 * Estructura de la tabla:
 * - id: Clave primaria autoincremental
 * - name: Nombre descriptivo de la categoría (máximo 120 caracteres)
 * - slug: URL amigable única para SEO (máximo 120 caracteres)
 * - timestamps: created_at y updated_at automáticos
 * 
 * Características implementadas:
 * - Nombres descriptivos con límite optimizado
 * - Slugs únicos para URLs amigables y SEO
 * - Timestamps automáticos para auditoría
 * - Base para relaciones one-to-many con posts
 * - Estructura simple y eficiente
 * 
 * Casos de uso:
 * - Organización principal de posts del blog
 * - Navegación por categorías en frontend
 * - Filtrado de contenido por tema
 * - URLs amigables (/categoria/tecnologia)
 * - Breadcrumbs y navegación estructurada
 * - RSS feeds por categoría
 * - Análisis de contenido por tema
 * 
 * Relaciones con otros modelos:
 * - Una categoría puede tener muchos posts (hasMany)
 * - Un post pertenece a una categoría (belongsTo)
 * - Base para futuras extensiones (subcategorías)
 * 
 * Optimizaciones implementadas:
 * - Límite de caracteres optimizado para rendimiento
 * - Slug único con índice para búsquedas rápidas
 * - Estructura simple para consultas eficientes
 * 
 * Futuras extensiones posibles:
 * - Campo description para descripciones de categoría
 * - Campo parent_id para categorías anidadas
 * - Campo color para identificación visual
 * - Campo order para ordenación personalizada
 * - Campos SEO (meta_description, meta_keywords)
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
     * Ejecuta la migración creando la tabla de categorías.
     * 
     * Crea la tabla 'categories' para el sistema de categorización
     * de posts del blog. Utiliza una estructura simple y eficiente
     * con campos optimizados para rendimiento y SEO.
     * 
     * @return void
     */
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id(); // Clave primaria autoincremental
            $table->string('name', 120); // Nombre descriptivo de la categoría
            $table->string('slug', 120)->unique(); // URL amigable única para SEO
            $table->timestamps(); // created_at y updated_at automáticos
        });
    }

    /**
     * Revierte la migración eliminando la tabla de categorías.
     * 
     * Elimina la tabla 'categories' completamente, revirtiendo
     * todos los cambios realizados en el método up().
     * 
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
