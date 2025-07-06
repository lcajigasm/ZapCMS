<?php

/**
 * Migración AddGoogle2faColumnsToUsersTable - Implementar autenticación de dos factores
 * 
 * Esta migración añade los campos necesarios para implementar autenticación
 * de dos factores (2FA) usando Google Authenticator en la tabla de usuarios.
 * Proporciona una capa adicional de seguridad para proteger cuentas de usuario
 * mediante códigos TOTP (Time-based One-Time Password).
 * 
 * Campos añadidos:
 * - google2fa_secret: Secreto encriptado para generar códigos TOTP
 * - google2fa_enabled: Estado de activación del 2FA para el usuario
 * 
 * Características implementadas:
 * - Secreto nullable para usuarios sin 2FA configurado
 * - Campo text para almacenar secreto encriptado de forma segura
 * - Boolean para controlar estado de activación individual
 * - Valor por defecto false para compatibilidad con usuarios existentes
 * - Reversible para rollback seguro
 * 
 * Seguridad implementada:
 * - Secreto almacenado como texto encriptado (no en texto plano)
 * - Control granular por usuario (activación individual)
 * - Compatible con estándares TOTP RFC 6238
 * - Integración con Google Authenticator y apps similares
 * 
 * Casos de uso:
 * - Protección adicional para cuentas administrativas
 * - Cumplimiento de políticas de seguridad empresarial
 * - Protección contra ataques de fuerza bruta
 * - Seguridad mejorada para operaciones sensibles
 * - Autenticación multifactor opcional por usuario
 * 
 * Flujo de implementación:
 * 1. Usuario genera secreto 2FA en configuración
 * 2. Secreto se encripta y almacena en google2fa_secret
 * 3. Usuario activa 2FA (google2fa_enabled = true)
 * 4. Login requiere código TOTP además de contraseña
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
     * Ejecuta la migración añadiendo campos de Google 2FA.
     * 
     * Añade los campos necesarios para implementar autenticación
     * de dos factores con Google Authenticator. Los campos son
     * opcionales para mantener compatibilidad con usuarios existentes.
     * 
     * @return void
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Secreto encriptado para generar códigos TOTP
            // Nullable para usuarios que no han configurado 2FA
            $table->text('google2fa_secret')->nullable();
            
            // Estado de activación del 2FA para el usuario
            // Por defecto false para usuarios existentes
            $table->boolean('google2fa_enabled')->default(false);
        });
    }

    /**
     * Revierte la migración eliminando campos de Google 2FA.
     * 
     * Elimina los campos relacionados con 2FA de la tabla users,
     * revirtiendo completamente los cambios realizados en up().
     * Esto permite rollback seguro de la funcionalidad 2FA.
     * 
     * @return void
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Eliminar campos de 2FA para rollback
            $table->dropColumn('google2fa_secret');
            $table->dropColumn('google2fa_enabled');
        });
    }
};
