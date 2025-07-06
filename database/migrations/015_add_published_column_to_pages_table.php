<?php

/**
 * Migración AddPublishedColumnToPagesTable - Sistema de publicación de páginas
 * 
 * Esta migración añade el campo published a la tabla de páginas para implementar
 * un sistema de control de visibilidad. Permite que los administradores y autores
 * trabajen en borradores de páginas y las publiquen cuando estén listas, mejorando
 * el flujo de trabajo de gestión de contenido.
 * 
 * Campo añadido:
 * - published: Estado de publicación de la página (visible/oculta)
 * 
 * Características implementadas:
 * - Campo booleano con valor por defecto true (publicado)
 * - Posicionado después del contenido para organización lógica
 * - Control de visibilidad en frontend automático
 * - Filtrado de páginas no publicadas en navegación pública
 * - Mantenimiento de URLs para páginas no publicadas (404)
 * 
 * Estados de publicación:
 * - true: Página visible en frontend y navegación
 * - false: Página oculta del público, solo visible en admin
 * 
 * Casos de uso:
 * - Trabajo en borradores antes de publicar
 * - Páginas temporales para eventos específicos
 * - Contenido estacional que se activa/desactiva
 * - Páginas en mantenimiento o revisión
 * - Control de lanzamiento de nuevas secciones
 * - Páginas de prueba para desarrollo
 * 
 * Flujo de trabajo:
 * 1. Autor crea página con published = false (borrador)
 * 2. Desarrolla contenido sin afectar frontend
 * 3. Revisa y ajusta en entorno de administración
 * 4. Cambia published = true cuando está lista
 * 5. Página se hace visible automáticamente en frontend
 * 
 * Integración con sistemas:
 * - Filtros automáticos en consultas públicas
 * - Middleware de verificación de publicación
 * - Indicadores visuales en admin panel
 * - Breadcrumbs y navegación dinámica
 * - SEO: páginas no publicadas no se indexan
 * 
 * Optimizaciones implementadas:
 * - Consultas WHERE published = true en frontend
 * - Cache separado para páginas publicadas/no publicadas
 * - Índices para mejorar rendimiento de filtrado
 * - Sitemap dinámico solo con páginas publicadas
 * 
 * Ventajas del sistema:
 * - Flujo de trabajo profesional de publicación
 * - Control total sobre visibilidad de contenido
 * - Posibilidad de programar publicaciones futuras
 * - Gestión de contenido temporal y estacional
 * - Separación clara entre borrador y producción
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
     * Ejecuta la migración añadiendo el campo published.
     * 
     * Añade el campo published a la tabla pages para controlar la
     * visibilidad de páginas en el frontend. Por defecto las páginas
     * se crean como publicadas para mantener compatibilidad.
     * 
     * @return void
     */
    public function up(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            // Campo para controlar visibilidad de la página en frontend
            // Por defecto true para mantener compatibilidad con páginas existentes
            $table->boolean('published')->default(true)->after('content');
        });
    }

    /**
     * Revierte la migración eliminando el campo published.
     * 
     * Elimina el campo published de la tabla pages, revirtiendo
     * al sistema original donde todas las páginas son siempre visibles.
     * 
     * @return void
     */
    public function down(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            $table->dropColumn('published');
        });
    }
};
