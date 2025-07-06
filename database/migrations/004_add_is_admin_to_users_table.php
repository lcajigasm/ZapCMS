<?php

/**
 * Migración AddIsAdminToUsersTable - Añadir campo de privilegios administrativos
 * 
 * Esta migración extiende la tabla de usuarios añadiendo un campo booleano
 * para identificar usuarios con privilegios administrativos. Permite
 * implementar un sistema básico de roles distinguiendo entre usuarios
 * regulares y administradores del sistema.
 * 
 * Campo añadido:
 * - is_admin: Boolean que indica si el usuario tiene privilegios de administrador
 * 
 * Características implementadas:
 * - Valor por defecto false para usuarios regulares
 * - Campo no nullable para consistencia de datos
 * - Reversible para rollback seguro
 * - Compatibilidad con usuarios existentes
 * 
 * Casos de uso:
 * - Control de acceso al panel de administración
 * - Restricción de operaciones sensibles
 * - Diferenciación de permisos en la aplicación
 * - Base para sistema de autorización
 * - Gestión de usuarios privilegiados
 * 
 * Impacto en el sistema:
 * - Permite implementar Gates y Policies de Laravel
 * - Habilita middleware de verificación de admin
 * - Base para futuras expansiones de roles
 * - Compatibilidad con usuarios existentes (todos serán regulares)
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
     * Ejecuta la migración añadiendo el campo is_admin.
     * 
     * Añade un campo booleano a la tabla users para identificar
     * usuarios con privilegios administrativos. El valor por defecto
     * es false, por lo que todos los usuarios existentes serán
     * considerados usuarios regulares.
     * 
     * @return void
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Campo booleano para identificar administradores
            // Por defecto false para usuarios regulares
            $table->boolean('is_admin')->default(false);
        });
    }

    /**
     * Revierte la migración eliminando el campo is_admin.
     * 
     * Elimina el campo is_admin de la tabla users, revirtiendo
     * completamente los cambios realizados en el método up().
     * Esto permite hacer rollback seguro de la migración.
     * 
     * @return void
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Eliminar el campo is_admin para rollback
            $table->dropColumn('is_admin');
        });
    }
};
