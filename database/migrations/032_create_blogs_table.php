<?php

/**
 * Migración CreateBlogsTable - Configuración global del blog
 * 
 * Esta migración crea la tabla blogs para almacenar la configuración
 * global del blog. Permite gestionar metadatos, configuraciones y
 * información general del sitio de manera centralizada y editable
 * desde el panel de administración.
 * 
 * Estructura de la tabla:
 * - Información básica del blog (nombre, descripción)
 * - Timestamps para auditoría de cambios
 * - Base para futuras extensiones de configuración
 * 
 * Características implementadas:
 * - Configuración centralizada del blog
 * - Información editable desde admin panel
 * - Base para metadatos SEO globales
 * - Estructura extensible para futuras configuraciones
 * - Timestamps para auditoría de cambios
 * 
 * Casos de uso:
 * - Nombre del blog en header y meta tags
 * - Descripción para meta description global
 * - Información para footer y about page
 * - Configuración de branding del sitio
 * - Metadatos para redes sociales
 * - Información de contacto y legal
 * 
 * Configuraciones típicas:
 * - name: "Mi Blog Personal"
 * - description: "Un blog sobre tecnología y desarrollo"
 * - Futuras extensiones: logo, colores, configuraciones SEO
 * 
 * Integración con sistema:
 * - Helper global para acceder a configuración
 * - Cache de configuración para rendimiento
 * - Middleware para inyectar datos en vistas
 * - Panel de administración para edición
 * - API endpoint para configuración pública
 * 
 * Extensiones futuras planificadas:
 * - Campos SEO (meta_title, meta_description)
 * - Configuración de redes sociales
 * - Información de contacto
 * - Configuración de tema y colores
 * - Configuración de analytics
 * - Políticas y términos de uso
 * 
 * Patrón Singleton:
 * - Típicamente una sola fila de configuración
 * - Acceso global a través de helper o service
 * - Inicialización con datos por defecto en seeder
 * - Validación para prevenir múltiples configuraciones
 * 
 * Optimizaciones implementadas:
 * - Cache de configuración para evitar consultas repetidas
 * - Estructura simple para consultas rápidas
 * - Base para implementar cache invalidation
 * - Preparado para configuración en tiempo real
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
     * Ejecuta la migración creando la tabla blogs.
     * 
     * Crea la tabla para almacenar la configuración global del blog
     * con campos básicos extensibles para futuras configuraciones
     * y metadatos del sitio.
     * 
     * @return void
     */
    public function up(): void
    {
        Schema::create('blogs', function (Blueprint $table) {
            $table->id(); // Clave primaria autoincremental
            
            // Información básica del blog
            $table->string('name'); // Nombre del blog para header y meta tags
            $table->text('description')->nullable(); // Descripción general del blog
            
            // Timestamps para auditoría de cambios
            $table->timestamps(); // created_at, updated_at
        });
    }

    /**
     * Revierte la migración eliminando la tabla blogs.
     * 
     * Elimina completamente la tabla de configuración del blog,
     * revirtiendo al sistema sin configuración centralizada.
     * 
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('blogs');
    }
};
