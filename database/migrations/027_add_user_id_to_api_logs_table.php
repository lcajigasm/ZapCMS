<?php

/**
 * Migración AddUserIdToApiLogsTable - Trazabilidad de usuarios en logs de API
 * 
 * Esta migración añade el campo user_id a la tabla api_logs para mejorar
 * la trazabilidad y auditoría de las llamadas a la API. Permite identificar
 * qué usuario específico realizó cada petición, complementando la información
 * del token para un seguimiento completo de la actividad.
 * 
 * Campo añadido:
 * - user_id: Clave foránea hacia la tabla users (nullable)
 * 
 * Características implementadas:
 * - Relación opcional con tabla users
 * - Verificación de existencia de columna para evitar errores
 * - Índice para optimizar consultas por usuario
 * - Posicionado después de token_id para organización lógica
 * - Preparado para clave foránea opcional (comentada)
 * 
 * Casos de uso:
 * - Auditoría de actividad por usuario específico
 * - Análisis de patrones de uso por usuario
 * - Detección de abuso o uso anómalo de la API
 * - Reportes de actividad personalizados
 * - Cumplimiento de normativas de auditoría
 * - Debugging de problemas específicos de usuario
 * 
 * Información complementaria:
 * - token_id: Identifica el token específico usado
 * - user_id: Identifica al usuario propietario del token
 * - Permite análisis cruzado token-usuario
 * - Facilita revocación de tokens por usuario
 * 
 * Ventajas de la trazabilidad:
 * - Seguimiento completo de actividad API
 * - Identificación rápida de usuarios problemáticos
 * - Análisis de comportamiento y patrones de uso
 * - Cumplimiento de políticas de seguridad
 * - Soporte técnico más eficiente
 * 
 * Consideraciones de privacidad:
 * - Campo nullable para peticiones anónimas
 * - Posible anonimización para cumplir GDPR
 * - Retención limitada de logs según políticas
 * - Acceso restringido a datos de auditoría
 * 
 * Optimizaciones implementadas:
 * - Índice en user_id para consultas eficientes
 * - Verificación de existencia para migraciones seguras
 * - Estructura preparada para claves foráneas opcionales
 * - Consultas optimizadas para reportes por usuario
 * 
 * Consultas típicas habilitadas:
 * - ApiLog::where('user_id', $userId)->latest()
 * - User::with('apiLogs')->find($id)
 * - Análisis de actividad por rango de fechas y usuario
 * - Estadísticas de uso de API por usuario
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
     * Ejecuta la migración añadiendo el campo user_id.
     * 
     * Añade el campo user_id a la tabla api_logs para mejorar
     * la trazabilidad de usuarios en las llamadas a la API.
     * Incluye verificación de existencia para evitar errores.
     * 
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_logs', function (Blueprint $table) {
            // Verificar si la columna ya existe para evitar errores en re-ejecuciones
            if (!Schema::hasColumn('api_logs', 'user_id')) {
                // Campo para identificar al usuario que realizó la petición API
                // Nullable para peticiones anónimas o tokens sin usuario asociado
                $table->unsignedBigInteger('user_id')->nullable()->after('token_id');
                
                // Índice para optimizar consultas por usuario
                $table->index('user_id');
                
                // Clave foránea opcional (comentada por defecto)
                // Se puede descomentar si se desea integridad referencial estricta
                // $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
            }
        });
    }

    /**
     * Revierte la migración eliminando el campo user_id.
     * 
     * Elimina el campo user_id y su índice asociado de la tabla api_logs,
     * revirtiendo al sistema original sin trazabilidad de usuarios.
     * 
     * @return void
     */
    public function down(): void
    {
        Schema::table('api_logs', function (Blueprint $table) {
            // Eliminar clave foránea primero si existe (comentada por defecto)
            // $table->dropForeign(['user_id']);
            
            // Verificar existencia antes de eliminar para evitar errores
            if (Schema::hasColumn('api_logs', 'user_id')) {
                // Eliminar índice primero, luego la columna
                $table->dropIndex(['user_id']);
                $table->dropColumn('user_id');
            }
        });
    }
};
