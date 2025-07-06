<?php

/**
 * Migración CreatePersonalAccessTokensTable - Sistema de autenticación API con Laravel Sanctum
 * 
 * Esta migración crea la tabla personal_access_tokens necesaria para el funcionamiento
 * de Laravel Sanctum. Implementa un sistema de tokens de acceso personal que permite
 * autenticación segura para APIs, aplicaciones móviles y servicios de terceros
 * sin exponer credenciales de usuario.
 * 
 * Estructura de la tabla:
 * - Relación polimórfica con cualquier modelo (usuarios, aplicaciones)
 * - Tokens únicos con hash seguro
 * - Sistema de capacidades/permisos granulares
 * - Tracking de uso y expiración automática
 * - Timestamps para auditoría completa
 * 
 * Características implementadas:
 * - Autenticación API sin sesiones
 * - Tokens con permisos específicos (abilities)
 * - Expiración automática configurable
 * - Tracking de último uso para seguridad
 * - Relación polimórfica para flexibilidad
 * - Revocación individual de tokens
 * 
 * Casos de uso:
 * - API REST para aplicaciones móviles
 * - Integración con servicios de terceros
 * - Automatización y scripts de administración
 * - Webhooks y notificaciones externas
 * - Aplicaciones SPA (Single Page Applications)
 * - Microservicios y arquitecturas distribuidas
 * 
 * Sistema de capacidades (abilities):
 * - Permisos granulares por token (read, write, delete)
 * - Scopes específicos (posts:read, users:write)
 * - Validación automática en middleware
 * - Flexibilidad total en definición de permisos
 * 
 * Seguridad implementada:
 * - Tokens hasheados en base de datos (no reversibles)
 * - Expiración automática configurable
 * - Tracking de uso para detectar anomalías
 * - Revocación inmediata de tokens comprometidos
 * - Rate limiting por token
 * 
 * Gestión de tokens:
 * - Creación desde panel de usuario
 * - Nombres descriptivos para identificación
 * - Listado de tokens activos con último uso
 * - Revocación individual o masiva
 * - Notificaciones de uso sospechoso
 * 
 * Integración con API:
 * - Middleware auth:sanctum para protección
 * - Headers Authorization: Bearer {token}
 * - Validación automática de permisos
 * - Rate limiting por usuario/token
 * - Logging de accesos para auditoría
 * 
 * Optimizaciones implementadas:
 * - Índice único en token para búsquedas rápidas
 * - Índices polimórficos para consultas eficientes
 * - Limpieza automática de tokens expirados
 * - Cache de tokens activos para rendimiento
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
     * Ejecuta la migración creando la tabla personal_access_tokens.
     * 
     * Crea la tabla necesaria para Laravel Sanctum con soporte
     * para relaciones polimórficas, permisos granulares y
     * gestión avanzada de tokens de acceso personal.
     * 
     * @return void
     */
    public function up(): void
    {
        Schema::create('personal_access_tokens', function (Blueprint $table) {
            $table->id(); // Clave primaria autoincremental
            
            // Relación polimórfica (usuario, aplicación, etc.)
            $table->morphs('tokenable'); // tokenable_type, tokenable_id
            
            // Información del token
            $table->string('name'); // Nombre descriptivo del token
            $table->string('token', 64)->unique(); // Token hasheado único
            
            // Sistema de permisos granulares
            $table->text('abilities')->nullable(); // Capacidades/permisos JSON
            
            // Tracking y expiración
            $table->timestamp('last_used_at')->nullable(); // Último uso para auditoría
            $table->timestamp('expires_at')->nullable(); // Expiración automática
            
            // Timestamps estándar
            $table->timestamps(); // created_at, updated_at
        });
    }

    /**
     * Revierte la migración eliminando la tabla personal_access_tokens.
     * 
     * Elimina completamente la tabla de tokens de acceso personal,
     * revirtiendo al sistema sin autenticación API Sanctum.
     * 
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('personal_access_tokens');
    }
};
