<?php

/**
 * Migración CreatePostsTable - Creación de tabla de posts del blog
 * 
 * Esta migración crea la tabla principal para almacenar los posts del blog
 * del CMS. Define la estructura base para artículos con relaciones a usuarios
 * y categorías, incluyendo campos para contenido, estado de publicación y
 * metadatos de SEO.
 * 
 * Estructura de la tabla:
 * - id: Clave primaria autoincremental
 * - user_id: Relación con el autor del post
 * - category_id: Relación con la categoría del post
 * - title: Título del post (máximo 200 caracteres)
 * - slug: URL amigable única para SEO
 * - content: Contenido completo del post (longText)
 * - is_published: Estado de publicación (boolean)
 * - published_at: Fecha y hora de publicación
 * - updated_at: Fecha de última actualización
 * 
 * Relaciones implementadas:
 * - Pertenece a un usuario (autor) con cascade delete
 * - Pertenece a una categoría con cascade delete
 * - Slug único para URLs amigables
 * 
 * Características técnicas:
 * - Claves foráneas con restricciones de integridad
 * - Índice único en slug para rendimiento
 * - Timestamps automáticos para auditoría
 * - Cascade delete para mantener integridad referencial
 * - Campo longText para contenido extenso
 * 
 * Casos de uso:
 * - Almacenamiento de artículos del blog
 * - Gestión de contenido por usuarios
 * - Organización por categorías
 * - Control de publicación y borradores
 * - SEO con URLs amigables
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
     * Ejecuta la migración para crear la tabla de posts.
     * 
     * Crea la tabla 'posts' con todos los campos necesarios para
     * el sistema de blog, incluyendo relaciones con usuarios y
     * categorías, y campos para gestión de contenido y SEO.
     * 
     * @return void
     */
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id(); // Clave primaria autoincremental
            
            // Relaciones con otras tablas
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Autor del post
            $table->foreignId('category_id')->constrained()->onDelete('cascade'); // Categoría del post
            
            // Campos de contenido
            $table->string('title', 200); // Título del post (limitado para SEO)
            $table->string('slug', 200)->unique(); // URL amigable única
            $table->longText('content'); // Contenido completo del post
            
            // Campos de estado y publicación
            $table->boolean('is_published')->default(false); // Estado de publicación (por defecto borrador)
            $table->timestamp('published_at')->nullable(); // Fecha de publicación (null para borradores)
            
            // Timestamps automáticos de Laravel
            $table->timestamps(); // Crea created_at y updated_at
        });
    }

    /**
     * Revierte la migración eliminando la tabla de posts.
     * 
     * Elimina la tabla 'posts' de forma segura, verificando
     * su existencia antes de eliminarla.
     * 
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
