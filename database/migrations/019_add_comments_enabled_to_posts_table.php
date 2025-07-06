<?php

/**
 * Migración AddCommentsEnabledToPostsTable - Control de comentarios por post
 * 
 * Esta migración añade el campo comments_enabled a la tabla de posts para
 * implementar control granular sobre la funcionalidad de comentarios.
 * Permite habilitar o deshabilitar comentarios individualmente por cada
 * post, proporcionando flexibilidad en la gestión de interacción del usuario.
 * 
 * Campo añadido:
 * - comments_enabled: Control booleano de comentarios por post
 * 
 * Características implementadas:
 * - Campo booleano con valor por defecto true (comentarios habilitados)
 * - Posicionado después de is_published para organización lógica
 * - Control individual por post independiente de configuración global
 * - Retrocompatibilidad con posts existentes (comentarios habilitados)
 * - Integración con sistema de moderación de comentarios
 * 
 * Casos de uso:
 * - Deshabilitar comentarios en posts sensibles o polémicos
 * - Posts informativos que no requieren interacción
 * - Contenido temporal donde no se desean comentarios
 * - Posts de archivo o históricos
 * - Anuncios oficiales sin discusión
 * - Contenido promocional sin comentarios
 * - Posts con información técnica específica
 * 
 * Lógica de funcionamiento:
 * - true: Comentarios habilitados, formulario visible
 * - false: Comentarios deshabilitados, formulario oculto
 * - Comentarios existentes se mantienen visibles
 * - Solo se previene la creación de nuevos comentarios
 * 
 * Integración con sistemas:
 * - Formulario de comentarios condicional en frontend
 * - Validación en backend antes de crear comentarios
 * - Indicadores visuales en admin panel
 * - API REST respeta configuración por post
 * - Notificaciones de comentarios solo si están habilitados
 * 
 * Ventajas del control granular:
 * - Flexibilidad total por contenido específico
 * - Prevención de spam en posts específicos
 * - Control de moderación más eficiente
 * - Gestión de contenido sensible
 * - Mejor experiencia de usuario adaptada al contenido
 * 
 * Comportamiento con comentarios existentes:
 * - Comentarios previos permanecen visibles
 * - Solo se bloquea creación de nuevos comentarios
 * - Posibilidad de reactivar comentarios posteriormente
 * - Historial de comentarios se preserva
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
     * Ejecuta la migración añadiendo el campo comments_enabled.
     * 
     * Añade el campo comments_enabled a la tabla posts para permitir
     * control individual de comentarios por post. Por defecto se
     * habilitan comentarios para mantener compatibilidad.
     * 
     * @return void
     */
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            // Campo para controlar si el post permite comentarios
            // Por defecto true para mantener compatibilidad con posts existentes
            $table->boolean('comments_enabled')->default(true)->after('is_published');
        });
    }

    /**
     * Revierte la migración eliminando el campo comments_enabled.
     * 
     * Elimina el campo comments_enabled de la tabla posts,
     * revirtiendo al sistema original donde todos los posts
     * permiten comentarios por defecto.
     * 
     * @return void
     */
    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn('comments_enabled');
        });
    }
};
