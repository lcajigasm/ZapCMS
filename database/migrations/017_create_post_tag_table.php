<?php

/**
 * Migración CreatePostTagTable - Tabla pivot para relación many-to-many posts-etiquetas
 * 
 * Esta migración crea la tabla pivot necesaria para implementar la relación
 * many-to-many entre posts y etiquetas. Permite que un post tenga múltiples
 * etiquetas y que una etiqueta pueda estar asociada a múltiples posts,
 * proporcionando un sistema flexible de clasificación de contenido.
 * 
 * Estructura de la tabla:
 * - post_id: Clave foránea hacia la tabla posts
 * - tag_id: Clave foránea hacia la tabla tags
 * - Clave primaria compuesta por ambos campos
 * 
 * Características implementadas:
 * - Relación many-to-many entre posts y tags
 * - Clave primaria compuesta para evitar duplicados
 * - Eliminación en cascada para integridad referencial
 * - Optimización de consultas con claves foráneas
 * - Tabla pivot estándar de Laravel
 * 
 * Casos de uso:
 * - Etiquetado múltiple de posts (php, laravel, tutorial)
 * - Navegación cruzada entre contenidos relacionados
 * - Filtrado de posts por etiquetas específicas
 * - Búsqueda avanzada por combinación de etiquetas
 * - Generación de nubes de etiquetas
 * - Recomendaciones de contenido relacionado
 * - Análisis de popularidad de temas
 * 
 * Relaciones implementadas:
 * - Post belongsToMany Tag through post_tag
 * - Tag belongsToMany Post through post_tag
 * - Sincronización automática con sync() de Laravel
 * - Attach/detach dinámico de etiquetas
 * 
 * Integridad referencial:
 * - CASCADE DELETE: eliminar post elimina sus relaciones
 * - CASCADE DELETE: eliminar tag elimina sus relaciones
 * - Prevención de registros huérfanos automática
 * - Mantenimiento de consistencia de datos
 * 
 * Optimizaciones implementadas:
 * - Clave primaria compuesta para búsquedas rápidas
 * - Índices automáticos en claves foráneas
 * - Consultas optimizadas con eager loading
 * - Prevención de duplicados a nivel de base de datos
 * 
 * Ejemplos de uso:
 * - $post->tags()->attach($tagIds)
 * - $post->tags()->sync($tagIds)
 * - $tag->posts()->where('published', true)
 * - Post::whereHas('tags', fn($q) => $q->whereIn('slug', $tags))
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
     * Ejecuta la migración creando la tabla pivot post_tag.
     * 
     * Crea la tabla pivot para la relación many-to-many entre posts
     * y etiquetas. Utiliza clave primaria compuesta y eliminación
     * en cascada para mantener integridad referencial.
     * 
     * @return void
     */
    public function up(): void
    {
        Schema::create('post_tag', function (Blueprint $table) {
            // Clave foránea hacia posts con eliminación en cascada
            $table->foreignId('post_id')->constrained()->onDelete('cascade');
            
            // Clave foránea hacia tags con eliminación en cascada
            $table->foreignId('tag_id')->constrained()->onDelete('cascade');
            
            // Clave primaria compuesta para evitar duplicados
            $table->primary(['post_id', 'tag_id']);
        });
    }

    /**
     * Revierte la migración eliminando la tabla pivot.
     * 
     * Elimina la tabla post_tag, revirtiendo la relación
     * many-to-many entre posts y etiquetas.
     * 
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('post_tag');
    }
};
