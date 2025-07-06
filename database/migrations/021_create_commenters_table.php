<?php

/**
 * Migración CreateCommentersTable - Sistema de comentaristas no registrados
 * 
 * Esta migración crea la tabla commenters para gestionar usuarios no registrados
 * que desean comentar en el blog. Implementa un sistema híbrido que permite
 * comentarios de visitantes anónimos con verificación de email opcional,
 * manteniendo un registro de comentaristas frecuentes para mejorar la experiencia.
 * 
 * Estructura de la tabla:
 * - Información básica del comentarista (nombre, email, website)
 * - Datos técnicos para moderación (IP, user agent)
 * - Sistema de tokens para verificación y gestión
 * - Soft deletes para preservar historial de comentarios
 * - Timestamps para auditoría temporal
 * 
 * Características implementadas:
 * - Comentarios sin registro obligatorio
 * - Verificación opcional de email
 * - Detección de comentaristas recurrentes
 * - Sistema de tokens únicos para gestión
 * - Soft deletes para preservar integridad de comentarios
 * - Índices optimizados para consultas frecuentes
 * 
 * Casos de uso:
 * - Comentarios de visitantes ocasionales
 * - Verificación de email para comentaristas frecuentes
 * - Moderación basada en historial del comentarista
 * - Detección de spam por IP y user agent
 * - Gestión de comentaristas problemáticos
 * - Estadísticas de participación de usuarios anónimos
 * 
 * Sistema de verificación:
 * 1. Comentarista introduce datos básicos
 * 2. Se genera token único para identificación
 * 3. Opcionalmente se envía email de verificación
 * 4. Comentarista verificado obtiene privilegios adicionales
 * 5. Historial se mantiene para futuras interacciones
 * 
 * Moderación avanzada:
 * - Tracking por IP para detectar múltiples identidades
 * - Análisis de user agent para identificar bots
 * - Historial de comentarios por comentarista
 * - Sistema de confianza basado en comportamiento
 * - Bloqueo temporal o permanente por abuso
 * 
 * Integración con sistema de comentarios:
 * - Relación polimórfica con tabla comments
 * - Fallback a datos de comentarista si user_id es null
 * - Preservación de comentarios al eliminar comentarista
 * - Gestión unificada de comentarios registrados y anónimos
 * 
 * Optimizaciones implementadas:
 * - Índice en email para búsquedas rápidas
 * - Índice en token para verificaciones eficientes
 * - Soft deletes para mantener integridad referencial
 * - Consultas optimizadas para moderación
 * 
 * Privacidad y GDPR:
 * - Almacenamiento mínimo de datos personales
 * - Posibilidad de anonimización de datos
 * - Soft deletes para cumplir derecho al olvido
 * - Gestión transparente de datos del comentarista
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
     * Ejecuta la migración creando la tabla commenters.
     * 
     * Crea la tabla para gestionar comentaristas no registrados
     * con sistema de verificación opcional y moderación avanzada.
     * Incluye índices optimizados para consultas frecuentes.
     * 
     * @return void
     */
    public function up(): void
    {
        Schema::create('commenters', function (Blueprint $table) {
            $table->id(); // Clave primaria autoincremental
            
            // Información básica del comentarista
            $table->string('name'); // Nombre público del comentarista
            $table->string('email')->unique(); // Email único para identificación
            $table->string('website')->nullable(); // Sitio web opcional del comentarista
            
            // Datos técnicos para moderación y seguridad
            $table->string('ip_address', 45)->nullable(); // IP del comentarista (IPv4/IPv6)
            $table->string('user_agent')->nullable(); // User agent del navegador
            
            // Sistema de tokens y verificación
            $table->string('token')->unique(); // Token único para gestión
            $table->timestamp('email_verified_at')->nullable(); // Verificación de email
            $table->rememberToken(); // Token de recordar sesión
            
            // Timestamps y soft deletes
            $table->timestamps(); // created_at, updated_at
            $table->softDeletes(); // deleted_at para preservar comentarios
            
            // Índices para optimizar consultas frecuentes
            $table->index('email'); // Búsquedas rápidas por email
            $table->index('token'); // Verificaciones eficientes por token
        });
    }

    /**
     * Revierte la migración eliminando la tabla commenters.
     * 
     * Elimina completamente la tabla commenters, revirtiendo
     * al sistema original sin soporte para comentaristas anónimos.
     * 
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('commenters');
    }
};
