<?php

/**
 * Migración CreateCommentsTable - Sistema de comentarios con moderación
 * 
 * Esta migración crea la tabla de comentarios para el sistema de blog,
 * implementando un sistema completo de comentarios con moderación,
 * respuestas anidadas, tracking de IP y soft deletes para auditoría.
 * 
 * Estructura de la tabla:
 * - id: Clave primaria autoincremental
 * - status: Estado del comentario (PENDING, APPROVED, SPAM, REJECTED)
 * - post_id: Relación con el post comentado
 * - name: Nombre del comentarista (nullable para usuarios registrados)
 * - email: Email del comentarista (nullable para usuarios registrados)
 * - content: Contenido del comentario
 * - ip_address: IP del comentarista para moderación
 * - user_agent: Información del navegador para análisis
 * - parent_id: Referencia para comentarios anidados (respuestas)
 * - approved_at: Timestamp de aprobación del comentario
 * - approved_by: Usuario que aprobó el comentario
 * - timestamps: created_at y updated_at automáticos
 * - deleted_at: Soft delete para auditoría
 * 
 * Características implementadas:
 * - Sistema de moderación con estados usando Enum
 * - Comentarios anidados (respuestas a comentarios)
 * - Tracking de IP y user agent para seguridad
 * - Soft deletes para mantener historial
 * - Relaciones con posts y usuarios moderadores
 * - Índices optimizados para consultas frecuentes
 * 
 * Relaciones:
 * - Pertenece a un post (cascade delete)
 * - Puede tener comentario padre (self-referential)
 * - Aprobado por un usuario moderador (null on delete)
 * - Comentarista añadido en migración posterior
 * 
 * Seguridad y moderación:
 * - Estado por defecto PENDING para moderación
 * - Tracking de IP para detectar spam
 * - User agent para análisis de comportamiento
 * - Soft deletes para mantener evidencia
 * - Aprobación manual por moderadores
 * 
 * @package Database\Migrations
 * @author Luis Cajigas
 * @version 1.0
 */

declare(strict_types=1);

use App\Enums\CommentStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ejecuta la migración creando la tabla de comentarios.
     * 
     * Crea la tabla 'comments' con todos los campos necesarios para
     * un sistema completo de comentarios con moderación, respuestas
     * anidadas y tracking de seguridad.
     * 
     * @return void
     */
    public function up(): void
    {
        Schema::create('comments', function (Blueprint $table) {
            $table->id(); // Clave primaria autoincremental
            
            // Estado del comentario usando Enum (PENDING, APPROVED, SPAM, REJECTED)
            $table->string('status')->default(CommentStatus::PENDING->value);
            
            // Relación con el post comentado (cascade delete)
            $table->foreignId('post_id')->constrained()->onDelete('cascade');
            
            // Campos del comentarista (nullable para usuarios registrados)
            // El commenter_id se añadirá en migración posterior para evitar problemas de FK
            $table->string('name')->nullable(); // Nombre del comentarista
            $table->string('email')->nullable(); // Email del comentarista
            
            // Contenido del comentario
            $table->text('content'); // Texto del comentario
            
            // Tracking de seguridad y análisis
            $table->string('ip_address', 45)->nullable(); // IP del comentarista (IPv4/IPv6)
            $table->text('user_agent')->nullable(); // Información del navegador
            
            // Sistema de comentarios anidados (respuestas)
            $table->unsignedBigInteger('parent_id')->nullable(); // Comentario padre
            
            // Sistema de moderación
            $table->timestamp('approved_at')->nullable(); // Fecha de aprobación
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete(); // Moderador
            
            // Timestamps automáticos y soft deletes
            $table->timestamps(); // created_at y updated_at
            $table->softDeletes(); // deleted_at para auditoría
            
            // Índices para optimizar consultas frecuentes
            $table->index('status'); // Filtrar por estado
            $table->index('ip_address'); // Análisis de IP
            $table->index('post_id'); // Comentarios por post
            
            // Relación self-referencial para respuestas anidadas
            $table->foreign('parent_id')
                ->references('id')
                ->on('comments')
                ->onDelete('cascade'); // Eliminar respuestas si se elimina comentario padre
        });
    }

    /**
     * Revierte la migración eliminando la tabla de comentarios.
     * 
     * Elimina las claves foráneas primero para evitar errores de
     * restricción, luego elimina la tabla completa.
     * 
     * @return void
     */
    public function down(): void
    {
        Schema::table('comments', function (Blueprint $table) {
            // Eliminar claves foráneas antes de eliminar la tabla
            $table->dropForeign(['parent_id']); // Relación self-referencial
            $table->dropForeign(['approved_by']); // Relación con moderador
        });
        
        // Eliminar la tabla de comentarios
        Schema::dropIfExists('comments');
    }
};
