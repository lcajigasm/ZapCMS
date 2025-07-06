<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migración CreateUsersTable - Creación de tablas fundamentales del sistema
 * 
 * Esta migración establece la estructura base del sistema de autenticación
 * y gestión de usuarios del CMS. Crea las tablas principales necesarias
 * para el funcionamiento del sistema de usuarios, autenticación y sesiones.
 * 
 * Tablas creadas:
 * - users: Tabla principal de usuarios con campos básicos
 * - password_reset_tokens: Gestión de tokens para restablecimiento
 * - sessions: Almacenamiento de sesiones de usuario
 * 
 * Características implementadas:
 * - Sistema de autenticación completo
 * - Verificación de email opcional
 * - Tokens de recordar sesión (remember me)
 * - Gestión segura de restablecimiento de contraseñas
 * - Tracking de sesiones con IP y user agent
 * - Timestamps automáticos para auditoría
 * 
 * Campos de la tabla users:
 * - id: Clave primaria autoincremental
 * - name: Nombre completo del usuario
 * - email: Email único para autenticación
 * - email_verified_at: Timestamp de verificación de email
 * - password: Hash de contraseña encriptada
 * - remember_token: Token para funcionalidad "recordarme"
 * - timestamps: created_at y updated_at automáticos
 * 
 * Seguridad implementada:
 * - Emails únicos para evitar duplicados
 * - Contraseñas hasheadas (nunca en texto plano)
 * - Tokens seguros para restablecimiento
 * - Tracking de IP y user agent en sesiones
 * - Expiración automática de tokens
 * 
 * @package Database\Migrations
 * @author Luis Cajigas
 * @version 1.0
 */
return new class extends Migration
{
    /**
     * Ejecuta las migraciones para crear tablas fundamentales.
     * 
     * Crea la estructura base del sistema de usuarios con tres tablas
     * principales que proporcionan funcionalidad completa de autenticación,
     * gestión de sesiones y restablecimiento de contraseñas.
     * 
     * Proceso de creación:
     * 1. Tabla users: Usuarios principales del sistema
     * 2. Tabla password_reset_tokens: Tokens de restablecimiento
     * 3. Tabla sessions: Gestión de sesiones activas
     * 
     * @return void
     */
    public function up(): void
    {
        // Tabla principal de usuarios del sistema
        Schema::create('users', function (Blueprint $table) {
            $table->id(); // Clave primaria autoincremental
            $table->string('name'); // Nombre completo del usuario
            $table->string('email')->unique(); // Email único para autenticación
            $table->timestamp('email_verified_at')->nullable(); // Verificación de email
            $table->string('password'); // Hash de contraseña encriptada
            $table->rememberToken(); // Token para "recordarme"
            $table->timestamps(); // created_at y updated_at automáticos
        });

        // Tabla para tokens de restablecimiento de contraseñas
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary(); // Email como clave primaria
            $table->string('token'); // Token único de restablecimiento
            $table->timestamp('created_at')->nullable(); // Timestamp de creación
        });

        // Tabla para gestión de sesiones de usuario
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary(); // ID único de sesión
            $table->foreignId('user_id')->nullable()->index(); // Referencia al usuario
            $table->string('ip_address', 45)->nullable(); // IP del cliente (IPv4/IPv6)
            $table->text('user_agent')->nullable(); // Información del navegador
            $table->longText('payload'); // Datos serializados de la sesión
            $table->integer('last_activity')->index(); // Timestamp de última actividad
        });
    }

    /**
     * Revierte las migraciones eliminando las tablas creadas.
     * 
     * Elimina todas las tablas creadas en el método up() de forma
     * segura, verificando su existencia antes de eliminarlas para
     * evitar errores en caso de que ya hayan sido eliminadas.
     * 
     * Orden de eliminación:
     * 1. users: Tabla principal de usuarios
     * 2. password_reset_tokens: Tokens de restablecimiento
     * 3. sessions: Sesiones de usuario
     * 
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
