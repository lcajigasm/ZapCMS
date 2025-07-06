<?php

/**
 * Migración CreatePagesTable - Sistema de páginas estáticas del CMS
 * 
 * Esta migración crea la tabla fundamental para el sistema de páginas
 * estáticas del CMS. Las páginas permiten crear contenido estático
 * como "Acerca de", "Contacto", "Términos de Servicio", etc., que
 * complementan el sistema de blog con contenido permanente.
 * 
 * Estructura de la tabla:
 * - id: Clave primaria autoincremental
 * - title: Título de la página para mostrar en navegación
 * - slug: URL amigable única para SEO y routing
 * - content: Contenido HTML/Markdown de la página
 * - timestamps: created_at y updated_at automáticos
 * 
 * Características implementadas:
 * - Slug único para URLs amigables y SEO
 * - Contenido nullable para páginas en construcción
 * - Timestamps automáticos para auditoría
 * - Base para futuras extensiones (SEO, estado, autor)
 * 
 * Casos de uso:
 * - Páginas institucionales (Acerca de, Contacto)
 * - Páginas legales (Términos, Privacidad, Cookies)
 * - Landing pages personalizadas
 * - Contenido estático del sitio
 * - Páginas de configuración del CMS
 * 
 * Futuras extensiones (migraciones posteriores):
 * - Campo is_homepage para página de inicio
 * - Campo user_id para autor de la página
 * - Campo published para control de publicación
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
     * Ejecuta la migración creando la tabla de páginas.
     * 
     * Crea la tabla 'pages' que es fundamental para el CMS, permitiendo
     * almacenar páginas estáticas del sitio web. Cada página tiene un
     * título, un slug único para URLs amigables, y contenido en formato
     * HTML/Markdown que puede ser editado desde el panel de administración.
     * 
     * @return void
     */
    public function up(): void
    {
        Schema::create('pages', function (Blueprint $table) {
            $table->id(); // Clave primaria autoincremental
            $table->string('title'); // Título de la página para navegación
            $table->string('slug')->unique(); // URL amigable única (ej: "acerca-de")
            $table->text('content')->nullable(); // Contenido HTML/Markdown (nullable para páginas en construcción)
            $table->timestamps(); // created_at y updated_at automáticos
        });
    }

    /**
     * Revierte la migración eliminando la tabla de páginas.
     * 
     * Elimina la tabla 'pages' completamente de la base de datos,
     * revirtiendo todos los cambios realizados en el método up().
     * 
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('pages');
    }
};
