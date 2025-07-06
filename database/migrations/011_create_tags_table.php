<?php

/**
 * Migración CreateTagsTable - Sistema de etiquetado flexible de contenido
 * 
 * Esta migración crea la tabla para el sistema de etiquetas (tags) del blog,
 * permitiendo una clasificación flexible y granular del contenido mediante
 * palabras clave. Las etiquetas complementan las categorías proporcionando
 * una taxonomía más específica y transversal.
 * 
 * Estructura de la tabla:
 * - id: Clave primaria autoincremental
 * - name: Nombre de la etiqueta (máximo 120 caracteres)
 * - slug: URL amigable única para SEO (máximo 120 caracteres)
 * - timestamps: created_at y updated_at automáticos
 * 
 * Características implementadas:
 * - Nombres descriptivos con límite optimizado
 * - Slugs únicos para URLs amigables y SEO
 * - Timestamps automáticos para auditoría
 * - Base para relaciones many-to-many con posts
 * - Estructura simple y reutilizable
 * 
 * Diferencias con categorías:
 * - Las categorías organizan (una por post)
 * - Las etiquetas describen (múltiples por post)
 * - Las categorías son jerárquicas
 * - Las etiquetas son transversales y flexibles
 * 
 * Casos de uso:
 * - Etiquetado específico de posts (php, laravel, tutorial)
 * - Navegación cruzada entre contenidos relacionados
 * - Filtrado granular de contenido
 * - URLs amigables (/etiqueta/laravel)
 * - Nube de etiquetas (tag cloud)
 * - Búsqueda por palabras clave
 * - Análisis de temas populares
 * - Recomendaciones de contenido relacionado
 * 
 * Relaciones con otros modelos:
 * - Una etiqueta puede estar en muchos posts (belongsToMany)
 * - Un post puede tener muchas etiquetas (belongsToMany)
 * - Relación many-to-many a través de tabla pivot
 * 
 * Optimizaciones implementadas:
 * - Límite de caracteres optimizado para rendimiento
 * - Slug único con índice para búsquedas rápidas
 * - Estructura simple para consultas eficientes
 * - Reutilización de etiquetas entre posts
 * 
 * Futuras extensiones posibles:
 * - Campo description para descripciones de etiqueta
 * - Campo color para identificación visual
 * - Campo usage_count para popularidad
 * - Campos SEO (meta_description)
 * - Sistema de etiquetas sugeridas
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
     * Ejecuta la migración creando la tabla de etiquetas.
     * 
     * Crea la tabla 'tags' para el sistema de etiquetado flexible
     * de posts del blog. Utiliza una estructura simple y eficiente
     * optimizada para relaciones many-to-many.
     * 
     * @return void
     */
    public function up(): void
    {
        Schema::create('tags', function (Blueprint $table) {
            $table->id(); // Clave primaria autoincremental
            $table->string('name', 120); // Nombre de la etiqueta
            $table->string('slug', 120)->unique(); // URL amigable única para SEO
            $table->timestamps(); // created_at y updated_at automáticos
        });
    }

    /**
     * Revierte la migración eliminando la tabla de etiquetas.
     * 
     * Elimina la tabla 'tags' completamente, revirtiendo
     * todos los cambios realizados en el método up().
     * 
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('tags');
    }
};
