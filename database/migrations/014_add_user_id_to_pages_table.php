<?php

/**
 * Migración AddUserIdToPagesTable - Sistema de autoría de páginas
 * 
 * Esta migración añade el campo user_id a la tabla de páginas para establecer
 * una relación de autoría entre usuarios y páginas estáticas. Permite identificar
 * quién creó cada página, implementar permisos de edición y mantener un historial
 * de autoría para auditoría y gestión de contenido.
 * 
 * Campo añadido:
 * - user_id: Clave foránea que referencia al usuario autor de la página
 * 
 * Características implementadas:
 * - Relación belongsTo con la tabla users
 * - Campo nullable para páginas sin autor específico
 * - Posicionado después del slug para organización lógica
 * - Restricción de clave foránea con eliminación segura (SET NULL)
 * - Preservación de páginas cuando se elimina un usuario
 * 
 * Casos de uso:
 * - Identificación del autor de cada página estática
 * - Control de permisos de edición por usuario
 * - Auditoría de creación y modificación de contenido
 * - Filtrado de páginas por autor en admin panel
 * - Historial de contribuciones por usuario
 * - Asignación de responsabilidades de contenido
 * 
 * Lógica de eliminación segura:
 * - Si se elimina un usuario, sus páginas se mantienen
 * - El campo user_id se establece como NULL automáticamente
 * - Las páginas huérfanas pueden ser reasignadas posteriormente
 * - No se pierde contenido al eliminar usuarios
 * 
 * Integración con sistemas:
 * - Modelo Page con relación belongsTo('user')
 * - Modelo User con relación hasMany('pages')
 * - Policies para autorización de edición
 * - Filtros en admin panel por autor
 * - Auditoría de cambios de contenido
 * 
 * Permisos implementados:
 * - Solo el autor puede editar su página (configurable)
 * - Administradores pueden editar cualquier página
 * - Usuarios regulares solo ven sus propias páginas
 * - Control granular de acceso por autoría
 * 
 * Ventajas del sistema:
 * - Trazabilidad completa de autoría
 * - Gestión de permisos granular
 * - Preservación de contenido ante eliminación de usuarios
 * - Base para futuras funcionalidades colaborativas
 * - Auditoría y responsabilidad de contenido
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
     * Añade el campo user_id a la tabla pages para establecer relación
     * de autoría con usuarios. Configura clave foránea con eliminación
     * segura para preservar páginas cuando se eliminen usuarios.
     * 
     * @return void
     */
    public function up(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            // Relación con usuario autor de la página
            // Nullable para páginas sin autor específico o páginas del sistema
            // SET NULL preserva páginas cuando se elimina el usuario
            $table->foreignId('user_id')
                  ->nullable()
                  ->after('slug')
                  ->constrained('users')
                  ->onDelete('set null');
        });
    }

    /**
     * Revierte la migración eliminando el campo user_id.
     * 
     * Elimina la clave foránea y el campo user_id de la tabla pages,
     * revirtiendo al sistema original sin autoría de páginas.
     * 
     * @return void
     */
    public function down(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            // Eliminar primero la clave foránea, luego la columna
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });
    }
};
