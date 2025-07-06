<?php

/**
 * Migración AddTwoFactorActiveToUsersTable - Mejora del sistema 2FA
 * 
 * Esta migración añade un campo adicional para mejorar el control del estado
 * de autenticación de dos factores. Complementa el campo google2fa_enabled
 * existente proporcionando un control más granular y preparando el sistema
 * para futuras extensiones de 2FA.
 * 
 * Campo añadido:
 * - two_factor_active: Estado general de activación de 2FA
 * 
 * Características implementadas:
 * - Campo booleano para control de estado general de 2FA
 * - Migración de datos existentes desde google2fa_enabled
 * - Valor por defecto false para nuevos usuarios
 * - Posicionado después de google2fa_enabled para coherencia
 * - Preparación para múltiples métodos de 2FA
 * 
 * Diferencias entre campos:
 * - google2fa_enabled: Específico para Google Authenticator
 * - two_factor_active: Estado general de cualquier método 2FA
 * 
 * Casos de uso:
 * - Control unificado de estado 2FA independiente del método
 * - Preparación para SMS, email u otros métodos 2FA
 * - Lógica de negocio simplificada para verificar 2FA
 * - Migración gradual entre diferentes sistemas 2FA
 * - Auditoría y reportes de seguridad
 * 
 * Ventajas del diseño:
 * - Flexibilidad para múltiples métodos 2FA
 * - Retrocompatibilidad con sistema existente
 * - Migración automática de datos actuales
 * - Base para futuras extensiones de seguridad
 * - Control granular por tipo de autenticación
 * 
 * Flujo de migración:
 * 1. Se añade el nuevo campo two_factor_active
 * 2. Se copian valores de google2fa_enabled automáticamente
 * 3. Ambos campos coexisten para transición gradual
 * 4. Futuras versiones pueden usar two_factor_active como principal
 * 
 * @package Database\Migrations
 * @author Luis Cajigas
 * @version 1.0
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Ejecuta la migración añadiendo el campo two_factor_active.
     * 
     * Añade el campo two_factor_active y migra automáticamente los
     * valores existentes desde google2fa_enabled para mantener
     * consistencia en el estado de 2FA de usuarios actuales.
     * 
     * @return void
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Campo para estado general de 2FA (independiente del método)
            $table->boolean('two_factor_active')->default(false)->after('google2fa_enabled');
        });
        
        // Migrar datos existentes: copiar valores de google2fa_enabled
        // Esto asegura que usuarios con 2FA ya activo mantengan su estado
        DB::statement('UPDATE users SET two_factor_active = google2fa_enabled');
    }

    /**
     * Revierte la migración eliminando el campo two_factor_active.
     * 
     * Elimina el campo two_factor_active de la tabla users,
     * revirtiendo al sistema original basado solo en google2fa_enabled.
     * 
     * @return void
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('two_factor_active');
        });
    }
};
