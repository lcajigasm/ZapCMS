<?php

/**
 * Migración CreateApiLogsTable - Sistema de auditoría y logging de API
 * 
 * Esta migración crea la tabla para registrar todas las solicitudes realizadas
 * a la API REST del CMS. Proporciona un sistema completo de auditoría que
 * permite monitorear el uso de la API, detectar patrones de acceso, identificar
 * problemas de rendimiento y mantener un registro de seguridad.
 * 
 * Estructura de la tabla:
 * - id: Clave primaria autoincremental
 * - method: Método HTTP utilizado (GET, POST, PUT, DELETE, etc.)
 * - endpoint: Ruta completa del endpoint accedido
 * - ip_address: Dirección IP del cliente que realizó la solicitud
 * - status_code: Código de estado HTTP de la respuesta
 * - token_id: Referencia al token de autenticación utilizado
 * - requested_at: Timestamp exacto de la solicitud
 * 
 * Características implementadas:
 * - Logging completo de todas las solicitudes API
 * - Tracking de IP para análisis de seguridad
 * - Referencia a tokens de autenticación Sanctum
 * - Índices optimizados para consultas de análisis
 * - Timestamps precisos para auditoría temporal
 * - Soporte para análisis de patrones de uso
 * 
 * Casos de uso:
 * - Auditoría de acceso a la API
 * - Análisis de patrones de uso por endpoint
 * - Detección de intentos de acceso maliciosos
 * - Monitoreo de rendimiento de la API
 * - Análisis de errores y códigos de estado
 * - Tracking de uso por token/usuario
 * - Cumplimiento de políticas de seguridad
 * 
 * Índices para optimización:
 * - endpoint: Para análisis por ruta específica
 * - status_code: Para filtrar por tipo de respuesta
 * - token_id: Para análisis por usuario/token
 * - requested_at: Para consultas temporales y limpieza
 * 
 * Integración con sistemas:
 * - Laravel Sanctum (personal_access_tokens)
 * - Middleware de logging de API
 * - Sistema de monitoreo y alertas
 * - Dashboards de analytics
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
     * Ejecuta la migración creando la tabla de logs de API.
     * 
     * Crea la tabla 'api_logs' con todos los campos necesarios para
     * registrar y analizar el uso de la API REST del CMS. Incluye
     * índices optimizados para consultas de análisis frecuentes.
     * 
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_logs', function (Blueprint $table) {
            $table->id(); // Clave primaria autoincremental
            
            // Información de la solicitud HTTP
            $table->string('method'); // Método HTTP (GET, POST, PUT, DELETE, etc.)
            $table->string('endpoint'); // Ruta completa del endpoint (ej: /api/v1/posts/123)
            $table->ipAddress('ip_address')->nullable(); // IP del cliente (IPv4/IPv6)
            $table->unsignedInteger('status_code'); // Código de estado HTTP (200, 404, 500, etc.)
            
            // Información de autenticación
            $table->unsignedBigInteger('token_id')->nullable(); // Referencia a personal_access_tokens.id
            
            // Timestamp de la solicitud
            $table->timestamp('requested_at'); // Momento exacto de la solicitud

            // Índices para optimizar consultas de análisis
            $table->index('endpoint'); // Análisis por endpoint específico
            $table->index('status_code'); // Filtrar por tipo de respuesta
            $table->index('token_id'); // Análisis por usuario/token
            $table->index('requested_at'); // Consultas temporales y limpieza

            // Nota: Clave foránea comentada para evitar problemas de orden de migración
            // Se puede descomentar si personal_access_tokens ya existe
            // $table->foreign('token_id')->references('id')->on('personal_access_tokens')->onDelete('set null');
        });
    }

    /**
     * Revierte la migración eliminando la tabla de logs de API.
     * 
     * Elimina la tabla 'api_logs' completamente, revirtiendo
     * todos los cambios realizados en el método up().
     * 
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_logs');
    }
};
