<?php

/**
 * Migración AddPasswordSetTokenFieldsToUsersTable - Sistema de establecimiento de contraseña
 * 
 * Esta migración añade campos para implementar un sistema seguro de establecimiento
 * de contraseña para nuevos usuarios. Permite que los administradores creen usuarios
 * sin contraseña y envíen un enlace seguro para que el usuario establezca su propia
 * contraseña, mejorando la seguridad y experiencia de usuario.
 * 
 * Campos añadidos:
 * - password_set_token: Token único y seguro para establecer contraseña
 * - password_set_token_expires_at: Timestamp de expiración del token
 * 
 * Características implementadas:
 * - Token único generado criptográficamente para seguridad
 * - Expiración automática del token para prevenir ataques
 * - Campos nullable para usuarios con contraseña ya establecida
 * - Posicionados después de remember_token para organización lógica
 * - Integración con sistema de notificaciones por email
 * 
 * Flujo de funcionamiento:
 * 1. Admin crea usuario sin contraseña desde panel de administración
 * 2. Sistema genera token único y fecha de expiración
 * 3. Se envía email con enlace seguro al nuevo usuario
 * 4. Usuario accede al enlace y establece su contraseña
 * 5. Token se invalida automáticamente tras uso o expiración
 * 
 * Casos de uso:
 * - Onboarding seguro de nuevos empleados
 * - Invitaciones a usuarios sin exposer contraseñas temporales
 * - Proceso de registro controlado por administradores
 * - Cumplimiento de políticas de seguridad empresarial
 * - Evitar contraseñas por defecto o inseguras
 * 
 * Seguridad implementada:
 * - Tokens criptográficamente seguros (no predecibles)
 * - Expiración automática para ventana de tiempo limitada
 * - Un solo uso por token (se invalida tras establecer contraseña)
 * - No almacenamiento de contraseñas temporales
 * - Verificación de integridad del token
 * 
 * Ventajas del sistema:
 * - Mejor experiencia de usuario (no contraseñas temporales)
 * - Mayor seguridad (tokens únicos y temporales)
 * - Control administrativo del proceso de registro
 * - Cumplimiento de mejores prácticas de seguridad
 * - Auditoría completa del proceso de onboarding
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
     * Ejecuta la migración añadiendo campos de token de contraseña.
     * 
     * Añade los campos password_set_token y password_set_token_expires_at
     * para implementar un sistema seguro de establecimiento de contraseña
     * para nuevos usuarios invitados por administradores.
     * 
     * @return void
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Token único para establecer contraseña (nullable para usuarios existentes)
            $table->string('password_set_token')->nullable()->after('remember_token');
            
            // Timestamp de expiración del token para seguridad
            $table->timestamp('password_set_token_expires_at')->nullable()->after('password_set_token');
        });
    }

    /**
     * Revierte la migración eliminando campos de token de contraseña.
     * 
     * Elimina los campos password_set_token y password_set_token_expires_at,
     * revirtiendo al sistema original sin establecimiento de contraseña.
     * 
     * @return void
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('password_set_token');
            $table->dropColumn('password_set_token_expires_at');
        });
    }
};
