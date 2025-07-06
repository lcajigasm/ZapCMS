<?php

/**
 * Migración AddCommenterIdToCommentsTable - Integración comentaristas anónimos
 * 
 * Esta migración añade el campo commenter_id a la tabla de comentarios para
 * integrar el sistema de comentaristas no registrados. Permite que los
 * comentarios puedan ser realizados tanto por usuarios registrados como
 * por visitantes anónimos, creando un sistema híbrido flexible.
 * 
 * Campo añadido:
 * - commenter_id: Clave foránea hacia la tabla commenters (nullable)
 * 
 * Características implementadas:
 * - Relación opcional con tabla commenters
 * - Eliminación segura con nullOnDelete
 * - Índice para optimizar consultas de comentarios por comentarista
 * - Posicionado después de post_id para organización lógica
 * - Sistema híbrido: user_id OR commenter_id
 * 
 * Lógica del sistema híbrido:
 * - Si user_id tiene valor: comentario de usuario registrado
 * - Si commenter_id tiene valor: comentario de visitante anónimo
 * - Ambos campos nullable para máxima flexibilidad
 * - Validación a nivel de aplicación para asegurar uno u otro
 * 
 * Casos de uso:
 * - Comentarios de usuarios no registrados
 * - Gestión unificada de comentarios registrados y anónimos
 * - Moderación basada en historial del comentarista
 * - Estadísticas de participación por tipo de usuario
 * - Migración gradual de comentarios anónimos a registrados
 * 
 * Integración con moderación:
 * - Políticas diferentes para usuarios vs comentaristas
 * - Moderación automática más estricta para anónimos
 * - Historial de comportamiento por comentarista
 * - Sistema de confianza basado en verificación de email
 * 
 * Eliminación segura:
 * - nullOnDelete preserva comentarios al eliminar comentarista
 * - Comentarios huérfanos mantienen contenido visible
 * - Posibilidad de reasignar comentarios posteriormente
 * - Cumplimiento GDPR con derecho al olvido
 * 
 * Optimizaciones implementadas:
 * - Índice en commenter_id para consultas eficientes
 * - Consultas optimizadas para filtrar por tipo de autor
 * - Eager loading para cargar datos de comentarista
 * - Cache de información de comentaristas frecuentes
 * 
 * Consultas típicas:
 * - Comment::with('commenter')->where('commenter_id', $id)
 * - Comment::whereNotNull('commenter_id') // Solo anónimos
 * - Comment::whereNotNull('user_id') // Solo registrados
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
     * Ejecuta la migración añadiendo el campo commenter_id.
     * 
     * Añade la relación con comentaristas anónimos a la tabla comments,
     * configurando clave foránea con eliminación segura e índice
     * optimizado para consultas frecuentes.
     * 
     * @return void
     */
    public function up(): void
    {
        Schema::table('comments', function (Blueprint $table) {
            // Campo para relación con comentaristas no registrados
            // Nullable para comentarios de usuarios registrados
            $table->unsignedBigInteger('commenter_id')->nullable()->after('post_id');
            
            // Clave foránea con eliminación segura (preserva comentarios)
            $table->foreign('commenter_id')
                ->references('id')
                ->on('commenters')
                ->nullOnDelete();
                
            // Índice para optimizar consultas por comentarista
            $table->index('commenter_id');
        });
    }

    /**
     * Revierte la migración eliminando el campo commenter_id.
     * 
     * Elimina la relación con comentaristas anónimos, revirtiendo
     * al sistema original solo para usuarios registrados.
     * 
     * @return void
     */
    public function down(): void
    {
        Schema::table('comments', function (Blueprint $table) {
            // Eliminar primero la clave foránea, luego la columna
            $table->dropForeign(['commenter_id']);
            $table->dropColumn('commenter_id');
        });
    }
};
