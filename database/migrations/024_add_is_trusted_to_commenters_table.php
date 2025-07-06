<?php

/**
 * Migración AddIsTrustedToCommentersTable - Sistema de confianza para comentaristas
 * 
 * Esta migración añade el campo is_trusted a la tabla de comentaristas para
 * implementar un sistema de confianza que permite moderación automática
 * diferenciada. Los comentaristas de confianza obtienen privilegios especiales
 * como publicación automática de comentarios sin moderación previa.
 * 
 * Campo añadido:
 * - is_trusted: Marca booleana de comentarista de confianza
 * 
 * Características implementadas:
 * - Campo booleano con valor por defecto false (no confiable)
 * - Posicionado después de email_verified_at para flujo lógico
 * - Sistema de privilegios escalonados para comentaristas
 * - Base para moderación automática inteligente
 * - Gestión manual y automática del estado de confianza
 * 
 * Criterios para obtener confianza:
 * - Email verificado y historial de comentarios positivo
 * - Ausencia de reportes de spam o contenido inapropiado
 * - Participación constructiva y frecuente en el blog
 * - Aprobación manual por parte de moderadores
 * - Tiempo mínimo como comentarista activo
 * 
 * Privilegios de comentaristas de confianza:
 * - Comentarios publicados automáticamente sin moderación
 * - Bypass de filtros anti-spam básicos
 * - Posibilidad de editar comentarios por tiempo limitado
 * - Notificaciones prioritarias de respuestas
 * - Indicador visual de comentarista verificado
 * 
 * Casos de uso:
 * - Moderación automática eficiente
 * - Reducción de carga de trabajo para moderadores
 * - Mejora de experiencia para comentaristas frecuentes
 * - Sistema de reputación basado en comportamiento
 * - Incentivo para participación constructiva
 * 
 * Lógica de moderación automática:
 * 1. Comentarista no verificado: moderación manual obligatoria
 * 2. Comentarista verificado pero no confiable: moderación automática
 * 3. Comentarista de confianza: publicación automática
 * 4. Sistema de degradación por mal comportamiento
 * 
 * Integración con sistema de comentarios:
 * - Validación automática en CommentPolicy
 * - Filtros de moderación basados en is_trusted
 * - Notificaciones diferenciadas por tipo de comentarista
 * - Estadísticas de moderación por nivel de confianza
 * 
 * Gestión del estado de confianza:
 * - Promoción automática basada en métricas
 * - Degradación por reportes o comportamiento negativo
 * - Revisión periódica del estado de confianza
 * - Panel de administración para gestión manual
 * 
 * Métricas para evaluación automática:
 * - Número de comentarios aprobados vs rechazados
 * - Tiempo como comentarista activo
 * - Reportes de otros usuarios
 * - Engagement positivo (likes, respuestas constructivas)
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
     * Ejecuta la migración añadiendo el campo is_trusted.
     * 
     * Añade el campo is_trusted a la tabla commenters para implementar
     * un sistema de confianza que permite moderación diferenciada
     * y privilegios especiales para comentaristas verificados.
     * 
     * @return void
     */
    public function up(): void
    {
        Schema::table('commenters', function (Blueprint $table) {
            // Campo para marcar comentaristas de confianza
            // Por defecto false - la confianza se gana con el tiempo
            $table->boolean('is_trusted')->default(false)->after('email_verified_at');
        });
    }

    /**
     * Revierte la migración eliminando el campo is_trusted.
     * 
     * Elimina el campo is_trusted de la tabla commenters,
     * revirtiendo al sistema original sin diferenciación
     * de privilegios por confianza.
     * 
     * @return void
     */
    public function down(): void
    {
        Schema::table('commenters', function (Blueprint $table) {
            $table->dropColumn('is_trusted');
        });
    }
};
