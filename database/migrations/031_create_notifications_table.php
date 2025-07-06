<?php

/**
 * Migración CreateNotificationsTable - Sistema de notificaciones de Laravel
 * 
 * Esta migración crea la tabla notifications necesaria para el sistema de
 * notificaciones de Laravel. Implementa un sistema flexible que permite
 * enviar notificaciones a cualquier modelo (usuarios, administradores)
 * con soporte para múltiples canales y estado de lectura.
 * 
 * Estructura de la tabla:
 * - UUID como clave primaria para identificación única
 * - Relación polimórfica con cualquier modelo notificable
 * - Tipo de notificación para clasificación y routing
 * - Datos JSON flexibles para contenido personalizado
 * - Estado de lectura para gestión de notificaciones
 * 
 * Características implementadas:
 * - Notificaciones polimórficas (usuarios, administradores, etc.)
 * - Múltiples tipos de notificación (email, database, slack)
 * - Estado de lectura/no leída para UX
 * - Datos JSON flexibles para cualquier contenido
 * - UUID para identificación única y segura
 * - Timestamps para auditoría temporal
 * 
 * Casos de uso:
 * - Notificaciones de nuevos comentarios
 * - Alertas de moderación para administradores
 * - Confirmaciones de acciones importantes
 * - Recordatorios y tareas pendientes
 * - Notificaciones de sistema y mantenimiento
 * - Alertas de seguridad y login
 * 
 * Tipos de notificación implementados:
 * - CommentNotification: Nuevos comentarios en posts
 * - LoginNotification: Alertas de inicio de sesión
 * - WelcomeNotification: Bienvenida a nuevos usuarios
 * - ModerationNotification: Alertas para moderadores
 * - SystemNotification: Notificaciones del sistema
 * 
 * Canales de notificación:
 * - database: Almacenamiento en esta tabla
 * - mail: Envío por email
 * - slack: Integración con Slack
 * - broadcast: Notificaciones en tiempo real
 * 
 * Estructura de datos JSON:
 * {
 *   "title": "Título de la notificación",
 *   "message": "Mensaje descriptivo",
 *   "action_url": "/ruta/accion",
 *   "action_text": "Ver detalles",
 *   "metadata": { "post_id": 123, "user_id": 456 }
 * }
 * 
 * Gestión de estado:
 * - read_at null: Notificación no leída
 * - read_at timestamp: Notificación leída en fecha específica
 * - Marcado automático al acceder a la notificación
 * - Opciones de marcar como leída/no leída manualmente
 * 
 * Optimizaciones implementadas:
 * - Índices automáticos en relación polimórfica
 * - Consultas eficientes para notificaciones no leídas
 * - Limpieza automática de notificaciones antiguas
 * - Cache de contadores de notificaciones
 * 
 * Integración con Laravel:
 * - Trait Notifiable en modelos
 * - Notification classes para cada tipo
 * - Middleware para contadores en tiempo real
 * - Blade components para mostrar notificaciones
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
     * Ejecuta la migración creando la tabla notifications.
     * 
     * Crea la tabla para el sistema de notificaciones de Laravel
     * con soporte polimórfico, tipos flexibles y gestión de estado
     * de lectura para una experiencia de usuario completa.
     * 
     * @return void
     */
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            // UUID como clave primaria para identificación única y segura
            $table->uuid('id')->primary();
            
            // Tipo de notificación para clasificación y routing
            $table->string('type'); // Clase de notificación (App\Notifications\CommentNotification)
            
            // Relación polimórfica con cualquier modelo notificable
            $table->morphs('notifiable'); // notifiable_type, notifiable_id
            
            // Datos de la notificación en formato JSON flexible
            $table->text('data'); // Contenido serializado de la notificación
            
            // Timestamp de lectura para gestión de estado
            $table->timestamp('read_at')->nullable(); // null = no leída, timestamp = leída
            
            // Timestamps estándar para auditoría
            $table->timestamps(); // created_at, updated_at
        });
    }

    /**
     * Revierte la migración eliminando la tabla notifications.
     * 
     * Elimina completamente la tabla de notificaciones,
     * revirtiendo al sistema sin notificaciones persistentes.
     * 
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
